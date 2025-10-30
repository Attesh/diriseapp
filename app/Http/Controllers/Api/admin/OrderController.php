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
use App\Models\UserDeviceToken;
use App\Models\Mails;
use App\Models\State;
use App\Models\User;
use App\Models\City;
use Auth;
use Mail;
use DB;

class OrderController extends Controller

{
    use CurrencyTrait;

    public function index(Request $request)
    {
        // dd($request);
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

            $orders = Order::with('user', 'orderItem')->where('parent_id', 0)->orderBy('id', 'DESC');
        } elseif (Auth::user()->roles->first()->title == 'Vendor') {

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
        } elseif (Auth::user()->roles->first()->title == 'Vendor') {
          
            $orders = $orders->paginate($pagination)->withQueryString();
        }


        foreach ($orders as $key => $val) {

            $amount = $this->ordermeta($val->id, 'total_price');

            $billingaddress = $this->ordermeta($val->id, 'billing_address');

            $shipaddress = $this->ordermeta($val->id, 'shipping_address');

            $shipcharge = $this->ordermeta($val->id, 'shipping_price');

            $orders[$key]['amount']    = !empty($amount) ? $amount : '';

            $orders[$key]['billing']    = $billingaddress;

            $orders[$key]['ship']    = $shipaddress;

            $orders[$key]['ship_price']    = !empty($shipcharge) ? $shipcharge : 0;

            $shippingdata = OrderShipping::where('order_id', $val->id)->where('vendor_id', Auth::user()->id)->first();

            $orders[$key]['ship_pr']    = !empty($shippingdata->shipping_price) ? $shippingdata->shipping_price : 0;
        }


        $d['order'] = $orders;

       // dd($d['order']);

        return view('admin/order/index', $d);
    }


    public function ordermeta($orderid, $metakey)
    {

        $metadata = OrderMeta::where('meta_key', $metakey)->where('order_id', $orderid)->first();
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

        if($order->status == 'shipped'){
            $d['shiped']    = DB::table('shipment_data')->where('order_id',$id)->first();
        }



        $billing_first_name = $this->ordermeta($order->id, 'billing_first_name');

        $billing_last_name = $this->ordermeta($order->id, 'billing_last_name');
        $billing_phone = $this->ordermeta($order->id, 'billing_phone');

        $billing_address2 = $this->ordermeta($order->id, 'billing_address2');
        $billing_city = $this->ordermeta($order->id, 'billing_city');

        $billing_state = $this->ordermeta($order->id, 'billing_state');

        $billing_zip_code = $this->ordermeta($order->id, 'billing_zip_code');

        $billing_country = $this->ordermeta($order->id, 'billing_country');

        $order['billing_first_name']    = !empty($billing_first_name) ? $billing_first_name : '';

        $order['billing_last_name']    = !empty($billing_last_name) ? $billing_last_name : '';

        $order['billing_phone']    = !empty($billing_phone) ? $billing_phone : '';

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

        $gift_card_amount = $this->ordermeta($order->id, 'gift_card_amount');

        $order['shipping_first_name']    = $shipping_first_name;

        $order['shipping_last_name']    = $shipping_last_name;

        $order['shipping_phone']    = $shipping_phone;

        $order['shipping_address2']    = $shipping_address2;

        $order['shipping_city']    = $shipping_city;

        $order['shipping_country']    = $shipping_country;
        $order['shipping_zip_code']    = $shipping_zip_code;
        $order['shipping_state']    = $shipping_state;

        $order['shipping_price']    = $shipping_price;
        // return $order['shipping_price'];

        // $d['shipping']          = json_decode($shipping);
        // $d['shipping_price']          = json_decode($shipping_price);
        // dd($d['shipping']);

        $d['gift_card_data']          = json_decode($gift_card_data);

        $d['subtotal_price']          = $subtotal_price;
        // return $subtotal_price;

        $d['gift_card_amount']          = $gift_card_amount;



        if (Auth::user()->roles->first()->title == 'Vendor') {

            $orderproductvendor = OrderedProducts::where('order_id', $order->id)->where('vendor_id', Auth::user()->id)->get();

            $order['orderItem']    = $orderproductvendor;
        }

        $shippingdata = OrderShipping::where('order_id', $order->id)->where('vendor_id', Auth::user()->id)->first();

        $order['ship_pr']    = !empty($shippingdata->shipping_price) ? $shippingdata->shipping_price : 0;

        $order['ship_title']    = !empty($shippingdata->shipping_title) ? $shippingdata->shipping_title : 0;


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

       
        OrderedProducts::where('id', $request->id)->update([

            'status' => $request->status

        ]);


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

        $d['country'] =isset($d['orderMeta']['shipping_country']) ? $d['orderMeta']['shipping_country'] : '';

        $d['state'] = isset($d['orderMeta']['shipping_state']) ? $d['orderMeta']['shipping_state'] : '';

        $d['city'] = isset($d['orderMeta']['shipping_city']) ? $d['orderMeta']['shipping_city'] : '';


        $d['orderProduct'] = OrderedProducts::where('order_id', $id)->get();

        $d['totalprice'] = OrderedProducts::where('order_id', $id)->sum('total_price');

        return view('admin/order/invoice', $d);
    }

    public function refundAmount(Request $request)
    {

        $order = Order::where('id', $request->orderid)->first();

        $orderpayment = OrderPayment::where('order_id', $order->id)->first();

        try {

            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));


            $stripe->refunds->create(

                ['payment_intent' => $orderpayment->trans_id, 'amount' => $request->refund_amount * 100]

            );


            //return stripe;

        } catch (\Stripe\Exception\InvalidRequestException $e) {


            return redirect('/dashboard/order/' . $request->orderid)->with('status', $e->getError()->message);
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

        if (!empty($request->order_status)) {
            $data->status = $request->order_status;
            $data->save();
            $SERVER_API_KEY = env('NOTIFICATION_SERVER_KEY');
            // dd($SERVER_API_KEY);
            $order_user = Order::where('id',$id)->select('user_id')->first();
            $users_token = UserDeviceToken::where('user_id', $order_user->user_id)->orderBy('created_at','desc')->first();
            // dd($users_token);
            $user_device_token = [];
            // $user_device_token[] = $users_token->device_id;
            if(!empty($users_token)){
            $save_notification = $this->save_notification($users_token->user_id, $request->order_status,'Order Status' ,'Your Order is '.$request->order_status);
            $firbse = $this->sendPushNotifications($user_device_token, $SERVER_API_KEY, $request->order_status, 'Your Order is '.$request->order_status, '');

            }
        }
        // dd($request->status_note);


        $notedata = new OrderNote();



        $notedata->order_id = $id;


        $notedata->order_status = $request->order_status;


        $notedata->order_note = $request->status_note;


        $notedata->save();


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
}
