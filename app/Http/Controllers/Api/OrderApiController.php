<?php
namespace App\Http\Controllers\Api;
use App\Helper\ResponseBuilder;
use App\Helper\Helper;
use AmrShawky\LaravelCurrency\Facade\Currency as CurrencyConvert;
use Illuminate\Support\Facades\Redirect;
use App\Models\UserWalletTransection;
use App\Http\Controllers\Controller;
use App\Http\Traits\CurrencyTrait;
use App\Models\ServiceTimeSloat;
use App\Models\OrderProductMeta;
use App\Models\OrderProductNote;
use App\Models\OrderedProducts;
use Illuminate\Support\Carbon;
use App\Models\VendorEarnings;
use App\Models\VendorSetting;
use App\Models\OrderShipping;
use Illuminate\Http\Request;
use App\Models\OrderPayment;
use App\Models\OrderPaymentData;
use App\Models\ProductVariants;
use App\Models\AttributeValue;
use App\Models\ProductAvailableSlots;
use App\Models\Setting;
// use App\Mail\GiftCardEmail;
use Illuminate\Support\Str;
use App\Models\OrderMeta;
use App\Models\OrderNote;
use App\Models\UserCategory;
use App\Models\CouponLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\Address;
use App\Models\ReturnPolicy;
use App\Mail\OrderMail;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\UserOtp;
use App\Models\Mails;
use App\Models\Cart;
use App\Models\User;
use App\Models\GuestUserData;
use App\Models\VenderCategory;
use Validator;
use Exception;
use Auth;
use Mail;
use Illuminate\Support\Facades\Hash;
use App\Mail\Mailtemp;
class OrderApiController extends Controller
{
    use CurrencyTrait;

    /**
     * get all vendor order list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $user_id = $user->id;
        if (Auth::user()->roles->first()->title == 'Vendor' || Auth::user()->roles->first()->title == 'User') {
            $earning = OrderedProducts::where('vendor_id', $user_id)->where('child_id', 0)->where('status', 'delivered')->sum('total_price');

            if ($request->status) {
                $status = OrderedProducts::where('vendor_id', $user_id)->where('child_id', 0)->where('status', $request->status)->get();
            } else {
                $status = OrderedProducts::where('vendor_id', $user_id)->where('child_id', 0)->where('order_id', $request->order_id)->first();
            }
        }

        $orders = Order::join('ordered_products', 'ordered_products.order_id', '=', 'orders.id')->orderBy('orders.created_at', 'DESC')->where('orders.user_id', '=', $user_id)->get();
        $total_price = 0;
        foreach ($orders as $key => $value) {

            $ordered_product = Product::where('id', '=', $value->id)->get();
            $total_price = $total_price + ($value->product_price * $value->quantity);

            foreach ($ordered_product as $key => $value) {

                $value['featured_image'] = url('products/feature/' . $value->featured_image);
                $value['gallery_image'] = json_decode($value->gallery_image);
            }
            $orders[$key]['products'] = $ordered_product;
            $orders[$key]['total_price'] = $total_price ?? 0;
        }
        if (!empty($orders)) {
            return response()->json(['status' => true, 'message' => "my orders", 'earning' => $earning ?? '', 'Status' => $status ?? "", 'order' => $orders], 200);
        } else {
            return response()->json(['status' => false, 'message' => "fail", 'order' => []], 200);
        }
    }


    /**
     * return order using order id api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function return(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'orderid' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        Order::where('id', $request->orderid)->update(['status' => 'return', 'status_note' => 'return']);
        $order = Order::where('id', $request->orderid)->first();
        return response()->json(['status' => true, 'message' => "success", 'order' => $order], 200);
    }

    /**
     * create random password for guest user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function randomPassword($len = 8)
    {

        //enforce min length 8
        if ($len < 8)
            $len = 8;

        //define character libraries - remove ambiguous characters like iIl|1 0oO
        $sets = array();
        $sets[] = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $sets[] = 'abcdefghjkmnpqrstuvwxyz';
        $sets[] = '23456789';
        $sets[] = '!@#$%^&*';

        $password = '';

        //append a character from each set - gets first 4 characters
        foreach ($sets as $set) {
            $password .= $set[array_rand(str_split($set))];
        }

        //use all characters to fill up to $len
        while (strlen($password) < $len) {
            //get a random set
            $randomSet = $sets[array_rand($sets)];

            //add a random char from the random set
            $password .= $randomSet[array_rand(str_split($randomSet))];
        }

        //shuffle the password string before returning!
        return str_shuffle($password);
    }

    /**
     * tap payment for order place api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function tapPayment(Request $request)
    {

        if ($request->paymentId && $request->Id) {
            $keyId = $request->paymentId;
            $KeyType = $request->Id;

            $postFields = [
                'Key' => $keyId,
                'KeyType' => 'PaymentId'
            ];
            $apiKey = env("FATOORAH_API_KEY", "");
            $apiURL = env("FATOORAH_API_URL", "");
            $json = Helper::MyFatoorahCheckPayment($postFields);
            $userOrderInventory = OrderPaymentData::where('InvoiceId', $json->Data->InvoiceId)->first();
            //   dd($userOrderInventory);
            $orderData = Order::where('id', $userOrderInventory->order_id)->first();
            $order = OrderedProducts::where('order_id', $orderData->id)->first();

            $vendorEarningData = VendorEarnings::where('id', $userOrderInventory->order_id)->first();

            OrderPayment::create([
                'order_id' => $orderData->id,
                'delivery_type' => $orderData->delivery_type,
                'status' => $json->Data->InvoiceStatus == 'Paid' ? 'success' : 'failed',
                'trans_id' => $json->Data->InvoiceTransactions[0]->PaymentId ?? '',
                'charges_id' => 'null',
                'balance_transaction' => $json->Data->InvoiceTransactions[0]->PaidCurrencyValue ?? '',
                'message' => $json->Data->InvoiceStatus == 'Paid' ? 'success' : 'failed',
            ]);

            if ($userOrderInventory) {
                $data['callback_url'] = $userOrderInventory->callback_url;
            } else {
                $data['callback_url'] = '#';
            }
            if ($json->IsSuccess && $json->Data->InvoiceStatus == 'Paid') {
                $data['id'] = $json->Data->InvoiceTransactions[0]->PaymentId ?? '';
                $data['amount'] = ($json->Data->InvoiceTransactions[0]->PaidCurrencyValue) ?? '';
                $data['currency'] = $json->Data->InvoiceTransactions[0]->Currency ?? '';

                if ($json->Data->InvoiceStatus == 'Paid') {

                    if (isset($userOrderInventory) && !empty($userOrderInventory)) {
                        $carbonNow = Carbon::now();

                        if ($orderData) {

                            $orderData->update([
                                'payment_status' => 'success',
                                'status' => 'order placed'
                            ]);
                            $orderData->save();
                            Order::where('parent_id', $orderData->id)->update([
                                'payment_status' => 'success',
                                'status' => 'order placed'
                            ]);

                            OrderedProducts::where('order_id', $orderData->id)->update([
                                'status' => 'order placed'
                            ]);

                            VendorEarnings::where('order_id', $orderData->id)->update([
                                'payment_status' => 'success'
                            ]);

                            // $slotDate = $order->start_date->format('N');
                            $slotDate = Carbon::parse($order->start_date)->format('N');
                            ProductAvailableSlots::where('product_id', $order->product_id)
                                ->where('week_day', $slotDate)
                                ->where('time_sloat', $order->sloat_time)
                                ->where('time_sloat_end', $order->sloat_end_time)
                                ->update([
                                    'is_booked' => 1
                                ]);


                            $user = User::where('id', $orderData->user_id)->first();
                            $orderedProduct = OrderedProducts::where('order_id', $orderData->id)->get();
                            $product = Product::where('id', $order->product_id)->first();
                            $orderShipping = OrderShipping::where('order_id', $orderData->id)->first();
                            $order_meta = OrderMeta::getAllOrderMetaData();
                            // dd($order_meta);
                            $orderAddress = json_decode($order_meta['shipping_address'] ?? $order_meta['billing_address']);
                            $order_address = [
                                'billing_first_name' => '',
                                'billing_address' => '',
                                'billing_landmark' => '',
                                'billing_zip_code' => '',
                                'billing_city' => '',
                                'billing_state' => '',
                                'billing_country' => '',
                                'billing_email' => '',
                            ];

                            if ($orderAddress !== null) {
                                $order_address['billing_first_name'] = $orderAddress->shipping_first_name . ' ' . ($orderAddress->shipping_last_name) ?? '';
                                $order_address['billing_address'] = $orderAddress->shipping_address ?? '';
                                $order_address['billing_landmark'] = $orderAddress->shipping_landmark ?? '';
                                $order_address['billing_zip_code'] = $orderAddress->shipping_zip_code ?? '';
                                $order_address['billing_city'] = $orderAddress->shipping_city ?? '';
                                $order_address['billing_state'] = $orderAddress->shipping_state ?? '';
                                $order_address['billing_country'] = $orderAddress->shipping_country ?? '';
                                $order_address['billing_email'] = $orderAddress->shipping_email ?? '';
                            }

                            $billing['billing_first_name'] = isset($request->billing_address['first_name']) ? $request->billing_address['first_name'] : '';
                            $billing['billing_last_name'] = isset($request->billing_address['last_name']) ? $request->billing_address['last_name'] : '';
                            $billing['billing_email'] = isset($request->billing_address['email']) ? $request->billing_address['email'] : '';
                            $billing['billing_phone'] = isset($request->billing_address['phone']) ? $request->billing_address['phone'] : '';
                            $billing['billing_address'] = isset($request->billing_address['address']) ? $request->billing_address['address'] : '';
                            $billing['billing_address2'] = isset($request->billing_address['address2']) ? $request->billing_address['address2'] : '';
                            $billing['billing_address_type'] = isset($request->billing_address['address_type']) ? $request->billing_address['address_type'] : '';
                            $billing['billing_city'] = isset($request->billing_address['city']) ? $request->billing_address['city'] : '';
                            $billing['billing_country'] = isset($request->billing_address['country']) ? $request->billing_address['country'] : '';
                            $billing['billing_state'] = isset($request->billing_address['state']) ? $request->billing_address['state'] : '';
                            $billing['billing_zip_code'] = isset($request->billing_address['zip_code']) ? $request->billing_address['zip_code'] : '';
                            $billing['billing_landmark'] = isset($request->billing_address['landmark']) ? $request->billing_address['landmark'] : '';
                            $billing['subtotal_price'] = $request->subtotPrice;
                            $billing['total_price'] = $request->totPrice ?? $request->total;
                            $billing['discounted_price'] = $request->total ?? null;
                            $billing['discount_amount'] = $request->discount_amount ?? null;
                            $billing['gift_card_amount'] = !empty($request->gift_card_amount) ? $request->gift_card_amount : 0;
                            $billing['gift_card_data'] = !empty($request->gift_card_amount) ? json_encode($request->gift_card) : 0;
                            $billing['currency_sign'] = $request->input('currency_sign') ?? '';
                            $billing['shipping_price'] = $request->ship_price ?? '';
                            $billing['shipping'] = !empty($request->shipping) && ($request->input("ship_price") > 0) ? json_encode($request->ship_price) : 0;
                            $billing_address = '<h6 align="left" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px;  ">' . $billing['billing_address'] . ' ' . $billing['billing_address2'] . '</h6>
                            <h6 align="left" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">' . $billing['billing_city'] . ', ' . $billing['billing_state'] . '</h6>
                            <h6 align="left" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">' . $billing['billing_state'] . '</h6>
                            <h6 align="left" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">' . $billing['billing_country'] . ' ' . $billing['billing_zip_code'] . '</h6>';

                            $products_list = '';

                            $vendor = VendorSetting::where('vendor_id', $product->vendor_id)->where('name', 'commision')->first();
                            $category = Category::where('id', $product->cat_id)->first();

                            //Vendor Earning
                            $vendorearning = $product->discount_price;
                            // if ($product->commission > 0) {
                            //     $commission = $product->discount_price * ($product->commission / 100);
                            //     $vendorearning = $product->discount_price - $commission;
                            // } elseif (!empty($vendor) && $vendor->value > 0) {
                            //     $commission = $product->discount_price * ($vendor->value / 100);
                            //     $vendorearning = $product->discount_price - $commission;
                            // } elseif (!empty($category) && $category->commision > 0) {
                            //     $commission = $product->discount_price * ($category->commision / 100);
                            //     $vendorearning = $product->discount_price - $commission;
                            // }

                            $producttypejj = Product::where('id', $orderData->product_id)->first();

                            $products_list .= '<tr style="border-collapse: collapse;border-bottom: 1px solid #eaedf1; ">
                                                    <td><h6 style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px;">' . $product->pname . ' </h6></td>
                                                    <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $request->quantity . ' </h6></td>
                                                    <td>
                                                        <h6 align="right" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53;  align: right; margin: 10px 0px;">KWD' . $request->total . '</h6>
                                                    </td>
                                                    </tr>';

                            $productmeta = [
                                'product_image' => $product->featured_image,
                            ];

                        }
                        $usercartData = Cart::where('user_id', $user->id)->get();

                        $getVendor = [];
                        foreach ($usercartData as $key => $val) {
                            $getVendor[] = $val->id;
                        }

                        $getCartData = Cart::whereIn('id', $getVendor)->get();

                        $products_list = '';

                        foreach ($orderedProduct as $k => $cartdata) {
                            $product = Product::where('id', $cartdata->product_id)->first();
                            $category = Category::where('id', $product->cat_id)->first();

                            //Vendor Earning
                            $vendorearning = $product->discount_price;
                            // if ($product->commission > 0) {
                            //     $commission = $product->discount_price * ($product->commission / 100);
                            //     $vendorearning = $product->discount_price - $commission;
                            // } elseif (!empty($vendor) && $vendor->value > 0) {
                            //     $commission = $product->discount_price * ($vendor->value / 100);
                            //     $vendorearning = $product->discount_price - $commission;
                            // } elseif (!empty($category) && $category->commision > 0) {
                            //     $commission = $product->discount_price * ($category->commision / 100);
                            //     $vendorearning = $product->discount_price - $commission;
                            // }

                            $producttypejj = Product::where('id', $cartdata->product_id)->first();

                            if ($producttypejj->in_stock == -1) {
                                $producttypejj->in_stock = $producttypejj->in_stock;
                            } else {
                                $producttypejj->in_stock = $producttypejj->in_stock - $cartdata->quantity;
                            }
                            $producttypejj->save();


                            $orderPro = OrderedProducts::where('order_id', $order->id)->get();

                            // $products_list .= '<tr style="border-collapse: collapse;border-bottom: 1px solid #eaedf1; ">
                            //                     <td><h6 style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px;">' . $cartdata->product_name . ' </h6></td>
                            //                     <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $cartdata->quantity . ' </h6></td>
                            //                     <td>
                            //                     <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $producttypejj->sku_id . ' </h6></td>
                            //                     <td>
                            //                     <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $producttypejj->weight . ' </h6></td>
                            //                     <td>
                            //                     <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $producttypejj->weight_unit . ' </h6></td>
                            //                     <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $producttypejj->short_description . ' </h6></td>
                            //                     <td>
                            //                     <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $producttypejj->keyword . ' </h6></td>
                            //                     <td>
                            //                     <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $producttypejj->in_stock . ' </h6></td>
                            //                     <td>
                            //                     <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $producttypejj->p_price . ' </h6></td>
                            //                     <td>
                            //                     <td>
                            //                         <h6 align="right" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53;  align: right; margin: 10px 0px;">$' . $cartdata->product_price . '</h6>
                            //                     </td>
                            //                     </tr>';

                            $marginValue = '10px'; // Adjust the margin value as needed

                            $products_list .= '<tr style="border-collapse: collapse; border-bottom: 1px solid #eaedf1; ">
                                        <td><strong style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 600; color:#333; margin-bottom: ' . $marginValue . ';">Product Name:</strong> ' . $cartdata->product_name . '</td>
                                        </tr>
                                        <tr style="border-collapse: collapse; border-bottom: 1px solid #eaedf1; ">
                                            <td><strong style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 600; color:#333; margin-bottom: ' . $marginValue . ';">Quantity:</strong> ' . $cartdata->quantity . '</td>
                                        </tr>
                                    
                                        <tr style="border-collapse: collapse; border-bottom: 1px solid #eaedf1; ">
                                            <td><strong style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 600; color:#333; margin-bottom: ' . $marginValue . ';">Short Description:</strong> ' . $producttypejj->short_description . '</td>
                                        </tr>
                                       
                                        <tr style="border-collapse: collapse; border-bottom: 1px solid #eaedf1; ">
                                            <td><strong style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 600; color:#333; margin-bottom: ' . $marginValue . ';">Normal Price:</strong> ' . $producttypejj->p_price . '</td>
                                        </tr>
                                        <tr style="border-collapse: collapse; border-bottom: 1px solid #eaedf1; ">
                                            <td><strong style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 600; color:#333; margin-bottom: ' . $marginValue . ';">Sales Price:</strong> ' . $cartdata->product_price . '</td>
                                        </tr>
                                        ';





                            if (count($getCartData) == ($k + 1)) {
                                $products_list .= '
                                <tr style="border-collapse: collapse;border-bottom: 1px solid #eaedf1;">
                                    <td colspan="3">
                                        <h6 style="font-size: 15px;margin: 10px 0px;font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53;  "><br></h6>
                                    </td>
                                </tr>';
                            }
                        }
                        $billing_email = $order_address['billing_email'];

                        $setting = Setting::getAllSettingData();
                        $logo = url('images/logo') . '/' . $setting['logo'] ?? '';


                        $basicinfo = [

                            '{image}' => $logo,
                            '{email}' => $user->email,
                            '{phone}' => $order_meta['billing_phone'],
                            '{billing_first_name}' => $order_address['billing_first_name'],  // Accessing individual properties
                            '{billing_address}' => $order_address['billing_address'],
                            '{billing_landmark}' => $order_address['billing_landmark'],
                            '{billing_zip_code}' => $order_address['billing_zip_code'],
                            '{billing_city}' => $order_address['billing_city'],
                            '{billing_state}' => $order_address['billing_state'],
                            '{billing_country}' => $order_address['billing_country'],
                            '{sub_total}' => ($order_meta['discounted_price'] ?? 0.000) - ($orderShipping->shipping_price ?? 0.000),
                            '{coupon_discount}' => $order_meta['discount_amount'] ?? 0,
                            '{total}' => $order_meta['discounted_price'] ?? 0,
                            '{products_list}' => $products_list,
                            '{order_date}' => Carbon::parse($order->created_at)->format('M d Y'),
                            '{order_number}' => $orderData->id,
                            '{shipping}' => $order_meta['shipping_price'] ?? ($orderShipping->shipping_price ?? 0.000),
                            '{discount_amount}' => $order->discount_amount ?? 0,
                            '{currency}' => $order_meta['currency_sign'],
                            '{shipping_type}' => isset($orderShipping->shipping_title) ? ucwords(str_replace('_', ' ', $orderShipping->shipping_title)) : 'No Shipping Apply'
                        ];
                        $user->roles()->sync(3);
                        $user->save();

                        $mail_data = Mails::where('msg_category', 'placed')->first();
                        $msg = $mail_data->message;
                        foreach ($basicinfo as $key => $info) {
                            $info = is_scalar($info) ? (string) $info : '';
                            $msg = str_replace($key, $info, $msg);
                        }

                        $config =
                            [
                                'from_email' => $mail_data->mail_from,
                                "reply_email" => $mail_data->reply_email,
                                'subject' => $mail_data->subject,
                                'name' => $mail_data->name,
                                'message' => $msg,
                            ];
                        Mail::to($user->email)->send(new OrderMail($config));
                        Mail::to($billing_email)->send(new OrderMail($config));
                        Mail::to($setting['email'])->send(new OrderMail($config));
                        Mail::to('Fe@dirisecompany.com')->send(new OrderMail($config));
                        Mail::to('arslanrajpoot7@gmail.com')->send(new OrderMail($config));
                        Mail::to('om@dirisecompany.com')->send(new OrderMail($config));


                        foreach ($orderedProduct as $vendoremail) {
                            $tagIds = explode(',', $vendoremail->vendor_id);
                            $additionalEmails = [];
                            foreach ($tagIds as $friendId) {
                                if (is_numeric($friendId)) {
                                    $friend = User::where('id', $friendId)->first();
                                    $additionalEmails[] = $friend->email;

                                    $basicinfo = [
                                        '{email}' => $user->email,
                                        '{phone}' => $order_meta['billing_phone'],
                                        '{billing_first_name}' => $order_address['billing_first_name'],  // Accessing individual properties
                                        '{billing_address}' => $order_address['billing_address'],
                                        '{billing_landmark}' => $order_address['billing_landmark'],
                                        '{billing_zip_code}' => $order_address['billing_zip_code'],
                                        '{billing_city}' => $order_address['billing_city'],
                                        '{billing_state}' => $order_address['billing_state'],
                                        '{billing_country}' => $order_address['billing_country'],
                                        // '{sub_total}' =>  $order_meta['discounted_price'] - $order_meta['shipping_price'] ?? 0,
                                        '{sub_total}' => $order_meta['discounted_price'] - ($orderShipping->shipping_price ?? 0.000),
                                        '{coupon_discount}' => $order_meta['discount_amount'] ?? 0,
                                        '{total}' => $order_meta['discounted_price'] ?? 0,
                                        '{products_list}' => $products_list,
                                        '{order_date}' => Carbon::parse($order->created_at)->format('M d Y'),
                                        '{order_number}' => $orderData->id,
                                        '{shipping}' => $order_meta['shipping_price'] ?? ($orderShipping->shipping_price ?? 0.000),
                                        '{discount_amount}' => $order->discount_amount ?? 0,
                                        '{currency}' => $order_meta['currency_sign'],
                                        '{shipping_type}' => isset($orderShipping->shipping_title) ? ucwords(str_replace('_', ' ', $orderShipping->shipping_title)) : 'No Shipping Apply'
                                    ];

                                    $mail_data = Mails::where('msg_category', 'new order receive')->first();
                                    $msg = $mail_data->message;
                                    foreach ($basicinfo as $key => $info) {
                                        $info = is_scalar($info) ? (string) $info : '';
                                        $msg = str_replace($key, $info, $msg);
                                    }

                                    $config =
                                        [
                                            'from_email' => $mail_data->mail_from,
                                            "reply_email" => $mail_data->reply_email,
                                            'subject' => $mail_data->subject,
                                            'name' => $mail_data->name,
                                            'message' => $msg,
                                        ];

                                    Mail::to($friend->email)->bcc($additionalEmails)->send(new OrderMail($config));

                                    // $vendor_pro = User::where('id',$product->vendor_id)->first();

                                    $arr1 = array('{user}', '{order_id}');
                                    $arr2 = array($friend->first_name, $orderData->id);
                                    $msg = str_replace($arr1, $arr2, trans('notifications.NEW_ORDER'));

                                    Helper::fireBasePushNotification($friend->id, 'New Order', $msg);
                                }
                            }
                        }

                        $arr1 = array('{user}', '{order_id}');
                        $arr2 = array($user->first_name, $orderData->id);
                        $msg = str_replace($arr1, $arr2, trans('notifications.ORDER_STATUS'));

                        Helper::fireBasePushNotification($user->id, 'Order Place', $msg);


                    }

                    // return view('payment-success',$data);
                    return redirect::to($userOrderInventory->callback_url . $orderData->id);
                    // return Redirect::to('https://diriseapp.com/en/thank-you/?item='.$orderData->id);
                }
            } elseif (!empty($json)) {
                $orderData->update([
                    'payment_status' => 'failed'
                ]);

                $order->update([
                    'status' => 'payment failed'
                ]);

                $data['id'] = $json->Data->InvoiceTransactions[0]->PaymentId ?? '';
                $data['amount'] = ($json->Data->InvoiceTransactions[0]->PaidCurrencyValue) ?? '';
                $data['currency'] = $json->Data->InvoiceTransactions[0]->Currency ?? '';

                $user = User::where('id', $orderData->user_id)->first();

                $basicinfo = [
                    '{userName}' => $user->name ? $user->first_name . ' ' . $user->last_name : $user->name,
                    '{order_number}' => $orderData->id,
                ];


                $setting = Setting::getAllSettingData();

                $logo = url('images/logo') . '/' . ($setting['logo'] ?? '');

                $mail_data = Mails::where('msg_category', 'payment failed')->first();

                if ($mail_data) {
                    $msg = $mail_data->message;
                    foreach ($basicinfo as $key => $info) {
                        $msg = str_replace($key, $info, $msg);
                    }

                    $msg = str_replace('{logo}', $logo, $msg);

                    $config = [
                        'from_email' => $mail_data->mail_from,
                        'reply_email' => $mail_data->reply_email,
                        'subject' => $mail_data->subject,
                        'name' => $mail_data->name,
                        'message' => $msg,
                    ];

                    Mail::to($user->email)->send(new OrderMail($config));
                }

                // $setting = Setting::getAllSettingData();
                // $logo =  url('images/logo').'/'.$setting['logo'] ?? '';
                // $mail_data = Mails::where('msg_category', 'payment failed')->first();

                //         $arr1 = array('{logo}');
                //     $arr2 = array($logo);
                // $msg = $mail_data->message;
                // foreach ($basicinfo as $key => $info) {
                //     $msg = str_replace($key, $info, $msg);
                // }

                // $config =
                //     [
                //         'from_email' => $mail_data->mail_from,
                //         "reply_email" => $mail_data->reply_email,
                //         'subject' => $mail_data->subject,
                //         'name' => $mail_data->name,
                //         'message' => $msg,
                //     ];
                // Mail::to($user->email)->send(new OrderMail($config));

                return view('payment-failed', $data);
            } else {
                return redirect()->to(url('/'));
            }
        }

        return redirect()->to(url('/'));
    }

    /**
     * add order api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:cart,buy',
            'delivery_type' => 'required|in:delivery,pickup',
            'callback_url' => 'required',
            'payment_method' => 'required',
            'shipping_method' => 'required|in:online',
        ]);

        $request->shipping_price = $request->delivery_type == 'delivery' ? $request->shipping_price : 0;
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 200);
        }

        try {
            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
            } else {
                $emailUser = $request->billing_address['email'];
                if (empty($emailUser)) {
                    return response()->json(['status' => false, 'message' => "Email field is required",], 200);
                }
                $user = User::where('email', $emailUser)->first();
                if (!$user) {
                    $setting = Setting::getAllSettingData();
                    $logo = url('images/logo') . '/' . $setting['logo'] ?? '';


                    $mail_data1 = Mails::where('msg_category', 'otp-send')->first();
                    $otp = rand(1000, 9999);
                    User::create([
                        'email' => $emailUser,
                        'ready_for_order' => false,
                    ]);
                    $userotp = UserOtp::updateOrCreate(
                        [
                            'email' => $emailUser,
                        ],
                        [
                            'otp' => $otp,
                        ]
                    );

                    $configs = [
                        'from_email' => $mail_data1->from_email,
                        "reply_email" => $mail_data1->reply_email,
                        'subject' => $mail_data1->subject,
                        'name' => $mail_data1->name,
                        'message' => str_replace('{otp}', '{logo}', $otp, $logo),
                        // 'message' => str_replace('{otp}','{logo}', $otp, $mail_data1->message),
                    ];

                    Mail::to($emailUser)->send(new Mailtemp($configs));
                    return response()->json(['status' => false, 'message' => "OTP has been sent to your email",], 200);

                } elseif ($user && !isset($request->otp) && $user->ready_for_order == true && $request->type == 'cart') {
                    $user = User::where('email', $emailUser)->first();
                    $GuestUserData = GuestUserData::where('device_id', $request->device_id)->where('type', 'cart')->get();

                    if (count($GuestUserData) <= 0) {
                        return response()->json(['status' => false, 'message' => "Cart is empty"], 200);
                    }

                    foreach ($GuestUserData as $item) {
                        Cart::create([
                            'user_id' => $user->id,
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity,
                            'price' => $item->price,
                            'variation' => $item->variation,
                            'start_date' => $item->start_date,
                            'sloat' => $item->sloat,
                            'sloat_end_time' => $item->sloat_end_time,
                        ]);
                    }
                    GuestUserData::where('device_id', $request->device_id)->delete();
                } elseif (!empty($emailUser) && isset($request->otp)) {

                    $UserOtp = UserOtp::where('email', $emailUser)->first();
                    if ($UserOtp->otp == $request->otp) {
                        $user = User::where('email', $emailUser)->first();
                        $mail_data2 = Mails::where('msg_category', 'guest-user-password')->first();
                        $password = $this->randomPassword();
                        $configs2 = [
                            'from_email' => $mail_data2->from_email,
                            "reply_email" => $mail_data2->reply_email,
                            'subject' => $mail_data2->subject,
                            'name' => $mail_data2->name,
                            'message' => str_replace('{password}', $password, $mail_data2->message),
                        ];

                        Mail::to($user->email)->send(new Mailtemp($configs2));
                        $user->password = Hash::make($password);
                        $user->ready_for_order = true;
                        $user->is_mobile_verified = true;
                        $user->save();
                        if ($request->type == 'cart') {
                            $GuestUserData = GuestUserData::where('device_id', $request->device_id)->where('type', 'cart')->get();
                            if (count($GuestUserData) <= 0) {
                                return response()->json(['status' => false, 'message' => "Cart is empty"], 200);
                            }
                            foreach ($GuestUserData as $item) {
                                Cart::create([
                                    'user_id' => $user->id,
                                    'product_id' => $item->product_id,
                                    'quantity' => $item->quantity,
                                    'price' => $item->price,
                                    'variation' => $item->variation,
                                    'start_date' => $item->start_date,
                                    'sloat' => $item->sloat,
                                    'sloat_end_time' => $item->sloat_end_time,
                                ]);
                            }
                            GuestUserData::where('device_id', $request->device_id)->delete();
                        }

                    } else {
                        return response()->json(['status' => false, 'message' => "Invalid OTP",], 200);
                    }
                } elseif ($user && $user->ready_for_order == true) {
                    $user = User::where('email', $emailUser)->first();
                } elseif ($user && $user->ready_for_order == false) {
                    $mail_data3 = Mails::where('msg_category', 'otp-send')->first();
                    $otp = rand(1000, 9999);

                    $userotp = UserOtp::updateOrCreate(
                        [
                            'email' => $user->email,
                        ],
                        [
                            'otp' => $otp,
                        ]
                    );

                    $configs = [
                        'from_email' => $mail_data3->from_email,
                        "reply_email" => $mail_data3->reply_email,
                        'subject' => $mail_data3->subject,
                        'name' => $mail_data3->name,
                        'message' => str_replace('{otp}', $otp, $mail_data3->message),
                    ];

                    Mail::to($user->email)->send(new Mailtemp($configs));
                    return response()->json(['status' => false, 'message' => "OTP has been sent to your email",], 200);
                } else {
                    return response()->json(['status' => false, 'message' => "OTP field is required",], 200);
                }
            }


            $user_id = $user->id;

            if (empty($request->billing_address)) {
                return response()->json(['billing address required'], 200);
            }
            $shipping['shipping_first_name'] = isset($request->shipping_address['first_name']) ? $request->shipping_address['first_name'] : '';
            $shipping['shipping_last_name'] = isset($request->shipping_address['last_name']) ? $request->shipping_address['last_name'] : '';
            $shipping['shipping_email'] = isset($request->shipping_address['email']) ? $request->shipping_address['email'] : '';
            $shipping['shipping_phone'] = isset($request->shipping_address['phone']) ? $request->shipping_address['phone'] : '';
            $shipping['shipping_alternate_phone'] = isset($request->shipping_address['alternate_phone']) ? $request->shipping_address['alternate_phone'] : '';
            $billing['billing_alternate_phone'] = isset($request->billing_address['alternate_phone']) ? $request->billing_address['alternate_phone'] : '';
            $shipping['shipping_address'] = isset($request->shipping_address['address']) ? $request->shipping_address['address'] : '';
            $shipping['shipping_address2'] = isset($request->shipping_address['address2']) ? $request->shipping_address['address2'] : '';
            $shipping['shipping_address_type'] = isset($request->shipping_address['address_type']) ? $request->shipping_address['address_type'] : '';
            $shipping['shipping_city'] = isset($request->shipping_address['city']) ? $request->shipping_address['city'] : '';
            $shipping['shipping_country'] = isset($request->shipping_address['country']) ? $request->shipping_address['country'] : '';
            $shipping['shipping_state'] = isset($request->shipping_address['state']) ? $request->shipping_address['state'] : '';
            $shipping['shipping_zip_code'] = isset($request->shipping_address['zip_code']) ? $request->shipping_address['zip_code'] : '';
            $shipping['shipping_landmark'] = isset($request->shipping_address['landmark']) ? $request->shipping_address['landmark'] : '';
            $shipping['refund_amount_in'] = !empty($request->refund_amount_in) && ($request->refund_amount_in == "bank") ? "bank" : "wallet";
            $billing['billing_first_name'] = isset($request->billing_address['first_name']) ? $request->billing_address['first_name'] : '';
            $billing['billing_last_name'] = isset($request->billing_address['last_name']) ? $request->billing_address['last_name'] : '';
            $billing['billing_email'] = isset($request->billing_address['email']) ? $request->billing_address['email'] : '';
            $billing['billing_phone'] = isset($request->billing_address['phone']) ? $request->billing_address['phone'] : '';
            $billing['billing_address'] = isset($request->billing_address['address']) ? $request->billing_address['address'] : '';
            $billing['billing_address2'] = isset($request->billing_address['address2']) ? $request->billing_address['address2'] : '';
            $billing['billing_address_type'] = isset($request->billing_address['address_type']) ? $request->billing_address['address_type'] : '';
            $billing['billing_city'] = isset($request->billing_address['city']) ? $request->billing_address['city'] : '';
            $billing['billing_country'] = isset($request->billing_address['country']) ? $request->billing_address['country'] : '';
            $billing['billing_state'] = isset($request->billing_address['state']) ? $request->billing_address['state'] : '';
            $billing['billing_zip_code'] = isset($request->billing_address['zip_code']) ? $request->billing_address['zip_code'] : '';
            $billing['billing_landmark'] = isset($request->billing_address['landmark']) ? $request->billing_address['landmark'] : '';
            $billing['subtotal_price'] = $request->subtotPrice ?? 0;
            $billing['total_price'] = $request->totPrice ?? $request->total;
            $billing['discounted_price'] = $request->total ?? null;
            $billing['discount_amount'] = $request->discount_amount ?? null;
            $billing['gift_card_amount'] = !empty($request->gift_card_amount) ? $request->gift_card_amount : 0;
            $billing['gift_card_data'] = !empty($request->gift_card_amount) ? json_encode($request->gift_card) : 0;
            $billing['currency_sign'] = $request->input('currency_sign') ?? '';
            $billing['shipping_price'] = $request->input('shipping_price') ?? $request->input('ship_price');
            $billing['shipping'] = !empty($request->shipping) && ($request->input("ship_price") > 0) ? json_encode($request->shipping) : 0;
            $billing_address = '<h6 align="left" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px;  ">' . $billing['billing_address'] . ' ' . $billing['billing_address2'] . '</h6>
                <h6 align="left" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">' . $billing['billing_city'] . ', ' . $billing['billing_state'] . '</h6>
                <h6 align="left" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">' . $billing['billing_state'] . '</h6>
                <h6 align="left" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">' . $billing['billing_country'] . ' ' . $billing['billing_zip_code'] . '</h6>';



            if ($request->type == 'buy') {
                $validator = Validator::make($request->all(), [
                    'product_id' => 'required',
                    'quantity' => 'required|min:1',
                    'total' => 'required|min:1',
                ]);

                if ($validator->fails()) {
                    return response()->json(['status' => false, 'message' => $validator->errors()->first()], 200);
                }
                $product = Product::where('id', $request->product_id)->first();
                if (empty($product)) {
                    return response()->json(['status' => false, 'message' => "no products found"], 200);
                }
                if ($product->product_type == 'booking') {
                    $validator = Validator::make($request->all(), [
                        'start_date' => 'required|date_format:Y-m-d',
                        'time_sloat' => 'required',
                        'sloat_end_time' => 'required',
                    ]);

                    if ($validator->fails()) {
                        return response()->json(['status' => false, 'message' => $validator->errors()->first(), 'subtotal' => 0, 'cart' => []], 200);
                    }
                }
                if ($product->product_type == 'variants') {
                    $validator = Validator::make($request->all(), [
                        'variation' => 'required|exists:products_variants,id',
                    ]);

                    if ($validator->fails()) {
                        return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all()), 'subtotal' => 0, 'cart' => []], 200);
                    }
                }

                $vendorid = [];

                $order = Order::updateOrCreate(
                    ['id' => $request->pid],
                    [
                        'parent_id' => 0,
                        'user_id' => $user_id,
                        'vendor_id' => $product->vendor_id,
                        'delivery_type' => $request->delivery_type ?? '',
                        'status' => 'payment failed',
                        'status_note' => 'new order',
                        'shipping_method' => $request->input('shipping_method'),
                        'payment_status' => 'pending',
                        'currency_code' => $request->input('currency_code'),
                    ]
                );

                //Coupon 
                $coupon = Coupon::where('code', $request->coupon_code)->first();
                if (isset($request->coupon_code)) {
                    if ($request->total <= $coupon->coupon_amount) {
                        return response()->json(['status' => false, 'message' => 'Plese Enter Valid Coupon Code'], 200);
                    } else {

                        $order->coupon_id = $coupon->id;
                        $order->coupon_code = $coupon->code;
                        $order->discount_amount = ($coupon->discount_type == 'flat_rate') ? $coupon->coupon_amount : ($request->totPrice - (($request->totPrice * $coupon->coupon_amount) / 100));
                        $order->save();

                        $order['discounted_price'] = ($request->totPrice) - ($order->discount_amount) ?? null;

                        $i = 1;
                        $user_coupon_data = CouponLog::where('user_id', $user_id)->where('coupon_id', $coupon->id)->first();
                        if (!empty($user_coupon_data->total_use_time)) {
                            $i = $user_coupon_data->total_use_time + 1;
                        }
                        $coupn_log = CouponLog::updateOrCreate(
                            [
                                'coupon_id' => $coupon->id,
                                'user_id' => $user_id,
                            ],
                            [
                                'total_use_time' => $i,
                            ]
                        );
                    }
                }

                $products_list = '';

                $vendor = VendorSetting::where('vendor_id', $product->vendor_id)->where('name', 'commision')->first();
                $category = Category::where('id', $product->cat_id)->first();

                //Vendor Earning
                $vendorearning = $product->discount_price;
                // if ($product->commission > 0) {
                //     $commission = $product->discount_price * ($product->commission / 100);
                //     $vendorearning = $product->discount_price - $commission;
                // } elseif (!empty($vendor) && $vendor->value > 0) {
                //     $commission = $product->discount_price * ($vendor->value / 100);
                //     $vendorearning = $product->discount_price - $commission;
                // } elseif (!empty($category) && $category->commision > 0) {
                //     $commission = $product->discount_price * ($category->commision / 100);
                //     $vendorearning = $product->discount_price - $commission;
                // }

                if ($product->product_type == 'variants') {
                    $productPrice = ProductVariants::where('p_id', $product->id)->value('variant_price');
                } else {
                    $productPrice = $product->discount_price;
                }

                $orderedProduct = OrderedProducts::updateOrCreate(['id' => $request->pro_id], [
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->pname,
                    'category' => $product->cat_id,
                    'product_type' => $product->product_type,
                    'virtual_product_type' => $product->virtual_product_type,
                    'quantity' => $request->quantity,
                    'product_price' => $productPrice,
                    // 'product_price' => $product->discount_price,
                    'total_price' => $request->total,
                    'tax' => 0,
                    'status' => "order placed",
                    'vendor_id' => $product->vendor_id,
                    'user_id' => $user_id,
                    'variation' => $request->variation,
                    'start_date' => $request->start_date,
                    'sloat_time' => $request->time_sloat,
                    'sloat_end_time' => $request->sloat_end_time,
                ]);

                $producttypejj = Product::where('id', $request->product_id)->first();

                $products_list .= '<tr style="border-collapse: collapse;border-bottom: 1px solid #eaedf1; ">
                                        <td><h6 style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px;">' . $product->pname . ' </h6></td>
                                        <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $request->quantity . ' </h6></td>
                                        <td>
                                            <h6 align="right" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53;  align: right; margin: 10px 0px;">$' . $request->total . '</h6>
                                        </td>
                                        </tr>';



                $productmeta = [
                    'product_image' => $product->featured_image,
                ];
                OrderProductNote::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'status' => "order placed",
                    'note' => "new order",
                ]);

                foreach ($productmeta as $metakey => $metaval) {
                    if ($metaval != null) {

                        OrderProductMeta::create([
                            'order_id' => $order->id,
                            'product_id' => $product->id,
                            'meta_key' => $metakey,
                            'meta_value' => $metaval
                        ]);
                    }
                }

                $vendorEarning = VendorEarnings::create([
                    'order_id' => $order->id,
                    'vendor_id' => $product->vendor_id,
                    'product_id' => $product->id,
                    'amount' => $vendorearning,
                    'payment_status' => "pending"
                ]);


                $order_address = array_merge($billing, $shipping);
                foreach ($order_address as $key => $value) {
                    if ($value == '') {
                        $value = null;
                    }

                    OrderMeta::updateOrCreate(
                        ['meta_key' => $key, 'order_id' => $order->id],
                        ['meta_value' => $value]
                    );
                }
                OrderMeta::updateOrCreate(
                    ['meta_key' => 'billing_address', 'order_id' => $order->id],
                    ['meta_value' => json_encode($billing)]

                );
                OrderMeta::updateOrCreate(
                    ['meta_key' => 'shipping_address', 'order_id' => $order->id],
                    ['meta_value' => json_encode($shipping)]
                );

                foreach ($request->shipping as $valship) {

                    OrderShipping::create([
                        'order_id' => $order->id,
                        'vendor_id' => $valship['store_id'],
                        'method_id' => $valship['shipping_type_id'],
                        'shipping_type' => $valship['type'],
                        'shipment_provider' => $valship['shipment_provider'] ?? '',
                        'shipping_title' => $valship['title'] ?? '',
                        'shipping_price' => $valship['ship_price'] ?? 0.000,
                        'shipping_date' => $valship['shipping_date'] ?? ''

                    ]);

                }

                if ($request->shipping_method == "online") {
                    if ($request->total > 0) {
                        try {

                            $paymentMethodId = $request->payment_method;
                            $postFields = [
                                'paymentMethodId' => $paymentMethodId,
                                'InvoiceValue' => $request->total,
                                'CallBackUrl' => url('api/tap-payment-order'),
                                'ErrorUrl' => url('api/tap-payment-order'),
                                'UserDefinedField' => "CK-12345",
                            ];
                            $dataArray = Helper::executePaymentFatoorah($postFields);
                            $invoiceId = $dataArray->InvoiceId;
                            $paymentLink = $dataArray->PaymentURL;

                            OrderPaymentData::create([
                                'user_id' => $user_id ?? null,
                                'response' => $paymentLink,
                                'InvoiceId' => $dataArray->InvoiceId,
                                'amount' => $request->total,
                                'order_id' => $order->id,
                                'callback_url' => $request->callback_url ?? 'https://diriseapp.com/',
                                // 'callback_url' => $request->callback_url.$order->id,
                            ]);

                        } catch (Exception $e) {

                        }
                    }

                    // $arr1 = array('{user}', '{order_id}');
                    // $arr2 = array($user->first_name, $order->id);
                    // $msg = str_replace($arr1, $arr2, trans('notifications.ORDER_STATUS'));

                    // Helper::fireBasePushNotification($user->id, 'Order Place',$msg);

                    // $vendor_pro = User::where('id',$product->vendor_id)->first();

                    // $arr1 = array('{user}', '{order_id}');
                    // $arr2 = array($vendor_pro->first_name, $order->id);
                    // $msg = str_replace($arr1, $arr2, trans('notifications.NEW_ORDER'));

                    // Helper::fireBasePushNotification($vendor_pro->id, 'New Order',$msg);

                }

                //buy now functionilty end

            } else {
                $usercartData = Cart::where('user_id', $user_id)->get();
                $coupon = Coupon::where('code', $request->coupon_code)->first();
                if (isset($request->coupon_code)) {
                    if ($request->total <= $coupon->coupon_amount) {
                        return response()->json(['status' => false, 'message' => 'Plese Enter Valid Coupon Code'], 200);
                    }
                }
                $getVendor = [];
                foreach ($usercartData as $key => $val) {
                    $getVendor[] = $val->id;
                }


                if (empty($getVendor)) {
                    return response()->json(['status' => false, 'message' => "Cart is empty"], 200);
                }

                $vendorid = [];

                foreach ($getVendor as $val) {
                    $cart = Cart::where('id', $val)->first();
                    if (empty($cart)) {
                        return response()->json(['status' => false, 'message' => "no data found"], 200);
                    }

                    $product = Product::where('id', $cart->product_id)->first();

                    if (empty($product)) {
                        return response()->json(['status' => false, 'message' => "no products found"], 200);
                    }
                    $vendorid[] = $product->vendor_id;
                }

                if (count(array_unique($vendorid)) === 1) {
                    $order = Order::updateOrCreate(
                        ['id' => $request->pid],
                        [
                            'parent_id' => 0,
                            'user_id' => $user_id,
                            'vendor_id' => $vendorid[0],
                            'delivery_type' => $request->delivery_type ?? '',
                            // 'status'                => 'payment pending',
                            'status' => 'payment failed',
                            // 'status'                => 'order placed',
                            'status_note' => 'new order',
                            'shipping_method' => $request->input('shipping_method'),
                            'payment_status' => 'pending',
                            'currency_code' => $request->input('currency_code'),
                        ]
                    );
                } else {
                    $order = Order::updateOrCreate(
                        ['id' => $request->id],
                        [
                            'parent_id' => 0,
                            'user_id' => $user_id,
                            'delivery_type' => $request->delivery_type ?? '',
                            // 'status'                => 'payment pending',
                            'status' => 'payment failed',
                            // 'status'                => 'order placed',
                            'status_note' => 'new order',
                            'shipping_method' => $request->input('shipping_method'),
                            'payment_status' => 'pending',
                            'currency_code' => $request->input('currency_code'),
                        ]
                    );

                    //Gift Card
                    $gift = $request->gift_card;


                    $vendor = array_unique($vendorid);

                    foreach ($vendor as $val) {

                        Order::updateOrCreate(
                            ['id' => $request->pid],
                            [
                                'parent_id' => $order->id,
                                'user_id' => $user_id,
                                'vendor_id' => $val,
                                'status' => 'order placed',
                                'status_note' => 'new order',
                                'shipping_method' => $request->input('shipping_method'),
                                'payment_status' => 'pending',
                                'vendor_shipping_type' => $request->vendor_shipping_type ?? NULL
                            ]
                        );
                    }
                }

                //Coupon 
                $coupon = Coupon::where('code', $request->coupon_code)->first();

                if (isset($request->coupon_code)) {
                    if ($request->total <= $coupon->coupon_amount) {
                        return response()->json(['status' => false, 'message' => 'Plese Enter Valid Coupon Code'], 200);
                    }
                }

                $getCartData = Cart::whereIn('id', $getVendor)->get();

                $products_list = '';

                foreach ($getCartData as $k => $cartdata) {
                    $product = Product::where('id', $cartdata->product_id)->first();
                    $vendor = VendorSetting::where('vendor_id', $product->vendor_id)->where('name', 'commision')->first();
                    $category = Category::where('id', $product->cat_id)->first();

                    //Vendor Earning
                    $vendorearning = $product->discount_price;
                    // if ($product->commission > 0) {
                    //     $commission = $product->discount_price * ($product->commission / 100);
                    //     $vendorearning = $product->discount_price - $commission;
                    // } elseif (!empty($vendor) && $vendor->value > 0) {
                    //     $commission = $product->discount_price * ($vendor->value / 100);
                    //     $vendorearning = $product->discount_price - $commission;
                    // } elseif (!empty($category) && $category->commision > 0) {
                    //     $commission = $product->discount_price * ($category->commision / 100);
                    //     $vendorearning = $product->discount_price - $commission;
                    // }

                    if ($product->product_type == 'variants') {
                        $productPrice = ProductVariants::where('p_id', $product->id)->value('variant_price');
                    } else {
                        $productPrice = $product->discount_price;
                    }

                    $orderedProduct = OrderedProducts::updateOrCreate(['id' => $request->pro_id], [
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->pname,
                        'category' => $product->cat_id,
                        'product_type' => $product->product_type,
                        'virtual_product_type' => $product->virtual_product_type,
                        'quantity' => $cartdata->quantity,
                        'product_price' => $productPrice,
                        // 'product_price' => $product->discount_price,
                        'total_price' => $cartdata->price,
                        'tax' => 0,
                        'status' => "payment failed",
                        'vendor_id' => $product->vendor_id,
                        'user_id' => $user_id,
                        'variation' => $cartdata->variation,
                        'start_date' => $cartdata->start_date,
                        'sloat_time' => $cartdata->sloat,
                        'sloat_end_time' => $cartdata->sloat_end_time,
                    ]);

                    $producttypejj = Product::where('id', $cartdata->product_id)->first();

                    $orderPro = OrderedProducts::where('order_id', $order->id)->get();


                    $products_list .= '<tr style="border-collapse: collapse;border-bottom: 1px solid #eaedf1; ">
                                        <td><h6 style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px;">' . $product->pname . ' </h6></td>
                                        <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $cartdata->quantity . ' </h6></td>
                                        <td>
                                            <h6 align="right" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53;  align: right; margin: 10px 0px;">$' . $cartdata->price . '</h6>
                                        </td>
                                        </tr>';

                    if (count($getCartData) == ($k + 1)) {
                        $products_list .= '
                                <tr style="border-collapse: collapse;border-bottom: 1px solid #eaedf1;">
                                    <td colspan="3">
                                        <h6 style="font-size: 15px;margin: 10px 0px;font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53;  "><br></h6>
                                    </td>
                                </tr>';
                    }

                    $productmeta = [
                        'product_image' => $product->featured_image,
                    ];
                    OrderProductNote::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'status' => "payment failed",
                        'note' => "new order",
                    ]);

                    foreach ($productmeta as $metakey => $metaval) {
                        if ($metaval != null) {

                            OrderProductMeta::create([
                                'order_id' => $order->id,
                                'product_id' => $product->id,
                                'meta_key' => $metakey,
                                'meta_value' => $metaval
                            ]);
                        }
                    }

                    $vendorEarning = VendorEarnings::create([
                        'order_id' => $order->id,
                        'vendor_id' => $product->vendor_id,
                        'product_id' => $product->id,
                        'amount' => $vendorearning,
                        'payment_status' => "pending"
                    ]);
                }


                $order_address = array_merge($billing, $shipping);
                foreach ($order_address as $key => $value) {
                    if ($value == '') {
                        $value = null;
                    }

                    OrderMeta::updateOrCreate(
                        ['meta_key' => $key, 'order_id' => $order->id],
                        ['meta_value' => $value]
                    );
                }
                OrderMeta::updateOrCreate(
                    ['meta_key' => 'billing_address', 'order_id' => $order->id],
                    ['meta_value' => json_encode($billing)]

                );
                OrderMeta::updateOrCreate(
                    ['meta_key' => 'shipping_address', 'order_id' => $order->id],
                    ['meta_value' => json_encode($shipping)]
                );

                foreach ($request->shipping as $valship) {

                    OrderShipping::create([
                        'order_id' => $order->id,
                        'vendor_id' => $valship['store_id'],
                        'method_id' => $valship['shipping_type_id'],
                        'shipping_type' => $valship['type'],
                        'shipment_provider' => $valship['shipment_provider'] ?? '',
                        'shipping_title' => $valship['title'] ?? '',
                        'shipping_price' => $valship['ship_price'] ?? 0.000,
                        'shipping_date' => $valship['shipping_date'] ?? ''

                    ]);

                    Order::where(['parent_id' => $order->id, 'vendor_id' => $valship['store_id']])->update(['vendor_shipping_type' => $valship['shipping_type_id']]);
                }
                //order Stripe payment

                if ($request->shipping_method == "online") {
                    if ($request->total > 0) {
                        try {

                            $paymentMethodId = $request->payment_method;
                            $postFields = [
                                'paymentMethodId' => $paymentMethodId,
                                'InvoiceValue' => $request->total,
                                'CallBackUrl' => url('api/tap-payment-order'),
                                'ErrorUrl' => url('api/tap-payment-order'),
                                // 'UserDefinedField'=> "CK-12345", 
                                "UserDefinedField" => "CK-.'$user_id.'",
                            ];
                            $dataArray = Helper::executePaymentFatoorah($postFields);
                            // dd($dataArray);
                            $invoiceId = $dataArray->InvoiceId;
                            $paymentLink = $dataArray->PaymentURL;

                            OrderPaymentData::create([
                                'user_id' => $user_id ?? null,
                                'response' => $paymentLink,
                                'InvoiceId' => $dataArray->InvoiceId,
                                'amount' => $request->total,
                                'order_id' => $order->id,
                                'callback_url' => $request->callback_url ?? 'https://diriseapp.com/en/',
                                // 'callback_url' => $request->callback_url.$order->id,
                            ]);

                        } catch (Exception $e) {

                        }
                    }
                }

                //Remove from cart
                Cart::whereIn('id', $getVendor)->delete();
            }

            // $request['secret_key'] = "secret_00688_STX005639026857259";
            // $ship = Helper::stationDelivery($request);

            // $arr1 = array('{user}', '{order_id}');
            // $arr2 = array($user->first_name, $order->id);
            // $msg = str_replace($arr1, $arr2, trans('notifications.ORDER_STATUS'));

            // Helper::fireBasePushNotification($user->id, 'Order Place',$msg);

            // $vendor_pro = User::where('id',$product->vendor_id)->first();

            // $arr1 = array('{user}', '{order_id}');
            // $arr2 = array($vendor_pro->first_name, $order->id);
            // $msg = str_replace($arr1, $arr2, trans('notifications.NEW_ORDER'));

            // // Helper::fireBasePushNotification($vendor_pro->id, 'New Order',$msg);
            // Helper::fireBasePushNotification($product->vendor_id, 'New Order',$msg);

            if (!isset($dataArray) || empty($dataArray->PaymentURL)) {
                // dd('dfadsf');
                return response()->json(['status' => false, 'message' => 'Payment failed. Please try again'], 200);
            }
            // dd($paymentLink);
            return response()->json(['status' => true, 'message' => 'success', 'Order_id' => $orderedProduct->order_id, 'shipping' => '', 'URL' => $paymentLink ?? ''], 200);
            // return response()->json(['status' => true,'message' => 'success' ,'Order_id' => $orderedProduct->order_id,'shipping' => $ship, 'URL' => $paymentLink ?? ''], 200);

        } catch (Exception $e) {
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
            // return response()->json(['status' => false, 'message' => $e->getMessage()], 200);
        }
    }

    /**
     * get product availabiliy api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function dateAvailability(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required',
            'month' => 'required',
            'year' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        // product qty available
        $product = Product::where('id', '=', $request->product_id)->first();

        if (empty($product)) {
            return response()->json(['status' => false, 'message' => "product not found"], 200);
        } elseif ($product->in_stock < $request->qty) {
            return response()->json(['status' => false, 'message' => "qty not found"], 200);
        }

        $day = Carbon::now()->format('d');
        $month = Carbon::now()->format('F');
        $year = Carbon::now()->format('Y');
        $cusdates = array();
        //$current = \Carbon\Carbon::now();
        $current = Carbon::now()->createFromFormat('F Y', $request->month . ' ' . $request->year);

        $today = today();
        $dates = [];
        $days = [];

        for ($i = 1; $i < $current->daysInMonth + 1; ++$i) {

            $monthName = $current->format('F');

            $monthNo = $current->format('m');

            $c_data = \Carbon\Carbon::createFromDate($current->year, $current->month, $i)->format('Y-m-d');

            $c_date_in_d = \Carbon\Carbon::createFromDate($current->year, $current->month, $i)->format('d');

            $cdata = \Carbon\Carbon::createFromDate($current->year, $current->month, $i)->format('D');
            //Create Sloats
            $j = 0;
            $time = [];
            $interval = $product->service_duration;
            $startTime = $product->service_start_time;
            $endTime = $product->service_end_time;
            if (!empty($startTime) && !empty($endTime) && !empty($interval)) {
                while (strtotime($startTime) <= strtotime($endTime)) {
                    $start = $startTime;
                    $end = date('H:i:s', strtotime('+' . $interval . ' minutes', strtotime($startTime)));
                    $startTime = date('H:i:s', strtotime('+' . $interval . ' minutes', strtotime($startTime)));
                    $j++;
                    if (strtotime($startTime) <= strtotime($endTime)) {
                        $time[] = $start;
                    }
                }
            }

            //Availbility Product
            $ServiceTimeSloat = ServiceTimeSloat::where([['product_id', $product->id], ['sloat_date', $c_data], ['qty', '>=', $request->qty]])->pluck('time_sloat')->toArray();
            if (!empty($ServiceTimeSloat)) {
                $time = (array) $ServiceTimeSloat;
            }

            //Available Qty
            $Serviceqty = ServiceTimeSloat::where([['product_id', $product->id], ['sloat_date', $c_data]])->first();
            if (!empty($Serviceqty)) {
                $serviceQty = $Serviceqty->qty;
            } else {
                $serviceQty = $product->in_stock;
            }
            //Available product based on booking
            $bookedSloats = OrderedProducts::where([['start_date', $c_data], ['product_id', '=', $request->product_id]])->get();
            if (count($bookedSloats) > 0) {
                foreach ($bookedSloats as $key => $val) {
                    $avaliableQuantity = $serviceQty - $val->quantity;
                    if ($avaliableQuantity < $request->qty) {
                        $searchkey = array_search($val->sloat_time, $time);
                        unset($time[$searchkey]);
                        $time = array_values($time);
                    }
                }
            }
            $dates[] = ['month' => $monthName, 'date' => $c_data, 'day' => $cdata, 'month_no' => $monthNo, 'time_sloats' => (array) $time];
        }
        return response()->json(['status' => true, 'message' => "Avaliable dates", 'data' => $dates], 200);
    }



    /**
     * order complete api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function orderComplete(Request $request)
    {
        $order = order::where('id', $request->order_id)->where('parent_id', 0)->where('status', 'order incomplete')->first();
        // return $order;
        $product = OrderedProducts::where('order_id', $order->id)->first();

        $products_list = '<tr style="border-collapse: collapse;border-bottom: 1px solid #eaedf1; ">
        <td><h6 style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px;">' . $product->product_name . ' </h6></td>
        <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $product->quantity . ' </h6></td>
        <td>
            <h6 align="right" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53;  align: right; margin: 10px 0px;">$' . $product->product_price . '</h6>
        </td>
        </tr>';

        $billing_meta = [];
        $billing_meta['shipping_first_name'] = $request->shipping_address['first_name'];
        $billing_meta['shipping_last_name'] = $request->shipping_address['last_name'];
        $billing_meta['shipping_phone'] = $request->shipping_address['phone'];
        $billing_meta['shipping_address'] = $request->shipping_address['address'];
        $billing_meta['shipping_address2'] = $request->shipping_address['address2'];
        $billing_meta['shipping_address_type'] = $request->shipping_address['address_type'];
        $billing_meta['shipping_city'] = $request->shipping_address['city'];
        $billing_meta['shipping_country'] = $request->shipping_address['country'];
        $billing_meta['shipping_state'] = $request->shipping_address['state'];
        $billing_meta['shipping_zip_code'] = $request->shipping_address['zip_code'];
        $billing_meta['shipping_landmark'] = $request->shipping_address['landmark'];
        // $billing_meta['refund_amount_in']    = !empty($request->refund_amount_in) && ($request->refund_amount_in == "bank") ? "bank" : "wallet";
        $billing_meta['billing_first_name'] = $request->billing_address['first_name'];
        $billing_meta['billing_last_name'] = $request->billing_address['last_name'];
        $billing_meta['billing_phone'] = $request->billing_address['phone'];
        $billing_meta['shipping_alternate_phone'] = $request->shipping_address['alternate_phone'];
        $billing_meta['billing_alternate_phone'] = $request->billing_address['alternate_phone'];
        $billing_meta['billing_address'] = $request->billing_address['address'];
        $billing_meta['billing_address2'] = $request->billing_address['address2'];
        $billing_meta['billing_address_type'] = $request->billing_address['address_type'];
        $billing_meta['billing_city'] = $request->billing_address['city'];
        $billing_meta['billing_country'] = $request->billing_address['country'];
        $billing_meta['billing_state'] = $request->billing_address['state'];
        $billing_meta['billing_zip_code'] = $request->billing_address['zip_code'];
        $billing_meta['billing_landmark'] = $request->billing_address['landmark'];
        $billing_meta['subtotal_price'] = $request->subtotPrice;
        $billing_meta['total_price'] = $request->totPrice;
        $billing_meta['shipping_price'] = $request->shipping_price ?? 0;
        $billing_meta['shipping'] = !empty($request->shipping) && ($request->input("shipping_price") > 0) ? json_encode($request->shipping) : 0;

        foreach ($billing_meta as $key => $value) {

            if ($value == '') {

                $value = null;
            }

            OrderMeta::updateOrCreate(

                ['meta_key' => $key, 'order_id' => $order->id],

                ['meta_value' => $value]
            );
        }

        foreach ($request->shipping as $valship) {
            OrderShipping::create([
                'order_id' => $order->id,
                'vendor_id' => $valship['store_id'],
                'shipping_title' => $valship['title'] ?? '',
                'shipping_price' => $valship['ship_price'] ?? 0.000,
                // 'shipping_date'  => $valship['shipping_date']
            ]);
        }

        //shipping method wallet
        $userwalletamount = User::where('id', $order->user_id)->first();
        $price = $request->totPrice + $request->shipping_price;
        $updateAmount = $userwalletamount->user_wallet - $price;
        if ($price > $userwalletamount->user_wallet) {
            return response()->json(['status' => false, 'message' => "Wallet Amount is not sufficient for this order"], 200);
        }

        User::where('id', $order->user_id)->update([
            'user_wallet' => $updateAmount
        ]);

        $msg = "deducted " . $request->totPrice . " amount from user wallet";
        UserWalletTransection::create([
            'user_id' => $order->user_id,
            'amount' => $request->totPrice,
            'amount_type' => 'Wallet',
            'description' => 'User Wallet',
            'title' => 'Paid from',
            'status' => 'paid'
        ]);

        $order->status = 'order placed';
        $order->save();
        $orderproduct = OrderedProducts::where('order_id', $order->id)->update([
            'status' => 'order placed'
        ]);

        //Order Mail
        $user = USER::where('id', $order->user_id)->first();
        $basicinfo = [
            '{email}' => $user->email,
            '{phone}' => $billing_meta['billing_phone'],
            '{billing_address}' => $billing_meta['billing_address'] . ' ' . $billing_meta['billing_address2'] . ' ' . $billing_meta['billing_city'] . ' ' . $billing_meta['billing_country'] . ' ' . $billing_meta['billing_state'] . ' ' . $billing_meta['billing_zip_code'] . ' ' . $billing_meta['billing_landmark'],
            // '{total}' => $request->totPrice + $request->shipping_price,
            '{total}' => $request->totPrice,
            // '{sub_total}' => isset($order->shipping_price) ? ($request->totPrice - $request->shipping_price) : $request->totPrice,
            '{sub_total}' => $request->totPrice - $request->shipping_price ?? 0,
            '{products_list}' => $products_list,
            '{order_date}' => Carbon::parse($order->created_at)->format('M d Y'),
            '{order_number}' => $order->id,
            '{shipping}' => $request->shipping_price,
            '{currency}' => $request->currency_sign,
        ];

        $setting = Setting::getAllSettingData();
        $logo = url('images/logo') . '/' . $setting['logo'] ?? '';

        $mail_data = Mails::where('msg_category', 'placed')->first();

        $msg = $mail_data->message;
        foreach ($basicinfo as $key => $info) {
            $msg = str_replace($key, $info, $msg);
        }

        $config = [
            'from_email' => $mail_data->mail_from,
            "reply_email" => $mail_data->reply_email,
            'subject' => $mail_data->subject,
            'name' => $mail_data->name,
            'message' => $msg,
            // 'message' => str_replace(['{logo}'], [$logo], $msg),
        ];
        Mail::to('gunjanmanghnani5@gmail.com')->send(new OrderMail($config));
        return response()->json(['status' => true, 'message' => "Success"], 200);
    }


    /**
     * order tracking using order id api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function orderTracking(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'orderid' => 'required',
            'productid' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        $OrderedProducts = OrderedProducts::where('order_id', $request->orderid)->where('product_id', $request->productid)->first();

        if (empty($OrderedProducts)) {
            return response()->json(['status' => false, 'message' => "order not found"], 200);
        }
        if ($OrderedProducts->status == "cancelled") {
            return response()->json(['status' => false, 'message' => "order cancelled"], 200);
        }
        $ordernote = OrderProductNote::where('order_id', $request->orderid)->where('product_id', $request->productid)->get();
        $status = [];
        $date = [];
        foreach ($ordernote as $key1 => $val1) {
            $status[] = $val1->status;
            $date[] = Carbon::createFromFormat('Y-m-d H:i:s', $val1->created_at)->format('Y-m-d');
        }
        $orderstatus = [
            [
                "title" => "order placed",
                "completed" => "",
                "date" => ""
            ],
            [
                "title" => "in process",
                "completed" => "",
                "date" => ""
            ],
            [
                "title" => "packed",
                "completed" => "",
                "date" => ""
            ],
            [
                "title" => "ready to ship",
                "completed" => "",
                "date" => ""
            ],
            [
                "title" => "shipped",
                "completed" => "",
                "date" => ""
            ],
            [
                "title" => "out for delivery",
                "completed" => "",
                "date" => ""
            ],
            [
                "title" => "delivered",
                "completed" => "",
                "date" => ""
            ],
        ];

        if (in_array("cancel requested", $status)) {
            $cancelRequestarrayposition = array_search("cancel requested", $status);
            $value = [
                "title" => "cancel requested",
                "completed" => "",
                "date" => ""
            ];
            $orderstatus = array_merge(array_slice($orderstatus, 0, $cancelRequestarrayposition), array($value), array_slice($orderstatus, $cancelRequestarrayposition));
        }

        if (in_array("cancelled", $status)) {
            $cancelRequestarrayposition = array_search("cancelled", $status);
            $value = [
                "title" => "cancelled",
                "completed" => "",
                "date" => ""
            ];

            $orderstatus = array_merge(array_slice($orderstatus, 0, $cancelRequestarrayposition), array($value), array_slice($orderstatus, $cancelRequestarrayposition));
        }

        $i = 0;
        foreach ($orderstatus as $key => $val) {
            if (in_array($val['title'], $status)) {
                $orderstatus[$key]['completed'] = true;
                $orderstatus[$key]['date'] = isset($date[$i]) ? $date[$i] : "";
            }
            $i++;
        }
        return response()->json(['status' => true, 'message' => "success", 'order' => $orderstatus], 200);
    }


    public function orderTrackingSystumm($orderid, $productid)
    {

        $OrderedProducts = OrderedProducts::where('order_id', $orderid)->where('product_id', $productid)->first();
        $ordernote = OrderProductNote::where('order_id', $orderid)->where('product_id', $productid)->get();
        $status = [];
        $date = [];
        foreach ($ordernote as $key1 => $val1) {
            $status[] = $val1->status;
            $date[] = Carbon::createFromFormat('Y-m-d H:i:s', $val1->created_at)->format('Y-m-d');
        }
        $orderstatus = [
            [
                "title" => "order placed",
                "completed" => "",
                "date" => ""
            ],
            [
                "title" => "shipped",
                "completed" => "",
                "date" => ""
            ],
            [
                "title" => "out of delivery",
                "completed" => "",
                "date" => ""
            ],
            [
                "title" => "delivered",
                "completed" => "",
                "date" => ""

            ],

        ];
        if (in_array("cancel requested", $status)) {
            $cancelRequestarrayposition = array_search("cancel requested", $status);
            $value = [
                "title" => "cancel requested",
                "completed" => "",
                "date" => ""
            ];
            $orderstatus = array_merge(array_slice($orderstatus, 0, $cancelRequestarrayposition), array($value), array_slice($orderstatus, $cancelRequestarrayposition));
        }

        if (in_array("cancelled", $status)) {
            $cancelRequestarrayposition = array_search("cancelled", $status);
            $value = [
                "title" => "cancelled",
                "completed" => "",
                "date" => ""
            ];
            $orderstatus = array_merge(array_slice($orderstatus, 0, $cancelRequestarrayposition), array($value), array_slice($orderstatus, $cancelRequestarrayposition));
        }
        $i = 0;
        foreach ($orderstatus as $key => $val) {
            if (in_array($val['title'], $status)) {
                $orderstatus[$key]['completed'] = true;
                $orderstatus[$key]['date'] = isset($date[$i]) ? $date[$i] : "";
            }
            $i++;
        }
        return $orderstatus;

    }

    public function ordernote($orderid, $status, $msg, $orderstatus)
    {

        OrderNote::create([
            'order_id' => $orderid,
            'order_status' => $status,
            'order_note' => $msg,
            'status' => $orderstatus,
        ]);
    }

    // public function orderHistoryDetail(Request $request)
    // {
    //     $userid = Auth::user()->token()->user_id;

    //     $query = Order::where('user_id', '=', $userid)->orderBy('id', 'desc') ->where('parent_id', '=', 0) ->with('orderItem');

    //     if (!empty($request->search)) {
    //         $query->where('id', 'like', "%{$request->search}%");
    //     }
    //     if($request->keyword){
    //         $query->where('status','like', "%$request->keyword%");
    //     }

    //     $orders = $query->get();

    //     if ($orders->isNotEmpty()) {
    //         foreach ($orders as $key => $val) {
    //             $orders[$key]['created_date'] = date("d-m-Y", strtotime($val->created_at));
    //             $delivery_date = Carbon::createFromFormat('Y-m-d H:i:s', $val->created_at);
    //             unset($val->created_at);

    //             $expected_date = $delivery_date->addDays(7);
    //             $exp_date = $expected_date->toDateString();
    //             $meta = OrderMeta::where('order_id', $val->id)->pluck('meta_value', 'meta_key');

    //             unset($meta['billing_address']);
    //             unset($meta['shipping_address']);

    //             if (isset($meta['shipping'])) {
    //                 $meta['shipping'] = json_decode($meta['shipping']);
    //             }

    //             $orders[$key]['order_meta'] = count($meta) > 0 ? $meta : null;

    //             if (!empty($meta['shipping_price'])) {
    //                 $t_price = $this->currencyConvert($val->currency_code, $meta['shipping_price']);
    //                 $meta['shipping_price'] = number_format($t_price, 3);
    //             }

    //             foreach ($val->orderItem as $orderitemkey => $ordereditem) {
    //                 $orderproductmeta = OrderProductMeta::where('product_id', $ordereditem->product_id)->pluck('meta_value', 'meta_key');
    //                 $val->orderItem[$orderitemkey]['featured_image'] = !empty($orderproductmeta['product_image']) ? url('products/feature/' . $orderproductmeta['product_image']) : '';
    //                 $t_price = $this->currencyConvert($val->currency_code, $ordereditem['total_price']);
    //                 $ordereditem['total_price'] = number_format($t_price, 3);

    //                 if (!empty($val->discount_amount)) {
    //                     $val->orderItem[$orderitemkey]['total_price'] = ($ordereditem->total_price) - ($val->discount_amount);
    //                 }
    //             }
    //             $orders[$key]['expected_date'] = $exp_date;
    //         }
    //         return response()->json(['status' => true, 'message' => "Order History Detail", 'order' => $orders], 200);
    //     } else {
    //         return response()->json(['status' => false, 'message' => "Order not found", 'order' => []], 200);
    //     }
    // }

    public function orderHistoryDetail(Request $request)
    {
        $userid = Auth::user()->token()->user_id;
        $orders = Order::where('user_id', '=', $userid)->orderBy('orders.created_at', 'DESC')->where('parent_id', '=', 0)->with('orderItem')->get();

        if (count($orders) > 0) {
            $i = 0;
            foreach ($orders as $key => $val) {

                $orders[$key]['created_date'] = date("d-m-Y", strtotime($val->created_at));
                $delvery_date = Carbon::createFromFormat('Y-m-d H:i:s', $val->created_at);
                unset($val->created_at);

                $expected_date = $delvery_date->addDays(7);
                $exp_date = $expected_date->toDateString();
                $meta = OrderMeta::where('order_id', $val->id)->pluck('meta_value', 'meta_key');

                unset($meta['billing_address']);
                unset($meta['shipping_address']);

                if (isset($meta['shipping']))
                    $meta['shipping'] = json_decode($meta['shipping']);

                $orders[$key]['order_meta'] = count($meta) > 0 ? $meta : null;

                if (!empty($meta['shipping_price'])) {

                    $t_price = $this->currencyConvert($val->currency_code, $meta['shipping_price']);
                    $meta['shipping_price'] = number_format($t_price, 3);
                }

                foreach ($val->orderItem as $orderitemkey => $ordereditem) {

                    $orderproductmeta = OrderProductMeta::where('product_id', $ordereditem->product_id)->pluck('meta_value', 'meta_key');
                    $val->orderItem[$orderitemkey]['featured_image'] = !empty($orderproductmeta['product_image']) ? url('products/feature/' . $orderproductmeta['product_image']) : '';
                    $t_price = $this->currencyConvert($val->currency_code, $ordereditem['total_price']);
                    $ordereditem['total_price'] = number_format($t_price, 3);

                    if (!empty($val->discount_amount)) {
                        $val->orderItem[$orderitemkey]['total_price'] = ($ordereditem->total_price) - ($val->discount_amount);
                    }

                }
                $orders[$key]['expected_date'] = $exp_date;
                $i++;

            }
            return response()->json(['status' => true, 'message' => "Order History Detail", 'order' => $orders], 200);
        } else {
            return response()->json(['status' => false, 'message' => "Order not found", 'order' => []], 200);
        }
    }

    /**
     * get order details with order id api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function orderDetail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }
        $orders = Order::where('id', '=', $request->order_id)->with('orderItem', 'user', 'vendor')->first();

        if (!$orders) {
            return response()->json(['status' => false, 'message' => 'Invaild Order ID'], 200);
        }
        // $orders['created_date'] = date("Y-m-d", strtotime($orders->created_at));
        // $delvery_date = Carbon::createFromFormat('Y-m-d H:i:s', $orders->created_at);
        // unset($orders->created_at);

        // $expected_date = $delvery_date->addDays(7);
        // $exp_date = $expected_date->toDateString();


        $orderShipping = OrderShipping::where('order_id', $orders->id)->select('id', 'order_id', 'vendor_id', 'shipping_type', 'shipment_provider', 'shipping_title', 'shipping_price', 'shipping_date')->first();

        if (!empty($orderShipping)) {
            if ($orderShipping->shipping_type == 'local_shipping') {
                $orders['created_date'] = date("Y-m-d", strtotime($orders->created_at));
                $delvery_date = Carbon::createFromFormat('Y-m-d H:i:s', $orders->created_at);
                unset($orders->created_at);
                $expected_date = $delvery_date->addDays(7);
                $exp_date = $expected_date->toDateString();
                $orders['expected_date'] = $exp_date;
            } else {
                $orders['expected_date'] = $orderShipping->shipping_date;
            }
        } else {
            $orders['created_date'] = date("Y-m-d", strtotime($orders->created_at));
            $delvery_date = Carbon::createFromFormat('Y-m-d H:i:s', $orders->created_at);
            // unset($orders->created_at);
            $expected_date = $delvery_date->addDays(7);
            $exp_date = $expected_date->toDateString();
            $orders['expected_date'] = $exp_date;
        }


        $orders['OrderShipping'] = $orderShipping;

        $meta = OrderMeta::where('order_id', $orders->id)->pluck('meta_value', 'meta_key');

        unset($meta['billing_address']);
        unset($meta['shipping_address']);

        if (isset($meta['shipping']))
            $meta['shipping'] = json_decode($meta['shipping']);

        $orders['order_meta'] = count($meta) > 0 ? $meta : null;

        if (!empty($meta['shipping_price'])) {
            $t_price = $meta['shipping_price'];
            // $t_price = $this->currencyConvert($orders->currency_code, $meta['shipping_price']);
            $meta['shipping_price'] = number_format($t_price, 3);
        }

        foreach ($orders->orderItem as $orderitemkey => $ordereditem) {
            // return $ordereditem;
            $data = Product::where('id', $ordereditem->product_id)->first();
            $orderproductmeta = OrderProductMeta::where('product_id', $ordereditem->product_id)->pluck('meta_value', 'meta_key');
            $orders->orderItem[$orderitemkey]['featured_image'] = !empty($data['featured_image']) ? url('products/feature/' . $data['featured_image']) : '';
            $orders->orderItem[$orderitemkey]['virtual_product_file'] = !empty($data->virtual_product_file) ? url('products/video/' . $data->virtual_product_file) : '';
            $orders->orderItem[$orderitemkey]['virtual_product_file_type'] = $data->virtual_product_file_type ?? '';

            $t_price = $ordereditem['total_price'];
            // $t_price = $this->currencyConvert($orders->currency_code, $ordereditem['total_price']);
            $ordereditem['total_price'] = number_format($t_price, 3);

            $orderReturnPolicy = ReturnPolicy::where('id', $data->return_policy_desc ?? '1')->value('days');
            $returnDate = $ordereditem->created_at->addDays($orderReturnPolicy);

            $ordereditem['is_return_expire'] = ($returnDate >= Carbon::now()) ? true : false;

            $productVariants = !empty($ordereditem->variation) ? ProductVariants::where('id', $ordereditem->variation)->first() : '';
            if (!empty($productVariants)) {
                $keys = array_values((array) json_decode($productVariants->variant_value, true));
                $valueData = AttributeValue::whereIn('id', $keys)->get()->map(function ($data) {
                    return [
                        'id' => $data->id,
                        'attr_value_name' => $data->attr_value_name,
                    ];
                });
            }

            $ordereditem['varint_data'] = $valueData ?? [];

            if (!empty($orders->discount_amount)) {
                $orders->orderItem[$orderitemkey]['total_price'] = $ordereditem->total_price;
                // $orders->orderItem[$orderitemkey]['total_price'] = ($ordereditem->total_price) - ($orders->discount_amount);
            }

            // dd($meta['total_price']);
            // $meta['total_price'] = $meta['total_price'] + $t_price;

            // $meta_total_price = $meta['total_price'] + $t_price;
            // $meta['total_price'] = number_format($meta_total_price,3);
            $ordereditem['order_track_data'] = $this->orderTrackingSystumm($orders->id, $ordereditem->product_id);
        }
        return response()->json(['status' => true, 'message' => "Order History Detail", 'order' => $orders], 200);

    }

    /**
     * booked services api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function bookedServices(Request $request)
    {
        $userid = Auth::user()->token()->user_id;

        $orders = Order::where('user_id', '=', $userid)->orderBy('orders.created_at', 'DESC')->where('parent_id', '=', 0)->where('parent_id', '=', 0)->with('orderItem')->get();
        if (count($orders) > 0) {
            $i = 0;
            $bookingOrders = [];

            foreach ($orders as $key => $order) {

                $order_items = [];
                foreach ($order->orderItem as $orderitemkey => $ordereditem) {
                    // 
                    if ($ordereditem->product_type == "booking") {
                        // 
                        $orderproductmeta = OrderProductMeta::where('product_id', $ordereditem->product_id)->pluck('meta_value', 'meta_key');
                        $ordereditem['featured_image'] = !empty($orderproductmeta['product_image']) ? url('products/feature/' . $orderproductmeta['product_image']) : '';
                        $order_items[] = $ordereditem;
                    } else {
                        unset($order->orderItem[$orderitemkey]);
                    }
                }

                if (count($order_items) > 0) {
                    // 
                    $order->created_date = date("Y-m-d", strtotime($order->created_at));
                    $delvery_date = Carbon::createFromFormat('Y-m-d H:i:s', $order->created_at);
                    unset($order->created_at);
                    $expected_date = $delvery_date->addDays(7);
                    $exp_date = $expected_date->toDateString();
                    $meta = OrderMeta::where('order_id', $order->id)->pluck('meta_value', 'meta_key');
                    unset($meta['billing_address']);
                    unset($meta['shipping_address']);
                    if (isset($meta['shipping'])) {
                        $meta['shipping'] = json_decode($meta['shipping']);
                    }
                    $order->order_meta = $meta;

                    $order->expected_date = $exp_date;

                    unset($order['orderItem']);
                    $order->order_item = $order_items;
                    $bookingOrders[] = $order;
                }

                $i++;
            }
            if (count($bookingOrders) > 0) {
                return response()->json(['status' => true, 'message' => "Booked services details.", 'order' => $bookingOrders], 200);
            } else {
                return response()->json(['status' => false, 'message' => "No booked services found.", 'order' => []], 200);
            }
        } else {
            return response()->json(['status' => false, 'message' => "No booked services found.", 'order' => []], 200);
        }
    }

    public function stripeDemo(Request $request)
    {

        $stripeAccount = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        // $method = \Stripe\PaymentMethod::create([
        //     'type' => 'card',
        //     'card' => [
        //         'number' => '4242424242424242',
        //         'exp_month' => 12,
        //         'exp_year' => 2022,
        //         'cvc' => '314',
        //     ],
        // ]);

        $method = $stripeAccount->tokens->create([
            'card' => [
                'number' => '4242424242424242',
                'exp_month' => 2,
                'exp_year' => 2023,
                'cvc' => '314',
            ],
        ]);

        return $method;

        $paymentIntent = \Stripe\PaymentIntent::create([
            'amount' => 20 * 100,
            'currency' => 'gbp',
            'payment_method_types' => ['card'],
            'payment_method' => $method->id,
            'transfer_group' => $request->pro_id,
            'confirm' => 'true',
            'shipping' => [
                'name' => 'shipping name',
                'phone' => '9090909090',
                'address' => [
                    'city' => 'city',
                    'country' => 'country',
                    'line1' => 'line1',
                    'line2' => 'line2',
                    'postal_code' => 'postal_code',
                    'state' => 'state',
                ]
            ]
        ]);

        return $paymentIntent;
    }

    /**
     * cancel order using order id api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function cancelOrder(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'itemid' => 'required',
            'order_id' => 'required',
            'reason' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        foreach ($request->itemid as $val) {

            $orderstatus = ["order placed", "shipped", "out for delivery", "delivered", "return", "refunded", "out for reach"];
            $addorderStatus = "cancel requested";

            $prevStatus = OrderProductNote::where('order_id', $request->order_id)->where('product_id', $val)->orderBy('id', 'DESC')->first();

            $arryaseachpostionPrev = array_search($prevStatus->status, $orderstatus);

            $OrderedProducts = OrderedProducts::where('order_id', $request->order_id)->where('product_id', $val)->firstOrFail();

            if ($OrderedProducts->status == "delivered" || $OrderedProducts->status == "return" || $OrderedProducts->status == "refunded" && $OrderedProducts->status == "out for reach") {
                return response()->json(['status' => false, 'message' => "order is not cancelable"], 200);
            }
            $orderstatusNew = array_merge(array_slice($orderstatus, 0, $arryaseachpostionPrev + 1), array($addorderStatus), array_slice($orderstatus, $arryaseachpostionPrev + 1));

            $OrderedProducts->update([
                'status' => "cancel requested"
            ]);

            $note = count(OrderProductNote::where('order_id', $request->order_id)->where('product_id', $val)->get());
            $statusnote = array_slice($orderstatusNew, $note);
            $i = 1;
            foreach ($statusnote as $value) {
                if ($value == "cancel requested") {
                    $OrderProductNote = OrderProductNote::create([
                        'order_id' => $request->order_id,
                        'product_id' => $val,
                        'status' => $value,
                        'note' => "order cancel requested",
                    ]);
                    break;
                }

                $OrderProductNote = OrderProductNote::create([
                    'order_id' => $request->order_id,
                    'product_id' => $val,
                    'status' => $value,
                    'note' => "order cancel requested",
                ]);

                $i++;
            }
        }
        return response()->json(['status' => true, 'message' => "Cancel Requested"], 200);
    }

    /**
     * customer dashboard api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function customerDashboard(Request $request)
    {
        $userid = Auth::user()->token()->user_id;
        // return $userid;
        $orders = Order::where('user_id', '=', $userid)->orderBy('orders.created_at', 'DESC')->where('parent_id', '=', 0)->with('orderItem')->get();
        $dashboardData['number_of_views'] = 0;
        $dashboardData['total_orders'] = count($orders);
        $dashboardData['pending_orders'] = Order::where('user_id', '=', $userid)->where('parent_id', '=', 0)->where('status', '!=', 'delivered')->count();
        $dashboardData['completed_orders'] = Order::where('user_id', '=', $userid)->where('parent_id', '=', 0)->where('status', '=', 'delivered')->count();
        // $orders = $q->take(5);

        if (count($orders) > 0) {
            $i = 0;
            foreach ($orders as $key => $val) {

                $orders[$key]['created_date'] = date("Y-m-d", strtotime($val->created_at));
                $delvery_date = Carbon::createFromFormat('Y-m-d H:i:s', $val->created_at);
                unset($val->created_at);

                $expected_date = $delvery_date->addDays(7);
                $exp_date = $expected_date->toDateString();
                $meta = OrderMeta::where('order_id', $val->id)->pluck('meta_value', 'meta_key');

                unset($meta['billing_address']);
                unset($meta['shipping_address']);

                if (isset($meta['shipping']))
                    $meta['shipping'] = json_decode($meta['shipping']);

                $orders[$key]['order_meta'] = count($meta) > 0 ? $meta : null;

                if (!empty($meta['shipping_price'])) {
                    $t_price = $this->currencyConvert($val->currency_code, $meta['shipping_price']);
                    // $meta['shipping_price'] = round($t_price);
                    $meta['shipping_price'] = number_format($t_price, 3);
                }

                foreach ($val->orderItem as $orderitemkey => $ordereditem) {
                    $orderproductmeta = OrderProductMeta::where('product_id', $ordereditem->product_id)->pluck('meta_value', 'meta_key');
                    $val->orderItem[$orderitemkey]['featured_image'] = !empty($orderproductmeta['product_image']) ? url('products/feature/' . $orderproductmeta['product_image']) : '';
                    $t_price = $this->currencyConvert($val->currency_code, $ordereditem['total_price']);
                    $ordereditem['total_price'] = number_format($t_price, 3);
                    if (!empty($val->discount_amount)) {
                        $val->orderItem[$orderitemkey]['total_price'] = ($ordereditem->total_price) - ($val->discount_amount);
                    }
                }
                $orders[$key]['expected_date'] = $exp_date;
                $i++;
            }
            return response()->json(['status' => true, 'message' => "Order History Detail", 'dashboard' => $dashboardData, 'order' => $orders], 200);
        } else {
            return response()->json(['status' => true, 'message' => "Order History Detail", 'dashboard' => $dashboardData, 'order' => []], 200);
        }
    }

    /**
     * vendor dashboard api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function vendorDashboard(Request $request)
    {
        $userid = Auth::user()->token()->user_id;
        $q = OrderedProducts::where('vendor_id', '=', $userid)->orderBy('ordered_products.created_at', 'DESC')->where('child_id', '=', 0)->with('orderItem')->get();
        // return $q;
        // $dashboardData['gross_sales'] = OrderedProducts::where('vendor_id', '=', $userid)->where('child_id', '=', 0)->where('status', '=', 'order placed')->sum('total_price');
        $gross_sales = OrderedProducts::where('vendor_id', '=', $userid)->where('child_id', '=', 0)->where('status', '=', 'order placed')->sum('total_price');
        $dashboardData['gross_sales'] = number_format($gross_sales, 3);
        $dashboardData['earning'] = OrderedProducts::where('vendor_id', '=', $userid)->where('child_id', '=', 0)->where('status', '=', 'delivered')->sum('total_price');
        $dashboardData['sold_items'] = OrderedProducts::where('vendor_id', '=', $userid)->where('child_id', '=', 0)->where('status', '=', 'delivered')->count();
        $dashboardData['order_received'] = OrderedProducts::where('vendor_id', '=', $userid)->where('child_id', '=', 0)->where('status', '=', 'order placed')->count();
        $dashboardData['store_on'] = Auth::user()->store_on ?? 0;
        $orders = $q->take(5);

        if (count($orders) > 0) {
            $i = 0;
            foreach ($orders as $key => $val) {

                $orders[$key]['created_date'] = date("Y-m-d", strtotime($val->created_at));
                $delvery_date = Carbon::createFromFormat('Y-m-d H:i:s', $val->created_at);
                unset($val->created_at);

                $expected_date = $delvery_date->addDays(7);
                $exp_date = $expected_date->toDateString();
                $meta = OrderMeta::where('order_id', $val->id)->pluck('meta_value', 'meta_key');

                unset($meta['billing_address']);
                unset($meta['shipping_address']);

                if (isset($meta['shipping']))
                    $meta['shipping'] = json_decode($meta['shipping']);

                $orders[$key]['order_meta'] = count($meta) > 0 ? $meta : null;

                $orderShip = OrderShipping::where('order_id', $val->id)->first();

                $orders[$key]['order_shipping'] = $orderShip;

                if (!empty($meta['shipping_price'])) {

                    $t_price = $this->currencyConvert($val->currency_code, $meta['shipping_price']);
                    $meta['shipping_price'] = number_format($t_price, 3);
                }

                foreach ($val->orderItem as $orderitemkey => $ordereditem) {
                    $orderproductmeta = OrderProductMeta::where('product_id', $ordereditem->product_id)->pluck('meta_value', 'meta_key');
                    $val->orderItem[$orderitemkey]['featured_image'] = !empty($orderproductmeta['product_image']) ? url('products/feature/' . $orderproductmeta['product_image']) : '';
                    $t_price = $this->currencyConvert($val->currency_code, $ordereditem['total_price']);
                    $ordereditem['total_price'] = number_format($t_price, 3);

                    if (!empty($val->discount_amount)) {
                        $val->orderItem[$orderitemkey]['total_price'] = ($ordereditem->total_price) - ($val->discount_amount);
                    }
                }
                $orders[$key]['expected_date'] = $exp_date;
                $i++;

            }
            return response()->json(['status' => true, 'message' => "Order History Detail", 'dashboard' => $dashboardData, 'order' => $orders], 200);
        } else {
            return response()->json(['status' => true, 'order' => []], 200);
        }
    }

    /**
     * orders of auth vendors api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function vendorOrder(Request $request)
    {
        $userid = Auth::user()->token()->user_id;
        $pagi = $request->pagination ? $request->pagination : 10;

        $query = OrderedProducts::where('vendor_id', '=', $userid)->orderBy('ordered_products.created_at', 'DESC')->where('child_id', '=', 0)->with('orderItem');

        if (!empty($request->search)) {
            $query->where('id', 'like', "%{$request->search}%");
        }
        if (!empty($request->keyword)) {
            $query->where('status', 'like', "%{$request->keyword}%");
        }

        $orders = $query->paginate($pagi);

        if ($orders->count() > 0) {
            foreach ($orders as $key => $val) {
                $orders[$key]['created_date'] = date("Y-m-d", strtotime($val->created_at));
                $delivery_date = Carbon::createFromFormat('Y-m-d H:i:s', $val->created_at);
                unset($val->created_at);

                $expected_date = $delivery_date->addDays(7);
                $exp_date = $expected_date->toDateString();
                $meta = OrderMeta::where('order_id', $val->order_id)->pluck('meta_value', 'meta_key');

                $val->total_price = $meta['total_price'] ?? $val->total_price;
                unset($meta['billing_address']);
                unset($meta['shipping_address']);

                if (isset($meta['shipping'])) {
                    $meta['shipping'] = json_decode($meta['shipping']);
                }

                $orders[$key]['order_meta'] = count($meta) > 0 ? $meta : null;
                if (!empty($meta['shipping_price'])) {
                    $t_price = $this->currencyConvert($val->currency_code, $meta['shipping_price']);
                    $meta['shipping_price'] = number_format($t_price, 3);
                }

                foreach ($val->orderItem as $orderitemkey => $ordereditem) {
                    $orderproductmeta = OrderProductMeta::where('product_id', $ordereditem->product_id)->pluck('meta_value', 'meta_key');
                    $val->orderItem[$orderitemkey]['featured_image'] = !empty($orderproductmeta['product_image']) ? url('products/feature/' . $orderproductmeta['product_image']) : '';
                    $t_price = $this->currencyConvert($val->currency_code, $ordereditem['total_price']);
                    $ordereditem['total_price'] = number_format($t_price, 3);

                    if (!empty($val->discount_amount)) {
                        $val->orderItem[$orderitemkey]['total_price'] = ($ordereditem->total_price) - ($val->discount_amount);
                    }
                }
                $orders[$key]['expected_date'] = $exp_date;
            }

            return response()->json(['status' => true, 'message' => "VendorOrder Detail", 'order' => $orders, 'total_page' => $orders->lastPage()], 200);
        } else {
            return response()->json(['status' => false, 'message' => "Order not found", 'order' => []], 200);
        }
    }



    // public function vendorOrder(Request $request)
    // {
    //     $userid = Auth::user()->token()->user_id;
    //     $pagi = $request->pagination  ? $request->pagination : 10;
    //     $orders   = OrderedProducts::where('vendor_id', '=', $userid)->orderBy('ordered_products.created_at', 'DESC')->where('child_id', '=', 0)->with('orderItem')->paginate($pagi);
    //     if (!empty($request->search)) {
    //         $orders->where('id', 'like', "%{$request->search}%");
    //     }
    //     if($request->keyword){
    //         $orders->where('status','like', "%$request->keyword%");
    //     }


    //     if (count($orders) > 0) {
    //         $i = 0;
    //         foreach ($orders as $key => $val) {

    //             $orders[$key]['created_date'] = date("Y-m-d", strtotime($val->created_at));
    //             $delvery_date = Carbon::createFromFormat('Y-m-d H:i:s', $val->created_at);
    //             unset($val->created_at);

    //             $expected_date = $delvery_date->addDays(7);
    //             $exp_date = $expected_date->toDateString();
    //             $meta = OrderMeta::where('order_id', $val->id)->pluck('meta_value', 'meta_key');

    //             unset($meta['billing_address']);
    //             unset($meta['shipping_address']);

    //             if (isset($meta['shipping']))
    //                 $meta['shipping'] = json_decode($meta['shipping']);

    //             $orders[$key]['order_meta'] = count($meta) > 0 ? $meta : null;
    //             if(!empty($meta['shipping_price'])){

    //             $t_price = $this->currencyConvert($val->currency_code, $meta['shipping_price']);
    //             $meta['shipping_price'] = number_format($t_price,3);
    //             }

    //             foreach ($val->orderItem as $orderitemkey => $ordereditem) {
    //                 $orderproductmeta = OrderProductMeta::where('product_id', $ordereditem->product_id)->pluck('meta_value', 'meta_key');
    //                 $val->orderItem[$orderitemkey]['featured_image'] = !empty($orderproductmeta['product_image']) ?  url('products/feature/' . $orderproductmeta['product_image']) : '';
    //                 $t_price = $this->currencyConvert($val->currency_code, $ordereditem['total_price']);
    //                 $ordereditem['total_price'] = number_format($t_price,3);

    //                 if(!empty($val->discount_amount)){
    //                     $val->orderItem[$orderitemkey]['total_price'] = ($ordereditem->total_price) - ($val->discount_amount);
    //                 }
    //             }
    //             $orders[$key]['expected_date'] = $exp_date;
    //             $i++;

    //         }
    //         return response()->json(['status' => true, 'message' => "VendorOrder Detail", 'order' => $orders,'total_page'=>$orders->lastPage()], 200);
    //     } else {
    //         return response()->json(['status' => false, 'message' => "Order not found", 'order' => []], 200);
    //     } 
    // }

    /**
     * auth user's my ebook api.
     * 
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function myEbook(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            $user_id = $user->id;
            // $user_id = $user->id;

            $orders = Order::join('ordered_products', 'ordered_products.order_id', '=', 'orders.id')->where('ordered_products.status', '=', 'delivered')->orderBy('orders.created_at', 'DESC')->where('orders.user_id', '=', $user_id)->pluck('product_id')->toArray();
            // ->where('ordered_products.status', '=', 'order placed')
            // ->orderBy('orders.created_at', 'DESC')
            // ->where('orders.user_id', '=', $user_id)
            // ->pluck('product_id')->toArray();
            // $orders = array_unique($orders); 

            // $dataProduct  = Product::whereIn('id', $orders)->where('item_type','virtual_product')->where('pname', 'like', '%' . $request->search . '%')->get();
            // dd($dataProduct);
            // if(($request->type == 'pdf')||($request->type =='image')){
            //     $dataProduct  = Product::whereIn('id', $orders)->where('virtual_product_type',$request->type)->where('pname', 'like', '%' . $request->search . '%')->get();
            // }else{
            //     $dataProduct  = Product::whereIn('id', $orders)->where('virtual_product_type',$request->type)->where('pname', 'like', '%' . $request->search . '%')->get();

            // }
            $query = Product::whereIn('id', $orders)->where('pname', 'like', '%' . $request->search . '%')->where('item_type', 'virtual_product');
            if ($request->type == 'PDF') {
                $query->whereIn('virtual_product_type', ['Image', 'PDF']);
            } else {
                $query->whereIn('virtual_product_type', ['Audio', 'Video', 'Others']);
            }
            $dataProduct = $query->get();

            foreach ($dataProduct as $key => $value) {

                $value['featured_image'] = url('products/feature/' . $value->featured_image);
                $value['gallery_image'] = json_decode($value->gallery_image);
                $value['virtual_product_file'] = url('products/video/' . $value->virtual_product_file);

            }
            // return $dataProduct;
            if (!empty($orders)) {
                return response()->json(['status' => true, 'message' => "my orders", 'Product' => $dataProduct,], 200);
            } else {
                return response()->json(['status' => true, 'message' => "my orders", 'Product' => []], 200);
            }
        } catch (Exception $e) {
            return ResponseBuilder::error($e->getMessage() . ' at line ' . $e->getLine() . ' at file ' . $e->getFile(), $this->badRequest);
        }
    }

    /**
     * get all product category list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function categorylist(Request $request)
    {
        $category = null;
        if ($request->category_id) {
            $category = Category::where('parent_id', 0)->where('vendor_category', $request->category_id)->get();
        }

        if (!$category->isEmpty()) {
            foreach ($category as $key => $val) {

                if (!empty($request->language) && $request->language == "arabic") {
                    $val->title = $val->arab_title;
                    $val->discription = $val->arab_description;
                }

                $val['count'] = Product::where([['cat_id', '=', $val->id], ['is_publish', '=', 1]])->where('product_type', '!=', 'booking')->count();
                // $val['count'] = Product::where([['cat_id', '=', $val->id], ['is_publish', '=', 1]])->whereNotIn('product_type', ['card', 'giftcard', 'booking'])->count();

                $val->category_image_banner = url('category/' . $val->category_image_banner);

                $val['category_image'] = url('category/' . $val->category_image);

                $category_child = Category::select('id', 'title', 'slug', 'category_image', 'slug', 'parent_id', 'arab_description', 'arab_title')->where('parent_id', '=', $val->id)->get();

                foreach ($category_child as $key => $value) {

                    if (!empty($request->language) && $request->language == "arabic") {
                        // 
                        $value->title = $val->arab_title;
                        $value->discription = $val->arab_description;
                    }

                    if (!empty($request->arabic) && $request->arabic == "arabic") {
                        // 
                        $value->title = $val->arab_title;
                        $value->discription = $val->arab_description;
                    }
                    $value['category_image'] = url('category/' . $value->category_image);

                    $sub_child_category = Category::select('id', 'title', 'slug', 'category_image', 'slug', 'parent_id')->where('parent_id', '=', $value->id)->get();

                    $category_child[$key]['sub_child_category'] = $sub_child_category;

                    foreach ($sub_child_category as $subkey => $subval) {

                        if (!empty($request->language) && $request->language == "arabic") {

                            $subval->title = $val->arab_title;

                            $subval->discription = $val->arab_description;
                        }

                        $subval['category_image'] = url('category/' . $subval->category_image);
                    }
                }



                $val['child_category'] = $category_child;
            }
        }
        $sub_child = VenderCategory::select('id', 'name', 'parent_id', 'description')->where('parent_id', '=', $request->category_id)->get();
        $data = $sub_child->pluck('id');
        foreach ($data as $keys => $maal) {
            $sub_child_category = VenderCategory::select('id', 'name', 'parent_id', 'description')->where('parent_id', '=', $maal)->get();
            $sub_child[$keys]['child_category'] = $sub_child_category;
        }

        return response()->json(['status' => true, 'message' => "All category list", 'data' => $category, 'vendor_sub_category' => $sub_child], 200);
    }

    /**
     * get all vendors with category list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function categories(Request $request)
    {
        $user = Auth::guard('api')->user();
        $user_id = $user->id;

        $userCategory = UserCategory::where('user_id', $user->id)->first();
        // $category = Category::select('id', 'title', 'slug', 'category_image', 'category_image_banner', 'slug', 'parent_id', 'vendor_category', 'arab_description', 'arab_title')->where('parent_id', '=', 0)->where('vendor_category',$request->category_id)->get();
        $category = Category::where('parent_id', 0)->where('vendor_category', $userCategory->user_vendor_category_id)->get();

        if (!$category->isEmpty()) {
            foreach ($category as $key => $val) {

                if (!empty($request->language) && $request->language == "arabic") {
                    $val->title = $val->arab_title;
                    $val->discription = $val->arab_description;
                }

                $val['count'] = Product::where([['cat_id', '=', $val->id], ['is_publish', '=', 1]])->where('product_type', '!=', 'booking')->count();

                $val->category_image_banner = url('category/' . $val->category_image_banner);

                $val['category_image'] = url('category/' . $val->category_image);

                $category_child = Category::select('id', 'title', 'slug', 'category_image', 'slug', 'parent_id', 'arab_description', 'arab_title')->where('parent_id', '=', $val->id)->get();

                foreach ($category_child as $key => $value) {

                    if (!empty($request->language) && $request->language == "arabic") {
                        // 
                        $value->title = $val->arab_title;
                        $value->discription = $val->arab_description;
                    }

                    if (!empty($request->arabic) && $request->arabic == "arabic") {
                        // 
                        $value->title = $val->arab_title;
                        $value->discription = $val->arab_description;
                    }
                    $value['category_image'] = url('category/' . $value->category_image);

                    $sub_child_category = Category::select('id', 'title', 'slug', 'category_image', 'slug', 'parent_id')->where('parent_id', '=', $value->id)->get();

                    $category_child[$key]['sub_child_category'] = $sub_child_category;

                    foreach ($sub_child_category as $subkey => $subval) {

                        if (!empty($request->language) && $request->language == "arabic") {

                            $subval->title = $val->arab_title;

                            $subval->discription = $val->arab_description;
                        }

                        $subval['category_image'] = url('category/' . $subval->category_image);
                    }
                }



                $val['child_category'] = $category_child;
            }
        }
        $vendor_category = VenderCategory::where('id', $userCategory->user_vendor_category_id)->first();
        $vendor_category_name = $vendor_category->name;
        $vendor_arab_category_name = $vendor_category->arab_name;
        $setting = Setting::getAllSettingData();
        $admin_fees = $setting['order_commision'];

        // $sub_child = VenderCategory::select('id', 'name', 'parent_id', 'description')->where('parent_id', '=', $request->category_id)->get();

        return response()->json(['status' => true, 'message' => "All category list", 'data' => $category, 'vendor_category_name' => $vendor_category_name, 'vendor_category_arab_name' => $vendor_arab_category_name, 'admin_fees' => $admin_fees], 200);
    }

    public function orderReturnDetails(Request $request)
    {
        try {

            $user = Auth::user();
            $validator = Validator::make($request->all(), [
                'order_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()], 200);
            }

            $orderDetail = OrderedProducts::where('order_id', $request->order_id)->where('product_id', $request->product_id)->update([
                'status' => 'request return order',
                'return_order_reason' => $request->reason,
            ]);

            $order = Order::where('id', $request->order_id)->update([
                'status' => 'request return order'
            ]);

            $product = Product::where('id', $request->product_id)->first();
            $vendor = User::where('id', $product->vendor_id)->first();


            // $logoImage = Setting::getDataByKey('logo');
            // $image = url('/' . config('app.logo') . '/' . $logoImage->value);
            // $postUser = User::where('id',$post->user_id)->first();
            $setting = Setting::getAllSettingData();
            $logo = url('images/logo') . '/' . $setting['logo'] ?? '';

            // $mailData = Mails::getMailByMailCategory(strtolower('request return order'));
            $mail_data = Mails::where('msg_category', 'request return order')->first();
            if (isset($mailData)) {

                $arr1 = array('{logo}', '{product_name}', '{order_number}', '{order_date}');
                $arr2 = array($logo, $product->pname, $request->order_id, $order->created_at);

                $email_content = $mailData->email_content;
                $email_content = str_replace($arr1, $arr2, $email_content);

                $config = [
                    'from_email' => isset($mailData->from_email) ? $mailData->from_email : env('MAIL_FROM_ADDRESS'),
                    'name' => isset($mailData->from_name) ? $mailData->from_name : env('MAIL_FROM_NAME'),
                    'subject' => $mailData->email_subject,
                    'message' => $email_content,
                ];

                Mail::to($vendor->email)->send(new NewSignUp($config));
            }

            return response()->json(['status' => true, 'message' => "Order return requset added"], 200);
        } catch (Exception $e) {
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }

    public function changeOrderStatus(Request $request)
    {
        try {
            $user = Auth::user();
            $validator = Validator::make($request->all(), [
                'order_id' => 'required',
                'status' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()], 200);
            }

            $orderDetail = OrderedProducts::where('order_id', $request->order_id)->update([
                'status' => $request->status,
            ]);

            $orderProductNote = OrderProductNote::where('order_id', $request->order_id)->update([
                'status' => $request->status,
            ]);

            $orderNote = OrderNote::where('order_id', $request->order_id)->update([
                'status' => $request->status,
            ]);

            $order = Order::where('id', $request->order_id)->update([
                'status' => $request->status
            ]);

            $product = Order::where('id', $request->order_id)->first();
            $userDetails = User::where('id', $product->user_id)->first();
            $orderShipping = OrderShipping::where('order_id', $request->order_id)->value('shipping_date');
            $orderPayment = OrderPaymentData::where('order_id', $request->order_id)->value('InvoiceId');

            $setting = Setting::getAllSettingData();
            $logo = url('images/logo') . '/' . $setting['logo'] ?? '';

            if ($request->status == 'delivered') {
                $mail_data = Mails::where('msg_category', 'delivered')->first();
                if (isset($mailData)) {

                    $arr1 = array('{logo}', '{userName}', '{order_number}');
                    $arr2 = array($logo, $userDetails->first_name . ' ' . $userDetails->last_name, $request->order_id);

                    $email_content = $mailData->email_content;
                    $email_content = str_replace($arr1, $arr2, $email_content);

                    $config = [
                        'from_email' => isset($mailData->from_email) ? $mailData->from_email : env('MAIL_FROM_ADDRESS'),
                        'name' => isset($mailData->from_name) ? $mailData->from_name : env('MAIL_FROM_NAME'),
                        'subject' => $mailData->email_subject,
                        'message' => $email_content,
                    ];

                    Mail::to($userDetails->email)->send(new NewSignUp($config));
                }

                $arr1 = array('{user}', '{order_id}');
                $arr2 = array($userDetails->first_name, $request->order_id);
                $msg = str_replace($arr1, $arr2, trans('notifications.ORDER_STATUS'));

                Helper::fireBasePushNotification($userDetails->id, 'Order Delivered', $msg);

            } elseif ($request->status == 'shipped') {
                $mail_data = Mails::where('msg_category', 'order shipped')->first();
                if (isset($mailData)) {

                    $arr1 = array('{logo}', '{userName}', '{order_number}', '{delivery_date}');
                    $arr2 = array($logo, $userDetails->first_name . ' ' . $userDetails->last_name, $request->order_id, $orderShipping);

                    $email_content = $mailData->email_content;
                    $email_content = str_replace($arr1, $arr2, $email_content);

                    $config = [
                        'from_email' => isset($mailData->from_email) ? $mailData->from_email : env('MAIL_FROM_ADDRESS'),
                        'name' => isset($mailData->from_name) ? $mailData->from_name : env('MAIL_FROM_NAME'),
                        'subject' => $mailData->email_subject,
                        'message' => $email_content,
                    ];

                    Mail::to($userDetails->email)->send(new NewSignUp($config));
                }
            } elseif ($request->status == 'refunded') {
                $mail_data = Mails::where('msg_category', 'Order Refunded')->first();
                if (isset($mailData)) {

                    $arr1 = array('{logo}', '{orderID}', '{invoiceId}', '{amount}', '{reason}');
                    $arr2 = array($logo, $request->order_id, $orderPayment, $request->amount, $request->reason);

                    $email_content = $mailData->email_content;
                    $email_content = str_replace($arr1, $arr2, $email_content);

                    $config = [
                        'from_email' => isset($mailData->from_email) ? $mailData->from_email : env('MAIL_FROM_ADDRESS'),
                        'name' => isset($mailData->from_name) ? $mailData->from_name : env('MAIL_FROM_NAME'),
                        'subject' => $mailData->email_subject,
                        'message' => $email_content,
                    ];

                    Mail::to($userDetails->email)->send(new NewSignUp($config));
                }
            }

            return response()->json(['status' => true, 'message' => "Order status updated"], 200);

        } catch (\Exception $e) {
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }
}