<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;
use App\Models\GuestUserData;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\ProductAttribute;
use App\Http\Traits\CurrencyTrait;
use App\Models\ProductVariants;
use App\Models\Cart;
use Illuminate\Support\Facades\Mail;
use App\Models\Mails;
use App\Mail\Mailtemp;
use App\Models\UserOtp;
use App\Models\Address;
use App\Models\Country;
use App\Models\User;
use App\Models\InternationShippingDetail;
use App\Models\Reviews;
use Validator;
use Auth;
use Carbon\Carbon;
use App\Helper\Helper;

class WishlistApiController extends Controller
{

    use CurrencyTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
        $user = auth()->guard('api')->user();
        // dd($user);
        
        $currency_code = 'KWD';
        $max_shipping_days = 0;
        
        if (!empty($user)) {
            $userid = $user->id;
           
            $wishlist = Wishlist::select('product_id', 'user_id')->where('user_id', $userid)->get();
            $currency_code = isset($request->currency_code) ? $request->currency_code : (isset($user->currency) ? $user->currency : 'KWD');
        } elseif (!empty($request->device_id)) {
            $wishlist = GuestUserData::select('device_id', 'product_id')->where([['device_id', $request->device_id], ['type', 'wishlist']])->get();
        }
        $products = [];
        
        if (!empty($wishlist) && count($wishlist) > 0) {
            
            foreach ($wishlist as $key => $val) {

                $product = Product::where('id', $val->product_id)->first();
                if(!empty($product)){
                // dd($product);

                if (!empty($product)) {
                    $data = [];
                    $gallery = json_decode($product->gallery_image);
                    if (!empty($gallery)) {
                        foreach ($gallery as $key1 => $value) {
                            $value1 = url('products/gallery/' . $value);
                            $data[] = $value1;
                        }
                        $product['gallery_image'] = $data;
                    }else{
                        $product['gallery_image'] = [];
                    }

                    $add_to_cart = Product::where('id', $product->id)->first();
                    $addCart = User::where('id', $add_to_cart->vendor_id)->first();
                    if(isset($addCart->vendor_type) && $addCart->vendor_type == 'advertisement')
                    {
                        $product['add_to_cart'] = false;
                    }else{
                        $product['add_to_cart'] = true;
                    }


                    $product['featured_image'] = isset($product->featured_image) ? url('products/feature/' . $product->featured_image) : '';

                    $product['s_price'] = number_format($product->s_price,2); //round($s_price);                   

                    //cart & wishlist
                    if (isset($userid)) {

                        $Cart =    Cart::where('user_id', $userid)->where('product_id', $product->id)->first();
                        if (!empty($Cart)) {
                            $product['in_cart'] = true;
                        } else {
                            $product['in_cart'] = false;
                        }
                        $wishlistcheck = Wishlist::where('user_id', $userid)->where('product_id', $product->id)->first();
                        if (!empty($wishlistcheck)) {
                            $product['in_wishlist'] = true;
                        } else {
                            $product['in_wishlist'] = false;
                        }
                    } else {
                        $product['in_cart'] = false;
                        $product['in_wishlist'] = false;
                    }
                    // currency 
                    if (!empty($currency_code)) {
                        $currency = $this->currencyFetch($currency_code);
                        $product['currency_sign'] = $currency['sign'] ?? '';
                        $product['currency_code'] = $currency['code'] ?? '';
                    }

                    if(($product->s_price > 0) || ($product->p_price > 0)){
                        $valuePrice = $product->p_price <= 0 ? 1 : $product->p_price;
                        $discount = ($product->s_price * 100) / $valuePrice;
                        // $discount = ($val->p_price * 100) / $val->s_price;
                        $discount = 100 - $discount;
                    }
                    $product['discount_percentage'] = isset($discount) ? $discount.'%' : '0%';
                    // $product['discount_percentage'] = isset($discount) ? round($discount).'%' : '0%';
                    // dd($product['discount_percentage']);

                    $productAttributesdata = ProductAttribute::where('product_id', $product->id)->get();
                    if (count($productAttributesdata) > 0) {
                        $productAttributes = ProductAttribute::where('product_id', $product->id)->groupBy('attr_id')->pluck('attr_id');
                        $attr_data = [];
                        foreach ($productAttributes as $attr_key => $attr_val) {
                            $attr = Attribute::select('id', 'slug')->where('id', $attr_val)->first();
                            if(!empty($attr)){
                                $attr_name['id'] = $attr->id;
                                $attr_name['name'] = $attr->slug;
                                $attr_data[] = $attr_name;
                            }
                        }
                        if (!empty($attr_data)) {
                            foreach ($attr_data as $data_key => $data_value) {
                                $proattragain = ProductAttribute::where([['attr_id', $data_value['id']], ['product_id', $product->id]])->pluck('attr_value_id');
                                $attrval = [];
                                foreach ($proattragain as $attr_value_id) {
                                    $attr_value = AttributeValue::where('id', $attr_value_id)->first();
                                    $attrval[] = $attr_value->slug;
                                }
                                $attr_data[$data_key]['values'] = $attrval;
                            }
                        }
                        $product['attributes'] = $attr_data;
                    } else {
                        $product['attributes'] = [];
                    }

                    $averageRating = 0;
                    $ratings = Reviews::where('product_id', $product->id)->pluck('rating_number');
                    $ratingCount = $ratings->count();
                    
                    if ($ratingCount > 0) {
                        $totalRating = $ratings->sum();
                        $averageRating = $totalRating / $ratingCount;
                    }
                    
                    $product['rating'] = round($averageRating);

                    //Product variants
                    $productVariants = ProductVariants::select('parent_id', 'p_id', 'variant_value', 'variant_sku', 'variant_price', 'variant_stock', 'variant_images')->where('parent_id', $product->id)->get();

                    if (count($productVariants) > 0) {
                        $arr_attr = [];
                        $variants_img = [];
                        foreach ($productVariants as $v_k => $v_val) {
                            foreach (json_decode($v_val->variant_value) as $key_var =>   $val_var) {
                                $attrval = AttributeValue::where('id', $val_var)->first();
                                $arr_attr[$key_var]['key'] = $attrval->attr_value_name;
                                $arr_attr[$key_var]['value'] = $val_var;
                                $productVariants[$v_k]['variant_value'] = $arr_attr;
                            }
                            if (!empty($v_val->variant_images)) {
                                foreach (json_decode($v_val->variant_images) as $key_var_img =>   $val_var_img) {
                                    $variants_img[] = url('products/gallery/' . $val_var_img);
                                    $productVariants[$v_k]['variant_images'] = $variants_img;
                                }
                            }
                        }

                        $product['variants'] = $productVariants;
                    } else {
                        $product['variants'] = [];
                    }
                }

                if(!empty($userid)){
                    $userAddress = Address::where('user_id',$user->id)->where('address_type','both')->orderBy('created_at','desc')->first();
                }else{
                    $userAddress = GuestUserData::where('device_id',$request->device_id)->first();
                }

                // dd($userAddress);
                $product['shipping_date'] = '';
                $product['lowestDeliveryPrice'] = '';
        
                $proVendor = User::where('id',$product->vendor_id)->first();
                $internationSippingDetails = InternationShippingDetail::where('product_id',$product->id)->first();
                // $vendorState = State::where('state_id',$proVendor->state_id)->first();
                // $vendorAddress = Address::where('user_id',$proVendor->id)->orderBy('created_at','desc')->first();
                $productDimenstion = InternationShippingDetail::where('product_id',$product->id)->first();
                // dd($productDimenstion);

                $product_shipping_days = (isset($product->shippingPolicy) && isset($product->shippingPolicy->days)) ? $product->shippingPolicy->days : 0;
                $max_shipping_days = ($max_shipping_days < $product_shipping_days) ? $product_shipping_days : $max_shipping_days;
                
                $localShippinDate = Carbon::now()->addDays($max_shipping_days)->format('Y-m-d');
    
                // $user_country_id = isset($country_id) ? $country_id : (isset($user->country_id) ? $user->country_id : '');
                // if(isset($user_country_id) && $user_country_id == 117 && isset($proVendor->country_id) && $proVendor->country_id == 117)
                // {
                //     // $shippingMethods = ['economic', 'standard', 'express', 'free'];
                    
                //     // foreach ($shippingMethods as $method) {
                //     //     $keyType = $method . '_shipping_is_applied';
                //     //     $overKey = $method . '_shipping_over';
                        
                //     //     if (Setting::getValueByKey($keyType) == 'on') {
                //     //         $product_Shipping = Setting::getDataByKey($overKey)->toArray() + ['vendor_id' => $proVendor->id];

                //     //         $shippingPrice = $product_Shipping['value']; 
                            
                //     //         // Check if this shipping method has a lower price than the current lowest price
                //     //         if (empty($product['lowestDeliveryPrice']) || $shippingPrice < $product['lowestDeliveryPrice']) {
                //     //             $product['lowestDeliveryPrice'] = $shippingPrice;
                //     //             $product['shipping_date'] = $now;
                //     //         }
                //     //     }
                //     // }

                //         $icarry_rate = Helper::iCarryGetRateApi('Test Location', 'Hawally');
                //         $data = $icarry_rate;
                //         $icarryRate = 0;
                //         $shippingDate = null;

                //         foreach ($data as $method) {
                            
                //             $rate = $method['Rate'] ?? 0;
                //             $transitDays = $method['MethodName'] ?? 0;
                //             $name = $method['Name'] ?? 'Unknown Carrier';
                            
                //             if ($rate || $icarryRate < $rate) {
                //                 $icarryRate = $rate;
                //                 $shippingDate = $transitDays;
                //             }
                //         }

                //         // if($fedexPrice < $icarryRate){
                //         $product['lowestDeliveryPrice'] = $fedexPrice;
                //         $product['shipping_date'] = $fedexDate;
                //         // }else{
                //         //     $product['lowestDeliveryPrice'] = $icarryRate;
                //         //     $product['shipping_date'] = $shippingDate;
                //         // }
                // }else{
                //     if(empty($product->weight)){
                //         $product['shipping_date'] = 'No Internation Shipping Available';
                //     }
                //     $userZipCode = $zipCode ?? '99999';
                //     $userCountry = Country::where('id', $country_id ?? '117')->first('sortname');
                //     $fedex_shipping_rate = Helper::fedexRate(1, 'kg', $product->weight, $product->s_price, 'fedexRate', $userZipCode, $userCountry->sortname, $proVendor->zip_code ?? '99999', $proVendor->country->sortname ?? 'KW', $max_shipping_days);
                //     // dd($fedex_shipping_rate);
                //     if(isset($fedex_shipping_rate['output'])){
                //         foreach ($fedex_shipping_rate['output']['rateReplyDetails'] as $serviceDetail) {
                //             $deliveryPrice = $serviceDetail['ratedShipmentDetails'][0]['totalNetCharge'];
                //             if (isset($serviceDetail['commit']['dateDetail'])) {
                //                 $deliveryDate = $serviceDetail['commit']['dateDetail']['dayFormat'];
                //             } else {
                //                 $deliveryDate = 'N/A';
                //             }
                //             // Check if delivery date is available
                //             if (isset($deliveryPrice)) {
                //                 if(empty($product['lowestDeliveryPrice']) || $deliveryPrice < $product['lowestDeliveryPrice']) {
                //                     $product['shipping_date'] = $deliveryDate;
                //                     // $fedexDate = $deliveryDate;
                //                     $product['lowestDeliveryPrice'] = $deliveryPrice;
                //                     // $fedexPrice = $deliveryPrice;
                //                 }
                //             }
                //         }
                //     }else{
                //         $product['shipping_date'] = 'No Internation Shipping Available';
                //     }
                // }

                $user_country_id = $userAddress->country_id ?? 117;
                // dd()
                // $user_country_id = isset($request->country_id) ? $request->country_id : (isset($user->country_id) ? $user->country_id : '');
                if(isset($user_country_id) && $user_country_id == 117 && isset($vendorDetails->country_id) && $vendorDetails->country_id == 117)
                {
                    // dd('hfjh');
                    // $shippingMethods = ['economic', 'standard', 'express', 'free'];
                    
                    // foreach ($shippingMethods as $method) {
                    //     $key = $method . '_shipping_is_applied';
                    //     $overKey = $method . '_shipping_over';
                        
                    //     if (Setting::getValueByKey($key) == 'on') {
                    //         $product_Shipping = Setting::getDataByKey($overKey)->toArray() + ['vendor_id' => $vendorDetails->id];
    
                    //         $shippingPrice = $product_Shipping['value']; 
                            
                    //         // Check if this shipping method has a lower price than the current lowest price
                    //         if (empty($product['lowestDeliveryPrice']) || $shippingPrice < $product['lowestDeliveryPrice']) {
                    //             $product['lowestDeliveryPrice'] = $shippingPrice;
                    //             $product['shipping_date'] = $localShippinDate;
                    //         }
                    //     }
                    // }

                    $icarryRate = 0;
                    $shippingDate = '';
                    $icarry_rate = Helper::iCarryGetRateApi('Test Location', $userAddress, $userCountry->sortname, $state, $zipCode, $productDimenstion->weight, $productDimenstion->box_length, $productDimenstion->box_width, $productDimenstion->box_height, $totalWeight, $productDimenstion->units);
                    // dd($icarry_rate);
    
                    if(is_array($icarry_rate) && count($icarry_rate) > 0) {
                        foreach ($icarry_rate as $method) {
                            
                            $rate = $method['Rate'] ?? 0;
                            $transitDays = $method['MethodName'] ?? 0;
                            $name = $method['Name'] ?? 'Unknown Carrier';
                            
                            if ($rate || $icarryRate < $rate) {
                                $icarryRate = $rate;
                                $shippingDate = $transitDays;
                            }
                        }
                        $product['lowestDeliveryPrice'] = $icarryRate;
                        $product['shipping_date'] = $shippingDate;
                    }
    
                    $product['shipping_date'] = $icarry_rate;
                }else{

                    if(empty($product->weight)){
                        $product['shipping_date'] = 'No Internation Shipping Available';
                    }
                    $userZipCode = $userAddress->zip_code ?? '99999';
                    $userCountry = Country::where('id', $userAddress->country_id ?? '117')->first('sortname');
                    $fedex_shipping_rate = Helper::fedexRate(1, 'kg', $internationSippingDetails->weight ?? 1, $product->discount_price, $request->key, $userZipCode, $userCountry->sortname, $vendorZipCode->zip_code ?? '99999', $vendorDetails->country->sortname ?? 'KW', $max_shipping_days);
                    // if(isset($fedex_shipping_rate->output) && !empty($fedex_shipping_rate->output)){
                    if(isset($fedex_shipping_rate['output'])){
                        foreach ($fedex_shipping_rate['output']['rateReplyDetails'] as $serviceDetail) {
                            $deliveryPrice = $serviceDetail['ratedShipmentDetails'][0]['totalNetCharge'];
                            if (isset($serviceDetail['commit']['dateDetail'])) {
                                $deliveryDate = $serviceDetail['commit']['dateDetail']['dayFormat'];
                            } else {
                                // If the delivery date is unavailable, set it to a default value or handle it accordingly
                                $deliveryDate = 'N/A';
                            }
                            // Check if delivery date is available
                            if (isset($deliveryPrice)) {
                                if(empty($product['lowestDeliveryPrice']) || $deliveryPrice < $product['lowestDeliveryPrice']) {
                                    $product['shipping_date'] = $deliveryDate;
                                    // $product['shipping_date'] = $deliveryDate;
                                    // $product['shipping_date'] = $serviceDetail['commit']['dateDetail']['dayFormat'];
                                    $product['lowestDeliveryPrice'] = $deliveryPrice;
                                }
                            }
                        }
                    }else{
                        $product['shipping_date'] = 'No Internation Shipping Available';
                    }
                }








                $products[] = $product;
            }
            }

            return response()->json(['status' => true, 'message' => "Success",  'wishlist' => $products], 200);
        } else {
            return response()->json(['status' => true, 'wishlist' => []], 200);
        }
    }

    public function create()
    {
    }



    public function store(Request $request)
    {

        $user = auth()->guard('api')->user();
        $validator = Validator::make($request->all(), [
            'product_id' => 'required',
        ]);

        if ($validator->fails()) {
            $er = [];
            $i = 0;
            foreach ($validator->errors() as $err) {
                $er[$i++] = $err[0];
                return $err;
            }
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all()), 'user' => Null], 200);
        }

        if (!empty($user)) {
            $userid = $user->id;
            $productExist = Product::where('id', $request->product_id)->first();
            if (empty($productExist)) {
                return response()->json(['status' => false, 'message' => "product not found"], 200);
            }
            $productInWishlist = Wishlist::where('product_id', $request->product_id)->where('user_id', $userid)->first();
             
            if (!empty($productInWishlist)) {

                return response()->json(['status' => false, 'message' => "product already in favourite"], 200);
            }
            $wishlist = Wishlist::updateOrCreate(['id' => $request->id], [
                'user_id' => $userid,
                'product_id' => $request->product_id
            ]);
        } else {
            $productExist = Product::where('id', $request->product_id)->first();
            if (empty($productExist)) {
                return response()->json(['status' => false, 'message' => "product not found"], 200);
            }
            $productInWishlist = GuestUserData::where([['product_id', $request->product_id], ['type', 'wishlist']])->where('device_id', $request->device_id)->first();
            // dd($productInWishlist);
            if (!empty($productInWishlist)) {

                return response()->json(['status' => false, 'message' => "product already in favourite"], 200);
            }

            $wishlist = GuestUserData::create([
                'device_id' => $request->device_id,
                'product_id' => $request->product_id,
            ]);
        }



        return response()->json(['status' => true, 'message' => "Added to favourite"], 200);
    }









    public function show($id)
    {
    }





    public function edit($id)
    {
    }





    public function update(Request $request, $id)
    {
    }






    // public function removeWishlistdata(Request $request)
    // {

    //     $user = auth()->guard('api')->user();
        
    //     $validator = Validator::make($request->all(), [
    //         'product_id' => 'required'
    //     ]);
    //     if ($validator->fails()) {
    //         return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
    //     }
        
    //     if (!empty($user)) {
    //         $userid = $user->id;
    //         $Wishlist = Wishlist::where([['user_id', $userid], ['product_id', $request->product_id]])->first();
    //         if (empty($Wishlist)) {
    //             return response()->json(['status' => false, 'message' => "data not found"], 200);
    //         }
    //         $Wishlist->delete();

    //         return response()->json(['status' => true, 'message' => "Successfully remove from wishlist"], 200);
    //     } elseif (!empty($request->device_id)) {

    //         $Wishlist = GuestUserData::where([['device_id', $request->device_id], ['product_id', $request->product_id]])->first();
    //         if (empty($Wishlist)) {
    //             return response()->json(['status' => false, 'message' => "data not found"], 200);
    //         }
    //         $Wishlist->delete();

    //         return response()->json(['status' => true, 'message' => "Successfully remove from wishlist"], 200);
    //     
    //}

    public function deleteWishlistdata(Request $request)
    {

        $user = auth()->guard('api')->user();
        
        $validator = Validator::make($request->all(), [
            'product_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }
        
        if (!empty($user)) {
            $userid = $user->id;
            $Wishlist = Wishlist::where([['user_id', $userid], ['product_id', $request->product_id]])->first();
            if (empty($Wishlist)) {
                return response()->json(['status' => false, 'message' => "data not found"], 200);
            }
            $Wishlist->delete();

            return response()->json(['status' => true, 'message' => "Successfully remove from favourite"], 200);
        } elseif (!empty($request->device_id)) {

            $Wishlist = GuestUserData::where([['device_id', $request->device_id], ['product_id', $request->product_id]])->first();
            if (empty($Wishlist)) {
                return response()->json(['status' => false, 'message' => "data not found"], 200);
            }
            $Wishlist->delete();

            return response()->json(['status' => true, 'message' => "Successfully remove from favourite"], 200);
        
        }
    }

    
    public function testmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'  =>  'required|exists:users,email',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())]);
        }
        try {
            $otp = 'hello';
            $mail_data = Mails::where('msg_category', 'resend-otp')->first();
            $config = [
                'from_email' => $mail_data->from_email,
                "reply_email" => $mail_data->reply_email,
                'subject' => $mail_data->subject,
                'name' => $mail_data->name,
                // 'message' => str_replace('{otp}','{logo}', $otp, $mail_data->message),
                'message' => str_replace(['{otp}'], [$otp], $mail_data->message),
            ];

            Mail::to($request->email)->send(new Mailtemp($config));
            $userotp = UserOtp::updateOrCreate(
                [
                    'email' => $request->email,
                ],
                [
                    'message' => $otp,
                ]
            );
            return response()->json(['status' => true, 'message' => "mail send successfully "], 200);
        }
        

        catch (\Exceptions $exception) {
            // return $e->getMessage();
            return response()->json(['status' => false, 'message' => "mail not sent"], 200);
        }

}
}