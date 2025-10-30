<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Traits\CurrencyTrait;
use App\Models\OrderProductNote;
use App\Models\OrderedProducts;
use Illuminate\Support\Carbon;
use App\Models\OrderShipping;
use Illuminate\Http\Request;
use App\Exports\ExportOrder;
use App\Models\OrderPayment;
use App\Models\OrderMeta;
use App\Models\OrderNote;
use App\Models\Address;
use App\Models\Country;
use App\Mail\OrderMail;
use App\Models\Order;
use App\Models\Setting;
use App\Models\UserDeviceToken;
use App\Models\Mails;
use App\Mail\Mailtemp;
use App\MailTemplate;
use App\Models\State;
use App\Models\User;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Category;
use App\Models\VendorSetting;
use App\Models\City;
use App\Models\OrderPaymentData;
use App\Helper\Helper;
use Auth;
use Mail;
use DB;

class OrderController extends Controller

{
    use CurrencyTrait;

    public function index(Request $request)
    {
        $d['months'] = [
            'january'   =>'01',
            'february'  =>'02',
            'march'     =>'03',
            'april'     =>'04',
            'may'       =>'05',
            'june'      =>'06',
            'july'      =>'07',
            'august'    =>'08',
            'september' =>'09',
            'october'   =>'10',
            'november'  =>'11',
            'december'  =>'12',
        ];
        $d['title']         = "ORDER";
        $d['buton_name']    = "ADD NEW";
        $req                = $request->status;
        if (Auth::user()->roles->first()->title == 'Admin') {
            // $orders = Order::where('parent_id', 0)->orderBy('id', 'DESC')->get();
            $orders = Order::with('user', 'orderItem','vendor')->where('parent_id', 0)->orderBy('id', 'DESC');
            // $orders = Order::with('orderShipping')->where('parent_id', 0)->orderBy('id', 'DESC')->first();
        } elseif (Auth::user()->roles->contains('title', 'Vendor')) {
            $OrderedProducts = OrderedProducts::where('vendor_id', Auth::user()->id)->where('status','!=' ,'payment failed')->get();
            $proid = [];
            
            foreach ($OrderedProducts as $val1) {
                $proid[] =  $val1->order_id;
            }
            $orders = Order::where('parent_id', 0)->orderBy('id', 'DESC')->where('status','!=' ,'payment failed')->whereIn('id', $proid);
        }else{
            $OrderedProducts = OrderedProducts::where('vendor_id', Auth::user()->id)->get();
            $proid = [];
            
            foreach ($OrderedProducts as $val1) {
                $proid[] =  $val1->order_id;
            }
            $orders = Order::where('parent_id', 0)->orderBy('id', 'DESC')->whereIn('id', $proid);
        }

        if ($request->search) {
            $orders->where('id', 'like', "%$request->search%");
        }
        if($request->status == 'in process'){
            $orders->where('status', 'in process');
        }
        if($request->status == 'shipped'){
            $orders->where('status', 'shipped');
        }
        if($request->status == 'packed'){
            $orders->where('status', 'packed');
        } 
        if($request->status == 'refunded'){
            $orders->where('status', 'refunded');
        } 
        if($request->status == 'cancelled'){
            $orders->where('status', 'cancelled');
        } 
        if($request->status == 'delivered'){
            $orders->where('status', 'delivered');
        }
        if($request->status == 'out for delivery'){
            $orders->where('status', 'out for delivery');
        }
        if($request->status == 'return'){
            $orders->where('status', 'return');
        }
        if($request->status == 'ready to ship'){
            $orders->where('status', 'ready to ship');
        }  
        if(isset($request->date) && isset($request->month) && isset($request->year)) {
            // 
            $day = Carbon::parse($request->year.'-'.$request->month.'-'.$request->date)->format('Y-m-d');
            $orders->whereDate('created_at', $day);
        }

        if(!isset($request->date) && $request->month && $request->year) {

            $start_day = Carbon::parse($request->year.'-'.$request->month.'-01')->format('Y-m-d');
            $end_day = Carbon::parse($request->year.'-'.$request->month.'-01')->endOfMonth()->format('Y-m-d');
             
            $orders->whereBetween('created_at', [$start_day, $end_day]);
        }
        if(!isset($request->date) && !isset($request->month) && $request->year) {

            $start_yr = Carbon::parse($request->year.'-01-01')->format('Y-m-d');
            $end_yr = Carbon::parse($request->year.'-12-01')->format('Y-m-d');
             
            $orders->whereBetween('created_at', [$start_yr, $end_yr]);
        }
        if(isset($request->date) && !isset($request->month) && !isset($request->year)) {

            $oneday = Carbon::parse(date("Y").'-'.date("m").'-'.$request->date)->format('Y-m-d');
            $orders->whereDate('created_at', $oneday);

        }
        $pagination = 10;

        if (isset($_GET['paginate'])) {
            $pagination = $_GET['paginate'];
        }
        if (Auth::user()->roles->first()->title == 'Admin') {

            $orders = $orders->paginate($pagination)->withQueryString();
        } elseif(Auth::user()->roles->contains('title', 'Vendor')) {
          
            $orders = $orders->paginate($pagination)->withQueryString();
        }
        

        
        // if ($orderShipping->isNotEmpty()) {
            //     foreach ($orderShipping as $shipping) {
                //         $shippingType = $shipping->shipping_type;
                //         $shippingPrice = $shipping->shipping_price;
                // dd($shippingPrice);
                //     }
                // }
                
                
            foreach ($orders as $key => $val) {
            // $shippingdata = OrderShipping::where('order_id', $val->id)->first();
            $amount = $this->ordermeta($val->id, 'total_price');

            $billingaddress = $this->ordermeta($val->id, 'billing_address');

            $shipaddress = $this->ordermeta($val->id, 'shipping_address');

            $shipcharge = $this->ordermeta($val->id, 'shipping_price');

            $orders[$key]['amount']    = !empty($amount) ? $amount : '';

            $orders[$key]['billing']    = $billingaddress;

            $orders[$key]['ship']    = $shipaddress;

            $orders[$key]['ship_price']    = !empty($shipcharge) ? $shipcharge : 0;
            
            $shippingdata = OrderShipping::where('order_id', $val->id)->first();
            $OrderedProducts = OrderedProducts::where('order_id', $val->id)->first();
            $orders[$key]['ship_pr']    = !empty($shippingdata->shipping_price) ? $shippingdata->shipping_price : 0;
            $orders[$key]['delivery_type']    = !empty($shippingdata->shipping_type) ? $shippingdata->shipping_type : '';
            $orders[$key]['product_price']    = !empty($OrderedProducts->product_price) ? $OrderedProducts->product_price : '';
            // dd($orders[$key]['ship_pr']);
        }
        // dd($OrderedProducts);

        $d['order'] = $orders;
        $setting = Setting::getAllSettingData();
        $d['order_commision'] = $setting['order_commision'];

        return view('admin/order/index', $d);
    }


    public function ordermeta($orderid, $metakey)
    {

        $metadata = OrderMeta::where('meta_key', $metakey)->where('order_id', $orderid)->first();
        // dd($metadata);
        if (!empty($metadata) && $metadata != null) {

            return $metadata->meta_value;
        } else {

            return "";
        }
    }


    public function deliveredorders()
    {

        $d['title'] = "ORDER";


        $d['buton_name'] = "ADD NEW";


        $d['order'] = Order::where('status', '=', 'delivered');

        $pagination = 10;

        if (isset($_GET['paginate'])) {


            $pagination = $_GET['paginate'];
        }


        $d['order'] = $d['order']->paginate($pagination)->withQueryString();


        return view('admin/order/index', $d);
    }



    public function create()

    {
        $d['title'] = "ORDER";

        return view('admin/order/add', $d);
    }

    public function store(Request $request)

    {
    }


    public function show($id)
    {

        $d['title'] = "ORDER";

        if (Auth::user()->roles->first()->title == 'Admin') {

            $order = Order::with('orderItem')->findOrFail($id);
        } else {

            $order = Order::findOrFail($id);
        }
// dd($order);
        // dd($order->status);
        if($order->status == 'shipped'){
            $d['shiped']    = DB::table('shipment_data')->where('order_id',$id)->latest()->first();
        }


        $billing_first_name = $this->ordermeta($order->id, 'billing_first_name');
        // dd($billing_first_name);

        $billing_last_name = $this->ordermeta($order->id, 'billing_last_name');
        $billing_phone = $this->ordermeta($order->id, 'billing_phone');

        $billing_address2 = $this->ordermeta($order->id, 'billing_address2');
        $billing_city = $this->ordermeta($order->id, 'billing_city');

        $billing_state = $this->ordermeta($order->id, 'billing_state');

        $billing_zip_code = $this->ordermeta($order->id, 'billing_zip_code');

        $billing_country = $this->ordermeta($order->id, 'billing_country');

        // $order['billing_first_name']    = !empty($billing_first_name) ? $billing_first_name : '';
        $order['billing_first_name']    =  $billing_first_name ;

        $order['billing_last_name']    =  $billing_last_name ;

        $order['billing_phone']    =  $billing_phone ;

        $order['billing_address2']    = $billing_address2;
        $order['billing_city']    = $billing_city;

        $order['billing_state']    = $billing_state;
        $order['billing_zip_code']    = $billing_zip_code;

        $order['billing_country']    = $billing_country;


        $shipping_first_name = $this->ordermeta($order->id, 'shipping_first_name');

        $shipping_last_name = $this->ordermeta($order->id, 'shipping_last_name');

        $shipping_phone = $this->ordermeta($order->id, 'shipping_phone');

        $shipping_address2 = $this->ordermeta($order->id, 'shipping_address2');
        $shipping_city = $this->ordermeta($order->id, 'shipping_city');

        $shipping_country = $this->ordermeta($order->id, 'shipping_country');

        $shipping_zip_code = $this->ordermeta($order->id, 'shipping_zip_code');
        $shipping_state = $this->ordermeta($order->id, 'shipping_state');

        $shipping_price = $this->ordermeta($order->id, 'shipping_price');
        // return $shipping_price;
        // $shipping = $this->ordermeta($order->id, 'shipping');

        $gift_card_data = $this->ordermeta($order->id, 'gift_card_data');

        $subtotal_price = $this->ordermeta($order->id, 'subtotal_price');

        $discounted_price = $this->ordermeta($order->id, 'discounted_price');

        $gift_card_amount = $this->ordermeta($order->id, 'gift_card_amount');

        $shipping = $this->ordermeta($order->id, 'shipping');
        $ship = json_decode($shipping,true);
        $shipping_type = $ship[0]['title'] ?? 'No Shipping Apply';

        $order['shipping_first_name']    = $shipping_first_name;

        $order['shipping_last_name']    = $shipping_last_name;

        $order['shipping_phone']    = $shipping_phone;

        $order['shipping_address2']    = $shipping_address2;

        $order['shipping_city']    = $shipping_city;

        $order['shipping_country']    = $shipping_country;
        $order['shipping_zip_code']    = $shipping_zip_code;
        $order['shipping_state']    = $shipping_state;

        $order['shipping_price']    = $shipping_price;
        $order['discounted_price']    = $discounted_price;

        $order['shipping_title'] = $shipping_type;
        // return $order['shipping_price'];

        // $d['shipping']          = json_decode($shipping);
        // $d['shipping_price']          = json_decode($shipping_price);
        // dd($d['shipping']);

        $d['gift_card_data']          = json_decode($gift_card_data);

        $d['subtotal_price']          = $subtotal_price;
        // return $subtotal_price;

        $d['gift_card_amount']          = $gift_card_amount;

        $vendor   = User::where('id',$order->vendor_id)->first();
        $d['vendor_details']   = $vendor;

        $d['country'] = Country::where('id',$vendor->country_id ?? '117')->first();
        // dd($d['countries']->name);

        // $data['countries'] = Country::get(["name", "id"]);



        if (Auth::user()->roles->first()->title == 'Vendor') {

            $orderproductvendor = OrderedProducts::where('order_id', $order->id)->where('vendor_id', Auth::user()->id)->get();

            $order['orderItem']    = $orderproductvendor;
        }
        $shippingdata = OrderShipping::where('order_id', $order->id)->first();

        // $shippingdata = OrderShipping::where('order_id', $order->id)->where('vendor_id', Auth::user()->id)->first();
// dd($shippingdata);
        $order['ship_pr'] = !empty($shippingdata->shipping_price) ? $shippingdata->shipping_price : 0;

        $order['ship_title'] = !empty($shippingdata->shipping_title) ? $shippingdata->shipping_title : 0;
        $order['ship_type'] = $shippingdata->shipping_type ?? '';
        $order['delivery_type'] = !empty($shippingdata->shipping_type) ? $shippingdata->shipping_type : '';
        
        $d['user_detail'] = User::where('id' ,$order->user_id)->first();        

        $d['countries'] = Country::get(["name", "id"]);

        $d['state'] = State::all();

        $d['city'] = City::all();

        $d['ordernotedata'] = OrderNote::where('order_id', $id)->orderBy('id', 'desc')->first();
        //billing

        if (!empty($shipping_country)) {

            $d['billingcountry'] = Country::where('id', $order['billing_country'])->first();
        }

        if (!empty($shipping_state)) {

            $d['billingstate'] = State::where('state_id', $order['billing_state'])->first();
        }

        if (!empty($shipping_city)) {
            $d['billingcity'] = City::where('city_id', $order['billing_city'])->first();
        }

        //shipping

        if (!empty($shipping_country)) {

            $d['shippingcountry'] = Country::where('id', $order['shipping_country'])->first();
        }


        if (!empty($shipping_state)) {

            $d['shippingstate'] = State::where('state_id', $order['shipping_state'])->first();
        }

        if (!empty($shipping_city)) {

            $d['shippingcity'] = City::where('city_id', $order['shipping_city'])->first();
        }

        $d['order'] = $order;


        return view('admin/order/show', $d);
    }

    public function orderQtyUpdate(Request $request)
    {


        $item = OrderedProducts::where('id', $request->itemid)->first();

        $price = $item->product_price;

        $updatePrice = $request->qty * $price;

        $item->update([

            'quantity' => $request->qty,

            'total_price' => $updatePrice

        ]);

        $item->save();

        $data['success'] = 'success';

        return response()->json($data);
    }


    public function fetchState(Request $request)
    {

        $data['states'] = State::where("country_id", $request->country_id)->get(["state_name", "state_id"]);
        return response()->json($data);
    }

    public function fetchCity(Request $request)
    {

        $data['cities'] = City::where("state_id", $request->state_id)->get(["city_name", "city_id"]);

        return response()->json($data);
    }

    public function changestatus(Request $request)
    {
        $orderProdut = OrderedProducts::where('id',$request->id)->first();
        $order = Order::where('id',$orderProdut->order_id)->first();
        $user = User::where('id',$order->user_id)->first();
        $orderMeta = OrderProductNote::where('order_id',$orderProdut->order_id)->first();

        // OrderedProducts::where('id', $request->id)->update([
        $orderstatus= OrderedProducts::where('id', $request->id)->update([

            'status' => $request->status

        ]);

        $orderstatusNote= OrderProductNote::where('order_id', $orderProdut->order_id)->update([

            'status' => $request->status

        ]);

        $status = Order::where('id',$orderProdut->order_id)->update([
            'status' => $request->status
        ]);
        
        $arr1 = array('{user}', '{status}');
        $arr2 = array($user->first_name, $request->status);
        $msg = str_replace($arr1, $arr2, trans('notifications.CHANGE_STATUS'));

        Helper::fireBasePushNotification($user->id, 'Order Status',$msg);

        $ordercurrentSatus = OrderProductNote::where('order_id', $request->orderid)->where('product_id', $request->productid)->orderBy('id', 'DESC')->first();
        if($request->status){

        }
        if ($request->status == "cancelled") {

            $orderstatus =  ["order placed",  "shipped", "out for delivery", "delivered"];


            $addorderStatus_1 = "cancelled";

            $addorderStatus_2 = "cancel requested";

            $prevStatus = OrderProductNote::where('order_id', $request->orderid)->where('product_id', $request->productid)->where('status', "!=", "cancel requested")->orderBy('id', 'DESC')->first();


            $arryaseachpostionPrev = array_search($prevStatus->status, $orderstatus);


            $orderstatusNew = array_merge(array_slice($orderstatus, 0, $arryaseachpostionPrev + 1), array($addorderStatus_1), array_slice($orderstatus, $arryaseachpostionPrev + 1));

            $orderstatusNew_1 = array_merge(array_slice($orderstatusNew, 0, $arryaseachpostionPrev + 1), array($addorderStatus_2), array_slice($orderstatusNew, $arryaseachpostionPrev + 1));

            //Cancel Refund
            $order = Order::where('id', $request->orderid)->firstOrFail();

            $ordermeta = OrderMeta::where('order_id', $request->orderid)->pluck('meta_value', 'meta_key');

            $orderpayment = OrderPayment::where('order_id', $request->orderid)->firstOrFail();

            $OrderedProducts = OrderedProducts::where('order_id', $request->orderid)->where('product_id', $request->productid)->firstOrFail();


            if (isset($ordermeta['refund_amount_in']) &&  $ordermeta['refund_amount_in'] == "bank") {


                try {

                    $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
                    $stripe->refunds->create(

                        ['payment_intent' => $orderpayment->trans_id, 'amount' => $OrderedProducts->total_price * 100]
                    );

                    //return stripe;

                } catch (\Stripe\Exception\InvalidRequestException $e) {



                    return redirect('/dashboard/order/' . $request->orderid)->with('status', $e->getError()->message);
                }
            } elseif (isset($ordermeta['refund_amount_in']) && $ordermeta['refund_amount_in'] == "wallet") {

                $user = User::where('id', $order->user_id)->first();

                $updatewalletAmount = $user->user_wallet + $OrderedProducts->total_price;

                User::where('id', $order->user_id)->update([
                    'user_wallet' =>  $updatewalletAmount
                ]);
            }
        } else {


            $orderstatusNew_1 =  ["order placed",  "shipped", "out for delivery", "delivered"];
        }

        //delete and insert again

        $arryaseachpostionnow = array_search($request->status, $orderstatusNew_1);

        $arryaseachpostionPrev_1 = array_search($ordercurrentSatus->status, $orderstatusNew_1);

        if ($arryaseachpostionnow <  $arryaseachpostionPrev_1) {


            $deleteprivious =  OrderProductNote::where('order_id', $request->orderid)->where('product_id', $request->productid)->delete();
        }


        $note = count(OrderProductNote::where('order_id', $request->orderid)->where('product_id', $request->productid)->get());

        $statusnote = array_slice($orderstatusNew_1, $note);

        $i = 1;

        foreach ($statusnote as $value) {

            if ($value == $request->status) {

                $OrderProductNote = OrderProductNote::create([


                    'order_id' => $request->orderid,

                    'product_id' => $request->productid,


                    'status' => $value,

                    'note' => $request->comment,


                ]);

                break;
            }
            $OrderProductNote = OrderProductNote::create([
                'order_id' => $request->orderid,
                'product_id' => $request->productid,
                'status' => $value,
                'note' =>  $request->comment,
            ]);

            $i++;
        }

        return redirect('/dashboard/order/' . $request->orderid)->with('status', 'order status is updated');
    }
    public function orderInvoice($id)
    {
        $d['title'] = "ORDER";
        $d['order'] = Order::where('id', $id)->first();
        $d['user'] = User::where('id', $d['order']->user_id)->first();
        $d['orderMeta'] = OrderMeta::where('order_id', $id)->pluck('meta_value', 'meta_key');
        $d['country'] =isset($d['orderMeta']['shipping_country']) ? $d['orderMeta']['shipping_country'] : $d['orderMeta']['billing_country'];
        $d['state'] = isset($d['orderMeta']['shipping_state']) ? $d['orderMeta']['shipping_state'] : $d['orderMeta']['billing_state'];
        $d['city'] = isset($d['orderMeta']['shipping_city']) ? $d['orderMeta']['shipping_city'] : $d['orderMeta']['billing_city'];
        $d['orderProduct'] = OrderedProducts::where('order_id', $id)->get();
        $d['totalprice'] = OrderedProducts::where('order_id', $id)->sum('total_price');
        return view('admin/order/invoice', $d);
    }

    public function refundAmount(Request $request)
    {
        $order = Order::where('id', $request->orderid)->first();
        $user = User::where('id',$order->user_id)->first();
        $OrderedProducts = OrderedProducts::where('order_id',$order->id)->first();

        $orderpayment = OrderPaymentData::where('order_id', $order->id)->first();
        // dd($orderpayment);
        $postFields = [
            // Fill required Data
            'KeyType' => 'InvoiceId',
            'Key'     => $orderpayment->InvoiceId ?? 0,
            'Amount'  => $request->refund_amount ?? 0, //can be full/partial refund
            'Comment' => $request->refund_note ?? '',
                //Fill optional Data
                //'CurrencyIso'                => 'KWD',
                //'RefundChargeOnCustomer'     => false,
                //'ServiceChargeOnCustomer'    => false,
                //'AmountDeductedFromSupplier' => 0
        ];


        $response = Helper::refund($postFields);
        // $data = json_decode($response,true);

        $order->update([
            'status' => 'refunded',
        ]);

        $OrderedProducts->update([
            'status' => 'refunded',
        ]);

        $mail_data = Mails::where('msg_category', 'refunded')->first();
        if (isset($mail_data)) {
            $arr1 = array('{orderID}','{invoiceId}', '{amount}', '{reason}');
            $arr2 = array($request->orderid, $orderpayment->InvoiceId ?? '', $request->refund_amount ?? '', $request->refund_note);

            $setting = Setting::getAllSettingData();
            $logo =  url('images/logo').'/'.$setting['logo'] ?? '';
            $msg = $mail_data->message;
            $msg = str_replace($arr1, $arr2, $msg);

            $config = [
                'from_email' => isset($mail_data->from_email) ? $mail_data->from_email : env('MAIL_FROM_ADDRESS'),
                'reply_email' => $mail_data->reply_email,
                'name' => isset($mail_data->from_email) ? $mail_data->from_email : env('MAIL_FROM_NAME'),
                'subject' => $mail_data->email_subject,
                // 'message' => $msg,
                'message' => str_replace('{logo}', $logo, $msg ),

            ];

            Mail::to($user->email)->send(new OrderMail($config));
           
        }

        return redirect('/dashboard/order/' . $request->orderid)->with('status', 'order status is updated');
    }

    public function edit($id)
    {
        $d['title'] = "ORDER";
        $d['order'] = Order::join('address', 'address.order_id', '=', 'orders.id')->join('users', 'users.id', '=', 'orders.user_id')->select('orders.*', 'address.*', 'users.*', 'orders.order_id as order_generated_id', 'orders.id as main_id')->where('orders.id', $id)->first();
        $d['allorder'] = Order::join('ordered_products', 'ordered_products.order_id', '=', 'orders.id')->where('orders.id', $id)->get();
        return view('admin/order/add', $d);
    }

    public function update(Request $request, $id)
    {
        request()->validate([
            'order_status' => 'required',
        ]);

        $data = Order::find($id);
        
        $order = OrderedProducts::where('order_id',$data->id)->first();

        $orderProductNote = OrderProductNote::where('order_id',$data->id)->first();

        $user = User::where('id',$data->user_id)->first();
        if (!empty($request->order_status)) {
            $data->status = $request->order_status;
            $data->save();
            
            $order->status = $request->order_status;
            $order->save();

            $orderProductNote->status = $request->order_status;
            $orderProductNote->save();
            // $user = User::where('id',$data->user_id)->first();
            $arr1 = array('{user}', '{status}');
            $arr2 = array(isset($user->first_name) ?? '', $request->order_status);
            $msg = str_replace($arr1, $arr2, trans('notifications.CHANGE_STATUS'));

            Helper::fireBasePushNotification($user->id, 'Order Status',$msg);
        }

        $notedata = new OrderNote();
        $notedata->order_id = $id;
        $notedata->order_status = $request->order_status;
        $notedata->order_note = $request->status_note;

        $notedata->save();


        $orderedProduct = OrderedProducts::where('order_id',$data->id)->get();
        
        $product = Product::where('id',$order->product_id)->first();
        $order_meta = OrderMeta::getAllOrderMetaData();
        $orderAddress = json_decode($order_meta['billing_address'] ?? $order_meta['shipping_address']);
        $order_address = [
            'billing_first_name' => '',
            'billing_address'    => '',
            'billing_landmark'   => '',
            'billing_zip_code'   => '',
            'billing_city'       => '',
            'billing_state'       => '',
            'billing_country'       => '',
        ];
        
        if ($orderAddress !== null) {
            $order_address['billing_first_name'] = $orderAddress->billing_first_name.' '.($orderAddress->billing_last_name) ?? '';
            $order_address['billing_address']    = $orderAddress->billing_address ?? '';
            $order_address['billing_landmark']    = $orderAddress->billing_landmark ?? '';
            $order_address['billing_zip_code']    = $orderAddress->billing_zip_code ?? '';
            $order_address['billing_city']       = $orderAddress->billing_city ?? '';
            $order_address['billing_state']       = $orderAddress->billing_state ?? '';
            $order_address['billing_country']       = $orderAddress->billing_country ?? '';
        }
        
        $billing['billing_first_name'] = isset($request->billing_address['first_name']) ? $request->billing_address['first_name']:'';
        $billing['billing_last_name'] = isset($request->billing_address['last_name']) ? $request->billing_address['last_name']:'';
        $billing['billing_phone']    = isset($request->billing_address['phone']) ? $request->billing_address['phone']:'';
        $billing['billing_address']    = isset($request->billing_address['address']) ? $request->billing_address['address'] : '';
        $billing['billing_address2']    = isset($request->billing_address['address2']) ? $request->billing_address['address2'] : '';
        $billing['billing_address_type']    = isset($request->billing_address['address_type']) ? $request->billing_address['address_type'] : '';
        $billing['billing_city']    = isset($request->billing_address['city']) ? $request->billing_address['city'] : '';
        $billing['billing_country']    = isset($request->billing_address['country']) ? $request->billing_address['country'] : '';
        $billing['billing_state']    = isset($request->billing_address['state']) ? $request->billing_address['state']  : '';
        $billing['billing_zip_code']    = isset($request->billing_address['zip_code']) ? $request->billing_address['zip_code'] : '';
        $billing['billing_landmark']    = isset($request->billing_address['landmark']) ? $request->billing_address['landmark']  : '';
        $billing['subtotal_price'] =     $request->subtotPrice;
        $billing['total_price'] =     $request->totPrice;
        $billing['discounted_price'] =     $request->total ?? null;
        $billing['discount_amount'] =     $request->discount_amount ?? null;
        $billing['gift_card_amount'] =     !empty($request->gift_card_amount) ? $request->gift_card_amount : 0;
        $billing['gift_card_data'] =    !empty($request->gift_card_amount) ? json_encode($request->gift_card)   : 0;
        $billing['currency_sign'] =   $request->input('currency_sign') ?? '';
        $billing['shipping_price'] =   $request->input("shipping_price") ?? '';
        $billing['shipping'] =   !empty($request->shipping) && ($request->input("shipping_price") > 0) ? json_encode($request->shipping)   : 0;
        $billing_address = '<h6 align="left" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px;  ">' . $billing['billing_address'] . ' ' . $billing['billing_address2'] . '</h6>
            <h6 align="left" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">' . $billing['billing_city'] . ', ' . $billing['billing_state'] . '</h6>
            <h6 align="left" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">' . $billing['billing_state'] . '</h6>
            <h6 align="left" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">' . $billing['billing_country'] . ' ' . $billing['billing_zip_code'] . '</h6>';
            
            $products_list = '';
            
            // foreach ($getCartData as $k => $cartdata) {
                
                $vendor = VendorSetting::where('vendor_id', $product->vendor_id)->where('name', 'commision')->first();
                $category = Category::where('id', $product->cat_id)->first();
                
                //Vendor Earning
                $vendorearning = $product->s_price;
                if ($product->commission > 0) {
                    $commission = $product->s_price * ($product->commission / 100);
                    $vendorearning = $product->s_price - $commission;
                } elseif (!empty($vendor) && $vendor->value > 0) {
                    $commission = $product->s_price * ($vendor->value / 100);
            $vendorearning = $product->s_price - $commission;
        } elseif (!empty($category) && $category->commision > 0) {
            $commission = $product->s_price * ($category->commision / 100);
            $vendorearning = $product->s_price - $commission;
        }

        $producttypejj = Product::where('id', $order->product_id)->first();
                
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

        $usercartData = Cart::where('user_id', $user->id)->get();

        $getVendor = []; 
        foreach ($usercartData as $key => $val) {
            $getVendor[] = $val->id;
        }

        $getCartData = Cart::whereIn('id', $getVendor)->get();

        $products_list = '';

        foreach ($orderedProduct as $k => $cartdata) {
            
            $product = Product::where('id', $cartdata->product_id)->first();
            // $vendor = VendorSetting::where('vendor_id', $product->vendor_id)->where('name', 'commision')->get();
            $category = Category::where('id', $product->cat_id)->first();

            //Vendor Earning
            $vendorearning = $product->s_price;
            if ($product->commission > 0) {
                $commission = $product->s_price * ($product->commission / 100);
                $vendorearning = $product->s_price - $commission;
            } elseif (!empty($vendor) && $vendor->value > 0) {
                $commission = $product->s_price * ($vendor->value / 100);
                $vendorearning = $product->s_price - $commission;
            } elseif (!empty($category) && $category->commision > 0) {
                $commission = $product->s_price * ($category->commision / 100);
                $vendorearning = $product->s_price - $commission;
            }

            $producttypejj = Product::where('id', $cartdata->product_id)->first();

            $orderPro = OrderedProducts::where('order_id',$data->id)->get();

            $products_list .= '<tr style="border-collapse: collapse;border-bottom: 1px solid #eaedf1; ">
                                <td><h6 style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px;">' . $cartdata->product_name . ' </h6></td>
                                <td><h6 align="center" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">' . $cartdata->quantity . ' </h6></td>
                                <td>
                                    <h6 align="right" style="font-size: 15px; font-family: \'Raleway\', sans-serif; font-weight: 400; color:#4c4c53;  align: right; margin: 10px 0px;">$' . $cartdata->product_price . '</h6>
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
        }

        // dd($cartdata->product_name);
        if($request->order_status == 'ready to ship')
        {
            $basicinfo = [
                '{userName}' => $user->first_name,
                '{orderID}'  => $order->id,
            ];
            $user->roles()->sync(3);
            $user->save();

            $mail_data = Mails::where('msg_category', 'ready to ship')->first();
            $msg = $mail_data->message;
            foreach ($basicinfo as $key => $info) {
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
        }

        if($request->order_status == 'delivered')
        {

            $basicinfo = [
                // '{sub_total}' =>  $request->totPrice - $request->shipping_price ?? 0,
                // '{sub_total}' =>  $order_meta['total_price'] - $order_meta['shipping_price'] ?? 0,
                // '{coupon_discount}' =>  $order_meta['discount_amount'] ?? 0,
                // // '{total}' => $request->totPrice - $order->discount_amount ?? 0,
                // '{total}' => $order_meta['total_price'] - $order_meta['discount_amount'] ?? 0,
                // // '{sub_total}' => isset($order->shipping_price) ? ($request->totPrice - $request->shipping_price) : $request->totPrice,
                // '{products_list}' => $products_list,
                // '{order_date}' => Carbon::parse($order->created_at)->format('M d Y'),
                '{order_number}' => $order->id,
                // '{shipping}' => $order_meta['shipping_price'],
                // '{discount_amount}' => $order->discount_amount ?? 0,
                // '{currency}' => $order_meta['currency_sign'],
                // '{userName}' => $user->first_name,
                '{userName}' => $user->first_name.' '.$user->last_name ?? '',
            ];
            $user->roles()->sync(3);
            $user->save();

            $setting = Setting::getAllSettingData();
            $logo =  url('images/logo').'/'.$setting['logo'] ?? '';
            $mail_data = Mails::where('msg_category', 'delivered')->first();
            $msg = $mail_data->message;
            foreach ($basicinfo as $key => $info) {
                $msg = str_replace($key, $info, $msg);
            }

            $config =
                [
                    'from_email' => $mail_data->mail_from,
                    "reply_email" => $mail_data->reply_email,
                    'subject' => $mail_data->subject,
                    'name' => $mail_data->name,
                    // 'message' => $msg,
                    
                    'message' => str_replace('{logo}', $logo, $msg ),
                ];
            Mail::to($user->email)->send(new OrderMail($config));
        }
        if($request->order_status == 'cancelled')
        {
            $basicinfo = [
                // '{sub_total}' =>  $request->totPrice - $request->shipping_price ?? 0,
                '{sub_total}' =>  $order_meta['discounted_price'],
                // '{sub_total}' =>  $order_meta['total_price'] - $order_meta['shipping_price'] ?? 0,
                '{coupon_discount}' =>  $order_meta['discount_amount'] ?? 0,
                // '{total}' => $request->totPrice - $order->discount_amount ?? 0,
                '{total}' => $order_meta['total_price'] - $order_meta['discount_amount'] ?? 0,
                // '{sub_total}' => isset($order->shipping_price) ? ($request->totPrice - $request->shipping_price) : $request->totPrice,
                '{products_list}' => $products_list,
                '{order_date}' => Carbon::parse($order->created_at)->format('M d Y'),
                '{order_number}' => $order->id,
                '{shipping}' => $order_meta['shipping_price'],
                '{discount_amount}' => $order->discount_amount ?? 0,
                '{currency}' => $order_meta['currency_sign'],
                '{userName}' => $user->first_name.' '.$user->last_name ?? '',
            ];
            $user->roles()->sync(3);
            $user->save();

            $setting = Setting::getAllSettingData();
            $logo =  url('images/logo').'/'.$setting['logo'] ?? '';
            $mail_data = Mails::where('msg_category', 'cancelled')->first();
            $msg = $mail_data->message;
            foreach ($basicinfo as $key => $info) {
                // $info = is_scalar($info) ? (string)$info : '';
                $msg = str_replace($key, $info, $msg);
            }

            $config =
                [
                    'from_email' => $mail_data->mail_from,
                    "reply_email" => $mail_data->reply_email,
                    'subject' => $mail_data->subject,
                    'name' => $mail_data->name,
                    // 'message' => $msg,
                    'message' => str_replace('{logo}', $logo, $msg ),

                ];
            Mail::to($user->email)->send(new OrderMail($config));
        }

        if($request->order_status == 'return')
        {
            $basicinfo = [
                // '{sub_total}' =>  $request->totPrice - $request->shipping_price ?? 0,
                '{sub_total}' =>  $order_meta['discounted_price'] ?? 0,
                // '{sub_total}' =>  $order_meta['total_price'] - $order_meta['shipping_price'] ?? 0,
                '{coupon_discount}' =>  $order_meta['discount_amount'] ?? 0,
                // '{total}' => $request->totPrice - $order->discount_amount ?? 0,
                '{total}' => $order_meta['total_price'] - $order_meta['discount_amount'] ?? 0,
                // '{sub_total}' => isset($order->shipping_price) ? ($request->totPrice - $request->shipping_price) : $request->totPrice,
                '{products_list}' => $products_list,
                '{order_date}' => Carbon::parse($order->created_at)->format('M d Y'),
                '{order_number}' => $order->id,
                '{shipping}' => $order_meta['shipping_price'],
                '{discount_amount}' => $order->discount_amount ?? 0,
                '{currency}' => $order_meta['currency_sign'],
                '{userName}' => $user->first_name.' '.$user->last_name ?? '',
            ];
            $user->roles()->sync(3);
            $user->save();

            $setting = Setting::getAllSettingData();
            $logo =  url('images/logo').'/'.$setting['logo'] ?? '';
            $mail_data = Mails::where('msg_category', 'return')->first();
            $msg = $mail_data->message;
            foreach ($basicinfo as $key => $info) {
                // $info = is_scalar($info) ? (string)$info : '';
                $msg = str_replace($key, $info, $msg);
            }

            $config =
                [
                    'from_email' => $mail_data->mail_from,
                    "reply_email" => $mail_data->reply_email,
                    'subject' => $mail_data->subject,
                    'name' => $mail_data->name,
                    // 'message' => $msg,
                    'message' => str_replace('{logo}', $logo, $msg ),

                ];
            Mail::to($user->email)->send(new OrderMail($config));
        }

        if($request->order_status == 'shipped')
        {
            $data = Order::find($id);
        
            $order = OrderedProducts::where('order_id',$data->id)->first();
            $shippingdata = OrderShipping::where('order_id', $order->id)->first();
            $basicinfo = [
            
                '{delivery_date}'  =>$shippingdata->shipping_date == '' ? $shippingdata->created_at->addDays('7')->format('Y-m-d') : '' ,
                
                // '{delivery_date}' => $shippingdata->shipping_date == '' ?? ($shippingdata->created_at ? $shippingdata->created_at->addDays(7) : null),

                '{order_number}' => $order->id,
                '{userName}' => $user->first_name.' '.$user->last_name ?? '',
            ];
            $user->roles()->sync(3);
            $user->save();

            $setting = Setting::getAllSettingData();
            $logo =  url('images/logo').'/'.$setting['logo'] ?? '';
            $mail_data = Mails::where('msg_category', 'order shipped')->first();
            $msg = $mail_data->message;
            foreach ($basicinfo as $key => $info) {
                // $info = is_scalar($info) ? (string)$info : '';
                $msg = str_replace($key, $info, $msg);
            }

            $config =
                [
                    'from_email' => $mail_data->mail_from,
                    "reply_email" => $mail_data->reply_email,
                    'subject' => $mail_data->subject,
                    'name' => $mail_data->name,
                    // 'message' => $msg,
                    'message' => str_replace('{logo}', $logo, $msg ),

                ];
            Mail::to($user->email)->send(new OrderMail($config));
        }



        $order_id = $request->order_id;

        $metadata =  [];

        $metadata['billing_first_name'] = $request->billing_first_name;
        $metadata['billing_last_name'] = $request->billing_last_name;
        $metadata['billing_phone'] = $request->billing_phone;
        $metadata['billing_country'] = $request->country;
        $metadata['billing_state'] = $request->state;
        $metadata['billing_city'] = $request->city;
        $metadata['billing_address2'] = $request->billing_address2;
        $metadata['shipping_first_name'] = $request->shipping_first_name;
        $metadata['shipping_last_name'] = $request->shipping_last_name;
        $metadata['shipping_address2'] = $request->shipping_address2;
        $metadata['shipping_zip_code'] = $request->shipping_zip;
        $metadata['shipping_phone'] = $request->shipping_phone;
        $metadata['shipping_country'] = $request->shipping_country;
        $metadata['shipping_state'] = $request->shipping_state;
        $metadata['shipping_city'] = $request->shipping_city;
        $metadata['order_id'] = $request->order_id;

        foreach ($metadata as $m_k => $mv) {
            if (!empty($mv)) {
                OrderMeta::updateOrCreate([
                    'order_id' => $request->order_id,
                    'meta_key' => $m_k
                ], [
                    'meta_key' => $m_k,
                    'meta_value' => $mv,
                ]);
            }
        }

        if (Auth::user()->roles->first()->title == 'Vendor') {
            $type = 'Order';
            \Helper::addToLog('Order create or update', $type);
        }
        return redirect('/dashboard/order');
    }

    public function exportOrder(Request $request)
    {
        return Excel::download(new ExportOrder, 'orders.xlsx');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        if (Auth::user()->roles->first()->title == 'Vendor') {
            $type = 'Order';
            \Helper::addToLog('Order Deleted', $type);
        }
        return back();
    }

//      public function massDelete(Request $request)
//   {
//       $ids = $request->input('ids');
//       ProductVariants::whereIn('parent_id',$ids)->delete();
//       ProductAttribute::whereIn('product_id', $ids)->delete();
//       DB::table('variations')->whereIn('parent_id', $ids)->delete();
//       Cart::whereIn('product_id',$ids)->delete();
//       GuestUserData::whereIn('product_id',$ids)->delete();
//       Product::whereIn('id', $ids)->delete();

//       return response()->json(['message' => 'Products deleted successfully']);
//   }

    // public function massDelete(Request $request)
    // {
        
    //     $ids = $request->input('id');

    //     $order = Order::findOrFail($ids);
    //     $order->delete();
    //     if (Auth::user()->roles->first()->title == 'Vendor') {
    //         $type = 'Order';
    //         \Helper::addToLog('Order Deleted', $type);
    //     }
    //     return back();
    // }
    public function massDelete(Request $request)
{
    $ids = $request->input('ids'); 
    Order::whereIn('id', $ids)->delete();

    if (Auth::user()->roles->first()->title == 'Vendor') {
        $type = 'Order';
        \Helper::addToLog('Order Deleted', $type);
    }

    return response()->json(['message' => 'Orders deleted successfully.']);
}

}
