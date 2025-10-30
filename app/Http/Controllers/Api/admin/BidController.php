<?php

namespace App\Http\Controllers\admin;
use App\Models\UserWalletTransection;
use App\Http\Controllers\Controller;
use App\Models\OrderProductNote;
use App\Models\OrderProductMeta;
use App\Models\OrderedProducts;
use App\Models\VendorEarnings;
use App\Models\Notifications;
use App\Models\OrderShipping;
use App\Models\VendorSetting;
use App\Models\OrderPayment;
use Illuminate\Http\Request;
use App\Models\ProductBid;
use App\Models\OrderNote;
use App\Models\OrderMeta;
use App\Models\PageMeta;
use App\Models\UserBids;
use App\Models\Product;
use App\Models\Address;
use App\Models\Country;
use App\Mail\OrderMail;
use App\Models\Order;
use App\Models\Mails;
use App\Models\State;
use App\Models\City;
use App\Models\User;
use Carbon\Carbon;
use Mail;

class BidController extends Controller

{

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
        $d['title'] = "Bids";
        $d['buton_name'] = "ADD NEW";
        $bid = UserBids::orderBy('id','DESC');
            $pagination=10;
        if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
        }
        if(isset($_REQUEST['pro_id'])){
            $pro_id=$_REQUEST['pro_id'];
            $bid= UserBids::where('product_id',$pro_id);
        }
         if(isset($_REQUEST['user_id'])){
            $user_id=$_REQUEST['user_id'];
            $bid= UserBids::where('user_id',$user_id);
        }
        if($request->status){
            $bid= UserBids::where('status','=',$request->status);
        }
        if(isset($request->date) && isset($request->month) && isset($request->year)) {
            
            $day = Carbon::parse($request->year.'-'.$request->month.'-'.$request->date)->format('Y-m-d');
            $bid = UserBids::whereDate('created_at', $day);
        }

        if(!isset($request->date) && $request->month && $request->year) {
            
            $start_day = Carbon::parse($request->year.'-'.$request->month.'-01')->format('Y-m-d');
            $end_day = Carbon::parse($request->year.'-'.$request->month.'-01')->endOfMonth()->format('Y-m-d');
             
            $bid= UserBids::whereBetween('created_at', [$start_day, $end_day]);
        }
        if(!isset($request->date) && !isset($request->month) && $request->year) {

            $start_yr = Carbon::parse($request->year.'-01-01')->format('Y-m-d');
            $end_yr = Carbon::parse($request->year.'-12-01')->format('Y-m-d');
             
            $bid= UserBids::whereBetween('created_at', [$start_yr, $end_yr]);
        }
        if(isset($request->date) && !isset($request->month) && !isset($request->year)) {

            $oneday = Carbon::parse(date("Y").'-'.date("m").'-'.$request->date)->format('Y-m-d');
            $bid= UserBids::whereDate('created_at', $oneday);

        }
        $bids = $bid->paginate($pagination)->withQueryString();
        foreach($bids as $key => $val){
            $user = User::where('id',$val->user_id)->first();
            $product = Product::where('id',$val->product_id)->first();
            $productbid = ProductBid::where('product_id',$val->product_id)->first();
            $bids[$key]['user'] = isset($user->name) ? $user->name : '';
            $bids[$key]['product'] = isset($product->pname) ? $product->pname : '';
            $bids[$key]['auto_allot'] = isset($productbid->auto_allot) ? $productbid->auto_allot : '';
            $bids[$key]['status'] = isset($val->status) ? $val->status : '';
        }

        $d['bids'] = $bids;
        $ProductBid = ProductBid::pluck('product_id');
        $d['bid_products'] = Product::whereIn('id',$ProductBid)->get();

        $userBid = UserBids::pluck('user_id');
        $d['user_products'] = User::whereIn('id',$userBid)->get();
        // dd($d['user_products']);

        return view('admin/bids/index',$d);
    }



    public function create(Request $request)

    { 



    }



    public function store(Request $request)

    { 



    }



    public function edit(Request $request)

    { 



    }



    public function makewinner($id)
    {
   
        $productBid = Product::where([['id',$id],['for_auction','on']])->first();
        if(!empty($productBid)){
            $productManual  = ProductBid::where([['product_id',$productBid->id],['auto_allot',0]])->first(); 
                if(!empty($productManual)){
                    $currentDateTime = Carbon::now();
                    $currentDateTime->setTimezone('Asia/Kolkata');
                    if($currentDateTime >= $productManual->end_date){
                        $userBid = UserBids::where('product_id',$productBid->id)->orderBy('bid_price', 'desc')->first();
                        $user = User::where('id',$userBid->user_id)->first();
                        // dd($user);
                        if(empty($user->default_card)){
                            echo 'Payment not found';
                            return redirect()->back(); 
                        }
                        //order create
                        $order =  Order::create([
                                'parent_id'             => 0,
                                'user_id'               => $userBid->user_id,
                                'status'                => 'order incomplete',
                                'status_note'           =>  'new order',
                                'shipping_method'       =>   'stripe',
                                'payment_status'        => 'success',
                                'currency_code'        => '$'
                        ]);
                        $product = Product::where('id',$productBid->id)->first();
                         //order product create
                        $orderedProduct = OrderedProducts::create([

                            'order_id'      =>$order->id,
                            'product_id'    => $product->id,
                            'product_name'  => $product->pname,
                            'category'      => $product->cat_id,
                            'product_type'  => $product->product_type,
                            'quantity'      => 1,
                            'product_price' => $product->s_price,
                            'total_price'   => $product->s_price,
                            'tax'           => 0,
                            'status'        => "order incomplete",
                            'vendor_id'     => $product->vendor_id

                        ]);
                        $vendorearning = $product->s_price;
                        $productmeta = [
                            'product_image' => $product->featured_image,

                        ];
                        //order product note

                           OrderProductNote::create([
                                'order_id'      => $order->id,
                                'product_id'    => $product->id,
                                'status' => "order incomplete",
                                'note' => "delivery incomplete",
                            ]);

                            //order product meta
                            foreach($productmeta as $metakey => $metaval){
                                OrderProductMeta::create([
                                    'order_id' => $order->id,
                                    'product_id' => $product->id,
                                    'meta_key' => $metakey,
                                    'meta_value' => $metaval
                                ]);
                            }
                            //Vendor Earning
                            $vendorEarning =    VendorEarnings::create([
                                'order_id'              =>$order->id,
                                'vendor_id'             =>$product->vendor_id,
                                'product_id'            =>$product->id,
                                'amount'                =>$vendorearning,
                                'payment_status'        =>"pending"

                            ]);

                            //order payment

                            $stripeAccount = new \Stripe\StripeClient(env('STRIPE_SECRET'));
                            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
                            $paymentIntent = \Stripe\PaymentIntent::create([
                                'customer' => $user->customer_id,
                                'amount' => $userBid->bid_price * 100,
                                'currency' => 'usd',
                                'payment_method_types' => ['card'],
                                'payment_method' => $user->default_card,
                                'transfer_group' => $order->id,
                                'confirm'=>'true',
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

                            if($paymentIntent->status == 'succeeded'){
                                 $updateAmount = $user->user_wallet + $userBid->bid_price;
                                 $user->update(['user_wallet'=>$updateAmount]);
                                    UserWalletTransection::create([
                                        'user_id' => $user->id,
                                        'amount' =>  $product->s_price,
                                        'amount_type' => 'CARD',
                                        'description' => 'Dabit / Cradit Card',
                                        'title' => 'Received from',
                                        'status' => 'received',

                                    ]);
                            }

                            OrderNote::create([
                                'order_id' => $order->id,
                                'order_status' => 'order placed',
                                'order_note' => 'order incomplete',
                                'status' => 'new',
                            ]);
                            OrderPayment::create([
                                'order_id'  =>$order->id,
                                'status'    =>'succeeded',
                                'trans_id' =>$paymentIntent->id,
                                'charges_id' =>$paymentIntent->charges->data[0]->id,
                                'balance_transaction' =>$paymentIntent->charges->data[0]->balance_transaction,
                                'message' => $paymentIntent->status

                            ]);

                            $userBid->update([
                                'status' => 'winner',
                                'buy_available' => true,
                            ]);
                            $save_notification = $this->save_notification($userBid->user_id, $product->pname, 'Win','Win this bid');

                            $userBid->save();
                            //auction close
                            $proupdate = Product::where('id',$productBid->id)->update([
                                'for_auction' => 'off'
                            ]);

                        //email
                        $basicinfo = [
                            '{orderid}' =>  $order->id,
                        ];

                        $mail_data = Mails::where('msg_category', 'order complete')->first();

                        $msg = $mail_data->message;

                        foreach($basicinfo as $key=> $info){

                            $msg = str_replace($key,$info,$msg);

                        }

                        $config = ['from_email' => $mail_data->mail_from,

                            "reply_email" => $mail_data->reply_email,

                            'subject' => $mail_data->subject, 

                            'name' => $mail_data->name,

                            'message' => $msg,

                        ];
                        Mail::to($user->email)->send(new OrderMail($config));
                    }
                }
        } 
        return redirect('/dashboard/product-bids');
    }
}