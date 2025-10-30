<?php

namespace App\Http\Controllers;

use Session;
use Mpdf\Mpdf;
use App\Mail\StockAlertMail;
use App\Models\Cart;
use App\Models\User;
use App\Models\Order;
use App\Models\Address;
use App\Models\Product;
use App\Utility\PosUtility;
use App\Models\ProductStock;
use App\Utility\FontUtility;
use Illuminate\Http\Request;
use App\Models\WarehouseStock;
use App\Models\PosProductsExport;
use App\Models\PosProductsImport;
use Illuminate\Support\Facades\DB;
use App\Models\WarehouseTransaction;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Resources\PosProductCollection;
use Illuminate\Support\Facades\Notification;
use App\Notifications\LowStockNotification;
use Illuminate\Support\Facades\Mail;

class PosController extends Controller
{
    public function __construct()
    {
        // Staff Permission Check
        $this->middleware(['permission:pos_manager'])->only('admin_index');
        $this->middleware(['permission:pos_configuration'])->only('pos_activation');
    }

    public function index()
    {
        $latestOrder = Order::orderBy('id', 'desc')->first();
        $orders = $latestOrder ? $latestOrder->id + 1 : 1;
        $customers = User::where('user_type', 'customer')->where('email_verified_at', '!=', null)
        ->orWhere(function($query) {
            // Include 'walk_in_customer' users without email verification check
            $query->where('user_type', 'walk_in_customer');
        })->orderBy('id', 'desc')->get();
        return view('backend.pos.index', compact('customers','orders'));
    }

    public function deleteCustomer(Request $request){
      // Get the user_id from the request
      $user_id = $request->input('user_id');

      // Find the user with the given user_id
      $user = User::find($user_id);

      if ($user) {
          // Delete related addresses
          $user->addresses()->delete();

          // Delete the user
          $user->delete();

          return response()->json([
            'success' => true,
              'message' => 'User and related addresses deleted successfully.'
          ]);
      } else {
          return response()->json([
            'success' => false,
              'message' => 'User not found.'
          ], 404);
      }
    }
    public function barcodeScan()
    {
        $sellers = User::where('user_type', 'seller')->where('email_verified_at', '!=', null)->orderBy('id', 'desc')->get();
        return view('backend.pos.barcode_scan', compact('sellers'));
    }

    public function inbound(Request $request, $sqty, $variant)
    {
        $validated = $request->validate([
            'productId' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($validated['productId']);
        $vendor_id = $product->user_id;

        DB::transaction(function () use ($validated, $vendor_id, $sqty, $variant) {

            // Log the inbound transaction
            WarehouseTransaction::create([
                'product_id' => $validated['productId'],
                'vendor_id' => $vendor_id,
                'variant' => $variant,
                'source' => 'admin_inventory_manager',
                'transaction_type' => 'inbound',
                'quantity' => $validated['quantity'],
                'old_stock' => $sqty,
                'new_stock' => $sqty + $validated['quantity'],
                'description' => $validated['description'] ?? null,
                'note' => $validated['note'] ?? null,
            ]);
        });

        return response()->json(['message' => 'Product inbound successfully processed.']);
    }

    public function outbound(Request $request, $sqty, $variant)
    {
        $validated = $request->validate([
            'productId' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($validated['productId']);
        $vendor_id = $product->user_id;

        DB::transaction(function () use ($validated, $vendor_id, $sqty, $variant) {

            // Log the outbound transaction
            WarehouseTransaction::create([
                'product_id' => $validated['productId'],
                'vendor_id' => $vendor_id,
                'variant' => $variant,
                'source' => 'admin_inventory_manager',
                'transaction_type' => 'outbound',
                'quantity' => $validated['quantity'],
                'old_stock' => $sqty,
                'new_stock' => $sqty - $validated['quantity'],
                'description' => $validated['description'] ?? null,
                'note' => $validated['note'] ?? null,
            ]);

        });

        // Conditional Stock Alert
        if ($_SERVER['SERVER_ADDR'] == '127.0.0.1' || $_SERVER['SERVER_ADDR'] == '::1'){} // Preventing to send alerts on testing in localhost
        else{
            $newStock = $sqty - $validated['quantity'];
            $user = User::where('id', $vendor_id)->first();
            $adminuser = User::where('user_type', 'admin')->first();
            $variantName = !empty($variant) ? " (".$variant.")" : '';
            if($product->low_stock_quantity === null)
            {
                if($newStock <= 10)
                {
                    Mail::to($user->email)->send(new StockAlertMail($product, $user->name, $product->name.$variantName, $newStock, '10'));
                    Mail::to($adminuser->email)->send(new StockAlertMail($product, $adminuser->name, $product->name.$variantName, $newStock, '10'));
                    $product_type = $product->digital == 0 ? 'physical' : 'digital';
                    $status = 'Low Stock';
                    $users = User::findMany([User::where('user_type', 'admin')->first()->id, $product->user_id]);
                    Notification::send($users, new LowStockNotification($product_type, $product, $status));
                }
            }else
            {
                if( $newStock <= $product->low_stock_quantity)
                {
                    Mail::to($user->email)->send(new StockAlertMail($product, $user->name, $product->name.$variantName, $newStock, $product->low_stock_quantity));
                    Mail::to($adminuser->email)->send(new StockAlertMail($product, $adminuser->name, $product->name.$variantName, $newStock, $product->low_stock_quantity));
                    $product_type = $product->digital == 0 ? 'physical' : 'digital';
                    $status = 'Low Stock';
                    $users = User::findMany([User::where('user_type', 'admin')->first()->id, $product->user_id]);
                    Notification::send($users, new LowStockNotification($product_type, $product, $status));
                }
            }
        }

        return response()->json(['message' => 'Product outbound successfully processed.']);
    }

    public function updateStock(Request $request)
    {
        $productId = $request->input('productId');
        $stockId = $request->input('stockId');
        $quantity = $request->input('quantity');
        $product_name = $request->input('product_name');
        $product_dirise_sku = $request->input('product_dirise_sku');
        $product_sku = $request->input('product_sku');
        $product_barcode = $request->input('product_barcode');
        $action = $request->input('action');

        if(!empty($quantity)){

            // Check if the action is 'increase'
            if ($action === 'increase') {

                $stock = DB::table('product_stocks')
                    ->where('product_id', $productId)
                    ->where('id', $stockId) // Adjust if necessary
                    ->first();


                if ($stock) {
                    // Calculate new stock based on action
                    $newStock = $stock->qty + $quantity;

                    // Call the inbound method if necessary (depending on your logic)
                    $inbound = $this->inbound($request, $stock->qty, $stock->variant);

                    // Update stock quantity in the product_stock table
                    DB::table('product_stocks')
                        ->where('product_id', $productId)
                        ->where('id', $stockId) // Adjust if necessary
                        ->update(['qty' => $newStock]);

                } else {
                    return response()->json(['success' => false, 'message' => 'Stock record not found.']);
                }
            }
            // Check if the action is 'decrease'
            else if ($action === 'decrease') {

                $stock = DB::table('product_stocks')
                    ->where('product_id', $productId)
                    ->where('id', $stockId) // Adjust if necessary
                    ->first();

                if ($stock) {

                    if ($stock->qty < $quantity) {
                        return response()->json(['success' => false, 'message' => 'Requested quantity is more than the total stock quantity.']);
                    }
                    else{

                        // Calculate new stock based on action
                        $newStock = max(0, $stock->qty - $quantity);

                        // Call the outbound method if necessary (depending on your logic)
                        $outbound = $this->outbound($request, $stock->qty, $stock->variant);

                        // Update stock quantity in the product_stock table
                        DB::table('product_stocks')
                            ->where('product_id', $productId)
                            ->where('id', $stockId) // Adjust if necessary
                            ->update(['qty' => $newStock]);
                    }
                } else {
                    return response()->json(['success' => false, 'message' => 'Stock record not found.']);
                }

            }else{
                // If action is neither 'increase' nor 'decrease', you can handle that case as well
                return response()->json(['success' => false, 'message' => 'Please select increase or decrease stock to update the stock.']);
            }
        }

        $product = Product::where("id", $productId)->first();

        Product::where([
                'id' => $productId,
            ])->update([
                'sku' => $product_sku,
                'barcode' => $product_barcode,
                'dirise_sku' => $product_dirise_sku,
                'name' => $product_name,
                'photos' => !empty($request->input('photos')) ? $request->input('photos') : $product->photos,
                'thumbnail_img' => !empty($request->input('thumbnail_img')) ? $request->input('thumbnail_img') : $product->thumbnail_img,
                'meta_img' => !empty($request->input('thumbnail_img')) ? $request->input('thumbnail_img') : $product->thumbnail_img,
            ]);

        return response()->json(['success' => true, 'message' => 'Product and Stock Updated Successfully!']);
    }

    public function search(Request $request)
    {
        // return $request;
        $products = PosUtility::product_search($request->only('category', 'brand', 'barcode', 'keyword', 'seller_id'));

        $stocks = new PosProductCollection($products);
        $stocks->appends(['keyword' => $request->keyword, 'category' => $request->category, 'brand' => $request->brand, 'seller_id' => $request->seller_id]);
        return $stocks;
    }

    // Add product To cart
    public function addToCart(Request $request)
    {
        $stockId = $request->stock_id;
        $userID = Session::get('pos.user_id');
        $temUserId = Session::get('pos.temp_user_id');
        if (!$temUserId && !$userID) {
            $temUserId = bin2hex(random_bytes(10));
            Session::put('pos.temp_user_id', $temUserId);
        }
        $response = PosUtility::addToCart($stockId, $userID, $temUserId);

        return array(
            'success' => $response['success'],
            'message' => $response['message'],
            'view' => view('backend.pos.cart')->render()
        );
    }

    //updated the quantity for a cart item
    public function updateQuantity(Request $request)
    {
        $cart = Cart::find($request->cartId);
        $response = PosUtility::updateCartItemQuantity($cart, $request->only(['cartId', 'quantity']));

        return array('success' => $response['success'], 'message' => $response['message'], 'view' => view('backend.pos.cart')->render());
    }

    //removes from Cart
    public function removeFromCart(Request $request)
    {
        Cart::where('id', $request->id)->delete();
        return view('backend.pos.cart');
    }

    //Shipping Address for admin
    public function getShippingAddress(Request $request)
    {
        Session::forget('pos.shipping_info');
        $user_id = $request->id;
        return ($user_id == '') ? view('backend.pos.guest_shipping_address') : view('backend.pos.shipping_address', compact('user_id'));
    }

    public function set_shipping_address(Request $request)
    {

        $data = PosUtility::get_shipping_address($request);

        $shipping_info = $data;
        $request->session()->put('pos.shipping_info', $shipping_info);
        if ($request->has('email')) {
            // Redirect to the set_new_shipping_address function
            return $this->set_new_shipping_address($request);
        }
    }

    public function set_new_shipping_address(Request $request)
    {
        if (User::where('email_walk_in_customer', $request->email)->exists()) {
            return response()->json(['status' => 'error', 'message' => 'Email is already registered']);
        }
        $address = new Address;
        if ($request->has('customer_id')) {
            $address->user_id   = $request->customer_id;
            $user = User::find($request->customer_id);
            if ($user) {

                $user->name = $request->name;
                $user->user_type = 'walk_in_customer';
                $user->save();

            }
        } else {
            // $address->user_id   = Auth::user()->id;

            $newUser = new User();
            $newUser->name = $request->name;
            $newUser->user_type = 'walk_in_customer';
            $newUser->email_walk_in_customer = $request->email;
            $newUser->save();
            Session::put('pos.shipping_info.email', $request->email);

            $address->user_id = $newUser->id; // Use
        }
        $address->address       = $request->address;
        $address->country_id    = $request->country_id;
        $address->state_id      = $request->state_id;
        $address->city_id       = $request->city_id;
        $address->longitude     = $request->longitude;
        $address->latitude      = $request->latitude;
        $address->postal_code   = $request->postal_code;
        $address->phone         = $request->phone;
        $address->save();


        flash(translate('Address info Stored successfully'))->success();
        return back();
    }

    // Update user Cart data when user is changed
    public function updateSessionUserCartData(Request $request)
    {
        PosUtility::updateCartOnUserChange($request->only(['userId']));
        return view('backend.pos.cart');
    }

    //set Discount
    public function setDiscount(Request $request)
    {
        if ($request->discount >= 0) {
            Session::put('pos.discount', $request->discount);
        }
        return view('backend.pos.cart');
    }

    //set Shipping Cost
    public function setShipping(Request $request)
    {
        if ($request->shipping != null) {
            Session::put('pos.shipping', $request->shipping);
        }
        return view('backend.pos.cart');
    }

    //order summary
    public function get_order_summary(Request $request)
    {
        return view('backend.pos.order_summary');
    }

    //order place
    public function order_store(Request $request)
    {
        $request->merge(['temp_usder_id' => Session::get('pos.temp_user_id'), 'shippingInfo' => Session::get('pos.shipping_info'), 'shippingCost' => Session::get('pos.shipping', 0), 'discount' => Session::get('pos.discount')]);

        $response = PosUtility::orderStore($request->except(['_token']));

        if ($response['success']) {
            Session::forget('pos.shipping_info');
            Session::forget('pos.shipping');
            Session::forget('pos.discount');
            Session::forget('pos.user_id');
            Session::forget('pos.temp_user_id');
        }

        return $response;
    }

    public function configuration()
    {
        return view('backend.pos.pos_activation');
    }

    public function invoice($id)
    {
        $order = Order::findOrFail($id);

        $print_width = get_setting('print_width');
        if ($print_width == null) {
            flash(translate('Thermal printer size is not given in POS configuration'))->warning();
            return back();
        }

        $pdf_style_data = FontUtility::get_font_family();

        $html = view('backend.pos.thermal_invoice', compact('order', 'pdf_style_data'));

        $mpdf = new Mpdf(['mode' => 'utf-8', 'format' => [$print_width, 1000]]);
        $mpdf->WriteHTML($html);
        // $mpdf->WriteHTML('<h1>Hello world!</h1>');
        $mpdf->page = 0;
        $mpdf->state = 0;
        unset($mpdf->pages[0]);
        // The $p needs to be passed by reference
        $p = 'P';
        // dd($mpdf->y);
        $mpdf->_setPageSize(array($print_width, $mpdf->y), $p);

        $mpdf->addPage();
        $mpdf->WriteHTML($html);

        $mpdf->Output('order-' . $order->code . '.pdf', 'I');
    }
}
