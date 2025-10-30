<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductStock;
use Illuminate\Http\Request;
use App\Models\WarehouseStock;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\DB;
use App\Models\WarehouseTransaction;
use Illuminate\Support\Facades\Response;
use Niklasravnsborg\LaravelPdf\Facades\Pdf;
use Illuminate\Support\Facades\Notification;
use App\Notifications\LowStockNotification;
use Illuminate\Support\Facades\Mail;
use App\Mail\StockAlertMail;

class WarehouseStockController extends Controller
{

    public function getTransactions(Request $request)
    {
        $query = WarehouseTransaction::with('product', 'user');

        // Apply transaction type filter if provided
        if ($request->has('trans_type') && $request->trans_type && $request->trans_type != "all") {
            $query->where('transaction_type', $request->trans_type);
        }

        // Apply seller_id filter if provided
        if ($request->has('seller_id') && $request->seller_id) {
            $query->where('vendor_id', $request->seller_id);
        }

        // Apply product_id filter if provided
        if ($request->has('product_id') && $request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        // Handle date range filtering
        if ($request->has('start_date') && $request->start_date != '') {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay(); // Start of the day
            $query->where('transaction_date', '>=', $startDate); // Include transactions from the start date
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay(); // End of the day
            $query->where('transaction_date', '<=', $endDate); // Include transactions up to the end date
        }

        // Paginate the results
        $stocks = $query->paginate(50);
        $sellers = User::where('user_type', 'seller')->where('email_verified_at', '!=', null)->orderBy('id', 'desc')->get();

        $products = Product::all();

        return view('backend/warehouse_stock/transactions', compact('stocks', 'sellers', 'products'));
    }

    public function getInventoryProducts(Request $request){

        $categories = Category::where('parent_id', 0)
            ->where('digital', 0)
            ->with('childrenCategories')
            ->get();
        $brands = Brand::all();

        $query = Product::with('stocks', 'category');

        // Apply seller_id filter if provided
        if ($request->has('seller_id') && $request->seller_id) {
            if ($request->seller_id !== 'all') {
                $query->where('user_id', $request->seller_id);
            }
        }

        // Handle date range filtering
        if ($request->has('start_date') && $request->start_date != '') {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay(); // Start of the day
            $query->where('created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay(); // End of the day
            $query->where('created_at', '<=', $endDate);
        }

        $products = $query->orderBy('id', 'desc')->paginate(200);

        $sellers = User::where('user_type', 'seller')->where('email_verified_at', '!=', null)->orderBy('id', 'desc')->get();

        return view('backend/warehouse_stock/inventory-products', compact( 'sellers', 'categories', 'brands', 'products'));

    }

    public function getProductsForStrageSize(Request $request){

        $query = Product::with('storage_size');

        // Apply seller_id filter if provided
        if ($request->has('seller_id') && $request->seller_id) {
            if ($request->seller_id !== 'all') {
                $query->where('user_id', $request->seller_id);
            }
        }

        // Handle date range filtering
        if ($request->has('start_date') && $request->start_date != '') {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay(); // Start of the day
            $query->where('created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay(); // End of the day
            $query->where('created_at', '<=', $endDate);
        }

        $products = $query->paginate(50);

        $sellers = User::where('user_type', 'seller')->where('email_verified_at', '!=', null)->orderBy('id', 'desc')->get();

        return view('backend/warehouse_stock/storage-size', compact( 'sellers', 'products'));

    }

    public function InventoryReports(Request $request){

        $query = Product::with('products_stocks', 'storage_size');

        // Apply seller_id filter if provided
        if ($request->has('seller_id') && $request->seller_id) {
            if ($request->seller_id !== 'all') {
                $query->where('user_id', $request->seller_id);
            }
        }

        // Filter products based on storage_size.updated_at
        $query->whereHas('storage_size', function ($q) use ($request) {
            if ($request->has('start_date') && $request->start_date != '') {
                $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay();
                $q->where('updated_at', '>=', $startDate);
            }

            if ($request->has('end_date') && $request->end_date != '') {
                $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay();
                $q->where('updated_at', '<=', $endDate);
            }
        });

        // If transaction_date is provided, fetch latest transaction quantity using subquery
        if ($request->has('transaction_date') && $request->transaction_date != '') {

            $transactionDate = Carbon::createFromFormat('Y-m-d', $request->transaction_date)->endOfDay();

            // Subquery to get the last transaction's remaining_quantity
            $latestTransactionSubquery = WarehouseTransaction::select('new_stock')
                ->whereColumn('product_id', 'products.id') // Match product_id
                ->where('updated_at', '<=', $transactionDate) // Get transactions before or on the given date
                ->orderBy('id', 'desc')
                ->limit(1);

            // Add subquery to select the remaining_quantity dynamically
            $query->addSelect([
                'calculated_qty' => $latestTransactionSubquery
            ]);
        }

        $products = $query->paginate(50);

        $sellers = User::where('user_type', 'seller')->where('email_verified_at', '!=', null)->orderBy('id', 'desc')->get();

        return view('backend/warehouse_stock/inventory-reports', compact('sellers', 'products'));

    }

    public function filterInventoryProducts(Request $request){

        $categories = Category::where('parent_id', 0)
            ->where('digital', 0)
            ->with('childrenCategories')
            ->get();
        $brands = Brand::all();

        $query = Product::with('stocks', 'category');

        // Apply seller_id filter if provided
        if ($request->has('seller_id') && $request->seller_id) {
            if ($request->seller_id !== 'all') {
                $query->where('user_id', $request->seller_id);
            }
        }

        // Handle date range filtering
        if ($request->has('start_date') && $request->start_date != '') {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay(); // Start of the day
            $query->where('created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay(); // End of the day
            $query->where('created_at', '<=', $endDate);
        }

        $products = $query->orderBy('id', 'desc')->paginate(200);

        return response()->json([
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands
        ]);
    }

    public function filterStorageSizeProducts(Request $request){

        $query = Product::with('storage_size');

        // Apply seller_id filter if provided
        if ($request->has('seller_id') && $request->seller_id) {
            if ($request->seller_id !== 'all') {
                $query->where('user_id', $request->seller_id);
            }
        }

        // Handle date range filtering
        if ($request->has('start_date') && $request->start_date != '') {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay(); // Start of the day
            $query->where('created_at', '>=', $startDate); // Include transactions from the start date
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay(); // End of the day
            $query->where('created_at', '<=', $endDate); // Include transactions up to the end date
        }

        $products = $query->paginate(50);

        return response()->json([
            'products' => $products,
        ]);

    }

    public function updateStorageSize(Request $request){

        $products = $request->input('products');

        foreach ($products as $productData) {
            $product = Product::find($productData['product_id']);
            if ($product) {
                $product->storage_size()->updateOrCreate([], [
                    'product_id' => $productData['product_id'],

                    'perc' => $productData['perc'] ?? 0,
                    'length' => $productData['length'] ?? 0,
                    'width' => $productData['width'] ?? 0,
                    'height' => $productData['height'] ?? 0,

                    'carton_perc' => $productData['carton_perc'] ?? 0,
                    'carton_length' => $productData['carton_length'] ?? 0,
                    'carton_width' => $productData['carton_width'] ?? 0,
                    'carton_height' => $productData['carton_height'] ?? 0,

                    'description' => $productData['description'] ?? '',
                    'note' => $productData['note'] ?? '',
                ]);
            }
        }

        return response()->json(['message' => 'Products storage size updated successfully.']);
    }

    public function filterReportsData(Request $request){

        $query = Product::with('products_stocks', 'storage_size');

        // Apply seller_id filter if provided
        if ($request->has('seller_id') && $request->seller_id) {
            if ($request->seller_id !== 'all') {
                $query->where('user_id', $request->seller_id);
            }
        }

        // Filter products based on storage_size.updated_at
        $query->whereHas('storage_size', function ($q) use ($request) {
            if ($request->has('start_date') && $request->start_date != '') {
                $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay();
                $q->where('updated_at', '>=', $startDate);
            }

            if ($request->has('end_date') && $request->end_date != '') {
                $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay();
                $q->where('updated_at', '<=', $endDate);
            }
        });

        // If transaction_date is provided, fetch latest transaction quantity using subquery
        if ($request->has('transaction_date') && $request->transaction_date != '') {

            $transactionDate = Carbon::createFromFormat('Y-m-d', $request->transaction_date)->addHours(3)->endOfDay();

            // Subquery to get the last transaction's remaining_quantity
            $latestTransactionSubquery = WarehouseTransaction::select('new_stock')
                ->whereColumn('product_id', 'products.id') // Match product_id
                ->where('updated_at', '<=', $transactionDate) // Get transactions before or on the given date
                ->orderBy('id', 'desc')
                ->limit(1);

            // Add subquery to select the remaining_quantity dynamically
            $query->addSelect([
                'calculated_qty' => $latestTransactionSubquery
            ]);
        }

        $products = $query->paginate(50);

        // Return the filtered data as a JSON response
        return response()->json([
            'products' => $products,
        ]);

    }

    public function filterData(Request $request)
    {
        // Start the query with relationships
        $query = WarehouseTransaction::with('product', 'user');

        // Apply transaction type filter if provided
        if ($request->has('trans_type') && $request->trans_type && $request->trans_type != "all") {
            $query->where('transaction_type', $request->trans_type);
        }

        // Apply seller_id filter if provided
        if ($request->has('seller_id') && $request->seller_id) {
            if ($request->seller_id !== 'all') {
                // Filter by specific seller_id (vendor)
                $query->where('vendor_id', $request->seller_id);
            }
        }

        // Apply product_id filter if provided
        if ($request->has('product_id') && $request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        // Handle date range filtering
        if ($request->has('start_date') && $request->start_date != '') {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay(); // Start of the day
            $query->where('transaction_date', '>=', $startDate); // Include transactions from the start date
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay(); // End of the day
            $query->where('transaction_date', '<=', $endDate); // Include transactions up to the end date
        }

        // Paginate the results
        $stocks = $query->paginate(50);

        // Return the filtered data as a JSON response
        return response()->json([
            'stocks' => $stocks
        ]);
    }

    // Reports Excel Data
    public function ReportsExcelData(Request $request){

        $query = Product::with('products_stocks', 'storage_size');

        // Apply filters based on the request
        if ($request->filled('seller_id') && $request->seller_id !== 'all') {
            $query->where('user_id', $request->seller_id);
        }

        // Filter products based on storage_size.updated_at
        $query->whereHas('storage_size', function ($q) use ($request) {
            if ($request->has('start_date') && $request->start_date != '') {
                $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay();
                $q->where('updated_at', '>=', $startDate);
            }

            if ($request->has('end_date') && $request->end_date != '') {
                $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay();
                $q->where('updated_at', '<=', $endDate);
            }
        });

        // If transaction_date is provided, fetch latest transaction quantity using subquery
        if ($request->has('transaction_date') && $request->transaction_date != '') {

            $transactionDate = Carbon::createFromFormat('Y-m-d', $request->transaction_date)->addHours(3)->endOfDay();

            // Subquery to get the last transaction's remaining_quantity
            $latestTransactionSubquery = WarehouseTransaction::select('new_stock')
                ->whereColumn('product_id', 'products.id') // Match product_id
                ->where('updated_at', '<=', $transactionDate) // Get transactions before or on the given date
                ->orderBy('id', 'desc')
                ->limit(1);

            // Add subquery to select the remaining_quantity dynamically
            $query->addSelect([
                'calculated_qty' => $latestTransactionSubquery
            ]);
        }

        $products = $query->get();

        $seller_name = User::where('id', $request->seller_id)->first()->name ?? '';

        // Return the filtered data as a JSON response
        return response()->json([
            'products' => $products,
            'seller_name' => $seller_name
        ]);

    }

    // Get Data for Excel
    public function ExcelData(Request $request)
    {
        // Start the query with relationships
        $query = WarehouseTransaction::with('product');

        // Apply transaction type filter if provided
        if ($request->has('trans_type') && $request->trans_type && $request->trans_type != "all") {
            $query->where('transaction_type', $request->trans_type);
        }

        // Apply filters based on the request
        if ($request->filled('seller_id') && $request->seller_id !== 'all') {
            $query->where('vendor_id', $request->seller_id);
        }

        // Apply product_id filter if provided
        if ($request->has('product_id') && $request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('start_date')) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay();
            $query->where('transaction_date', '>=', $startDate);
        }

        if ($request->filled('end_date')) {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay();
            $query->where('transaction_date', '<=', $endDate);
        }

        // Retrieve the data as a collection of WarehouseTransaction models
        $stocks = $query->get();

        // Return the filtered data as a JSON response
        return response()->json([
            'ExcelStocksData' => $stocks
        ]);
    }

    public function updateInventoryProducts(Request $request)
    {
        try {

            $productsData = $request->input('products');

            foreach ($productsData as $productData) {
                // Find the product
                $product = Product::find($productData['product_id']);

                if ($product) {
                    // Update product details
                    $product->name = $productData['name'] ?? $product->name;
                    $product->dirise_sku = $productData['dirise_sku'] ?? $product->dirise_sku;
                    $product->sku = $productData['sku'] ?? $product->sku;
                    $product->barcode = $productData['barcode'] ?? $product->barcode;
                    $product->unit_price = $productData['unit_price'] ?? $product->unit_price;
                    $product->category_id = $productData['category_id'] ?? $product->category_id;
                    $product->brand_id = $productData['brand_id'] ?? $product->brand_id;
                    $product->unit = $productData['unit'] ?? $product->unit;
                    $product->weight = $productData['weight'] ?? $product->weight;
                    $product->min_qty = $productData['min_qty'] ?? $product->min_qty;
                    $product->low_stock_quantity = $productData['low_stock_quantity'] ?? $product->low_stock_quantity;
                    $product->save();

                    // Update stock quantities
                    if (!empty($productData['stocks'])) {
                        foreach ($productData['stocks'] as $stockData) {
                            $stock = ProductStock::where('id', $stockData['stock_id'])
                                                ->where('product_id', $product->id)
                                                ->first();
                            if ($stock) {
                                check_in_out_bound('admin_bulk_inventory_manager', $product->id, $stock->variant, $product->user_id, $stockData['qty'], $stock->qty);
                                $stock->qty = $stockData['qty'];
                                $stock->save();
                            }
                        }
                    }

                    // Update Category
                    if (!empty($productData['category_id'])) {
                        ProductCategory::updateOrInsert(
                            ['product_id' => $product->id],
                            ['category_id' => $productData['category_id']]
                        );
                    }
                }
            }

            return response()->json(['success' => true, 'message' => 'Inventory Products updated successfully!'], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error updating products.', 'error' => $e->getMessage()], 500);
        }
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
        $stockId = $request->input('stockId'); // Optional, if variant is used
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
                    ->where('id', $stockId)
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

    public function exportPdf(Request $request)
    {
        $sellerId = $request->input('seller_id');
        $stocks = $this->fetchStockData($sellerId);

        $pdf = Pdf::loadView('backend.reports.stock_report_pdf', compact('stocks'));
        return $pdf->download('stock_report.pdf');
    }

    // Export stock report as CSV
    public function exportCsv(Request $request)
    {
        // dd($request->all());
        $sellerId = $request->input('seller_id');
        $stocks = $this->fetchStockData($sellerId);

        $filename = 'stock_report.csv';
        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($stocks) {
            $file = fopen('php://output', 'w');
            // Add CSV headers
            fputcsv($file, ['Vendor Name', 'Product Name', 'Stock', 'Note', 'Transaction Type','Date']);
            // Add data rows
            foreach ($stocks as $stock) {
                fputcsv($file, [
                    $stock->user->name,
                    $stock->product->name,
                    $stock->quantity,
                    $stock->note,
                    ucfirst($stock->transaction_type),
                    $stock->created_at,
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    // Fetch stock data based on vendor.
    protected function fetchStockData($sellerId = null)
    {
        $query = WarehouseTransaction::with(['user', 'product']);

        if ($sellerId) {
            $query->where('vendor_id', $sellerId);
        }

        return $query->get();
    }

    public function DiriseStoragePriceCalculator(){
        return view('backend/warehouse_stock/dirise-storage-price-calculator');
    }
}
