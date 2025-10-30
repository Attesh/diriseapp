<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Validator;
use DB;
use Auth;

class CouponApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       $explode_id = array_map('intval', explode(',', $request->cartids));
        // dd($explode_id);

        $cart = Cart::whereIn('id',$explode_id)->get();
        // dd($cart);
        $couponid = [];

        if (count($cart) > 0) {
            foreach ($cart as $key => $val) {
                $product = Product::where('id', $val->product_id)->first();
                if($product->product_type == 'bid'){
                    return response()->json(['status' => false, 'message' => 'No Coupon Apply on Bid Product', 'coupon' => []], 200);
                }
                $productid = $product->id;
                $category = $product->cat_id;
                $vendor = User::where('id', $product->vendor_id)->first();
                
                if (!empty($productid)) {
                    $coupon = DB::table('coupon_product')->where('product_id', $productid)->get();
                    foreach ($coupon as $val) {
                        $couponid[] = $val->coupon_id;
                    }
                } elseif (!empty($category)) {
                    $coupon = DB::table('category_coupon')->where('category_id', $category)->get();
                    foreach ($coupon as $val) {
                        $couponid[] = $val->coupon_id;
                    }
                } else {
                    if(!empty($vendor))
                    {
                        $vendorid = $vendor->id;
                        $coupon = DB::table('coupon_user')->where('user_id', $vendorid)->get();
                        foreach ($coupon as $val) {
                            $couponid[] = $val->coupon_id;
                        }
                    }
                }
            }
            // dd($couponid);
            $coupon = Coupon::select('id', 'code','discount_type','coupon_amount')->whereIn('id', $couponid)->get();
            // dd($coupon);
            if (count($coupon) > 0) {
                return response()->json(['status' => true, 'message' => 'success', 'coupon' => $coupon], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'no coupons found', 'coupon' => $coupon], 200);
            }
        } else {
            return response()->json(['status' => false, 'message' => 'cart not found', 'coupon' => []], 200);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    }

    public function ApplyCoupon(Request $request)
    {
        $couponValid = true;
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }

        $validator = Validator::make($request->all(), [
            'coupon_code' => 'required|exists:coupon,code',
            'total_price' => 'required'
        ]);

        if ($validator->fails()) {

            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }
        
        $coupon = Coupon::where('code', $request->coupon_code)->first();
        
        if ($request->total_price < $coupon->minimum_spend || $request->total_price > $coupon->maximum_spend) {
            return response()->json(['status' => false, 'message' => "Cart amount not valid!"], 200);
        }

        $coupon->couponApplied()->syncWithoutDetaching([$user->id]);
        
        $limit_per_user = DB::table('coupon_logs')->where('user_id', $user->id)->where('coupon_id', $coupon->id)->sum('total_use_time');
        if ($limit_per_user >= $coupon->limit_per_user) {
            return response()->json(['status' => false, 'message' => "You exceed the limit to use this coupon!"], 200);
        }

        $limit_per_coupon = DB::table('coupon_logs')->where('coupon_id', $coupon->id)->sum('total_use_time');
        if ($limit_per_coupon >= $coupon->limit_per_coupon) {
            return response()->json(['status' => false, 'message' => "Coupon use limit is exceed!"], 200);
        }


        $discount_amount = ($coupon->discount_type == 'flat_rate') ? ($coupon->coupon_amount) : ((($request->total_price * $coupon->coupon_amount) / 100));
        DB::table('coupon_logs')->where('user_id', $user->id)->where('coupon_id', $coupon->id)->increment('total_use_time');

        return response()->json(['status' => true, 'message' => "Coupon apply successfully!", "total_amount" => $request->total_price - $discount_amount, "discount" => $discount_amount], 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
    }


    public function show()
    {
        //
    }


    public function edit()
    {
    }


    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();
        return back();
    }
}
