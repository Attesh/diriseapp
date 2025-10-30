<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserBids;
use App\Models\User;
use App\Models\ProductBid;
use App\Models\Product;
use Validator;
use Auth;

class BidApiController extends Controller
{
    public function index(Request $request){

        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
            $user_id = $user->id;
        } 
        if(empty($user_id)){
            return response()->json(['status' => false, 'message' => "User not found"], 200);
        }
        else
        {
            // $bid = UserBids::orderBy('id','DESC')->where('user_id',$user_id)->get();
            $bids = UserBids::leftJoin('products','user_bid.product_id','=','products.id')
            ->leftJoin('ordered_products','user_bid.product_id','=','ordered_products.product_id')
            ->leftJoin('orders','ordered_products.order_id','=','orders.id')
            ->leftJoin('currency_conversion','orders.currency_code','=','currency_conversion.code')
            ->orderBy('user_bid.id','DESC')->where('user_bid.user_id',$user_id)
            ->select('user_bid.*','products.*','user_bid.product_id as user_bid_product','products.pname as order_product_name','user_bid.bid_price as user_bid_price','currency_conversion.code as c_code','currency_conversion.sign as c_sign','user_bid.status as user_bid_status','products.featured_image as p_feature_img','user_bid.created_at as user_bid_cdate')
            ->groupBy('user_bid.product_id')->get();
            // dd($bids);
            if(!empty($bids) || count($bids) > 0){
                foreach($bids as $bid){
                    $p_bid = ProductBid::where('product_id',$bid->product_id)->first();

                    $currentbid = UserBids::where('product_id', $bid->product_id)->max('bid_price');
                    $user_current_bid = UserBids::where('product_id', $bid->product_id)->where('user_id', $user_id)->max('bid_price');
                    if ($currentbid >= $user_current_bid) {
                        $allow_bid = true;
                    } else {
                        $allow_bid = false;
                    }
                    $bid_data[] = [
                        'user_id'=>$user_id,
                        'product_id'=>$bid->user_bid_product,
                        'pname'=>$bid->order_product_name,
                        'bid_price'=>$bid->user_bid_price,
                        'currency_code'=>($bid->c_code)??'',
                        'currency_sign'=>($bid->c_sign)??'',
                        'status'=>$bid->user_bid_status,
                        'featured_image'=>isset($bid->p_feature_img) ? url('products/feature/'.$bid->p_feature_img) : '',
                        'created_date'=>$bid->user_bid_cdate,
                        'start_date'=>isset($p_bid) ? $p_bid->start_date : '',
                        'end_date'=>isset($p_bid) ? $p_bid->end_date : '',
                        'min_bid_price'=>isset($p_bid) ? $p_bid->min_bid_price : '',
                        'step_price'=>isset($p_bid) ? $p_bid->step_price : '',
                        'current_bid'=>$currentbid,
                        'allow_bid'=>$allow_bid,
                        'next_bid_price'=>$currentbid + 1,
                        'in_stock' =>$bid->in_stock,
                    ];
                }
                if(!empty($bid_data)){
                return response()->json(['status' => true, 'message' => "All bidding list",'bids' => $bid_data], 200);
                }
                else{
                    return response()->json(['status' => false, 'message' => "You Have Not Created any Bid Yet",'bids' => []], 200);
                }  
            }else{
                return response()->json(['status' => false, 'message' => "bids not found",'bids' => []], 200);
            }
        }
    }

    public function productbid(Request $request){

        $validator = Validator::make($request->all(), [
            'product_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        $bid = UserBids::orderBy('id','DESC')->where('product_id',$request->product_id)->get();

        if(!empty($bid) || count($bid) > 0){

        return response()->json(['status' => true, 'message' => "Success",'bids' => $bid], 200);

        }else{
            return response()->json(['status' => false, 'message' => "bids not found",'bids' => []], 200);
        }

    }

    public function create(Request $request) {
        // 
           
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }

        $user_id = $user->id;
        $userdata = User::where('id',$user_id)->first();

        $validator = Validator::make($request->all(), [
            'bid_price' => 'required',
            'product_id' => 'required',
        ]);

        if ($validator->fails()) {
            // 
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        //stripe payment card

        $customer_id = $userdata->customer_id;

        $stripeAccount = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        $cards = [];

        if(isset($customer_id)) {

            $cards = $stripeAccount->customers->allSources(

                $customer_id,

                ['object' => 'card', 'limit' => 10]

            );

        }

        if(empty($cards) || count($cards) < 0){

            return response()->json(['status' => false, 'message' => "add payment method"], 200);  
        }


        $latest_bid = UserBids::where('product_id', $request->product_id)->orderBy('bid_price', 'desc')->first(); //where('bid_price', $request->bid_price)->first();

        $updateprivious = UserBids::where('product_id', $request->product_id)->where([['bid_price','<',$request->bid_price],['status','pending']])->first();

        if(!empty($updateprivious)){
            $updateprivious->update([
                'status' => 'out bid'
            ]);
            $updateprivious->save();
        }

        // if(!empty($UserBid)){
        //     return response()->json(['status' => false, 'message' => "bid already created"], 200);  
        // }
        if(!empty($latest_bid)){

            if($latest_bid->user_id == $user_id || $latest_bid->bid_price > $request->bid_price){
                return response()->json(['status' => false, 'message' => "bid already created"], 200);  
            }
        }

        $createbid = UserBids::create([

            'user_id'       => $user_id,
            'product_id'    => $request->product_id,
            'bid_price'     => $request->bid_price,
            'status'        => "pending"
        ]);

        return response()->json(['status' => true, 'message' => "success"], 200);  

     }

    public function allbids(Request $request){

            $bids = UserBids::orderBy('id','DESC');

            $bid = $bids->get();
     
            if(!empty($bid) || count($bid) > 0){

                    return response()->json(['status' => true, 'message' => "Success",'bids' => $bid], 200);

             }
            else{

                 return response()->json(['status' => false, 'message' => "bids not found",'bids' => []], 200);

            }
     }

    public function winbid(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
            $user_id = $user->id;
        } 
        if(empty($user_id))
        {
            return response()->json(['status' => false, 'message' => "User not found"], 200);
        }
        else
        {
            $win_bid = UserBids::join('products','user_bid.product_id', '=', 'products.id')
            ->join('ordered_products','user_bid.product_id','=','ordered_products.product_id')
            ->join('orders','ordered_products.order_id','=','orders.id')
            ->join('currency_conversion','orders.currency_code','=','currency_conversion.code')
            ->select('user_bid.*','user_bid.status as userbid_status','products.*','ordered_products.*','orders.*','currency_conversion.*')
            ->where('user_bid.status','winner')
            ->where('user_bid.user_id',$user_id)->get();
            // dd($win_bid);
            $winsdf = [];
            if(!empty($win_bid) || count($win_bid) > 0){
                foreach ($win_bid as $key => $value) {
                    // $winsdf[$key] = $value;
                    $winsdf[$key]['pname'] = $value->pname;
                    $winsdf[$key]['product_type'] = $value->product_type;
                    $winsdf[$key]['bid_price'] = $value->bid_price;
                    $winsdf[$key]['status'] = $value->userbid_status;
                    $winsdf[$key]['p_price'] = $value->p_price;
                    $winsdf[$key]['s_price'] = $value->s_price;
                    $winsdf[$key]['short_description'] = $value->short_description;
                    $winsdf[$key]['long_description'] = $value->long_description;
                    $winsdf[$key]['currency_code'] = $value->code;
                    $winsdf[$key]['currency_sign'] = $value->sign;
                    $winsdf[$key]['featured_image'] = url('products/feature/' . $value->featured_image);    
                    $gallery_data = [];
                    if ($value->gallery_image != "null") {
                        foreach (json_decode($value->gallery_image) as $gall_val) {
                            $value1 = url('products/gallery/' . $gall_val);
                            $gallery_data[] = $value1;
                        }
                        $winsdf[$key]['gallery_image'] = $gallery_data;
                    }
                    $winsdf[$key]['buy_available'] = $value->buy_available;
                }
                return response()->json(['status' => true, 'message' => "All winning bid list",'winning_bid' => $winsdf], 200);
            }
            else
            {
                return response()->json(['status' => false, 'message' => "Not Winning any bid",'bids' => []], 200);
            }
        }
    }

    public function store(Request $request){

    }


}
