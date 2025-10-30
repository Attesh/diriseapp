<?php

namespace App\Http\Controllers\api;

use App\Helper\ResponseBuilder;
use App\Http\Resources\Admin\VendorAvailabilityCollection;
use App\Http\Controllers\Controller;
use App\Http\Traits\CurrencyTrait;
use App\Models\ProductAttribute;
use App\Models\ProductVariants;
use App\Models\AttributeValue;
use App\Models\VendorSetting;
use Illuminate\Http\Request;
use App\Models\ProductBid;
use App\Models\Attribute;
use App\Models\Wishlist;
use App\Models\Category;
use App\Models\Setting;
use App\Models\VendorAvailability;
use App\Models\Product;
use App\Models\Role;
use App\Models\Cart;
use App\Models\User;
use Validator;
use Carbon;
use Auth;

class StoreApiController extends Controller

{
    use CurrencyTrait;



    public function index_bk(Request $request)

    {

        $vend = Role::where('title', 'Vendor')->first()->users();


        if (!empty($request->location)) {
            $vend->leftJoin('city_user', 'city_user.user_id', '=', 'users.id')->where('city_user.city_id', $request->location);
        }



        $vendors = $vend->get();
        foreach ($vendors as $key => $value) {

            $data = $this->getVendorMeta($value->id);

            $value['profile_img'] = isset($data['profile_img']) ? url('images/vendor/settings/' . $data['profile_img']) : '';

            $value['banner_img'] = isset($data['banner_img']) ? url('images/vendor/settings/' . $data['banner_img']) : '';

            $value['data'] = $data;
        }



        return response()->json(['status' => true, 'message' => "Store list", 'data' => $vendors], 200);
    }


    public function index(Request $request)
    {

        $datavendor = [];
        $storedata = [];
        $newdata = [];

        $vend = Role::where('title', 'Vendor')->first()->users()->get();
        $settings  = Setting::where('name', 'app_store_banner')->first();
        $slider = [];
        foreach (json_decode($settings->value) as $sliderimg) {
            $slider[] = url('images/' . $sliderimg);
        }

        foreach ($vend as $key => $value) {

            if ($value->is_approved == 1) {
                $data = $this->getVendorMeta($value->id);
                $newdata['business_name'] =  !empty($data['business_name']) ? $data['business_name'] : '';
                $newdata['country'] =  !empty($data['country']) ? $data['country'] : '';
                $newdata['state'] =  !empty($data['state']) ? $data['state'] : '';
                $newdata['city'] =  !empty($data['city']) ? $data['city'] : '';
                $newdata['postcode'] =  !empty($data['postcode']) ? $data['postcode'] : '';
                $newdata['helpline_number_'] =  !empty($data['helpline_number_']) ? $data['helpline_number_'] : '';
                $newdata['email'] =  !empty($data['email']) ? $data['email'] : '';
                $newdata['pan_number'] =  !empty($data['pan_number']) ? $data['pan_number'] : '';
                $newdata['gstin_number'] = !empty($data['gstin_number']) ? $data['gstin_number'] : '';
                $newdata['address'] =  !empty($data['address']) ? $data['address'] : '';
                $newdata['business_logo'] = !empty($data['business_logo']) ? $data['business_logo'] : '';
                $newdata['cin_number'] =  !empty($data['cin_number']) ? $data['cin_number'] : '';
                $newdata['first_name'] =  !empty($data['first_name']) ? $data['first_name'] : '';
                $newdata['last_name'] =  !empty($data['last_name']) ? $data['last_name'] : '';
                $newdata['store_name'] =  !empty($data['store_name']) ? $data['store_name'] : '';
                $newdata['store_rating'] =  !empty($data['store_rating']) ? $data['store_rating'] : '';
                $newdata['store_url'] =  !empty($data['store_url']) ? $data['store_url'] : '';
                $newdata['phone_number'] =  !empty($data['store_url']) ? $data['store_url'] : '';
                $newdata['user_name_'] =  !empty($data['user_name_']) ? $data['user_name_'] : '';
                $newdata['street_1'] =  !empty($data['street_1']) ? $data['street_1'] : '';
                $newdata['business_name'] =  !empty($data['business_name']) ? $data['business_name'] : '';
                $newdata['street_2'] =  !empty($data['street_2']) ? $data['street_2'] : '';
                $newdata['zip'] =  !empty($data['zip']) ? $data['zip'] : '';
                $newdata['profile_img'] =  !empty($data['profile_img']) ? url('images/vendor/settings/' . $data['profile_img']) : '';
                $newdata['banner_img'] =  !empty($data['banner_img']) ? url('images/vendor/settings/' . $data['banner_img']) : '';
                $newdata['vendor_id'] = !empty($value->id) ? $value->id : '';
                $newdata['commision'] =  !empty($data['commision']) ? $data['commision'] : '';
                $newdata['instagram'] = !empty($data['instagram']) ? $data['instagram'] : '';
                $newdata['youtube'] =  !empty($data['youtube']) ? $data['youtube'] : '';
                $newdata['twitter'] =  !empty($data['twitter']) ? $data['twitter'] : '';
                $newdata['linkedin'] =  !empty($data['linkedin']) ? $data['linkedin'] : '';
                $newdata['facebook'] =  !empty($data['facebook']) ? $data['facebook'] : '';
                $newdata['pinterest'] =  !empty($data['pinterest']) ? $data['pinterest'] : '';
                $newdata['account_name'] =  !empty($data['account_name']) ? $data['account_name'] : '';
                $newdata['account_number'] =  !empty($data['account_number']) ? $data['account_number'] : '';
                $newdata['bank_name'] =  !empty($data['bank_name']) ? $data['bank_name'] : '';
                $newdata['bank_number'] = !empty($data['bank_number']) ? $data['bank_number'] : '';
                $newdata['swift_code'] =  !empty($data['swift_code']) ? $data['swift_code'] : '';
                $newdata['routing_number'] =  !empty($data['routing_number']) ? $data['routing_number'] : '';
                $newdata['selling'] =  !empty($data['selling']) ? $data['selling'] : '';
                $newdata['product_publish'] =  !empty($data['product_publish']) ? $data['product_publish'] : '';
                $newdata['feature_vendor'] =  !empty($data['feature_vendor']) ? $data['feature_vendor'] : '';
                $newdata['notify'] =  !empty($data['notify']) ? $data['notify'] : '';
                $newdata['paypal_id'] = !empty($data['paypal_id']) ? $data['paypal_id'] : '';
                $newdata['free_shipping_is_applied'] =  !empty($data['free_shipping_is_applied']) ? $data['free_shipping_is_applied'] : '';
                $newdata['normal_shipping_is_applied'] = !empty($data['normal_shipping_is_applied']) ? $data['normal_shipping_is_applied'] : '';
                $newdata['normal_price'] = !empty($data['normal_price']) ? $data['normal_price'] : '';
                $newdata['free_shipping_over'] =  !empty($data['free_shipping_over']) ? $data['free_shipping_over'] : '';
                $newdata['shipping_by_city_is_applied'] =  !empty($data['shipping_by_city_is_applied']) ? $data['shipping_by_city_is_applied'] : '';
                $newdata['selling_area'] =  !empty($data['selling_area']) ? $data['selling_area'] : '';
                $datavendor[] = $newdata;
            }
        }

        $storedata['sliders'] = !empty($slider) ? $slider : [];
        $storedata['stores'] = $datavendor;

        return response()->json(['status' => true, 'message' => "Store list", 'data' => $storedata], 200);
    }




    public function singlestore_bk(Request $request)

    {
        $data['vendor'] = User::where('id', '=', $request->id)->first();

        $data = $this->getVendorMeta($request->id);

        $data['profile_img'] = isset($data['profile_img']) ? url('images/vendor/settings/' . $data['profile_img']) : '';
        $data['banner_img'] = isset($data['banner_img']) ? url('images/vendor/settings/' . $data['banner_img']) : '';
        $data['product'] = Product::where([['vendor_id', '=', $request->id], ['product_type', 'booking']])->get();
        foreach ($data['product'] as $product_key => $product_val) {
            $product_val->featured_image = isset($product_val->featured_image) ? url('products/feature/' . $product_val->featured_image) : '';
            // currency 
            if (!empty($request->currency_code)) {
                $currency = $this->currencyFetch($request->currency_code);
                $data['product'][$product_key]['currency_sign'] = $currency['sign'];
                $data['product'][$product_key]['currency_code'] = $currency['code'];
            }

            //Product Bids

            $productbid = ProductBid::where('product_id', $product_val->id)->first();
            dd($productbid);

            if (!empty($productbid)) {
                $mytime = Carbon\Carbon::now();
                $currenttime  =  $mytime->toDateString();
                $productbid = ProductBid::whereDate('end_date', '>=', $currenttime)->first();
                if (!empty($productbid)) {

                    $data['product'][$product_key]['bid_status'] = 'is_available';
                } else {

                    $data['product'][$product_key]['bid_status'] = 'not_available';
                }



                $data['product'][$product_key]['start_date']    = $productbid->start_date;

                $data['product'][$product_key]['end_date']      = $productbid->end_date;

                $data['product'][$product_key]['min_bid_price'] = $productbid->min_bid_price;

                $data['product'][$product_key]['step_price']    = $productbid->step_price;
            }
        }
        return response()->json(['status' => true, 'message' => "Store list", 'data' => $data], 200);
    }


    public function singlestore(Request $request)
    {
        $currencycode = $request->currency_code;
        $user = auth()->guard('api')->user();
        if (!empty($user)) {
            $userid = $user->id;
        }
        // $slider = [];
        $settings  = Setting::where('name', 'app_store_banner')->first();
        // foreach (json_decode($settings->value) as $sliderimg) {
        //     $slider[] = url('images/' . $sliderimg);
        // }
        $data = $this->getVendorMeta($request->id);
        $data['profile_img'] = isset($data['profile_img']) ? url('images/vendor/settings/' . $data['profile_img']) : '';
        $data['banner_img'] = isset($data['banner_img']) ? url('images/vendor/settings/' . $data['banner_img']) : '';
        // $data['slider'] = $slider;
        $single_pro_data = Product::where([['vendor_id', '=', $request->id], ['product_type', '!=', 'giftcard'], ['is_publish', '=', 1], ['product_type', '!=', 'card']]);
        if ($request->sort_by) {
            if ($request->sort_by == "price_low_to_high") {
                $single_pro_data->orderBy('s_price', 'ASC');
            } elseif ($request->sort_by == "price_high_to_low") {
                $single_pro_data->orderBy('s_price', 'DESC');
            } elseif ($request->sort_by == "top_rated") {
                $single_pro_data->orderBy('avg_rating', 'DESC');
            } elseif ($request->sort_by == "recently_added") {
                $single_pro_data->orderBy('id', 'DESC');
            }
        }
        $data['product'] = $single_pro_data->get();
        foreach ($data['product'] as $product_key => $product_val) {
            $product_val->featured_image = isset($product_val->featured_image) ? url('products/feature/' . $product_val->featured_image) : '';
            $gallery = json_decode($product_val->gallery_image);
            if (!empty($gallery)) {
                foreach ($gallery as $key1 => $value) {
                    $value1 = url('products/gallery/' . $value);
                    $gallery_data[] = $value1;
                }
                $data['product'][$product_key]['gallery_image'] = $gallery_data;
            }else{
                $data['product'][$product_key]['gallery_image'] = [];
            }

            if (isset($userid)) {

                $Cart =    Cart::where('user_id', $userid)->where('product_id', $product_val->id)->first();
                if (!empty($Cart)) {
                    $data['product'][$product_key]['in_cart'] = true;
                } else {
                    $data['product'][$product_key]['in_cart'] = false;
                }
                $wishlist = Wishlist::where('user_id', $userid)->where('product_id', $product_val->id)->first();
                if (!empty($wishlist)) {
                    $data['product'][$product_key]['in_wishlist'] = true;
                } else {
                    $data['product'][$product_key]['in_wishlist'] = false;
                }
            } else {
                $data['product'][$product_key]['in_cart'] = false;
                $data['product'][$product_key]['in_wishlist'] = false;
            }

            $add_to_cart = Product::where('id', $product_val->id)->first();
            $addCart = User::where('id', $add_to_cart->vendor_id)->first();
            if(!empty($addCart))
            {
                if ($addCart->vendor_type == 'advertisement') {
                    $data['product'][$product_key]['add_to_cart'] = false;
                } elseif($addCart->vendor_publish_status == 'approved' && $addCart->vendor_type != 'advertisement') {
                    $data['product'][$product_key]['add_to_cart'] = true;
                }else{
                    $data['product'][$product_key]['add_to_cart'] = false;
                }
            }
            // currency 
            if (!empty($request->currency_code)) {
                $currency = $this->currencyFetch($request->currency_code);
                $data['product'][$product_key]['currency_sign'] = $currency['sign'];
                $data['product'][$product_key]['currency_code'] = $currency['code'];
            }

            //Product Bids

            $productbid = ProductBid::where('product_id', $product_val->id)->first();
            if (!empty($productbid)) {
                $mytime = Carbon\Carbon::now();
                $currenttime  =  $mytime->toDateString();
                $productbid = ProductBid::whereDate('end_date', '>=', $currenttime)->first();
                if ($productbid) {
                    $data['product'][$product_key]['bid_status'] = 'is_available';
                    $data['product'][$product_key]['start_date']    = $productbid->start_date;
                    $data['product'][$product_key]['end_date']      = $productbid->end_date;
                    $data['product'][$product_key]['min_bid_price'] = $productbid->min_bid_price;
                    $data['product'][$product_key]['step_price']    = $productbid->step_price;
                }
            } else {
                $data['product'][$product_key]['bid_status'] = 'not_available';
                $data['product'][$product_key]['start_date']    = '';
                $data['product'][$product_key]['end_date']      = '';
                $data['product'][$product_key]['min_bid_price'] = '';
                $data['product'][$product_key]['step_price']    = '';
            }

            // Attributes
            $productAttributesdata = ProductAttribute::where('product_id', $product_val->id)->get();
            if (count($productAttributesdata) > 0) {
                $productAttributes = ProductAttribute::where('product_id', $product_val->id)->groupBy('attr_id')->pluck('attr_id');
                $attr_data = [];
                foreach ($productAttributes as $attr_key => $attr_val) {
                    $attr = Attribute::select('id', 'slug')->where('id', $attr_val)->first();
                    if($attr){
                        
                    $attr_name['id'] = $attr->id;
                    $attr_name['name'] = $attr->slug;
                    $attr_data[] = $attr_name;
                    }
                }
                if (!empty($attr_data)) {
                    foreach ($attr_data as $data_key => $data_value) {
                        $proattragain = ProductAttribute::where([['attr_id', $data_value['id']], ['product_id', $product_val->id]])->pluck('attr_value_id');
                        $attrval = [];
                        foreach ($proattragain as $attr_value_id) {
                            $attr_value = AttributeValue::where('id', $attr_value_id)->first();
                            $attrval[] = $attr_value->slug;
                        }
                        $attr_data[$data_key]['values'] = $attrval;
                    }
                }
                $data['product'][$product_key]['attributes'] = $attr_data;
            } else {
                $data['product'][$product_key]['attributes'] = [];
            }

            //Variants
            $productVariants = ProductVariants::select('id', 'variant_value', 'variant_price')->where('parent_id', $product_val->id)->get();
            $comb = [];
            if (count($productVariants) > 0) {
                foreach ($productVariants as $var_key => $var_val) {
                    $variatntdata = '';
                    foreach (json_decode($var_val->variant_value) as $k => $v) {
                        $attrval = AttributeValue::where('id', $v)->first();
                        $variatntdata .= $attrval->slug;
                    }
                    $comb[$var_key]['id'] = $var_val->id;
                    $comb[$var_key]['comb'] = $variatntdata;
                    $comb[$var_key]['price'] = $var_val->variant_price;
                }
                $data['product'][$product_key]['variants'] = $comb;
            } else {
                $data['product'][$product_key]['variants'] = [];
            }
        }

        unset($data['citystatecountry']);
        unset($data['ship_city']);
        unset($data['selling_state']);
        unset($data['selling_city']);
        unset($data['selling_city_data']);

        return response()->json(['status' => true, 'message' => "Store list", 'data' => $data], 200);
    }
    public function singlestorecategory(Request $request)
    {

        $validator = Validator::make($request->all(), [

            'id' => 'required'

        ]);
        if ($validator->fails()) {

            return response()->json(['status' => false, 'code' => $succcessCode, 'message' => implode("", $validator->errors()->all())], 200);
        }

        $vendor = User::where('id', '=', $request->id)->first();
        $productcat = Product::select('products.id as pro_id', 'products.vendor_id', 'categories.*')->Join('categories', 'categories.id', '=', 'products.cat_id')->groupBy('categories.slug')->get();
        if (count($productcat) > 0) {

            foreach ($productcat as $key => $val) {

                $val->category_image = url('category/' . $val->category_image);
                $val->category_image_banner = url('category/' . $val->category_image_banner);
            }

            return response()->json(['status' => true, 'message' => "Store Category list", 'data' => $productcat], 200);
        } else {
            return response()->json(['status' => false, 'message' => "Store category not found", 'data' => []], 200);
        }
    }
    public function singlestorecategoryproduct(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        if (isset($request->cat_id) && !empty($request->cat_id)) {

            $products = Product::where('cat_id', $request->cat_id)->get();
        } else {
            $products = Product::where('vendor_id', $request->id)->get();
        }
        if (count($products) > 0) {

            foreach ($products as $key => $val) {
                // currency 
                if (!empty($request->currency_code)) {
                    $currency = $this->currencyFetch($request->currency_code);
                    $products[$key]['currency_sign'] = $currency['sign'];
                    $products[$key]['currency_code'] = $currency['code'];
                }

                $add_to_cart = Product::where('id', $val->id)->first();
                $addCart = User::where('id', $add_to_cart->vendor_id)->first();
                if(!empty($addCart))
                {
                    if ($addCart->vendor_type == 'advertisement') {
                        $product[$key]['add_to_cart'] = false;
                    } elseif($addCart->vendor_publish_status == 'approved' && $addCart->vendor_type != 'advertisement') {
                        $product[$key]['add_to_cart'] = true;
                    }else{
                        $product[$key]['add_to_cart'] = false;
                    }
                }
            }
            return response()->json(['status' => false, 'message' => "Store Category Product List", 'data' => $products], 200);
        } else {
            return response()->json(['status' => false, 'message' => "Store Category Product List not found", 'data' => []], 200);
        }
    }

    /**
     * Stores Timing function
     *
     * @return \Illuminate\Http\Response
     */
    public function storeAvailability(Request $request)
    {
        // return gettype($request->start_time);
        try {
            $user = Auth::guard('api')->user();
            // if(!$user->as_vendor_verified) {
            //     return ResponseBuilder::error(trans('global.VENDOR_UNVERIFIED'), $this->badRequest);
            // }

            $vendor_available_id = VendorAvailability::where('user_id', $user->id)->pluck('id')->toArray();
            // dd($vendor_available_id);

            $data = array();

            for ($i=1; $i <= 7; $i++) { 
                $data[] = [
                    'user_id' => $user->id,
                    'week_day' => $i, 
                    'start_time' => ($request->status[$i-1]>0) ? $request->start_time[$i-1] : '09:00', 
                    'end_time' => ($request->status[$i-1]>0) ? $request->end_time[$i-1] : '17:00',
                    'start_break_time' => ($request->status[$i-1]>0) ? $request->start_break_time[$i-1] : '09:00',
                    'end_break_time' => ($request->status[$i-1]>0) ? $request->end_break_time[$i-1] : '17:00',
                    'status' => ($request->status[$i-1]>0) ? $request->status[$i-1] : 0,
                ]
                + (!empty($vendor_available_id) ? ['id' => $vendor_available_id[$i-1]] : []);
            }
            
            VendorAvailability::upsert($data, ['id','user_id','week_day'],['start_time','end_time','start_break_time','end_break_time','status']);
            
            $store_timing = VendorAvailability::getStoreAvailabilityByUser($user->id);
            $this->response = new VendorAvailabilityCollection($store_timing);
            
            return ResponseBuilder::success(trans('global.VENDOR_AVAILABILTIY_SAVE'), $this->success, $this->response);

        } catch (\Exception $e) { 
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }
     /**
     * Stores Timing function
     *
     * @return \Illuminate\Http\Response
     */
    public function storeTiming()
    {
        try {
            $user = Auth::guard('api')->user();

            $storeTiming = VendorAvailability::getStoreAvailabilityByUser($user->id);
          
            $this->response = new VendorAvailabilityCollection($storeTiming);
            
            return ResponseBuilder::success(trans('global.VENDOR_AVAILABILTIY'), $this->success, $this->response);

        } catch (\Exception $e) {
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }
}
