<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\CurrencyTrait;
use App\Helper\Helper;
use App\Models\ProductAttribute;
// use App\Models\CustomAttributes;
use App\Models\ProductVariants;
use App\Models\AttributeValue;
use App\Models\GuestUserData;
use Illuminate\Http\Request;
use App\Models\CouponUser;
// use App\Models\ProductBid;
use App\Models\Attribute;
// use App\Models\Category;
use App\Models\Wishlist;
// use App\Models\UserBids;
use App\Models\Product;
use App\Models\VendorProfile;
use App\Models\Country;
use App\Models\Address;
use App\Models\Coupon;
use App\Models\ShippingPolicy;
use App\Models\City;
use App\Models\Cart;
use App\Models\InternationShippingDetail;
use App\Models\User;
use App\Models\VendorSetting;
use App\Models\Setting;
use Carbon\Carbon;
use Validator;
use Auth;
use DB;

class CartApiController extends Controller
{
    use CurrencyTrait;

    /**
     * get auth user cart list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = auth()->guard('api')->user();
        // dd($user);
        $currency_code = 'USD';
        
        if (!empty($user)) {
            $userid = $user->id;
            $cart = Cart::select('id', 'user_id', 'product_id', 'vendor_id', 'quantity', 'variation','start_date','sloat','sloat_end_time','is_shipping', 'price')->where('user_id', '=', $userid)->get();
        } elseif (!empty($request->device_id)) {
            $cart = GuestUserData::select('device_id', 'product_id', 'vendor_id', 'quantity', 'variation','start_date','sloat','sloat_end_time', 'price')->where([['device_id', $request->device_id], ['type', 'cart']])->get();
        } else {
            return response()->json(['status' => false, 'message' => "Cart is Empty", 'subtotal' => 0, 'shipping' => 0, 'total' => 0, 'discount' => 0, 'cart' => []], 200);
        }
        
        $cart = $cart->groupBy('vendor_id');
        $shippingType = $shippingData = $shippingAmount = $productids = [];
        $sum = 0;
        $setting = Setting::getAllSettingData();
            
            if (count($cart) > 0) {
            
                foreach ($cart as $vendor => $items) {
                    $totalProWeight = $product_total_price = $max_shipping_days = 0;
                    $all_vendor_products = [];
                    $singleItemMaxLength = $singleItemMaxWidth = $singleItemMaxHeight = $singleItemMaxWeight = 0;
                    $singleItemMaxUnit = 'CM';
                    foreach ($items as $c_key => $c_value) {
                        // dd($c_value);
                        $sum += $c_value->price;
                        $product_total_price += $c_value->price;
                        $productids[] = $c_value->product_id;
                        $product = Product::where('id', $c_value->product_id)->first();
                        // dd($c_value->product_id);
                        // dd($product->product_type);
                        if($product->product_type == 'variants'){
                            $productParent = Product::where('id',$product->parent_id)->first();

                            $product['fixed_discount_price'] = $productParent->fixed_discount_price;
                            $product['discount_percent'] = $productParent->discount_percent;
                            // $product['discount_price'] = $productParent->discount_price;

                            $productParentDimension = InternationShippingDetail::where('product_id',$productParent->id)->first();
                            if($productParentDimension->weight_unit == 'gram')
                                $totalProWeight += ($productParentDimension->weight/1000)*$c_value->quantity;
                            else if($productParentDimension->weight_unit == 'lb')
                                $totalProWeight += ($productParentDimension->weight*0.45359237)*$c_value->quantity;
                            else
                                $totalProWeight += ($productParentDimension->weight)*$c_value->quantity;

                        }else{
                            $productParentDimension = InternationShippingDetail::where('product_id',$product->id)->first();

                            if($productParentDimension->weight_unit == 'gram')
                                $totalProWeight += ($productParentDimension->weight/1000)*$c_value->quantity;
                            else if($product->weight_unit == 'lb')
                                $totalProWeight += ($productParentDimension->weight*0.45359237)*$c_value->quantity;
                            else
                                $totalProWeight += ($productParentDimension->weight)*$c_value->quantity;
                        }
                        

                        if ($product) {
                            $product['cart_id'] = $c_value->id;
                            $product['selected_sloat_start'] = $c_value->sloat ??'';
                            $product['selected_sloat_end'] = $c_value->sloat_end_time ?? '';
                            $product['selected_sloat_date'] = $c_value->start_date ?? '';
                            $data = [];
                            $gallery = json_decode($product->gallery_image);
                            if (!empty($gallery)) {
                                foreach ($gallery as $key1 => $value) {
                                    $value1 = url('products/gallery/' . $value);
                                    $data[] = $value1;
                                }
                                $product['gallery_image'] = $data;
                            }
                            $product['gallery_image'] = $data;
        
                            if (!empty($product->featured_image)) {
                                $product['featured_image'] = url('products/feature/' . $product->featured_image);
                                $product['feature_image_app'] = isset($product->feature_image_app) ? url('products/thumbnail/' . $product->feature_image_app) : '';
                                $product['feature_image_web'] = isset($product->feature_image_web) ? url('products/thumbnail/' . $product->feature_image_web) : '';
                            }
        
                            if ($product->parent_id > 0) {
                                $parent_product = Product::where('id', $product->parent_id)->first();
                                if(!empty($parent_product)){
                                    $product['slug'] = $parent_product->slug;
                                    $product['featured_image'] = url('products/feature/' . $parent_product->featured_image);
                                    $product['feature_image_app'] = url('products/thumbnail/' . $parent_product->feature_image_app);
                                    $product['feature_image_web'] = url('products/thumbnail/' . $parent_product->feature_image_web);
                                }
                            }
                            //quantity
                            $product['qty'] = $c_value->quantity;
                            
                            //cart & wishlist
                            if (isset($userid)) {
                                $product['in_cart'] = Cart::where('user_id', $userid)->where('product_id', $product->id)->exists();
                                $product['in_wishlist'] = Wishlist::where('user_id', $userid)->where('product_id', $product->id)->exists();
        
                            } else {
                                $product['in_cart'] = false;
                                $product['in_wishlist'] = false;
                            }
                            

                            // $productVariants = ProductVariants::select('id', 'variant_value', 'variant_price','variant_images')->where('id', $c_value->variation)->first();
                            $productVariants = ProductVariants::select('id', 'variant_value', 'variant_price','variant_images')->where('p_id', $c_value->product_id)->get();
                            // $productVariants = ProductVariants::select('id', 'variant_value', 'variant_price','variant_images')->where('parent_id', $c_value->product_id)->get();
                            $comb = [];
                            
                            if (count($productVariants) > 0) {
                                foreach ($productVariants as $var_key => $var_val) {
                                    $variatntdata = '';
                                    $variat = '';
                                    foreach (json_decode($var_val->variant_value) as $k => $v) {
                                        // dd($v);
                                        $attrval = AttributeValue::where('id', $v)->first();
                                        $variatntdata .= ' '.$attrval->attr_value_name;
                                    }
                                    foreach (json_decode($var_val->variant_images) as $k => $var) {
                                    
                                    }
                                    $comb[$var_key]['comb'] = $variatntdata;

                                    $product['variant_price'] = number_format($var_val->variant_price,3);

                                }
                                $product['variants_comb'] = $comb[$var_key]['comb'];
                            } else {
                                $product['variants_comb'] = [];
                            }
        
                            //Attributes
                            $productAttributesdata = ProductAttribute::where('product_id', $product->id)->get();
                            if (count($productAttributesdata) > 0) {
                                $productAttributes = ProductAttribute::where('product_id', $product->id)->groupBy('attr_id')->pluck('attr_id');
                                $attr_data = [];
                                foreach ($productAttributes as $attr_key => $attr_val) {
                                    $attr = Attribute::select('id', 'slug')->where('id', $attr_val)->first();
                                    $attr_name['id'] = $attr->id;
                                    $attr_name['name'] = $attr->slug;
                                    $attr_data[] = $attr_name;
                                }
                                if (!empty($attr_data)) {
                                    foreach ($attr_data as $data_key => $data_value) {
                                        // 
                                        $proattragain = ProductAttribute::where([['attr_id', $data_value['id']], ['product_id', $product->id]])->pluck('attr_value_id');
                                        $attrval = [];
                                        foreach ($proattragain as $attr_value_id) {
                                            $attr_value = AttributeValue::where('id', $attr_value_id)->first();
                                            $attrval[] = $attr_value->attr_value_name;
                                        }
                                        $attr_data[$data_key]['values'] = $attrval;
                                    }
                                }
                                $product['attributes'] = $attr_data;
                            } else {
                                $product['attributes'] = [];
                            }
        
                            //  if product is variants
                            if ($product->product_type == 'variants') {
                                $productVariants = ProductVariants::select('id', 'variant_value', 'variant_price','variant_images')->where('id', $c_value->variation)->first();
                                $variantstypevalue = [];
                                $variantsdata = [];
                                if (!empty($productVariants)) {
                                    foreach (json_decode($productVariants->variant_value) as $v_k => $v_val) {
                                        // 
                                        $AttributeValue = AttributeValue::where('id', $v_val)->first();
                                        $variantstypevalue['variantion_type'] = $v_k;
                                        $variantstypevalue['variantion_value'] = $AttributeValue->attr_value_name;
                                        $variantsdata[] = $variantstypevalue;
                                    }
                                    $product['variants'] = $variantsdata;
                                    $productVariant = json_decode ($productVariants->variant_images, true);
                                    $product['featured_image'] = url('products/gallery/'.$productVariant[0]);
                                } else {
                                    $product['variants'] = [];
                                }
                            } else {
                                $product['variants'] = [];
                            }
                        }
                        $product_shipping_days = (isset($product->shippingPolicy) && isset($product->shippingPolicy->days)) ? $product->shippingPolicy->days : 0;
                        $max_shipping_days = ($max_shipping_days < $product_shipping_days) ? $product_shipping_days : $max_shipping_days;

                        $all_vendor_products[] = $product;
                    
                        unset($c_value->user_id);
                        unset($c_value->product_id);
                        unset($c_value->id);
                        unset($c_value->quantity);
                        unset($c_value->device_id);
                        if($product->item_type == 'giveaway' || $product->item_type =='product'){
                            if($request->identifier_key == 'checkout'){
                                $product_dimension_details = DB::table('intenational_shipping_details')->where('product_id', $product->parent_id > 0 ? $product->parent_id : $product->id)->first();
                                if($singleItemMaxWidth < $product_dimension_details->box_width) {
                                    $singleItemMaxWidth = $product_dimension_details->box_width;
                                    $singleItemMaxLength = $product_dimension_details->box_length;
                                    $singleItemMaxHeight = $product_dimension_details->box_height;
                                    $singleItemMaxUnit = $product_dimension_details->units;
                                    // $singleItemMaxWeight = $product_dimension_details->weight;
                                    // $singleItemMaxWeightUnit = $product_dimension_details->weight_unit;
                                }
                            }
                        }

                       

                    }

                    // dd($user);
                    // $userAddress = 'Hamilton';
                    $vendor = User::where('id', $vendor)->first();
                    $vendorAddress = Address::where('user_id',$vendor->id)->where('address_type','both')->first();
                    if(!empty($user))
                        $userAddress = Address::where('user_id',$user->id)->where('is_default',1)->first();
                        // $userAddress = Address::where('user_id',$user->id)->where('address_type','both')->first();
                    else
                        $userAddress = GuestUserData::where('device_id',$request->device_id)->select('city','country_id')->first();

                    $ship['local_shipping'] = $ship['icarry_shipping'] = [];
                    $ship['fedex_shipping'] = NULL;

                    if($request->identifier_key == 'checkout'){
                        $user_country_id = isset($request->country_id) ? $request->country_id : (isset($userAddress->country_id) ? $userAddress->country_id : '');
                        $userCountryCode = Country::where('id', $user_country_id ?? '117')->value('sortname');
                        if(!empty($user->city)){
                            // $userCityName = City::where('city_id',$user->city)->value('city_name');
                            $userCity = $request->city ?? $userAddress->city;
                        }else{
                            // $userCity = $userAddress->city ?? 'Kuwait City';
                            $userCity = $request->city ?? $userAddress->city;;
                            // $userCity = City::where('city_id',$user->city)->value('city_name');
                        }
                        if(isset($user_country_id) && $user_country_id == 117 && isset($vendor->country_id) && $vendor->country_id == 117)
                        {
                            $shippingMethods = ['economic', 'standard', 'express', 'free'];
                            
                            foreach ($shippingMethods as $method) {
                                $key = $method . '_shipping_is_applied';
                                $overKey = $method . '_shipping';
                                // $overKey = $method . '_shipping_over';
                                
                                if (Setting::getValueByKey($key) == 'on') {
                                    $ship['local_shipping'][] = Setting::getDataByKey($overKey)->toArray() + ['vendor_id' => $vendor->id];
                                }
                            }
                        }else{
                            if($totalProWeight < 1) {
                                $ship['fedex_shipping'] = NULL;
                                // $ship['fedex_shipping'] = 'This vendor does not do international shipping';
                            }
                            else {
                                $userZipCode = $request->zip_code ?? '99999';
                                $ship['fedex_shipping'] = self::fedexRate(count($items), 'kg', $totalProWeight, $product_total_price, $request->key, $userZipCode, $userCountryCode, $userCity, $vendorAddress->zip_code ?? '99999', $vendor->country->sortname ?? 'KW', $max_shipping_days);
                            }
                        }
    
                        // if(isset($request->address) && isset($request->country_id) && isset($request->city)) {
                            $locationName = $vendor->id.' '.($vendor->VendorProfile->store_name ?? $vendor->first_name);
                            // $cityName = DB::table('city_list')->where('city_id', $request->city_id)->value('city_name');
                            $icarry_shipping = Helper::iCarryGetRateApi($locationName, $request->address, $userCountryCode, $request->city, $request->zip_code, $totalProWeight, $singleItemMaxLength, $singleItemMaxWidth, $singleItemMaxHeight, $totalProWeight, $singleItemMaxUnit);
                            // $ship['icarry_shipping'] = Helper::iCarryGetRateApi('Test Location', $request->address, $userCountryCode, $request->city, $request->zip_code, $totalProWeight, $singleItemMaxLength, $singleItemMaxWidth, $singleItemMaxHeight, $totalProWeight, $singleItemMaxUnit);
                            $ship['icarry_shipping'] = is_array($icarry_shipping) ? $icarry_shipping : [];
                        // }
                    }
                    // $ship['icarry_shipping'] = Helper::iCarryGetRateApi($locationName, 'Hawally', );

                    $productdata[$vendor->store_name ?? 'Dirise Seller']['products'] = $all_vendor_products;
                    $productdata[$vendor->store_name ?? 'Dirise Seller']['shipping'] = $ship;
                    $productdata[$vendor->store_name ?? 'Dirise Seller']['fedex_commision'] = (isset($user_country_id) && $user_country_id == 117 && isset($vendor->country_id) && $vendor->country_id == 117) ? 0 : $setting['fedex_commision'];
                    $productdata[$vendor->store_name ?? 'Dirise Seller']['icarry_commision'] = $setting['icarry_commision'] ?? 0;
                    $productdata[$vendor->store_name ?? 'Dirise Seller']['local_shipping'] = (isset($user_country_id) && $user_country_id == 117 && isset($vendor->country_id) && $vendor->country_id == 117) ? true : false;

                    // if ($vendor) {
                    //     $vndorsetting = VendorSetting::where('vendor_id', $product->vendor_id)->pluck('value', 'name');
                    //     $adminsetting = Setting::pluck('value', 'name');
                    //     dd($adminsetting['normal_price']);
                    //     if($product->product_type=='virtual_product' || $product->product_type=='booking'){
                    //         $shippingAmount[$vendor->id] =  0 ;
                    //     }else{
                    //         if (isset($vndorsetting['free_shipping_is_applied']) && ($vndorsetting['free_shipping_is_applied'] == "on")) {
                    //             if (isset($vndorsetting['free_shipping_over']) && ($product->s_price >= $vndorsetting['free_shipping_over'])) {
                    //                 $shippingAmount[$vendor->id] = 0;
                    //             } else {
                    //                 $shippingAmount[$vendor->id] = $shippingAmount[$vendor->id] + $this->currencyConvert($currency_code, $vndorsetting['free_shipping_over']);
                    //             }
                    //         } 
                            
                    //         if (isset($vndorsetting['normal_shipping_is_applied']) && ($vndorsetting['normal_shipping_is_applied'] == "on")) {
                    //             $shippingAmount[$vendor->id] = (isset($shippingAmount[$vendor->id])?$shippingAmount[$vendor->id]:0) + $this->currencyConvert($currency_code, $vndorsetting['normal_price']);
                    //         } else {
                    //             $shippingAmount[$vendor->id] = (isset($shippingAmount[$vendor->id])?$shippingAmount[$vendor->id]:0) + $this->currencyConvert($currency_code, $adminsetting['normal_price']);
                    //             $userData= User::where('id',$vendor->id)->first(); 
                    //         }
                    //     }
                    
                    // }
                }
                $sum = number_format($sum, 3, '.', '');
            //appaly coupon
            if ($request->coupon_code) {
                $currentDate = Carbon::now()->toDateString();
                $coupoon = Coupon::where('code', $request->coupon_code)->first();
                if (empty($coupoon)) {
                    return response()->json(['status' => false, 'message' => "invalid coupon code", 'subtotal' => $sum, 'total' => $sum, 'discount' => 0, 'cart' => $cart], 200);
                }

                $couponproduct = DB::table('coupon_product')->where('coupon_id', $coupoon->id)->whereIn('product_id', $productids)->first();
                if (!empty($coupoon)) {
                    if (!empty($coupoon->minimum_spend) && $coupoon->minimum_spend >= $sum) {
                        return response()->json(['status' => false, 'message' => "Coupon is not applicable", 'subtotal' => $sum, 'total' => $sum, 'discount' => 0, 'cart' => $cart], 200);
                    }

                    if (!empty($coupoon->maximum_spend) && $coupoon->maximum_spend <= $sum) {
                        return response()->json(['status' => false, 'message' => "Coupon is not applicable", 'subtotal' => $sum, 'total' => $sum, 'discount' => 0, 'cart' => $cart],  200);
                    }

                    //User coupon limit
                    $CouponUser = CouponUser::where('user_id', $userid)->first();
                    if (!empty($coupoon->limit_per_user)) {
                        if (isset($CouponUser->total_use_time) && ($coupoon->limit_per_user == $CouponUser->total_use_time)) {
                            return response()->json(['status' => false, 'message' => "Coupon is not applicable", 'subtotal' => $sum, 'total' => $sum, 'discount' => 0, 'cart' => $cart],  200);
                        }
                    }

                    //coupon expiry
                    $coupoonexpir = Coupon::where('code', $request->coupon_code)->whereDate('expiry_date', '<=', $currentDate)->first();
                    if (!empty($coupoonexpir)) {
                        return response()->json(['status' => false, 'message' => "Coupon expired"],  200);
                    }

                    //apply coupon
                    if (!empty($CouponUser)) {
                        $userlimit = $CouponUser->total_use_time;
                        $updateLimit = (int)$CouponUser->total_use_time + 1;
                        $CouponUser = CouponUser::where('id', $CouponUser->id)->update([
                            'coupon_id' => $coupoon->id,
                            'user_id' => $userid,
                            'total_use_time' => $updateLimit,
                        ]);
                    } else {
                        $CouponUser = CouponUser::create([
                            'coupon_id' => $coupoon->id,
                            'user_id' => $userid,
                            'total_use_time' => 1,
                        ]);
                    }

                    if ($coupoon->discount_type == "flat_rate") {
                        $couponAmount = $coupoon->coupon_amount;
                    } else {
                        $couponAmount = ($coupoon->coupon_amount * $sum) / 100;
                    }
                    $totalAmount = $sum - $couponAmount;
                    return response()->json(['status' => true, 'message' => "Success", 'subtotal' => $sum, 'total' => $totalAmount, 'discount' => $couponAmount, 'cart' => $cart], 200);
                }
            }
            $amount = array_sum($shippingAmount);
            $cart_total_amount  = $sum + $amount;

            return response()->json(['status' => true, 'message' => "Success", 'subtotal' => $sum, 'shipping' => $amount, 'total' => $cart_total_amount, 'discount' => 0, 'cart' => $productdata], 200);
        } else {
            return response()->json(['status' => true,'subtotal' => 0, 'shipping' => 0,  'cart' => []], 200);
        }
    }
    
    /**
     * decrease quantity of product from cart.
     *
     * @return \Illuminate\Http\Response
     */

    public function dabitaddtocart(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }

        $user_id = $user->id;
        $validator = Validator::make($request->all(), [
            'product_id' => 'required',
            'card_amount' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }
        $already = Cart::where('user_id', $user_id)->where('product_id', 404)->first();
        if (!empty($already)) {
            return response()->json(['status' => false, 'message' => 'already exist in cart'], 200);
        }
        $cart = Cart::create([
            "user_id" => $user_id,
            "card_amount" => $request->card_amount,
            "product_id" => $request->product_id,
            "quantity" => 1,
            "price" =>  $request->card_amount
        ]);
        return response()->json(['status' => true, 'message' => "Success",], 200);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
    }

    /**
     * buy now api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function buyNowCheckoutDetails(Request $request){
        $user = auth()->guard('api')->user();

        $validator = Validator::make($request->all(), [
            'product_id' => 'required',
            'quantity' => 'required|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all()), 'subtotal' => 0,  'cart' => []], 200);
        }
       

        $product = Product::where('id', $request->product_id)->first();
        $productVendor = User::where('id',$product->vendor_id)->first();

        $product['store_name'] = $productVendor->store_name;

        if (empty($product)) {
            return response()->json(['status' => false, 'message' => "product not found", 'subtotal' => 0,  'cart' => []], 200);
        }

        if ($product->in_stock == 0) {
            return response()->json(['status' => false, 'message' => "product is out of stock", 'subtotal' => 0,  'cart' => []], 200);
        }
        $product['featured_image'] = url('products/feature/' . $product->featured_image);
        $product['feature_image_app'] = url('products/thumbnail/' . $product->feature_image_app);
        $product['feature_image_web'] = url('products/thumbnail/' . $product->feature_image_web);

        $gallery = json_decode($product->gallery_image);
        if (!empty($gallery)) {
            foreach ($gallery as $key1 => $value) {
                $value1 = url('products/gallery/' . $value);
                $data[] = $value1;
            }
            $product['gallery_image'] = $data;
        }else{
            $data[] = $product['featured_image'];
            $product['gallery_image'] = $data;
            // $product['gallery_image'] = "Admin_Profile.png";
        }
        
        // $product['gallery_image'] = $data;

        if($product->product_type == 'single' || $product->product_type == 'variants')
        {
            $product['is_shipping'] = true;
        }else {
            $product['is_shipping'] = false;
        }

        $user_country_id = isset($request->country_id) ? $request->country_id : (isset($user->country_id) ? $user->country_id : '');
        if(isset($user_country_id) && $user_country_id == 117 && isset($productVendor->country_id) && $productVendor->country_id == 117)
        {
            $local_shipping = true;
        }else{
            $local_shipping = false;
        }

        $currency_code = 'KWD';
        if($product->product_type == 'variants'){
            $validator = Validator::make($request->all(), [
                'variation' => 'required|exists:products_variants,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all()), 'subtotal' => 0,  'cart' => []], 200);
            }
        }

        if($product->product_type == 'booking'){
            $validator = Validator::make($request->all(), [
                'start_date' => 'required|date_format:Y-m-d',
                'time_sloat' => 'required',
                'sloat_end_time' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all()), 'subtotal' => 0,  'cart' => []], 200);
            } 
        }

      
        if($product->product_type == 'variants'){
            $prodVariant = ProductVariants::where('parent_id',$product->id)->where('id',$request->variation)->value('variant_price');
            $productPrice = number_format($prodVariant,3);
            $sum = $productPrice * $request->quantity;
        }else{
            $sum = $product->discount_price*$request->quantity;
        }

        $returnData = [
        'start_date' => $request->start_date??'',
        'time_sloat' => $request->time_sloat??'',
        'sloat_end_time' => $request->sloat_end_time??'',
        'quantity' => $request->quantity??'',
        ];

        if($product->product_type == 'variants'){
            $productVariant = ProductVariants::where('parent_id',$product->id)->where('id',$request->variation)->first();
            // $productVariant = ProductVariants::where('p_id',$product->id)->where('id',$request->variation)->first();
            $product['variant_price'] = number_format($productVariant->variant_price,3);
        }else{
            $product['variant_price'] = 0.000;
        }
      
        $shippingAmount = $ship = $fedex =[];
        $totalAmount = $max_shipping_days = 0;
        $singleItemMaxLength = $singleItemMaxWidth = $singleItemMaxHeight = $singleItemMaxWeight = 0;
        $singleItemMaxUnit = 'CM';
        
        $vendor = User::where('id', $product->vendor_id)->first();
        $proVendorProfile = VendorProfile::where('user_id',$product->vendor_id)->first();
        if($product->item_type == 'giveaway'){
            $locationName = $product->vendor_id.' '.$vendor->first_name;
        }else{
            $locationName = $product->vendor_id.' '.$proVendorProfile->store_name;
        }

        $vendorAddress = Address::where('user_id', $product->vendor_id)->where('address_type','both')->first();
        // $userAddress = Address::where('user_id',$user->id)->where('address_type','both')->first();
        if(!empty($user))
            $userAddress = Address::where('user_id',$user->id)->where('is_default',1)->first();
        else
            $userAddress = GuestUserData::where('device_id',$request->device_id)->select('city','country_id')->first();

        // dd($userAddress);
        $ship['local_shipping'] = $ship['icarry_shipping'] = [];
        $ship['fedex_shipping'] = NULL;
        if($product->item_type == 'product' || $product->item_type == 'giveaway'){

            $product_dimension_details = DB::table('intenational_shipping_details')->where('product_id', $product->parent_id > 0 ? $product->parent_id : $product->id)->first();
            if($singleItemMaxWidth < $product_dimension_details->box_width) {
                $singleItemMaxWidth = $product_dimension_details->box_width;
                $singleItemMaxLength = $product_dimension_details->box_length;
                $singleItemMaxHeight = $product_dimension_details->box_height;
                $singleItemMaxUnit = $product_dimension_details->units;
                // $singleItemMaxWeight = $product_dimension_details->weight;
                // $singleItemMaxWeightUnit = $product_dimension_details->weight_unit;
            }
    
            $totalProWeight = $request->quantity * $product_dimension_details->weight;
            $product_shipping_days = (isset($product->shippingPolicy) && isset($product->shippingPolicy->days)) ? $product->shippingPolicy->days : 0;
            $max_shipping_days = ($max_shipping_days < $product_shipping_days) ? $product_shipping_days : $max_shipping_days;

            $user_country_id = isset($request->country_id) ? $request->country_id : (isset($userAddress->country_id) ? $userAddress->country_id : '');
            // dd($user_country_id);
            $userCountryCode = Country::where('id', $user_country_id ?? '117')->value('sortname');

            if(!empty($user->city)){
                $userCity = City::where('city_id',$user->city)->value('city_name');
            }else{
                $userCity = $userAddress->city ?? 'Kuwait City';
            }
           
            $userZipCode = !empty($request->zip_code) ? $request->zip_code : $userAddress->zip_code ?? '99999';
            if(isset($user_country_id) && $user_country_id == 117 && isset($vendorAddress->country_id) && $vendorAddress->country_id == 117)
            {
                $shippingMethods = ['economic', 'standard', 'express', 'free'];
                
                foreach ($shippingMethods as $method) {
                    $key = $method . '_shipping_is_applied';
                    $overKey = $method . '_shipping';
                    // $overKey = $method . '_shipping_over';
                    if (Setting::getValueByKey($key) == 'on') {
                        $ship['local_shipping'][] = Setting::getDataByKey($overKey)->toArray() + ['vendor_id' => $vendor->id];
                    }
                }
            }else{
                if($totalProWeight < 1) {
                    $ship['fedex_shipping'] = NULL;
                    // $ship['fedex_shipping'] = 'This vendor does not do international shipping';
                }
                else {
                    // $userCountry = Country::where('id', $request->country_id ?? '117')->first('sortname');
                    $ship['fedex_shipping'] = self::fedexRate($request->quantity, 'kg', $totalProWeight, $product->discount_price, 'fedexRate', $userZipCode, $userCountryCode, $userCity, $vendorAddress->zip_code ?? '99999', $vendor->country->sortname ?? 'KW', $max_shipping_days);
                }
                // dd($totalProWeight);
            }
            // $ship['icarry_shipping'] = Helper::iCarryGetRateApi('Test Location', 'Hawally');
    
            $icarry_shipping = Helper::iCarryGetRateApi($locationName, $request->address, $userCountryCode, $request->city ?? $userCity, $userZipCode, $totalProWeight, $singleItemMaxLength, $singleItemMaxWidth, $singleItemMaxHeight, $totalProWeight, $singleItemMaxUnit);
            // $ship['icarry_shipping'] = Helper::iCarryGetRateApi('Test Location', $request->address, $userCountryCode, $request->city, $request->zip_code, $totalProWeight, $singleItemMaxLength, $singleItemMaxWidth, $singleItemMaxHeight, $totalProWeight, $singleItemMaxUnit);
            if (is_array($icarry_shipping)) {
                $ship['icarry_shipping'] = $icarry_shipping;
            } else {
                $ship['icarry_shipping'] = [];
            }
        }

        $setting = Setting::getAllSettingData();
        $fedex_commision = $setting['fedex_commision'];
        $icarry_commision = $setting['icarry_commision'];
            
        $amount = number_format(array_sum($shippingAmount),3);
        $subTotal = str_replace(',', '', $sum);
        return response()->json(['status' => true, 'message' => "Success", 'subtotal' => $subTotal, 'shipping' => $amount, 'shipping_type' => $ship,'fedex_commision' => $fedex_commision,'icarry_commision' => $icarry_commision, 'total' => ($sum+$amount), 'discount' => 0,'vendor_country_id' => $productVendor->country_id,'return_data'=>$returnData,'prodcut_data' => $product,'local_shipping' => $local_shipping], 200);
        // return response()->json(['status' => true, 'message' => "Success", 'subtotal' => number_format($subTotal,3), 'shipping' => $amount, 'shipping_type' => $ship,'fedex_commision' => $fedex_commision,'icarry_commision' => $icarry_commision, 'total' => ($sum+$amount), 'discount' => 0,'vendor_country_id' => $productVendor->country_id,'return_data'=>$returnData,'prodcut_data' => $product,'local_shipping' => $local_shipping], 200);
    }

    /**
     * add product to the cart api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'product_id' => 'required',
                'quantity' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all()), 'subtotal' => 0,  'cart' => []], 200);
            }
            $varint = '';
            if ($request->quantity <= 0) {
                return response()->json(['status' => false, 'message' => 'please select quantity', 'subtotal' => $sum, 'cart' => $userCart]);
            }

            // $userid = Auth::user()->token()->user_id;
            $user = auth()->guard('api')->user();
            // dd($user);
            $product = Product::where('id', $request->product_id)->first();
            
            if (empty($product)) {
                return response()->json(['status' => false, 'message' => "product not found", 'subtotal' => 0,  'cart' => []], 200);
            }
            
            if ($product->in_stock == 0) {
                return response()->json(['status' => false, 'message' => "product is out of stock", 'subtotal' => 0,  'cart' => []], 200);
            }
            
            if($product->product_type == 'variants'){
                $validator = Validator::make($request->all(), [
                    'variation' => 'required|exists:products_variants,id',
                ]);
                
                if ($validator->fails()) {
                    return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all()), 'subtotal' => 0,  'cart' => []], 200);
                }
            }
            if($product->product_type == 'booking'){
                $validator = Validator::make($request->all(), [
                    'start_date' => 'required|date_format:Y-m-d',
                    'time_sloat' => 'required',
                    'sloat_end_time' => 'required',
                ]);
                
                if ($validator->fails()) {
                    return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all()), 'subtotal' => 0,  'cart' => []], 200);
                } 
            }
            if (!empty($user)) {
                $userid = $user->id;
                if ($product->product_type == 'variants') {
                    $varint = ProductVariants::where('id', $request->variation)->first();
                    $cart = Cart::where('product_id', $varint->p_id)->where('user_id', $userid)->first();
                    if ($varint) {
                        if (!empty($cart) && $cart->variation == $request->variation) {
                            $q = (int)$cart->quantity;
                            $quant = $q + $request->quantity;
                            $price = $quant * $varint->variant_price;
                            $cart_added = Cart::where('id', $cart->id)->update([
                                "quantity"          => $quant,
                                'product_id'        => $varint->p_id,
                                "vendor_id"         => $product->vendor_id,
                                "price"             => $price,
                            ]);
                            
                        } else {
                            $quantity = $request->quantity;
                            $varint->variant_price = number_format($varint->variant_price,3);
                            $price = $quantity * $varint->variant_price;
                            
                            $cart_added = Cart::create([
                                'user_id'             => $userid,
                                'product_id'          => $varint->p_id,
                                'quantity'            => $request->quantity,
                                'variation'           => $request->variation,
                                "price"               => $price,
                                "vendor_id"           => $product->vendor_id,
                                "variation"           => $request->variation,
                                "start_date"          => $request->start_date,
                                "sloat"               => $request->time_sloat,
                                "sloat_end_time"               => $request->sloat_end_time,
                            ]);
                        }
                    }
                } else {
                    $cart = Cart::where('product_id', $request->product_id)->where('user_id', $userid)->first();
                    // dd($cart);
                    
                    // $product = Product::where('id', $request->product_id)->first();
                    // if ($product->in_stock <= $cart) {
                    // return response()->json(['status' => false, 'message' => "product is out of stock", 'subtotal' => 0,  'cart' => []], 200);
                    // }
                    if (!empty($cart) && ($product->product_type != 'variants')) {
                        if($product->product_type == 'booking'){
                            $cartSloat = Cart::where('product_id', $request->product_id)->where('start_date', $request->start_date)->where('sloat', $request->time_sloat)->where('sloat_end_time', $request->sloat_end_time)->where('user_id', $userid)->first();
                            if($cartSloat){
                                return response()->json(['status' => false, 'message' => "Selected sloat already added to cart", 'subtotal' => 0,  'cart' => []], 200);
                            }else{
                                
                                $quant = $request->quantity;
                                $product->discount_price = number_format($product->discount_price,3);
                                $price = $quant * $product->discount_price;
                                Cart::create([
                                    'user_id'             => $userid,
                                    'product_id'          => $request->product_id,
                                    'quantity'            => $request->quantity,
                                    'variation'           => null,
                                    'price'               => $price,
                                    'vendor_id'           => $product->vendor_id,
                                    'start_date'          => $request->start_date,
                                    'sloat'               => $request->time_sloat,
                                    "sloat_end_time"      => $request->sloat_end_time,
                                ]);
                            }
                        }else{
                            $q = (int)$cart->quantity;
                            $quant = $q + $request->quantity;
                            $product->discount_price = number_format($product->discount_price,3);
                            $price = $quant * $product->discount_price;
                            // dd($product->in_stock);
                            if($product->in_stock == -1){
                                $cart_added = Cart::where('id', $cart->id)->update([
                                    "quantity" => $quant,
                                    "price" => $price
                                ]);
                                
                                return response()->json(['status' => true, 'message' => 'Added to cart', 'subtotal' => $price, 'cart' => $cart]);  
                            }elseif($product->in_stock >= $quant) {
                                $cart_added = Cart::where('id', $cart->id)->update([
                                    "quantity" => $quant,
                                    "price" => $price
                                ]);
                                
                                return response()->json(['status' => true, 'message' => 'Added to cart', 'subtotal' => $price, 'cart' => $cart]);
                            } else {
                                return response()->json(['status' => false, 'message' => 'product out of stock', 'subtotal' => 0, 'cart' => []]);
                            }
                        }
                    }else{
                        // if cart is empty then this is the first product
                        $quantity = $request->quantity;
                        $product->discount_price = number_format($product->discount_price,3);
                        $price = $quantity * $product->discount_price;
                        $cart_added = Cart::create([
                            'user_id'             => $userid,
                            'product_id'          => $request->product_id,
                            'quantity'            => $request->quantity,
                            'variation'           => $request->variation,
                            'price'               => $price,
                            'vendor_id'           => $product->vendor_id,
                            'start_date'          => $request->start_date,
                            'sloat'               => $request->time_sloat,
                            "sloat_end_time"               => $request->sloat_end_time,
                        ]);
                    }
                }

                $userCart = Cart::where('user_id', $userid)->get();
                $sum = Cart::where('user_id', $userid)->sum('price');
                

                foreach ($userCart as $key => $value) {
                    $userCart[$key]['variation'] =  json_decode($value->variation);
                }



                return response()->json(['status' => true, 'message' => 'Added to cart', 'subtotal' => $sum, 'cart' => $userCart]);

            } elseif (!empty($request->device_id)) {

                $guestCart = GuestUserData::where([['device_id', $request->device_id], ['product_id', $request->product_id], ['type', 'cart']])->first();
                $product = Product::where('id', $request->product_id)->first();

                if (empty($product)) {
                    return response()->json(['status' => false, 'message' => "product not found", 'subtotal' => 0,  'cart' => []], 200);
                }

                if ($product->product_type == 'variants') {

                    $varint = ProductVariants::where('id', $request->variation)->first();

                    $guestCart = GuestUserData::where([['device_id', $request->device_id], ['product_id', $varint->p_id], ['type', 'cart']])->first();

                    if (!empty($guestCart) && ($guestCart->variation == $request->variation)) {

                        $prevqty = $guestCart->quantity;
                        $newqty = $prevqty + $request->quantity;
                        $total_amount = $newqty * $varint->variant_price;

                        if($product->in_stock == -1){
                            $guestCart->update([
                                'quantity'      => $newqty,
                                'product_id'    => $varint->p_id,
                                'price'         => $total_amount,
                            ]);
                            $guestCart->save();

                            return response()->json(['status' => true, 'message' => 'Added to cart', 'subtotal' => $total_amount, 'cart' => $guestCart]);
                        }elseif ($varint->variant_stock >= $newqty) {
                            $guestCart->update([
                                'quantity'      => $newqty,
                                'product_id'    => $varint->p_id,
                                'price'         => $total_amount,
                            ]);
                            $guestCart->save();

                            return response()->json(['status' => true, 'message' => 'Added to cart', 'subtotal' => $total_amount, 'cart' => $guestCart]);
                        } else {
                            return response()->json(['status' => false, 'message' => 'product out of stock', 'subtotal' => 0, 'cart' => []]);
                        }

                    } else {

                        $total_amount = $request->quantity * $varint->variant_price;
                        $guestCart = GuestUserData::create([
                            'device_id'     => $request->device_id,
                            'type'          => 'cart',
                            'quantity'      => $request->quantity,
                            'product_id'    => $varint->p_id,
                            "vendor_id"     => $product->vendor_id,
                            'price'         => $total_amount,
                            'variation'     => $request->variation,
                            "start_date"    => $request->start_date,
                            "sloat"         => $request->time_sloat,
                            "sloat_end_time" => $request->sloat_end_time,
                        ]);

                        return response()->json(['status' => true, 'message' => 'Added to cart', 'subtotal' => $total_amount, 'cart' => $guestCart]);
                    }
                }

                if (!empty($guestCart) && $product->product_type != 'variants') {

                    $prevqty = $guestCart->quantity;
                    $newqty = $prevqty + $request->quantity;
                    $product->discount_price = number_format($product->discount_price,3);
                    $total_amount = $newqty * $product->discount_price;

                    if($product->in_stock == -1){
                        $guestCart->update([
                            'quantity'      => $newqty,
                            'price'         => $total_amount,
                        ]);
                        $guestCart->save();
                        return response()->json(['status' => true, 'message' => 'Added to cart', 'subtotal' => $total_amount, 'cart' => $guestCart]);

                    }elseif ($product->in_stock >= $newqty) {
                        $guestCart->update([
                            'quantity'      => $newqty,
                            'price'         => $total_amount,
                        ]);
                        $guestCart->save();
                        return response()->json(['status' => true, 'message' => 'Added to cart', 'subtotal' => $total_amount, 'cart' => $guestCart]);
                    } else {
                        return response()->json(['status' => false, 'message' => 'product out of stock', 'subtotal' => 0, 'cart' => []]);
                    }
                } else {
                    $product->discount_price = number_format($product->discount_price,3);
                    $total_amount = $request->quantity * $product->discount_price;
                    $guestCart = GuestUserData::create([

                        'device_id'     => $request->device_id,
                        'type'          => 'cart',
                        'quantity'      =>  $request->quantity,
                        'product_id'    =>  $request->product_id,
                        "vendor_id"     => $product->vendor_id,
                        'price'         => $total_amount,
                        'type'          => 'cart',
                        'variation'     => $request->variation,
                        "start_date"    => $request->start_date,
                        "sloat"         => $request->time_sloat,
                        "sloat_end_time"               => $request->sloat_end_time,

                    ]);

                    return response()->json(['status' => true, 'message' => 'added to cart successfully', 'subtotal' => $total_amount, 'cart' => $guestCart]);
                }
            } else {
                return response()->json(['status' => false, 'message' => 'user not found', 'subtotal' => 0, 'cart' => []], 200);
            }
        } catch (\Exception $th) {
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
            // return response()->json(['status' => false, "message" => 'At Line number: '.$th->getLine().', '.$th->getMessage(), 'subtotal' => 0, 'cart' => []], 400);
        
        }
    }

    /**
     * update cart product quantity api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function qtyupdate(Request $request)
    {
        $user = auth()->guard('api')->user();
        $productArray = explode(",",$request->product_id);
        $quaArray = explode(",",$request->qty);
      
        if (!empty($user)) {
            //update login user's cart product quantity 
            $userid = $user->id;

            foreach($productArray as $key => $productItem){      
                $cart = Cart::where([['user_id', $userid], ['product_id', $productItem]])->first();
                if (empty($cart)) {
                    return response()->json(['status' => false, 'message' => 'cart data not found']);
                }
                $product = Product::where('id', $cart->product_id)->first();
                if (empty($product)) {
                    return response()->json(['status' => false, 'message' => 'product not found']);
                }

                //product type is variants
                if ($product->product_type == 'variants') {
                    $cartdata = Cart::where([['user_id', $userid], ['product_id', $productItem], ['variation', $cart->variation]])->first();
                    if (!empty($cartdata)) {
                        $productVariation = ProductVariants::where('id', $cartdata->variation)->first();
                        $qty = $quaArray[$key] ?? '1';
                        $price = $qty * $productVariation->variant_price;
                        $cartupdate = Cart::where('id', $cartdata->id)->update([
                            'quantity' =>  $qty,
                            'price' => $price,

                        ]);
                        $newqty = Cart::where('id', $cartdata->id)->first();
                        // return response()->json(['status' => true, 'message' => 'quantity updated proid:' . $cartdata->product_id . ' qty' . $newqty->quantity]);
                    } 
                    // else {
                    //     return response()->json(['status' => false, 'message' => 'data not found']);
                    // }
                } else {
                    $cartdata = Cart::where([['user_id', $userid], ['product_id', $productItem]])->first();
                    if (!empty($cartdata)) {
                        $qty = $quaArray[$key] ?? '1';
                        $price = $qty * $product->discount_price;
                        $cartupdate = Cart::where('id', $cartdata->id)->update([
                            'quantity' =>  $qty,
                            'price' => $price,

                        ]);
                        $newqty = Cart::where('id', $cartdata->id)->first();
                        $msg = 'Quantity Updated Successfully.';
                        // 'Quantity Updated Successfully. proid:' . $cartdata->product_id . ' qty ' . $newqty->quantity
                        // return response()->json(['status' => true, 'message' => $msg]);
                    } 
                    // else {
                    //     return response()->json(['status' => false, 'message' => 'data not found']);
                    // }
                }
                
            }
            return response()->json(['status' => true, 'message' => 'Cart Updated Successfully.']);
        } elseif ($request->device_id) {
            // without login update cart product quantity 
            foreach($productArray as $key => $productItem){    

            $cart = GuestUserData::where([['device_id', $request->device_id], ['product_id', $productItem]])->first();
            if (empty($cart)) {
                return response()->json(['status' => false, 'message' => 'cart data not found']);
            }
            $product = Product::where('id', $cart->product_id)->first();
            if (empty($product)) {
                return response()->json(['status' => false, 'message' => 'product not found']);
            }
            if ($product->product_type == 'variants') {
                $cartdata = GuestUserData::where([['device_id', $request->device_id], ['product_id', $productItem], ['variation', $cart->variation]])->first();
                if (!empty($cartdata)) {
                    $productVariation = ProductVariants::where('id', $cart->variation)->first();
                    $qty = $quaArray[$key] ?? '1';
                    $price = $qty * $productVariation->variant_price;
                    $cartupdate = GuestUserData::where('id', $cart->id)->update([
                        'quantity' =>  $qty,
                        'price' => $price,

                    ]);
                    // return response()->json(['status' => true, 'message' => 'quantity updated']);
                } 
                // else {
                //     return response()->json(['status' => false, 'message' => 'data not found']);
                // }
            } else {
                $cartdata = GuestUserData::where([['device_id', $request->device_id], ['product_id', $productItem]])->first();
                if (!empty($cartdata)) {
                    $qty = $quaArray[$key] ?? '1';
                    $price = $qty * $product->s_price;
                    $cartupdate = GuestUserData::where('id', $cart->id)->update([
                        'quantity' =>  $qty,
                        'price' => $price,

                    ]);
                    // return response()->json(['status' => true, 'message' => 'quantity updated']);
                }
                //  else {
                //     return response()->json(['status' => false, 'message' => 'data not found']);
                // }
            }

        }
        return response()->json(['status' => true, 'message' => 'Cart Updated Successfully.']);
        } else {
            return response()->json(['status' => false, 'message' => 'user not found']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function update(Request $request, $id)
    {
        //
    }


    /**
     * Remove the specific product from cart list.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function destroy(Request $request)
    {
        $user = auth()->guard('api')->user();
        $validator = Validator::make($request->all(), [
            'product_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        if (!empty($user)) {
            //with login user
            $userid = $user->id;
            $cart = Cart::where([['user_id', $userid], ['product_id', $request->product_id]])->first();
            if (!empty($cart)) {
                $cart->delete();
                return response()->json(['status' => true, 'message' => "Removed Successfully"], 200);
            } else {
                return response()->json(['status' => false, 'message' => "cart not found"], 200);
            }
        } elseif ($request->device_id) {
            //without login user
            GuestUserData::where([['device_id', $request->device_id], ['product_id', $request->product_id]])->delete();
            return response()->json(['status' => true, 'message' => "Removed Successfully"], 200);
        } else {
            return response()->json(['status' => false, 'message' => "please enter device id or auth token"], 200);
        }
    }

    public static function fedexRate($quantity,$weight_unit,$weight,$price,$key, $userZip, $user_country_name, $user_city, $vendorZip, $vendor_country_name, $shipping_days){
        $weightUnit = '';
        if($weight_unit == 'kg')
            $weightUnit = 'KG';

        if($weight_unit == 'lb')
            $weightUnit = 'LB';

        if($weight_unit == 'gram') {
            $weightUnit = 'KG';
            $weight = $weight/1000;
        }
        // dd(Carbon::now()->addDays($shipping_days)->format('Y-m-d'));
       
        // $productDetails = Product::where('id',$productId)->first();
        // $vendorProduct = User::where('id',$productDetails->vendor_id)->first();
        // $vendorCountry = Country::where('id',$vendorProduct->country_id)->first();
        // $userCountry = Country::where('id',$country_id)->first();
        // $shippingDays = ShippingPolicy::where('id',$productDetails->shipping_policy_desc)->first();
        // $addDays = $shippingDays->days ?? 0;

        $curl = curl_init();

        $result = '{
            "accountNumber": {
              "value": "202467159"
            },
            "rateRequestControlParameters": {
                "returnTransitTimes": true,
                "servicesNeededOnRateFailure": true,
                "variableOptions": "FREIGHT_GUARANTEE",
                "rateSortOrder": "SERVICENAMETRADITIONAL"
            },
            "requestedShipment": {
              "shipper": {
                "address": {
                  "postalCode": "'.$vendorZip.'",
                  "countryCode": "'.$vendor_country_name.'"
                }
              },
              "recipient": {
                "address": {
                  "city": "'.$user_city.'",  
                  "postalCode": "'.$userZip.'",
                  "countryCode": "'.$user_country_name.'"
                }
              },
              "shipDateStamp": "'.Carbon::now()->addDays($shipping_days)->format('Y-m-d').'",
              "pickupType": "DROPOFF_AT_FEDEX_LOCATION",
              "rateRequestType": [
                "ACCOUNT"
              ],
              "customsClearanceDetail": {
                "dutiesPayment": {
                  "paymentType": "SENDER",
                  "payor": {
                    "responsibleParty": null
                  }
                },
                "commodities": [
                    {
                        "description": "Camera",
                        "quantity": '.$quantity.',
                        "quantityUnits": "PCS",
                        "weight": {
                            "units": "'.$weightUnit.'",
                            "value": "'.$weight.'"
                        },
                        "customsValue": {
                            "amount": "'.$price.'",
                            "currency": "KUD"
                        }
                    }
                    ]
                },
                "packagingType": "YOUR_PACKAGING",
                "requestedPackageLineItems": [
                    {
                    "weight": {
                        "units": "'.$weightUnit.'",
                        "value": "'.$weight.'"
                    }
                    }
                ]
            }
        }';
        // dd($result);
        curl_setopt_array($curl, array(
        //   CURLOPT_URL => 'https://developer.fedex.com/api/en-in/catalog/rate/v1/rate/v1/rates/quotes',
          CURLOPT_URL => 'https://apis.fedex.com/rate/v1/rates/quotes',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => $result,
          CURLOPT_HTTPHEADER => array(
            'Accept: application/json',
            'x-locale: en_US',
            'Content-Type: application/json',
            'Authorization: Bearer '.Helper::fedexAcessToken($key),
            'Cookie: _abck=AAFBD6F2CEE00680B108BA88ACF04229~-1~YAAQPKgRYCQBu6qNAQAAs+5/ygt8ist9CdHonRjP2HiM3vveQFGkiyawKpDkbLQLXYLWt5nlPGoNV4R2ozHWEpVC1yR04ndxEiG+aC4kafx92h40afAI/bmQBg7u7UcTKwsfEadI+bI9RlszDhBSW7ELzpb76d1k+WSCYWaP8PjuYmDAOB0hWTdatB4fg6c7InjPfTU2HQb0tpiZe4oxwN01d6RCl29WbltNGcsL8YFizlTlrG331VeqAqfIEh2afZ7I/FtSrqTRAIUwpLBzzdbIJk7AetaYoRIwKL3mMeGvsXcow4Bw9VNhIyLqxRMrzXqH8AKtVo5rVc7Ir3NT6vfeF0aJEAoC8qwO8rydAN512603OCgiUntUcGHX2oMLEdEEYHML~-1~-1~-1; aemserver=PROD-P-dotcom; ak_bmsc=BF0D4DAE38B6AA885817B08972514F38~000000000000000000000000000000~YAAQjM8uF6AQdpiNAQAADWkJyxaYARrI5tficM0CH3m7iNwx8qzFaJZ9cDCI1tQTd2r6iTtccTOXBO0nOA2eLE734QJm9DpYLeRAVJxphBkHsjx7lWwxb6uAohA05WOA78mBZrIKSg7QARTPqRa+Gt+K4Yvl0wYBsVvM455zegt9tixn9GinrQ6MA4KYfOg8K9bf/4QXX7EfStIBTCp675dyZrF/Boa9ETmeXoejzikVPw9QBbjL1pqyoWbDH661CnqKCAvH9anD5nGBVmY03a0Mmsh/B4Tr4PyBhM+HY1noe3vrj+i2UUYMoL+/PF6wj2knI0eT4Xgp/8IHnUnc5ed1vyQeW0EUuOLOoLntUSA5BGjyHKkVpO44MSI=; bm_sv=4C437AA959CE7D72CE0A1E27A4317C88~YAAQjM8uF4YLfpiNAQAAWgA/yxbbULJifuaXTbhB+FqLdemuP/Fcbxd5u98gtkGT0/lPWKVXwU1PCk1T9+NEHyY4B+lqpwUA+CiYi4Nah4nUE4d7EflZ4TKcEyVELZtopURa7MEu/z2EvNOTkZGL7PZOT3UwtUEYHGRBu7tyVzytR/Nq5nnJ5UMWOjVhvKlouBuOyuYHgO/uKER2ZCsFfqRh5fe1yM7Bz89k41xGB2yWt973lJy0lcrkZodrz+4=~1; bm_sz=8E54E602D114286CC8629FC0C3E7CCE2~YAAQPKgRYCYBu6qNAQAAs+5/yhbJBX7rS/HEYKG7uj3wVyGZsOk1YeY9FSL43inN68h5/3BAO5b+80sttGYre6h14IG6uodgLKK+zzYZ8CtkvGWlg/Z0UKq+J0C1Wr4nePIDTQ/DonCUuHsx6Z5EmV9pHxug0jhKMYsWX00SA7KwHvOVoL7F3gv/3DDNd/dpLanQvwIATD67Ffeejhnlz7KqoskxNXmAZJrMl9ukPCZzdzOSwERf5sn9bE2vaghnxqvn+cFF2yw/CKyP5qpVyJceKRBzSJAa5bLc0kXMC7d3N6ptQcC84drooD1CH69eiR0xpZHthBsGMvcNFg==~4338227~4474163; fdx_cbid=29704539641697794242016220135671; level=test; siteDC=wtc'
          ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        $responseArray = json_decode($response, true);

        if ($responseArray !== null) {
            return $responseArray;
        } else {
            return "Error decoding JSON response.";
        }
    }
}