<?php

namespace App\Http\Controllers\Api;
use App\Http\Resources\Admin\CategoryCollection;
use App\Http\Resources\Admin\ProductVariantsCollection;
use App\Http\Resources\Admin\ProductResource;
use App\Http\Resources\Admin\ProductCollection;
use App\Http\Resources\Admin\ProductDimenstionResource;
use App\Http\Resources\Admin\AddressResource;
use App\Http\Resources\Admin\ReturnPolicyResource;
use App\Http\Resources\Admin\ShippingPolicyResource;
use App\Http\Resources\Admin\ProductSponsorCollection;
use App\Http\Resources\Admin\PickupPolicyResource;
use App\Http\Resources\Admin\ProductWeeklyAvailabilityCollection;
use App\Http\Resources\Admin\ProductVacationAvailabilityCollection;
use App\Http\Resources\Admin\ProductRemarkCollection;
use App\Http\Resources\Admin\ProductSponsorResource;
use App\Http\Resources\Admin\JobProductCollection;
use App\Http\Resources\Admin\JobProductResource;
// use Helper\ResponseBuilder;
use App\Helper\ResponseBuilder;
use App\Helper\ApiResponse;
use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Http\Traits\CurrencyTrait;
use App\Models\ProductAttribute;
use App\Models\ProductVariants;
use App\Models\ProductWeeklyAvailability;
use App\Models\ProductAvailableSlots;
use App\Models\VendorProfile;
use App\Models\State;
use App\Models\PickupPolicy;
use App\Models\AttributeValue;
use App\Models\VendorSetting;
use App\Models\ProductVacationAvailability;
use App\Models\GuestUserData;
use Illuminate\Http\Request;
use App\Models\ProductBid;
use App\Models\ProductSponsor;
use App\Models\ProductRemark;
use App\Models\UserBids;
use App\Models\Attribute;
use App\Models\Country;
use App\Models\ShippingPolicy;
use App\Models\PageMeta;
use App\Models\Feedback;
use App\Models\InternationShippingDetail;
use App\Models\Address;
use App\Models\User;
use App\Models\ReturnPolicy;
use App\Models\Category;
use App\Models\Reviews;
use App\Models\Wishlist;
use App\Models\Setting;
use App\Models\Order;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\ServiceTimeSloat;
use App\Models\ProductAvailability;
use App\Models\VenderCategory;
use App\Models\OrderedProducts;
use Validator;
use Carbon\Carbon;
use Auth;
use DB;
use App\Models\UserCategory;
use App\Models\VendorPromotion;

class ProductApiController extends Controller
{
    use CurrencyTrait;

    /**
     * get all product list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function index(Request $request)
    // {
    //     $currencycode = $request->currency_code;

    //     $prod = Product::where('product_type', '!=', 'giftcard')->where('product_type', '!=', 'card')->where('parent_id', '=', 0)->where('is_publish', '=', 1)->where('product_type', '!=', 'booking');

    //     // if (!empty($request->location)) {
    //     //     // $prod->leftJoin('vendorsettings', 'vendorsettings.vendor_id', '=', 'products.vendor_id');
    //     //     // $prod->where('vendorsettings.value', '=', $request->location)->select('products.*','vendorsettings.name');
    //     //     $prod->leftJoin('city_user', 'city_user.user_id', '=', 'products.vendor_id')->where('city_user.city_id', $request->location);
    //     // }

    //     if (isset($request->category_slug) && $request->category_slug) {
    //         $category = Category::select('id')->where('slug', $request->category_slug)->first();
    //         $prod->where('products.cat_id', $category->id);
    //     }

    //     if (isset($request->category_id) && $request->category_id) {
    //         $prod->where('products.cat_id', $request->category_id);
    //     }

    //     if ($request->search) {
    //         $prod->where('products.pname', 'LIKE', '%' . $request->search . '%');
    //     }

    //     if(isset($request->product_id) && $request->product_id){
    //         $prod->where('products.id', 'LIKE', '%'. $request->product_id . '%');
    //     }

    //     // if ($request->in_stock) {
    //     //     if ($request->in_stock == true) {
    //     //         $prod->where('products.in_stock', '>', 0);
    //     //     }
    //     // }
    //     // if (!empty($request->on_sale) && $request->on_sale == true) {
    //     //     $prod->where('products.in_offer', '=', 1);
    //     // }


    //     if ($request->sort_by) {

    //         if ($request->sort_by == "price_low_to_high") {
    //             $prod->orderBy('products.s_price', 'ASC');
    //         } elseif ($request->sort_by == "price_high_to_low") {
    //             $prod->orderBy('products.s_price', 'DESC');
    //         } elseif ($request->sort_by == "top_rated") {
    //             $prod->orderBy('products.avg_rating', 'DESC');
    //         } elseif ($request->sort_by == "recently_added") {
    //             $prod->orderBy('products.id', 'DESC');
    //         }
    //     } else {
    //         $prod->orderBy('id', 'DESC');
    //     }

    //     if ($request->attr_value_id) {
    //         $attribueId[] = $request->attr_value_id;
    //         $ProductAttribute = ProductAttribute::select('product_id')->whereIn('attr_value_id', $attribueId)->groupBy('product_id')->get();

    //         if (count($ProductAttribute) > 0) {
    //             foreach ($ProductAttribute as $pro_attr => $pro_value) {
    //                 $proidmatch[] = $pro_value->product_id;
    //             }
    //         }
    //         if (!empty($proidmatch)) {
    //             $prod->whereIn('products.id', $proidmatch);
    //         }
    //     }
    //     if (!empty($request->page) && !empty($request->limit)) {
    //         $page = $request->page;
    //         $limit = $request->limit;
    //         $product = $prod->limit($limit)->offset(($page - 1) * $limit)->get();
    //     } else {
    //         $product = $prod->get();
    //     }
    //     if (count($product) > 0) {
    //         $this->productCommondata($product, $currencycode);
    //         return response()->json(['status' => true, 'message' => "All product list", 'product' => $product], 200);
    //     } else {
    //         return response()->json(['status' => false, 'message' => "Product Not Found", 'product' => []], 200);
    //     }
    // }

    public function index(Request $request)
    {
        $currencycode = $request->currency_code;
        $max_shipping_days = 0;
        $prod = Product::where('parent_id', '=', 0)->where('is_publish', '=', 1);

        if (!empty($request->page) && !empty($request->limit)) {
            $page = $request->page;
            $limit = $request->limit;
            $product = $prod->limit($limit)->offset(($page - 1) * $limit)->get();
        } else {
            $product = $prod->get();
        }

        if (count($product) > 0) {          
            $this->productCommondata($product, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code);
            return response()->json(['status' => true, 'message' => "All product list", 'product' => $product], 200);
        } else {
            return response()->json(['status' => false, 'message' => "Product Not Found", 'product' => []], 200);
        }
    }
    
    /**
     * get product details with id api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getEditProduct($id){
        $d['product'] = Product::where('id', '=', $id)->where('vendor_id',Auth::user()->id)->first();
        if(!$d['product']){
            return response()->json(['status' => false, 'message' => "Product not found", 'product_details' => []], 200);
        }

        if($d['product']->item_type == 'job'){
            $d['product']->job_country_id = $d['product']->country->id ?? '';
            $d['product']->job_country_name = $d['product']->country->name ?? '';
            $d['product']->job_state_id = $d['product']->state->state_id ?? '';
            $d['product']->job_state_name = $d['product']->state->state_name ?? '';

            $d['product']->job_city_id = !empty($d['product']->job_city_id) ? $d['product']->city->city_id : ''; 
            $d['product']->job_city_name = !empty($d['product']->job_city_id) ? $d['product']->city->city_name : ''; 
            $d['product']->job_cat = $d['product']->jobCategory->title;

            $jobCat = Category::where('title',$d['product']->job_cat)->first();
            $job_parentCategory = Category::where('id',$jobCat->parent_id)->first();
            $d['product']['job_parent_category'] = $job_parentCategory->title ?? '';
        }

        $d['product']->is_onsale = ($d['product']->is_onsale == 1) ? true : false;
        $d['product']->no_need_stock = ($d['product']->no_need_stock == 1) ? true : false;
        $d['product']->cat_id = $d['product']->cat_id ?? '';
        $d['product']->featured_image = url('products/feature/' . $d['product']->featured_image);
        $d['product']->virtual_product_file = !empty($d['product']->virtual_product_file)? url('products/video/' . $d['product']->virtual_product_file):'';
        $gallery_data = [];
        $galleryTempData = [];
        // if ($d['product']->gallery_image != "null") {
        if ($d['product']->gallery_image ) {
            foreach (json_decode($d['product']->gallery_image) as $gall_val) {
                $value1 = url('products/gallery/' . $gall_val);
                $gallery_data[] = $value1;
                $galleryTempData[] = $gall_val;
            }
            $d['product']->gallery_image = $gallery_data;
        }

        if($d['product']->product_type == 'variants'){
            $gallery_data = [];
            $galleryTempData = [];
            $variants= ProductVariants::where('parent_id',$d['product']->id)->get();

            $variant = new ProductVariantsCollection($variants);
        }

        if($d['product']->tax_apply == 'include'){
            $tax = 'Including tax';
        }else{
            $tax = 'Without tax';
        }

        if(!empty($d['product']->cat_id_2)){
            $d['product']['cat_name'] = VenderCategory::where('id',$d['product']->cat_id_2)->value('name');
        }else{
            $d['product']['cat_name'] = '';
        }

        if($d['product']->return_policy_desc != NULL){
            $return_policy = ReturnPolicy::where('id',$d['product']->return_policy_desc)->first();
            $d['product']->return_policy_desc = new ReturnPolicyResource($return_policy);
        }else{
            $return_policy = ReturnPolicy::where('user_id',1)->first();
            $d['product']->return_policy_desc = new ReturnPolicyResource($return_policy);
        }

        if($d['product']->shipping_policy_desc != NULL){
            $shipping_policy = ShippingPolicy::where('id',$d['product']->shipping_policy_desc)->first();
            $d['product']->shipping_policy_desc = new ShippingPolicyResource($shipping_policy);
        }else{
            $shipping_policy = ShippingPolicy::where('vendor_id',1)->first();
            $d['product']->shipping_policy_desc = new ShippingPolicyResource($shipping_policy);
        }

        if($d['product']->pickup_policy_id != NULL){
            $pickUpPolicy = PickupPolicy::where('id',$d['product']->pickup_policy_id)->first();
            $d['product']->pickup_policy_id = new PickupPolicyResource($pickUpPolicy);
        }else{
            $pickUpPolicy = PickupPolicy::where('vendor_id',1)->first();
            $d['product']->pickup_policy_id = new PickupPolicyResource($pickUpPolicy);
        }

        // if($d['product']->product_sponsors_id != NULL){
            $productSponsor = ProductSponsor::where('id',$d['product']->product_sponsors_id)->where('vendor_id',Auth::user()->id)->first();
            $d['product']['product_sponsors'] = new ProductSponsorResource($productSponsor);
            // $d['product']['product_sponsors'] = !empty($productSponsor) ? new ProductSponsorResource($productSponsor) : [];
        // }

        if($d['product']->product_type == 'booking'){
            // if($d['product']->booking_product_type == 'monthly_program' || $d['product']->booking_product_type == 'tour_travel' || $d['product']->booking_product_type == 'seminar' || $d['product']->booking_product_type == 'webinar'){
            $d['product']['serviceTimeSloat'] = ProductAvailableSlots::where('product_id',$d['product']->id)->select('week_day','date','time_sloat','time_sloat_end')->get();
            foreach ($d['product']['serviceTimeSloat'] as $key => $slot) {
                $d['product']['serviceTimeSloat'][$key]->date = $slot->date ?? '';
            }

            $d['product']['additional_date'] = ProductAvailableSlots::where('product_id', $d['product']->id)
                ->where('date', '!=', NULL)
                ->pluck('date')
                ->filter()
                ->implode(',');
            
            $d['product']['productAvailability'] = ProductAvailability::where('product_id',$d['product']->id)->select('qty','type','from_date','to_date','interval','preparation_block_time','recovery_block_time' ,'preparation_block_time_type','recovery_block_time_type' ,'interval_type')->first();
            
            $d['product']['productAvailability']->preparation_block_time_type =  $d['product']['productAvailability']->preparation_block_time_type ?? '';
            $d['product']['productAvailability']->recovery_block_time =  $d['product']['productAvailability']->recovery_block_time ?? '';
            $d['product']['productAvailability']->recovery_block_time_type =  $d['product']['productAvailability']->recovery_block_time_type ?? '';
            $d['product']['productAvailability']->interval_type = $d['product']['productAvailability']->interval_type ?? '';

            $product_week_available = ProductWeeklyAvailability::where('product_id',$d['product']->id)->get();
            $d['product']['product_weekly_availability'] = new ProductWeeklyAvailabilityCollection($product_week_available);
            $d['product']['product_vacation'] = ProductVacationAvailability::where('product_id',$id)->where('vendor_id',Auth::user()->id)->select('id','product_id','product_availability_id','vendor_id','vacation_type','vacation_from_date','vacation_to_date')->get();
        }
        
        $addres = Address::where('id',$d['product']->address_id)->first();

        $d['address'] = new AddressResource($addres);
      
        $internationSipping = InternationShippingDetail::where('product_id',$id)->first();
       
        $d['product_dimentions'] = new ProductDimenstionResource($internationSipping);

        $setting = Setting::getAllSettingData();
        $d['dirise_fess'] = $setting['order_commision'];

        return response()->json(['status' => true, 'message' => "single product", 'product_details' => $d], 200);
    }

    /**
     * product comman data api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function productCommondata($product, $currencycode, $device_id = null, $keyValue = null, $country_id = null, $zipCode = null, $state = null) 
    public function productCommondata($product, $currencycode, $device_id = null, $keyValue = null, $country_id = null, $zipCode = null, $state = null, $userAddress = null, $is_def_address = null) 
    {
        foreach ($product as $key => $val) {
            $data = [];
            $max_shipping_days = 0;

            $gallery = json_decode($val->gallery_image,true);
            if(!empty($gallery)){
                if (count($gallery) > 0) {
                    foreach ($gallery as $image) {
                        $data[] = url('products/gallery/' . $image);
                    }
                }
            }
            $product[$key]['gallery_image'] = $data;
            $product[$key]['featured_image'] = isset($val->featured_image) ? url('products/feature/' . $val->featured_image) : "";
            $product[$key]['virtual_product_file'] = isset($val->virtual_product_file) ? url('products/video/' . $val->virtual_product_file) : "";
          
            $add_to_cart = Product::where('id', $val->id)->first();
            $addCart = User::where('id', $add_to_cart->vendor_id)->first();
                
            if(isset($addCart->vendor_type) && $addCart->vendor_type == 'advertisement')
            {
                $product[$key]['showcase_product'] = true;
                $product[$key]['add_to_cart'] = false;
            }else{
                $product[$key]['add_to_cart'] = true;
                $product[$key]['showcase_product'] = false;
            }

            //cart & wishlist
            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
                $user_id = $user->id;
            }
            if (isset($user_id)) {

                $Cart = Cart::where('user_id', $user_id)->where('product_id', $val->id)->first();
                $product[$key]['in_cart'] = !empty($Cart) ? true : false;
                
                $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $val->id)->first();
                $product[$key]['in_wishlist'] = !empty($wishlist) ? true : false;
               
            } elseif ($device_id != null) {
                $Cart =    GuestUserData::where('device_id', $device_id)->where('product_id', $val->id)->first();
                $product[$key]['in_cart'] = !empty($Cart) ? true : false;

                $wishlist = GuestUserData::where('device_id', $device_id)->where('product_id', $val->id)->first();
                $product[$key]['in_wishlist'] = !empty($wishlist) ? true : false;
                
            } else {
                $product[$key]['in_cart'] = false;
                $product[$key]['in_wishlist'] = false;
            }

            $averageRating = 0;
            $ratings = Reviews::where('product_id', $val->id)->pluck('rating_number');
            $ratingCount = $ratings->count();
            
            if ($ratingCount > 0) {
                $totalRating = $ratings->sum();
                $averageRating = $totalRating / $ratingCount;
            }
            $icarryAdminShipping = Setting::getValueByKey('icarry_commision');
            $fedexAdminShipping = Setting::getValueByKey('fedex_commision');

            $product[$key]['rating'] = round($averageRating);

            if (!empty($request->language) && ($request->language = "arabic")) {

                $product[$key]['pname'] = $val->arab_pname;
                $product[$key]['short_description'] = $val->arab_short_description;
                $product[$key]['long_description'] = $val->arab_long_description;
            }

            if($val->product_type == 'booking'){
                $product[$key]['serviceTimeSloat'] = ServiceTimeSloat::where('product_id',$val->id)->select('time_sloat','time_sloat_end')->get();
                $product[$key]['productAvailability'] = ProductAvailability::where('product_id',$val->id)->select('qty','type','from_date','to_date','interval','preparation_block_time','recovery_block_time')->first();
                $product_week_available = ProductWeeklyAvailability::where('product_id',$val->id)->get();
                $product[$key]['product_weekly_availability'] = new ProductWeeklyAvailabilityCollection($product_week_available);
                $product_vacation = ProductVacationAvailability::where('product_id',$val->id)->get();
                $product[$key]['product_vacation'] = new ProductVacationAvailabilityCollection($product_vacation);
            }
            
            //Attributes
            $productAttributesdata = ProductAttribute::where('product_id', $val->id)->get();
            if (count($productAttributesdata) > 0) {
                $productAttributes = ProductAttribute::where('product_id', $val->id)->groupBy('attr_id')->pluck('attr_id');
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
                        $proattragain = ProductAttribute::where([['attr_id', $data_value['id']], ['product_id', $val->id]])->pluck('attr_value_id');
                        $attrval = [];
                        foreach ($proattragain as $attr_value_id) {
                            $attr_value = AttributeValue::where('id', $attr_value_id)->first();
                            $attrval[] = $attr_value->slug;
                        }
                        $attr_data[$data_key]['values'] = $attrval;
                    }
                }
                $product[$key]['attributes'] = $attr_data;
            } else {
                $product[$key]['attributes'] = [];
            }

            //Variants
            $productVariants = ProductVariants::select('id', 'variant_value', 'variant_price')->where('parent_id', $val->id)->get();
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
                $product[$key]['variants'] = $comb;
            } else {
                $product[$key]['variants'] = [];
            }
            

            $product[$key]['shipping_date'] = '';
            $product[$key]['lowestDeliveryPrice'] = '';
            if($val->item_type != 'service'){
                if(!empty($country_id)){
                    $productDimenstion = InternationShippingDetail::where('product_id',$val->id)->first();

                    $totalWeight = $productDimenstion->weight ?? 1 * 1;
                    $userCountry = Country::where('id', $country_id)->first('sortname','country_zone');
        
                    $proVendor = User::where('id',$val->vendor_id)->first();
                    $proVendorProfile = VendorProfile::where('user_id',$val->vendor_id)->first();
                    $locationName = ($val->item_type == 'giveaway') ? $val->vendor_id.' '.$val->user->first_name : $val->vendor_id.' '.$proVendorProfile->store_name;
                    // $locationName = !empty($product->icarry_warehouse_name) ? $product->icarry_warehouse_name : $proVendor->icarry_warehouse_name;
    
                    if($val->item_type == 'giveaway'){
                        $proVendorAddress = Address::where('id',$val->address_id)->first();
                    }else{
                        $proVendorAddress = Address::where('user_id',$val->vendor_id)->where('address_type','both')->first();
                    }
        
                    $product_shipping_days = (isset($val->shippingPolicy) && isset($val->shippingPolicy->days)) ? $val->shippingPolicy->days : 0;
                    $max_shipping_days = ($max_shipping_days < $product_shipping_days) ? $product_shipping_days : $max_shipping_days;
                    $now = Carbon::now()->addDays($max_shipping_days)->format('Y-m-d');
        
                    $user_country_id = isset($country_id) ? $country_id : (isset($userAddressDetail->country_id) ? $userAddressDetail->country_id : '');
                    if(isset($user_country_id) && $user_country_id == 117 && isset($proVendorAddress->country_id) && $proVendorAddress->country_id == 117)
                    {
                        $icarryRate = 0;
                        $shippingDate = '';
                        $icarry_rate = Helper::iCarryGetRateApi($locationName, $userAddress, $userCountry->sortname, $state, $zipCode, $productDimenstion->weight ?? 1, $productDimenstion->box_length, $productDimenstion->box_width, $productDimenstion->box_height, $totalWeight, $productDimenstion->units);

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
                            $icarryLowShippingPrice = $icarryRate +$icarryAdminShipping;
                            $product[$key]['lowestDeliveryPrice'] = number_format($icarryLowShippingPrice,3);
                            $product[$key]['shipping_date'] = $shippingDate;
                        }
        
                    }else{
                        if(empty($productDimenstion->weight)){
                            $product[$key]['shipping_date'] = 'No Internation Shipping Available';
                        }
                        $userZipCode = $zipCode ?? '99999';
                        $fedex_shipping_rate = Helper::fedexRate(1, 'kg', $productDimenstion->weight ?? 1, $val->discount_price, $keyValue, $userZipCode, $userCountry->sortname, $proVendorAddress->zip_code ?? '99999', $proVendorAddress->country->sortname ?? 'KW', $max_shipping_days);
        
                        if(isset($fedex_shipping_rate['output'])){
                            foreach ($fedex_shipping_rate['output']['rateReplyDetails'] as $serviceDetail) {
                                $deliveryPrice = $serviceDetail['ratedShipmentDetails'][0]['totalNetCharge'];
                                if (isset($serviceDetail['commit']['dateDetail'])) {
                                    $deliveryDate = $serviceDetail['commit']['dateDetail']['dayFormat'];
                                } else {
                                    $deliveryDate = 'N/A';
                                }
        
                                if (isset($deliveryPrice)) {
                                    if(empty($product[$key]['lowestDeliveryPrice']) || $deliveryPrice < $product[$key]['lowestDeliveryPrice']) {
                                        $fedexLowShippingPrice = $deliveryPrice + $fedexAdminShipping;
                                        $product[$key]['shipping_date'] = $deliveryDate;
                                        $product[$key]['lowestDeliveryPrice'] = number_format($fedexLowShippingPrice,3);
                                    }
                                }
                            }
                        }else{
                            $product[$key]['shipping_date'] = 'No Internation Shipping Available';
                        }
                    }
                }
            }
        }
        
        return $product;
    }



    public function create()
    {
    }

    /**
     * get related products list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function relatedproduct(Request $request)
    {
        $currencycode = $request->currency_code;

        $query = Product::where('parent_id', 0)
            ->where('is_publish', 1)
            ->where('is_complete', 1)
            ->select('id', 'vendor_id', 'address_id', 'pname', 'giveaway_item_condition', 'product_type', 'item_type', 'p_price', 'short_description', 'long_description', 'featured_image', 'gallery_image', 'in_stock', 'stock_alert', 'delivery_size', 'serial_number', 'product_number', 'product_code', 'promotion_code', 'package_detail', 'fixed_discount_price', 'discount_percent');

        $proCount = Product::where('id', '!=', $request->product_id)
            ->where('cat_id', $request->cat_id)
            ->where('parent_id', 0)
            ->count();

        if ($proCount < 5) {
            $query->orderBy('id', 'DESC');
        } else {
            $vendorCategory = Category::where('id', $request->cat_id)->pluck('vendor_category')->first();
            $vendorIds = UserCategory::where('user_vendor_category_id', $vendorCategory)->pluck('user_id')->toArray();
            $query->whereIn('vendor_id', $vendorIds);
        }
        $product = $query->limit(5)->get();

        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
            $user_id = $user->id;
        }
        if(!empty($user)){
            $userAddressDetail = Address::where('user_id',$user->id)->where('is_default',1)->first();
        }else{
            $userAddressDetail = GuestUserData::where('device_id',$request->device_id)->where('type','address')->first();
        }

        $banner = Setting::where('name', '=', 'arrival_banner')->first('value');
        $products['product'] = [];
        $url = PageMeta::where('key', 'new_product_url')->first();
        if (count($product) > 0) {
            if(!empty($userAddressDetail)){
                $this->productCommondata($product, $currencycode, $request->device_id, 'fedexRate',$userAddressDetail->country_id,$userAddressDetail->zip_code,$userAddressDetail->city,$userAddressDetail->country,$request->is_def_address);

            }else{
                $this->productCommondata($product, $currencycode, $request->device_id, 'fedexRate',$request->country_id,$request->zip_code,$request->state,$request->is_def_address);
            }
            $products['product'] = $product;
            $banner['image']  = url('images/' . $banner->value);
            return response()->json(['status' => true, 'message' => "success", 'banner' => $banner['image'], 'related_product' => $products], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess", 'related_product' => $products], 200);
        }
    }

    /**
     * get a specific product's attributes list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function productAttributes(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required'
        ]);
        $resultattrdata = [];
        $currencycode = $request->currency_code;
        $product = Product::where('id', '=', $request->product_id)->first();
        if (!empty($product)) {
            if ($product->product_type == "single") {
                $productAttributes = ProductAttribute::where('product_id', $product->id)->groupBy('attr_id')->get();
                if (count($productAttributes) > 0) {
                    foreach ($productAttributes as $attr_key => $attr_val) {
                        $attr = Attribute::select('id', 'slug')->where('id', $attr_val->attr_id)->first();
                        $attrdata[] = $attr;
                    }
                    if (!empty($attrdata)) {
                        foreach ($attrdata as $d => $dv) {
                            $proattragain = ProductAttribute::where('attr_id', $dv->id)->get();
                            $attrval = [];
                            foreach ($proattragain as $ag => $proagain) {
                                $attrval[] = $proagain->attr_value_id;
                            }
                            $attr_value = AttributeValue::select('id', 'attr_id', 'slug')->whereIn('id', $attrval)->get();

                            $attrdata[$d]['attribute_value'] = $attr_value;
                        }
                    }
                    $resultattrdata[] = $attrdata;
                }
            } else {
                $variants = [];
                $variations = DB::table('variations')->where('parent_id', $request->product_id)->where('attribute_id', $request->attribute_id)->where('attribute_term_id', $request->attr_value_id)->get();
                foreach ($variations as $key => $vAL) {
                    $variants[] = $vAL->variant_id;
                }
                $resultattrdata = ProductVariants::select('parent_id', 'p_id', 'variant_value', 'variant_sku', 'variant_price', 'variant_stock', 'variant_images')->whereIn('id', $variants)->get();
                $arr_attr = [];
                foreach ($resultattrdata as $v_key => $v_val) {
                    foreach (json_decode($v_val->variant_value) as $key1 =>  $val1) {
                        $attrval = AttributeValue::where('id', $val1)->first();
                        $arr_attr[$key1]['key'] = $attrval->attr_value_name;
                        $arr_attr[$key1]['value'] = $val1;
                        $resultattrdata[$v_key]['variant_value'] = $arr_attr;
                    }
                }
            }

            return response()->json(['status' => true, 'message' => "success", 'attributes' => $resultattrdata], 200);
        } else {
            return response()->json(['status' => false, 'message' => "not found", 'attributes' => []], 200);
        }
    }

    /**
     * get newly added product api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    // public function newproduct(Request $request)
    // {
    //     $currencycode = $request->currency_code;
    //     $pro = Product::orderBY('products.id', 'DESC')->where('parent_id', '=', 0)->limit('10')->where('is_publish', '=', 1)->where('product_type', '!=', 'booking')->get();
   
    //     $banner = Setting::where('name', '=', 'arrival_banner')->first('value');
    //     $products = [];
    //     $url = PageMeta::where('key', 'new_product_url')->first();
    //     if (count($pro) > 0) {
    //         $this->productCommondata($pro, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code);
    //         $products['product'] = $pro;
    //         $banner['image']  = url('images/' . $banner->value);
    //         return response()->json(['status' => true, 'message' => "success", 'banner' => $banner['image'], 'product' => $products], 200);
    //     } else {
    //         return response()->json(['status' => false, 'message' => "unsuccess", 'product' => []], 200);
    //     }
    // }

    /**
     * get best seller or vendor api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    // public function bestseller(Request $request)
    // {
    //     $currencycode = $request->currency_code;
    //     $prod = Product::where('featured', '=', 1)->where('parent_id', '=', 0)->where('product_type', '!=', 'booking')->limit('5')->where('is_publish', '=', 1)->orderBy('id', 'DESC')->get();

    //     $products = [];
    //     if (count($prod) > 0) {
    //         $products['url'] = 'sfcsd';
    //         $this->productCommondata($prod, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code);
    //         $products['product'] = $prod;
    //         return response()->json(['status' => true, 'message' => "success", 'product' => $products], 200);
    //     } else {
    //         return response()->json(['status' => false, 'message' => "unsuccess", 'product' => []], 200);
    //     }
    // }


    /**
     * get all trending product list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function trendingProduct(Request $request)
    {
        try{
            $currencycode = $request->currency_code;
          
            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
            }
            if(!empty($user)){
                $userAddressDetail = Address::where('user_id',$user->id)->where('is_default',1)->first();
            }else{
                $userAddressDetail = GuestUserData::where('device_id',$request->device_id)->where('type','address')->first();
            }

            $pro = Product::where('is_trending', 1)
                ->where('parent_id', '=', 0)
                ->orderBy('updated_at','desc')
                ->where(function ($query) {
                    $query->where('in_stock', '>', 0)
                        ->orWhere('in_stock', '=', -1);
                })
                ->where('is_publish', '=', 1)
                ->where('is_complete', 1)
                ->select('id','vendor_id','address_id','pname','giveaway_item_condition','discount_percent','fixed_discount_price','product_type','item_type','p_price','short_description','long_description','featured_image','gallery_image','in_stock','stock_alert','delivery_size','serial_number','product_number','product_code','promotion_code','package_detail')
                ->limit(10)
                ->get();
                // dd($pro);
                
            $products = [];
            if (count($pro) > 0) {
                $products['url'] = 'sfcsd';

                if(!empty($userAddressDetail)){
                    $this->productCommondata($pro, $currencycode, $request->device_id, 'fedexRate',$userAddressDetail->country_id,$userAddressDetail->zip_code,$userAddressDetail->city,$userAddressDetail->country,$request->is_def_address);
                }else{
                    $this->productCommondata($pro, $currencycode, $request->device_id, 'fedexRate',$request->country_id,$request->zip_code,$request->state,$request->is_def_address);
                }
                $products['product'] = $pro;
                return response()->json(['status' => true, 'message' => "success", 'product' => $products], 200);
            } else {
                return response()->json(['status' => true, 'message' => "success", 'product' => []], 200);
            }
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }

    /**
     * get all featured product list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function Featureproduct(Request $request)
    {
        $currencycode = $request->currency_code;
   
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        if(!empty($user)){
            $userAddressDetail = Address::where('user_id',$user->id)->where('is_default',1)->first();
        }else{
            $userAddressDetail = GuestUserData::where('device_id',$request->device_id)->where('type','address')->first();
        }

        $pro = Product::where('is_popular', 1)
            ->where('parent_id', '=', 0)
            ->orderBy('updated_at','desc')
            ->where(function ($query) {
                $query->where('in_stock', '>', 0)
                    ->orWhere('in_stock', '=', -1);
            })
            ->where('is_publish', '=', 1)
            ->where('is_complete',1)
            ->select('id','vendor_id','address_id','pname','giveaway_item_condition','discount_percent','fixed_discount_price','product_type','item_type','p_price','short_description','long_description','featured_image','gallery_image','in_stock','stock_alert','delivery_size','serial_number','product_number','product_code','promotion_code','package_detail')
            ->limit(10)
            ->get();
        
        $products = [];
        if (count($pro) > 0) {
            $products['url'] = 'sfcsd';
            if(!empty($userAddressDetail)){
                $this->productCommondata($pro, $currencycode, $request->device_id, 'fedexRate',$userAddressDetail->country_id,$userAddressDetail->zip_code,$userAddressDetail->city,$userAddressDetail->country,$request->is_def_address);
            }else{
                $this->productCommondata($pro, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code,$request->is_def_address);
            }
            $products['product'] = $pro;
            return response()->json(['status' => true, 'message' => "success", 'product' => $products], 200);
        } else {
            return response()->json(['status' => true, 'message' => "success", 'product' => []], 200);
        }
    }

    /**
     * product collection api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // $product = $this->productCollection($pro, $request->device_id, 'fedexRate',$userAddressDetail->country_id,$userAddressDetail->zip_code,$userAddressDetail->city,$userAddressDetail->country);
    public function productCollection($products,$device_id = NULL, $keyValue = NULL,$countryId = NULL, $userZipCode = NULL,$state = NULL, $userAddress = NULL){
        $productData = [];
        $max_shipping_days = 0;
            foreach($products as $product){
                $product['pname'] =   $product->pname;
        
                if (!empty($product)) {
                    $product->featured_image = !empty($product->featured_image) ?  url('products/feature/' . $product->featured_image) : '';
                
                    $product->virtual_product_file =!empty($product->virtual_product_file) ?   url('products/video/' . $product->virtual_product_file) : '';
                    $gallery_data = [];
                    if (!empty($product->gallery_image)) {
                    // if (isset($product->gallery_image) && $product->gallery_image != "NULL") {
                        foreach (json_decode($product->gallery_image) as $gall_val) {
                            $value1 = url('products/gallery/' . $gall_val);
                            $gallery_data[] = $value1;
                        }
                        $product->gallery_image = $gallery_data;
                    }
                    $vendorAddress = Address::where('user_id' ,$product->vendor_id)->where('address_type','both')->first();
                    $cityName = $vendorAddress->city ?? '';
                    $product['vendor_city'] =$cityName;
                    $currency_code = 'USD';
                    
                    $product->return_policy_desc = $product->return_days . ' Days Refund.' . ' | ' . $product->return_policy_desc;
                    //cart & wishlist
                    if (Auth::guard('api')->check()) {
                        $user = Auth::guard('api')->user();
                        $user_id = $user->id;
                        $currency_code = isset($request->currency_code) ? $request->currency_code : (isset($user->currency) ? $user->currency : 'USD');
                    }

                    // $productRating = 0;
                    $averageRating = 0;
                    $ratings = Reviews::where('product_id', $product->id)->pluck('rating_number');
                    $ratingCount = $ratings->count();
                    
                    if ($ratingCount > 0) {
                        $totalRating = $ratings->sum();
                        $averageRating = $totalRating / $ratingCount;
                    }
                    
                    $product['rating'] = round($averageRating);

                    $add_to_cart = Product::where('id', $product->id)->first();
                    $addCart = User::where('id', $add_to_cart->vendor_id)->first();
                    if(isset($addCart->vendor_type) && $addCart->vendor_type == 'advertisement')
                    {
                        $product['add_to_cart'] = false;
                        $product['showcase_product'] = true;
                    }else{
                        $product['add_to_cart'] = true;
                        $product['showcase_product'] = false;
                    }
                

                    if (isset($user_id)) {
                        $Cart = Cart::where('user_id', $user_id)->where('product_id', $product->id)->first();
                        $product['in_cart'] = !empty($Cart) ? true : false;
                        $product['quantity'] = !empty($Cart) ? $Cart->quantity : null;

                        $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $product->id)->first();
                        $product['in_wishlist'] = !empty($wishlist) ? true : false;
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
    
                    //Store
                    $storedata = [];
                    $storemeta = VendorSetting::where('vendor_id', $product->vendor_id)->pluck('value', 'name');
                    $storedata['first_name'] = isset($storemeta['first_name']) ? $storemeta['first_name'] : '';
                    $storedata['last_name'] = isset($storemeta['last_name']) ? $storemeta['first_name'] : '';
                    $storedata['store_id'] = $product->vendor_id;
                    $storedata['profile_img'] = isset($storemeta['profile_img']) ? url('images/vendor/settings/' . $storemeta['profile_img'] ) : '';
                    $storedata['banner_img'] = isset($storemeta['banner_img']) ? url('images/vendor/settings' . $storemeta['banner_img'] ) : '';
                    $product['storemeta'] = $storedata;
        
                    // language
                    if (!empty($request->language) && ($request->language = "arabic")) {
                        $product['pname'] = $product->arab_pname;
                        $product['short_description'] = $product->arab_short_description;
                        $product['long_description'] = $product->arab_long_description;
                    }
        
                    $attributesVariants = $this->productsAttributesVariants($product->id,$currency_code);
        
                    $product['attributes'] = $attributesVariants['attributes'];
                    $product['variants'] = $attributesVariants['variants'];
                    if($product->product_type == 'booking'){
                        $product['serviceTimeSloat'] = ServiceTimeSloat::where('product_id',$product->id)->select('time_sloat','time_sloat_end')->get();
                        $product['productAvailability'] = ProductAvailability::where('product_id',$product->id)->select('qty','type','from_date','to_date')->first();
                    }

                    $product['shipping_date'] = '';
                    $product['lowestDeliveryPrice'] = '';
                    $totalWeight = 0;

                    if(($product->item_type != 'service') && ($product->item_type != 'virtual_product') && ($product->product_type != 'booking')) {
                        if(!empty($countryId) ){
                            $proVendor = User::where('id',$product->vendor_id)->first();
                            $proVendorProfile = VendorProfile::where('user_id',$product->vendor_id)->first();
                            $productDimenstion = InternationShippingDetail::where('product_id',$product->id)->first();
                            if(!empty($productDimenstion)){
                                $totalWeight = $productDimenstion->weight ?? 1 * 1;
                            }
                            
                            $product_shipping_days = (isset($product->shippingPolicy) && isset($product->shippingPolicy->days)) ? $product->shippingPolicy->days : 0;
                            $max_shipping_days = ($max_shipping_days < $product_shipping_days) ? $product_shipping_days : $max_shipping_days;
                            
                            $now = Carbon::now()->addDays($max_shipping_days)->format('Y-m-d');
                            $userCountry = Country::where('id', $countryId)->first('sortname');
                            if($product->item_type == 'giveaway')
                                $proVendorAddress = Address::where('id',$product->address_id)->first();
                            else
                                $proVendorAddress = Address::where('user_id',$product->vendor_id)->where('address_type','both')->first();
                            
                            $locationName = ($proVendor->is_vendor == 1) ? $product->vendor_id.' '.$proVendorProfile->store_name : $product->vendor_id.' '.$proVendor->first_name ?? 'Test Location';
                            // $locationName = !empty($product->icarry_warehouse_name) ? $product->icarry_warehouse_name : $proVendor->icarry_warehouse_name;

                            if(isset($countryId) && $countryId == 117 && isset($proVendorAddress->country_id) && $proVendorAddress->country_id == 117)
                            {
                                $icarryRate = 0;
                                $shippingDate = '';
                                $icarry_rate = Helper::iCarryGetRateApi($locationName, $userAddress, $userCountry->sortname, $state, $userZipCode, $productDimenstion->weight ?? 1, $productDimenstion->box_length, $productDimenstion->box_width, $productDimenstion->box_height, $totalWeight, $productDimenstion->units);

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
                                }
        
                                $product['lowestDeliveryPrice'] = $icarryRate;
                                $product['shipping_date'] = $shippingDate;
                            }else{
                                if(empty($productDimenstion->weight)){
                                    $product['shipping_date'] = 'No Internation Shipping Available';
                                }
                                $fedex_shipping_rate = Helper::fedexRate(1, 'kg', $productDimenstion->weight ?? 1, $product->discount_price, $keyValue, $userZipCode, $userCountry->sortname, $proVendorAddress->zip_code ?? '99999', $proVendorAddress->countryID->sortname ?? 'KW', $max_shipping_days);
                                if(isset($fedex_shipping_rate['output'])){
                                    foreach ($fedex_shipping_rate['output']['rateReplyDetails'] as $serviceDetail) {
                                        $deliveryPrice = $serviceDetail['ratedShipmentDetails'][0]['totalNetCharge'];
                                        if (isset($serviceDetail['commit']['dateDetail'])) {
                                            $deliveryDate = $serviceDetail['commit']['dateDetail']['dayFormat'];
                                        } else {
                                            $deliveryDate = 'N/A';
                                        }
                                        if (isset($deliveryPrice)) {
                                            if(empty($product['lowestDeliveryPrice']) || $deliveryPrice < $product['lowestDeliveryPrice']) {
                                                $product['shipping_date'] = $deliveryDate;
                                                $product['lowestDeliveryPrice'] = $deliveryPrice;
                                            }
                                        }
                                    }
                                }else{
                                    $product['shipping_date'] = 'No Internation Shipping Available';
                                }
                            }
                        }
                      
                    }

                    $productData[] = $product;
                }
            }
            
        return $productData;
    }

    /**
     * update specific product status by id api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateProductStatus(Request $request){
      $product = Product::where('id', '=', $request->product_id)->first();
      if(!$product){
        return response()->json(['status' => false, 'message' => "Product not found", 'product' => []], 200);
      } 
      $product->is_publish = $product->is_publish == 1 ? 0 : 1; 
      $product->save();
      return response()->json(['status' => true, 'message' => "Product updated", 'product' => []], 200);
    }

    /**
     * remove a product from list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function productDelete(Request $request){
        $user = Auth::guard('api')->user();
        $product = Product::where('id',$request->product_id)->where('vendor_id',$user->id)->first();
   
        if(!empty($product)){
            $address = Address::where('id',$product->address_id)->first();
            $shippingDetail = InternationShippingDetail::where('product_id',$product->id)->first();
            $guestProductData = GuestUserData::where('product_id',$product->id)->get();
            $cartData = Cart::where('product_id',$product->id)->get();
            if(!empty($cartData)){
                foreach($cartData as $cart){
                    $cart->delete();
                }
            }
            if(!empty($guestProductData)){
                foreach($guestProductData as $data){
                    $data->delete();
                }
            }
        
            if(!empty($address))
                $address->delete();
            if(!empty($shippingDetail))
                $shippingDetail->delete();
            $product->delete();
            return response()->json(['status' => true, 'message' => "Product deleted", 'product' => []], 200);
        }else{
            return response()->json(['status' => false, 'message' => "Product not found", 'product' => []], 200);
        }
        
    }

    /**
     * get all vendors list on the behalf of category id api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getVendorDetails(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
            $user_id = $user->id;
        }else{
            $user_id = $request->device_id;
        }
        
        if(!empty($user)){
            $userAddressDetail = Address::where('user_id',$user->id)->where('is_default',1)->first();
        }else{
            $userAddressDetail = GuestUserData::where('device_id',$request->device_id)->first();
        }

        $validator = Validator::make($request->all(), [
            'category_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }
        $getCategory = VenderCategory::where('id',$request->category_id)->first();
        if(!$getCategory){
            return response()->json(['status' => false, 'message' =>'Invalid category id' ], 200);
        }

        $data = UserCategory::where('user_vendor_category_id', $request->category_id)
                ->join('users', 'users.id', '=', 'user_user_category.user_id')
                ->join('products', 'products.vendor_id', '=', 'users.id')
                ->select('users.id', 'store_logo', 'store_image', 'banner_profile','store_logo_app','store_logo_web','store_url','banner_profile_app','banner_profile_web', 'store_name', 'email', 'store_phone', 'description', DB::raw('count(products.vendor_id) as count'))
                ->groupBy('users.id', 'store_logo', 'store_image', 'banner_profile','store_logo_app','store_logo_web','banner_profile_app','banner_profile_web', 'store_name', 'email', 'store_phone', 'description');

        if($request->search){
            $data->where('store_name','like' ,"%$request->search%");
        }

        $goldData = VendorPromotion::where('category_id',$request->category_id)->where('promotion_level','gold')->select('promotion_level','promotion_type','product_store_id','banner')->first(); 
        $silverData= VendorPromotion::where('category_id',$request->category_id)->select('promotion_level','promotion_type','product_store_id','banner')->where('promotion_level','silver')->first(); 
        $bronzeData = VendorPromotion::where('category_id',$request->category_id)->select('promotion_level','promotion_type','product_store_id','banner')->where('promotion_level','bronze')->first(); 
        if(!empty($goldData)){
        $goldData->banner = !empty($goldData->banner) ? url('vendor/image',$goldData->banner): '';
        }
        if(!empty($silverData)){
            $silverData->banner = !empty($silverData->banner) ? url('vendor/image',$silverData->banner): '';
        }
        if(!empty($bronzeData)){
        $bronzeData->banner = !empty($bronzeData->banner) ? url('vendor/image',$bronzeData->banner): '';
        }
        $data = $data->paginate($request->pagination ?? 10); 
     
        foreach($data as $item){
            $item->store_logo = !empty($item->store_logo) ? url('vendor-shop',$item->store_logo) :  ''; 
            $item->store_image = !empty($item->store_image) ? url('vendor-shop',$item->store_image) :  ''; 
            $item->banner_profile = !empty($item->banner_profile) ? url('vendor-shop',$item->banner_profile) :  '';
            $item->store_logo_app = !empty($item->store_logo_app) ?  url('images/vendor/thumbnail',$item->store_logo_app) : '';
            $item->store_logo_web = !empty($item->store_logo_web) ?  url('images/vendor/thumbnail',$item->store_logo_web) : '';
            $item->banner_profile_app = !empty($item->banner_profile_app) ?  url('images/vendor/thumbnail',$item->banner_profile_app) : '';
            $item->banner_profile_web = !empty($item->banner_profile_web) ?  url('images/vendor/thumbnail',$item->banner_profile_web) : '';
           
        }
        $pro = Product::where('parent_id', 0)->where('cat_id', $getCategory->id);
        if(!empty($userAddressDetail->country_id)){
            $pro = $this->productCollection($pro->get(), $request->device_id, 'fedexRate',$userAddressDetail->country_id,$userAddressDetail->zip_code,$userAddressDetail->city,$userAddressDetail->country);
        }else{
            $product = $this->productCollection($pro->get());
        }

        return response()->json(['status' => true, 'message' => "success", 'user' => $data,'category_name' => $getCategory->name ?? '','total_page'=>$data->lastPage() , 'product'=>$product ??[],'goldData' => $goldData,'silverData' => $silverData,'bronzeData' => $bronzeData], 200);
    }


    // public function getShopByProduct(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'category_id' => 'required',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
    //     }

    //     $getCategory = VenderCategory::where('id', $request->category_id)->first();
    //     if (!$getCategory) {
    //         return response()->json(['status' => false, 'message' => 'Invalid category id'], 200);
    //     }

    //     $data = Category::where('vendor_category', $request->category_id)->first();
    //     if ($data) {
    //         $subCategories = Category::where('parent_id', $data->id)->pluck('id')->toArray();
    //         $categoryIds = array_merge([$data->id], $subCategories);

    //         $pro = Product::whereIn('cat_id', $categoryIds)->where('parent_id', 0)->paginate($request->pagination ?? 10);
    //         $product = $this->productCollection($pro);
    //     }
    //     $goldData = VendorPromotion::where('category_id', $request->category_id)
    //         ->where('promotion_level', 'gold')
    //         ->select('promotion_level', 'promotion_type', 'product_store_id', 'banner')
    //         ->first();

    //     $silverData = VendorPromotion::where('category_id', $request->category_id)
    //         ->select('promotion_level', 'promotion_type', 'product_store_id', 'banner')
    //         ->where('promotion_level', 'silver')
    //         ->first();

    //     $bronzeData = VendorPromotion::where('category_id', $request->category_id)
    //         ->select('promotion_level', 'promotion_type', 'product_store_id', 'banner')
    //         ->where('promotion_level', 'bronze')
    //         ->first();

    //     if (!empty($goldData)) {
    //         $goldData->banner = !empty($goldData->banner) ? url('vendor/image', $goldData->banner) : '';
    //     }

    //     if (!empty($silverData)) {
    //         $silverData->banner = !empty($silverData->banner) ? url('vendor/image', $silverData->banner) : '';
    //     }

    //     if (!empty($bronzeData)) {
    //         $bronzeData->banner = !empty($bronzeData->banner) ? url('vendor/image', $bronzeData->banner) : '';
    //     }

    //     return response()->json(['status' => true,'message' => "success",'category_name' => $getCategory->name ?? '','product' => $product ?? [],'total_page'=>$product->lastPage(),'goldData' => $goldData,'silverData' => $silverData,'bronzeData' => $bronzeData], 200);
    // }

    public function getShopByProduct(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
            // $user_id = $user->id;
        }
        // else{
        //     $user_id = $request->device_id;
        // }
        
        if(!empty($user)){
            $userAddressDetail = Address::where('user_id',$user->id)->where('is_default',1)->first();
        }else{
            $userAddressDetail = GuestUserData::where('device_id',$request->device_id)->where('type','address')->first();
        }

        $validator = Validator::make($request->all(), [
            'category_id' => 'required',
        ]);

        if($validator->fails()){
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        $getCategory = VenderCategory::where('id', $request->category_id)->first();
        if(!$getCategory){
            return response()->json(['status' => false, 'message' => 'Invalid category id'], 200);
        }

        $vendorIDs = UserCategory::where('user_vendor_category_id',$request->category_id)->pluck('user_id')->toArray();

        $pro = Product::where(function ($query) use ($vendorIDs, $request) {
                $query->whereIn('vendor_id', $vendorIDs)
                        ->orWhere('cat_id_2', $request->category_id);
            })
            ->where('is_publish', 1)
            ->where('is_complete', 1)
            ->where(function ($query_new) {
                $query_new->where('parent_id', 0)
                            ->where(function ($query) {
                                $query->where('in_stock', '>', 0)
                                    ->orWhere('in_stock', '=', -1);
                            });
            })
            ->select('id', 'vendor_id', 'address_id', 'pname', 'giveaway_item_condition', 'product_type', 'discount_percent', 'fixed_discount_price', 'item_type', 'p_price', 'short_description', 'long_description', 'featured_image', 'gallery_image', 'in_stock', 'stock_alert', 'delivery_size', 'serial_number', 'product_number', 'product_code', 'promotion_code', 'package_detail', 'is_publish', 'is_complete')
            ->paginate($request->pagination ?? 10);

        if(!empty($userAddressDetail->country_id)){
            $product = $this->productCollection($pro, $request->device_id, 'fedexRate',$userAddressDetail->country_id,$userAddressDetail->zip_code,$userAddressDetail->city,$userAddressDetail->country);
        }else{
            $product = $this->productCollection($pro);
        }

        $goldData = VendorPromotion::where('category_id', $request->category_id)
            ->where('promotion_level', 'gold')
            ->select('promotion_level', 'promotion_type', 'product_store_id', 'banner')
            ->first();
        
        $silverData = VendorPromotion::where('category_id', $request->category_id)
            ->select('promotion_level', 'promotion_type', 'product_store_id', 'banner')
            ->where('promotion_level', 'silver')
            ->first();
        
        $bronzeData = VendorPromotion::where('category_id', $request->category_id)
            ->select('promotion_level', 'promotion_type', 'product_store_id', 'banner')
            ->where('promotion_level', 'bronze')
            ->first();
        
        if (!empty($goldData)) {
            $goldData->banner = !empty($goldData->banner) ? url('vendor/image', $goldData->banner) : '';
        }
        
        if (!empty($silverData)) {
            $silverData->banner = !empty($silverData->banner) ? url('vendor/image', $silverData->banner) : '';
        }

        if (!empty($bronzeData)) {
            $bronzeData->banner = !empty($bronzeData->banner) ? url('vendor/image', $bronzeData->banner) : '';
        }

        return response()->json(['status' => true, 'message' => "success",'category_name' => $getCategory->name ?? '','product'=>$pro ,'goldData' => $goldData,'silverData' => $silverData,'bronzeData' => $bronzeData], 200);
        // return response()->json(['status' => true, 'message' => "success",'category_name' => $getCategory->name ?? '','product'=>$product ??[],'total_page'=>$pro ,'goldData' => $goldData,'silverData' => $silverData,'bronzeData' => $bronzeData], 200);

    }


    /**
     * get single product detail api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function singleproduct(Request $request)
    // {
    //     if ($request->slug) {
    //         $product = Product::where('slug', '=', $request->slug)->first();
    //     } else {
    //         $product = Product::where('id', '=', $request->id)->first();
    //     }
    //     if(!$product){
    //         return response()->json(['status' => false, 'message' => "Product not found", 'product' => []], 200);
    //     }
    //     $product['pname'] =   $product->pname;
    //     $max_shipping_days = 0;
       
    //     if (!empty($product)) {
    //         $product->featured_image = !empty($product->featured_image) ?  url('products/feature/' . $product->featured_image) : '';
    //         $product->feature_image_app = !empty($product->feature_image_app) ?  url('products/thumbnail/' . $product->feature_image_app) : '';
    //         $product->feature_image_web = !empty($product->feature_image_web) ?  url('products/thumbnail/' . $product->feature_image_web) : '';
    //         $product->virtual_product_file =!empty($product->virtual_product_file) ?   url('products/video/' . $product->virtual_product_file) : '';
    //         $gallery_data = [];
    //         if(!empty($product->featured_image)){
    //             $gallery_data[] = $product->featured_image;
    //         }
     
    //         if (isset($product->gallery_image) && $product->gallery_image != "null") {
    //             foreach (json_decode($product->gallery_image) as $gall_val) {
    //                 $value1 = url('products/gallery/' . $gall_val);
    //                 $gallery_data[] = $value1;
    //             }
    //             $product->gallery_image = $gallery_data;
    //         }
    //         $currency_code = 'USD';
            
    //         $product->return_policy_desc = $product->return_days . ' Days Refund.' . ' | ' . $product->return_policy_desc;

    //         $product->views = isset($product->views) ? $product->views + 1 : 1;
    //         //cart & wishlist
    //         if (Auth::guard('api')->check()) {
    //             $user = Auth::guard('api')->user();
    //             $user_id = $user->id;
    //             $currency_code = isset($request->currency_code) ? $request->currency_code : (isset($user->currency) ? $user->currency : 'KWD');
    //         }

                
    //         $averageRating = 0;
    //         $ratings = Reviews::where('product_id', $product->id)->pluck('rating_number');
    //         $ratingCount = $ratings->count();
            
    //         if ($ratingCount > 0) {
    //             $totalRating = $ratings->sum();
    //             $averageRating = $totalRating / $ratingCount;
    //         }
    //         $product['rating'] = round($averageRating);

           
    //         if (isset($user_id)) {
    //             $Cart = Cart::where('user_id', $user_id)->where('product_id', $product->id)->first();
    //             $product['in_cart'] = !empty($Cart) ? true : false;
    //             $product['quantity'] = !empty($Cart) ? $Cart->quantity : null;

    //             $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $product->id)->first();
    //             $product['in_wishlist'] = !empty($wishlist) ? true : false;

    //             $before_purchase = OrderedProducts::where('product_id', $product->id)
    //                 ->where('user_id', $user_id)
    //                 ->where('status', 'delivered')
    //                 ->first();

    //             $product['before_purchase'] = !empty($before_purchase) ? true : false;

    //             $review = Reviews::where('user_id', $user_id)
    //                 ->where('product_id', $product->id)
    //                 ->first();

    //             $product['already_review'] = !empty($review) ? true : false;

    //         } else {
    //             $product['in_cart'] = false;
    //             $product['in_wishlist'] = false;
    //             $product['before_purchase'] = false;
    //             $product['already_review'] = false;
    //         }
           
    //         $add_to_cart = Product::where('id', $product->id)->first();
    //         $addCart = User::where('id', $add_to_cart->vendor_id)->first(); 
    //         $product['store_name'] =  $addCart->store_name ?? '';
    //         if(!empty($addCart))
    //         {
    //             $product['add_to_cart'] = $addCart->vendor_type == 'advertisement' ? false : true;
    //         }

    //         // currency 
    //         if (!empty($currency_code)) {
    //             $currency = $this->currencyFetch($currency_code);
    //             $product['currency_sign'] = $currency['sign'] ?? '';
    //             $product['currency_code'] = $currency['code'] ?? '';
    //         }

    //         //Store
    //         $storedata = [];
    //         $storemeta = VendorSetting::where('vendor_id', $product->vendor_id)->pluck('value', 'name');
    //         $vendorDetails = User::where('id',$product->vendor_id)->first();

    //         $vendorZipCode = Address::where('user_id',$product->vendor_id)->where('address_type','both')->first();

    //         $storedata['first_name'] = isset($storemeta['first_name']) ? $storemeta['first_name'] : '';
    //         $storedata['last_name'] = isset($storemeta['last_name']) ? $storemeta['last_name'] : '';
    //         $storedata['store_id'] = $product->vendor_id;
    //         $storedata['profile_img'] = isset($vendorDetails['profile_image']) ? url('images/vendor/settings/' . $vendorDetails['profile_image'] ) : '';
    //         $storedata['banner_profile'] = isset($vendorDetails['banner_profile']) ? url('images/vendor/settings/' . $vendorDetails['banner_profile'] ) : '';
    //         $product['storemeta'] = $storedata;

    //         // language
    //         if (!empty($request->language) && ($request->language = "arabic")) {
    //             $product['pname'] = $product->arab_pname;
    //             $product['short_description'] = $product->arab_short_description ?? '';
    //             $product['long_description'] = $product->arab_long_description ?? '';
    //         }

    //         $attributesVariants = $this->productsAttributesVariants($product->id,$currency_code);

    //         $product['attributes'] = $attributesVariants['attributes'];
    //         $product['variants'] = $attributesVariants['variants'];
    //         if($product->product_type == 'booking'){
    //             $product['serviceTimeSloat'] = ServiceTimeSloat::where('product_id',$product->id)->select('id','time_sloat','time_sloat_end')->get();
    //             $product['productAvailability'] = ProductAvailability::where('product_id',$product->id)->select('qty','type','from_date','to_date')->first();
    //         }

    //         $product['lowestDeliveryPrice'] = '';
    //         $product['shipping_date'] = '';

    //         $product_shipping_days = (isset($product->shippingPolicy) && isset($product->shippingPolicy->days)) ? $product->shippingPolicy->days : 0;
    //         $max_shipping_days = ($max_shipping_days < $product_shipping_days) ? $product_shipping_days : $max_shipping_days;
            
    //         $localShippinDate = Carbon::now()->addDays($max_shipping_days)->format('Y-m-d');

    //         $user_country_id = isset($request->country_id) ? $request->country_id : (isset($user->country_id) ? $user->country_id : '');
    //         if(isset($user_country_id) && $user_country_id == 117 && isset($vendorDetails->country_id) && $vendorDetails->country_id == 117)
    //         {
    //             $shippingMethods = ['economic', 'standard', 'express', 'free'];
                
    //             foreach ($shippingMethods as $method) {
    //                 $key = $method . '_shipping_is_applied';
    //                 $overKey = $method . '_shipping_over';
                    
    //                 if (Setting::getValueByKey($key) == 'on') {
    //                     $product_Shipping = Setting::getDataByKey($overKey)->toArray() + ['vendor_id' => $vendorDetails->id];

    //                     $shippingPrice = $product_Shipping['value']; 
                        
    //                     // Check if this shipping method has a lower price than the current lowest price
    //                     if (empty($product['lowestDeliveryPrice']) || $shippingPrice < $product['lowestDeliveryPrice']) {
    //                         $product['lowestDeliveryPrice'] = $shippingPrice;
    //                         $product['shipping_date'] = $localShippinDate;
    //                     }
    //                 }
    //             }
    //         }else{
    //             if(empty($product->weight)){
    //                 $product['shipping_date'] = 'No Internation Shipping Available';
    //             }
    //             $userZipCode = $request->zip_code ?? '99999';
    //             $userCountry = Country::where('id', $request->country_id ?? '117')->first('sortname');
    //             $fedex_shipping_rate = Helper::fedexRate(1, 'kg', $product->weight, $product->s_price, $request->key, $userZipCode, $userCountry->sortname, $vendorZipCode->zip_code ?? '99999', $vendorDetails->country->sortname ?? 'KW', $max_shipping_days);
    //             // if(isset($fedex_shipping_rate->output) && !empty($fedex_shipping_rate->output)){
    //             if(isset($fedex_shipping_rate['output'])){
    //                 foreach ($fedex_shipping_rate['output']['rateReplyDetails'] as $serviceDetail) {
    //                     $deliveryPrice = $serviceDetail['ratedShipmentDetails'][0]['totalNetCharge'];
    //                     if (isset($serviceDetail['commit']['dateDetail'])) {
    //                         $deliveryDate = $serviceDetail['commit']['dateDetail']['dayFormat'];
    //                     } else {
    //                         // If the delivery date is unavailable, set it to a default value or handle it accordingly
    //                         $deliveryDate = 'N/A';
    //                     }
    //                     // Check if delivery date is available
    //                     if (isset($deliveryPrice)) {
    //                         if(empty($product['lowestDeliveryPrice']) || $deliveryPrice < $product['lowestDeliveryPrice']) {
    //                             $product['shipping_date'] = $deliveryDate;
    //                             // $product['shipping_date'] = $deliveryDate;
    //                             // $product['shipping_date'] = $serviceDetail['commit']['dateDetail']['dayFormat'];
    //                             $product['lowestDeliveryPrice'] = $deliveryPrice;
    //                         }
    //                     }
    //                 }
    //             }else{
    //                 $product['shipping_date'] = 'No Internation Shipping Available';
    //             }
    //             // }
    //         }

    //         return response()->json(['status' => true, 'message' => "single product", 'product' => $product], 200);
    //     } else {
    //         return response()->json(['status' => true, 'message' => "single product", 'product' => []], 200);
    //     }
    // }

    /**
     * get all filters list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function allFilters(Request $request)
    {
        if ($request->category_id) {
            $product = Product::whereIn('cat_id', $request->category_id)->where('parent_id', 0)->get();
            $pro_id = [];
            $attrdata = [];

            if (count($product) > 0) {
                foreach ($product as $key => $value) {
                    $pro_id[] = $value->id;
                }
                if (!empty($pro_id)) {
                    $proattr = ProductAttribute::whereIn('product_id', $pro_id)->groupBy('attr_id')->get();
                    if (count($proattr) > 0) {
                        foreach ($proattr as $attr_key => $attr_val) {
                            $attr = Attribute::select('id', 'slug')->where('id', $attr_val->attr_id)->first();
                            $attrdata[] = $attr;
                        }

                        if (!empty($attrdata)) {
                            foreach ($attrdata as $d => $dv) {
                                $proattragain = ProductAttribute::where('attr_id', $dv->id)->get();
                                $attrval = [];
                                foreach ($proattragain as $ag => $proagain) {
                                    $attrval[] = $proagain->attr_value_id;
                                }
                                $attr_value = AttributeValue::select('id', 'attr_id', 'slug')->whereIn('id', $attrval)->get();
                                $attrdata[$d]['attribute_value'] = $attr_value;
                            }
                        }
                        return response()->json(['status' => true, 'message' => "success", 'attributes' => $attrdata], 200);
                    } else {
                        return response()->json(['status' => false, 'message' => "unsuccess", 'attributes' => []], 200);
                    }
                } else {
                    return response()->json(['status' => false, 'message' => "unsuccess", 'attributes' => []], 200);
                }
            } else {
                return response()->json(['status' => false, 'message' => "unsuccess", 'attributes' => []], 200);
            }
        } else {
            $attributes = Attribute::select('id', 'slug')->get();

            if (count($attributes) > 0) {

                foreach ($attributes as $key => $value) {
                    $attributesValue = AttributeValue::select('id', 'attr_id', 'slug')->where('attr_id', $value->id)->get();
                    $attributes[$key]['attributes_value'] = $attributesValue;
                }
                return response()->json(['status' => true, 'message' => "success", 'attributes' => $attributes], 200);
            } else {
                return response()->json(['status' => false, 'message' => "unsuccess", 'attributes' => []], 200);
            }
        }
    }

    /**
     * filter by price product list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function filterProduct(Request $request)
    {
        DB::enableQueryLog();

        $product = Product::select('products.*')->where('parent_id', '=', 0)->where('is_publish',1);
        if (!empty($request->sorting)) {
            $product->orderBy('id', $request->sorting);
        }

        if (!empty($request->category_id)) {
            $product->where('cat_id', $request->category_id);
        }

        if (!empty($request->filter_data[0]) && $request->filter_data[0]['type'] == "attribute" && !empty($request->filter_data[0]['attributes_id'])) {

            $imp = $request->filter_data[0]['attributes_id'];
            $proattr = [];
            $proAttr = DB::table('product_attributes')->whereIn('attr_id', $imp)->get();
            foreach ($proAttr as $key => $val) {
                $proattr[] = $val->product_id;
            }
            $product->whereIn('id', $proattr);
        }

        if (!empty($request->filter_data[0]) && $request->filter_data[0]['type'] == "attribute_value" && !empty($request->filter_data[0]['attributes_value_id'])) {

            $imp1   =   $request->filter_data[0]['attributes_value_id'];
            $proattr1 = [];
            $proAttr1 = DB::table('product_attributes')->whereIn('attribute_value', $imp1)->get();
            foreach ($proAttr1 as $key1 => $val1) {
                $proattr1[] = $val->product_id;
            }
            $product->whereIn('id', $proattr1);
        }

        if ($request->filter_data[2]['min_price']) {
            $product->where('s_price', '>=', $request->filter_data[2]['min_price'])->where('s_price', '<=', $request->filter_data[2]['max_price']);
        }

        $data = $product->get();

        return response()->json(['status' => true, 'message' => "success", 'data' => $data], 200);
    }

    /**
     * get all virtual products list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getVirtualProducts(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
            $user_id = $user->id;
        }else{
            $user_id = $request->device_id;
        }
        
        if(!empty($user)){
            $userAddressDetail = Address::where('user_id',$user->id)->where('is_default',1)->first();
        }else{
            $userAddressDetail = GuestUserData::where('device_id',$request->device_id)->first();
        }
        
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:digital_reader,voice',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 200);
        }
        $pro = Product::where('parent_id', 0)->select('id','vendor_id','address_id','pname','giveaway_item_condition','product_type','item_type','p_price','short_description','long_description','featured_image','gallery_image','in_stock','stock_alert','delivery_size','serial_number','product_number','product_code','promotion_code','package_detail')->orderBy('id','desc');
        if($request->search){
            $pro->where('pname', 'like', "%$request->search%");
        }

        if($request->type=='digital_reader'){
            $pro->where('virtual_product_type','digital_reader');
        }
        if($request->type=='voice'){
            $pro->where('virtual_product_type','voice');
        }
        
        // $product = $this->productCollection($pro->get());
        if(!empty($userAddressDetail->country_id)){
            $product = $this->productCollection($pro->get(), $request->device_id, 'fedexRate',$userAddressDetail->country_id,$userAddressDetail->zip_code,$userAddressDetail->city,$userAddressDetail->country);
        }else{
            $product = $this->productCollection($pro->get());
        }

        if (count($product) > 0) {
            return response()->json(['status' => true, 'message' => "products", 'product' => $product], 200);
        } else {
            return response()->json(['status' => false, 'message' => "products", 'product' => []], 200);
        }
    }

    /**
     * get auth vendor product list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function vendorPendingProductList(Request $request)
    {
        $user = Auth::guard('api')->user();
        // if (!empty($request->page) && !empty($request->pagination)) {
            $page = $request->page ?? 1;
            $pagination = $request->pagination ?? 50;
            // if()){
            //     $pro = Product::where('vendor_id','=', $user->id)
            //         ->
            //         ->where('parent_id', 0)
            //         ->whereIn('is_publish', [0, 2])
            //         ->select('id','vendor_id','address_id','pname','giveaway_item_condition','product_type','item_type','p_price','short_description','long_description','featured_image','gallery_image','in_stock','stock_alert','delivery_size','serial_number','product_number','product_code','promotion_code','package_detail')
            //         ->orderBy('id', 'desc')
            //         ->offset(($page - 1) * $pagination)
            //         ->paginate($request->pagination ?? 50);

            $productQuery = Product::query();
            $productQuery->where('vendor_id','=', $user->id)
            ->where('parent_id', 0)
            ->whereIn('is_publish', [0, 2])
            ->select('id','vendor_id','address_id','pname','giveaway_item_condition','product_type','item_type','p_price','short_description','long_description','featured_image','gallery_image','in_stock','stock_alert','delivery_size','serial_number','product_number','product_code','promotion_code','package_detail');
            
            
            // $productQuery->where(function ($pro_new) use ($request) {
            //     $pro_new->where('pname', 'like', "%$request->search%");
            // });
           

            if(!empty($request->filter_type)){
                $productQuery->where('item_type',$request->filter_type);
            }

            if(!empty($request->search)){
                $productQuery->where('pname','like',"%$request->search%");
            }

            $pro = $productQuery->orderBy('id', 'desc')
            ->offset(($page - 1) * $pagination)
            ->paginate($pagination);


            // if(!empty($request->keyword)){
            //     $pro->where('product_type','like', "%$request->keyword%");
            // }
            // dd($request->filter_type);
            // if (!empty($request->location)) {
                
            //     $pro->leftJoin('city_user', 'city_user.user_id', '=', 'products.vendor_id')->where('city_user.city_id', $request->location);
            // }
            
            $product = $this->productCollection($pro,$request->zipCode);
        // }
        //  else {
        //     $pro = Product::where('parent_id', false)->where('vendor_id', $user->id)->where('is_publish',0)->orWhere('is_publish',2);

        //     $pro->where(function ($pro_new) use ($request) {
        //         $pro_new->where('id', 'like', "%$request->search%")
        //         ->orWhere('pname', 'like', "%$request->search%");
        //     });
            
        //     if($request->keyword){
        //         $pro->where('product_type','like', "%$request->keyword%");
        //     }
           
        //     if (!empty($request->location)) {

        //         $pro->leftJoin('vendorsettings', 'vendorsettings.vendor_id', '=', 'products.vendor_id');

        //         $pro->where('vendorsettings.value', '=', $request->location)->select('products.*', 'vendorsettings.name');
        //     }
        
        //     $product = $this->productCollection($pro->orderBy('id','desc')->get(),$request->zipCode);
        // }

        if (count($product) > 0) {
            foreach ($product as $key => $val) {
                $add_to_cart = Product::where('id', $val->id)->first();
                $addCart = User::where('id', $add_to_cart->vendor_id)->first();
                if(!empty($addCart))
                {
                    if ($addCart->vendor_type == 'advertisement') {
                        $product[$key]['add_to_cart'] = false;
                    }else{
                        $product[$key]['add_to_cart'] = true;
                    }
                }

                $carte = Category::where('id', $add_to_cart->cat_id)->first();
                if(!empty($carte))
                {
                    $product[$key]['category_name'] = $carte->title;
                }else{
                    $product[$key]['category_name'] = '';
                }
           
            }
            return response()->json(['status' => true, 'message' => "products", 'pending_product' => $product ], 200);
        } else {
            return response()->json(['status' => false, 'message' => "products", 'pending_product' => []], 200);
        }
    }

    public function vendorApprovedProductList(Request $request)
    {
        $user = Auth::guard('api')->user();
        if (!empty($request->page) && !empty($request->limit)) {
            $page = $request->page;
            $limit = $request->limit;
            // $pro = Product::where('vendor_id',$user->id)->where('parent_id',0)->where('in_stock', '>', 0)->where('is_publish',1)->where('no_need_stock',1);
            if(!empty($request->filter_type)){
                $pro = Product::where('vendor_id',$user->id)
                    ->where('item_type',$request->filter_type)
                    ->where('parent_id',0)
                    ->select('id','vendor_id','address_id','pname','giveaway_item_condition','product_type','item_type','p_price','short_description','long_description','featured_image','gallery_image','in_stock','stock_alert','delivery_size','serial_number','product_number','product_code','promotion_code','package_detail')
                    ->where('is_publish',1)
                    ->where('is_complete',1);

                    // $pro = $pro->paginate($request->pagination ?? 10); 

            }else{
                $pro = Product::where('vendor_id',$user->id)
                    ->where('parent_id',0)
                    ->select('id','vendor_id','address_id','pname','giveaway_item_condition','product_type','item_type','p_price','short_description','long_description','featured_image','gallery_image','in_stock','stock_alert','delivery_size','serial_number','product_number','product_code','promotion_code','package_detail')
                    ->where('is_publish',1)
                    ->where('is_complete',1);
            }

            $pro->where(function ($pro_new) use ($request) {
                $pro_new->where('id', 'like', "%$request->search%")
                ->orWhere('pname', 'like', "%$request->search%");
            });
            
            if($request->keyword){
                $pro->where('product_type','like', "%$request->keyword%");
            }

            if (!empty($request->location)) {

                $pro->leftJoin('city_user', 'city_user.user_id', '=', 'products.vendor_id')->where('city_user.city_id', $request->location);
            }

            $product = $this->productCollection($pro->limit($limit)->offset(($page - 1) * $limit)->orderBy('id','desc')->get(),$request->zipCode);
        } else {
            $pro = Product::where('parent_id', 0)
                ->where('vendor_id', $user->id)
                ->select('id','vendor_id','address_id','pname','giveaway_item_condition','product_type','item_type','p_price','short_description','long_description','featured_image','gallery_image','in_stock','stock_alert','delivery_size','serial_number','product_number','product_code','promotion_code','package_detail')
                ->where('is_publish',1)
                ->where('is_complete',1);

            $pro->where(function ($pro_new) use ($request) {
                $pro_new->where('id', 'like', "%$request->search%")
                ->orWhere('pname', 'like', "%$request->search%");
            });
            
            if($request->keyword){
                $pro->where('product_type','like', "%$request->keyword%");
            }
           
            if (!empty($request->location)) {

                $pro->leftJoin('vendorsettings', 'vendorsettings.vendor_id', '=', 'products.vendor_id');

                $pro->where('vendorsettings.value', '=', $request->location)->select('products.*', 'vendorsettings.name');
            }
        
            $product = $this->productCollection($pro->orderBy('id','desc')->paginate($request->pagination),$request->zipCode);
        }

        // dd($product);
        if (count($product) > 0) {
            foreach ($product as $key => $val) {
                $add_to_cart = Product::where('id', $val->id)->first();
                $addCart = User::where('id', $add_to_cart->vendor_id)->first();
                if(!empty($addCart))
                {
                    if ($addCart->vendor_type == 'advertisement') {
                        $product[$key]['add_to_cart'] = false;
                    }else{
                        $product[$key]['add_to_cart'] = true;
                    }
                }

                $carte = Category::where('id', $add_to_cart->cat_id)->first();
                if(!empty($carte))
                {
                    $product[$key]['category_name'] = $carte->title;
                }else{
                    $product[$key]['category_name'] = '';
                }
           
            }
            return response()->json(['status' => true, 'message' => "products", 'approve_product' => $product ], 200);
        } else {
            return response()->json(['status' => false, 'message' => "products", 'approve_product' => []], 200);
        }
    }

    /**
     * get value of the day api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function valueOfTheDay(Request $request)
    {
        $currentDate  = Carbon::now()->toDateString();
        $currencycode = $request->currency_code;
        $pro = Product::where('parent_id', 0)->where('product_type', '!=', 'giftcard')->where('product_type', '!=', 'card')->whereDate('offer_end_date', '>=', $currentDate)->where('is_publish', '=', 1);
        if (!empty($request->location)) {
            $pro->leftJoin('city_user', 'city_user.user_id', '=', 'products.vendor_id')->where('city_user.city_id', $request->location);
        }
        $product = $pro->get();
        $banner = Setting::where('name', '=', 'value_banner')->first('value');

        if (count($product) > 0) {
            // $this->productCommondata($product, $currencycode);
            $this->productCommondata($product, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code);
            return response()->json(['status' => true, 'message' => "success", 'banner' =>  $banner['image'], 'product' => $product], 200);
        } else {

            return response()->json(['status' => false, 'message' => "no products", 'product' => []], 200);
        }
    }


    /**
     * get top 100 product list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function topHunderd(Request $request)
    {
        $currencycode = $request->currency_code;
        $pro = Product::where('parent_id', 0)->where('product_type', '!=', 'giftcard')->where('product_type', '!=', 'card')->where('top_hunderd', 1)->where('is_publish', '=', 1);
        if (!empty($request->location)) {
            $pro->leftJoin('city_user', 'city_user.user_id', '=', 'products.vendor_id')->where('city_user.city_id', $request->location);
        }
        $product = $pro->get();
        $banner = Setting::where('name', '=', 'top_banner')->first('value');

        if (count($product) > 0) {
            // $this->productCommondata($product, $currencycode);
            $this->productCommondata($product, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code);
            return response()->json(['status' => true, 'message' => "success", 'banner' =>  $banner['image'], 'product' => $product], 200);
        } else {
            return response()->json(['status' => false, 'message' => "no products", 'product' => []], 200);
        }
    }

    public function feedback()
    {
        //
    }


    /**
     * add feedback on a product api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function feedbacksave(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $user_id = $user->id;
        $validator = Validator::make($request->all(), [
            'rating' => 'required',
            'follow_up' => 'required',
            'product_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }
        $feedback = Feedback::create([
            'rating'      => $request->rating,
            'discription' => isset($request->discription) ? $request->discription : '',
            'follow_up'   => $request->follow_up,
            'product_id'  => $request->product_id,
            'user_id'     => $user_id,
        ]);
        
        return response()->json(['status' => true, 'message' => "Thank you for your feedback.", "data" => $feedback], 200);
    }

    /**
     * get all feedback list of a specific product api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function feedbacklist(Request $request)
    {
        $Feedback = Feedback::orderBY('id', 'DESC')->where('product_id', '=', $request->product_id)->get();
        $validator = Validator::make($request->all(), [
            'product_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }
        if (count($Feedback) > 0) {
            $Feedback = Feedback::orderBY('id', 'DESC')->where('product_id', '=', $request->product_id)->get();
            return response()->json(['status' => true, 'message' => "success", "data" => $Feedback], 200);
        } else {
            return response()->json(['status' => false, 'message' => "no Feedback"], 200);
        }
    }

    /**
     * get all brand list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function brands(Request $request)
    {
        if (!empty($request->cat_id)) {
            $product = Product::whereIn('cat_id', $request->cat_id)->groupBy('brand_slug')->get();
            $getslug = [];
            foreach ($product as $val) {
                $getslug[] = $val->brand_slug;
            }
            $brands = Brand::whereIn('slug', $getslug)->get();
        } else {
            $brands = Brand::all();
        }

        if (count($brands) > 0) {
            if ($request->language) {
                foreach ($brands as $key => $val) {
                    $val->title = $val->arabic_title;
                }
            }
            return response()->json(['status' => true, 'message' => "success", "brand" => $brands], 200);
        } else {
            return response()->json(['status' => true, 'message' => "success", "brand" => []], 200);
        }
    }

    /**
     * get list of offer products api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function offerProduct(Request $request)
    {
        $pro = Product::where('parent_id', 0)->where('product_type', '!=', 'giftcard')->where('product_type', '!=', 'card')->where('in_offer', 1)->where('is_publish', '=', 1);
        $currencycode = $request->currency_code;
        if (!empty($request->location)) {
            $pro->leftJoin('city_user', 'city_user.user_id', '=', 'products.vendor_id')->where('city_user.city_id', $request->location);
        }
        $products = $pro->get();
        $banner = Setting::where('name', '=', 'value_banner')->first('value');
        if (count($products) > 0) {
            foreach ($products as $key => $val) {
                $data = [];
                $gallery = json_decode($val->gallery_image);
                if (!empty($gallery)) {
                    foreach ($gallery as $key1 => $value) {
                        $value1 = url('products/gallery/' . $value);
                        $data[] = $value1;
                    }
                    $products[$key]['gallery_image'] = $data;
                }
                if (!empty($val->featured_image)) {

                    $products[$key]['featured_image'] = url('products/feature/' . $val->featured_image);
                }

                //cart & wishlist

                if (Auth::guard('api')->check()) {

                    $user = Auth::guard('api')->user();
                    $user_id = $user->id;
                }
                if (isset($user_id)) {

                    $Cart =    Cart::where('user_id', $user_id)->where('product_id', $val->id)->first();

                    if (!empty($Cart)) {
                        $products[$key]['in_cart'] = true;
                    } else {
                        $products[$key]['in_cart'] = false;
                    }
                    $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $val->id)->first();

                    if (!empty($wishlist)) {
                        $products[$key]['in_wishlist'] = true;
                    } else {
                        $products[$key]['in_wishlist'] = false;
                    }
                } else {
                    $products[$key]['in_cart'] = false;
                    $products[$key]['in_wishlist'] = false;
                }

                $add_to_cart = Product::where('id', $val->id)->first();
                $addCart = User::where('id', $add_to_cart->vendor_id)->first();
                if(!empty($addCart))
                {
                    if ($addCart->vendor_type == 'advertisement') {
                       $products[$key]['add_to_cart'] = false;
                    }else{
                        $product[$key]['add_to_cart'] = true;
                    }
                }

                // currency 
                if (!empty($request->currency_code)) {

                    $currency = $this->currencyFetch($request->currency_code);

                    $products[$key]['currency_sign'] = $currency['sign'];

                    $products[$key]['currency_code'] = $currency['code'];
                }

                // language

                if (!empty($request->language) && ($request->language = "arabic")) {
                    $products[$key]['pname'] = $val->arab_pname;

                    $products[$key]['short_description'] = $val->arab_short_description;

                    $products[$key]['long_description'] = $val->arab_long_description;
                }

                //Product Bids

                $productbid = ProductBid::where('product_id', $val->id)->first();

                if (!empty($productbid)) {

                    $mytime = Carbon::now();
                    $currenttime  =  $mytime->toDateString();
                    $productbidavailable = ProductBid::whereDate('end_date', '>=', $currenttime)->first();

                    if (!empty($productbidavailable)) {
                        $products[$key]['bid_status'] = 'is_available';
                    } else {
                        $products[$key]['bid_status'] = 'not_available';
                    }

                    $products[$key]['start_date']    = $productbid->start_date;
                    $products[$key]['end_date']      = $productbid->end_date;
                    $products[$key]['min_bid_price'] = $productbid->min_bid_price;
                    $products[$key]['step_price']    = $productbid->step_price;
                }

                if ($val->product_type == "single") {
                    $productAttributes = ProductAttribute::where('product_id', $val->id)->groupBy('attr_id')->get();
                    if (count($productAttributes) > 0) {
                        foreach ($productAttributes as $attr_key => $attr_val) {
                            $attr = Attribute::select('id', 'slug')->where('id', $attr_val->attr_id)->first();
                            $attrdata[] = $attr;
                        }

                        if (!empty($attrdata)) {
                            foreach ($attrdata as $d => $dv) {
                                $proattragain = ProductAttribute::where('attr_id', $dv->id)->get();
                                $attrval = [];
                                foreach ($proattragain as $ag => $proagain) {
                                    $attrval[] = $proagain->attr_value_id;
                                }
                                $attr_value = AttributeValue::select('id', 'attr_id', 'slug')->whereIn('id', $attrval)->get();
                                $attrdata[$d]['attribute_value'] = $attr_value;
                            }
                        }
                        $product[$key]['attributes'] = $attrdata;
                    }
                } else {
                    $productVariants = ProductVariants::select('parent_id', 'p_id', 'variant_value', 'variant_sku', 'variant_price', 'variant_stock', 'variant_images')->where('parent_id', $val->id)->get();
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
                        $product[$key]['variants'] = $productVariants;
                    }
                }
                $banner['image']  = url('images/' . $banner->value);
            }
            return response()->json(['status' => true, 'message' => "success", 'banner' =>  $banner['image'], 'product' => $products], 200);
        } else {

            return response()->json(['status' => false, 'message' => "no products", 'product' => []], 200);
        }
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
    public function destroy($id)
    {

    }

    public function bidproduct(Request $request)
    {

        $prod = Product::orderBy('id', 'DESC')->where([['product_type', '=', 'bid'], ['product_type', '!=', 'giftcard'], ['product_type', '!=', 'card'], ['parent_id', '=', 0], ['is_publish', '=', 1], ['for_auction', '=', 'on']]);

        $currencycode = $request->currency_code;

        if (!empty($request->location)) {

            $prod->leftJoin('city_user', 'city_user.user_id', '=', 'products.vendor_id')->where('city_user.city_id', $request->location);
        }
        if (!empty($request->is_featured) && ($request->is_featured == 1)) {
            $prod->where('products.featured', 1);
        }
        if (!empty($request->product_limit)) {
            $prod->limit($request->product_limit);
        }

        if (!empty($request->page) && !empty($request->limit)) {
            $page = $request->page;

            $limit = $request->limit;

            $product = $prod->limit($limit)->offset(($page - 1) * $limit)->get();
        } else {

            $product = $prod->get();
        }

        //dd($product);
        $currencycode = $request->currency_code;

        if (count($product) > 0) {

            // $this->productCommondata($product, $currencycode);
            $this->productCommondata($product, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code);

            return response()->json(['status' => true, 'message' => "All product list", 'product' => $product], 200);
        } else {
            return response()->json(['status' => false, 'message' => "Product Not Found", 'product' => []], 200);
        }
    }


    public function appdashboard(Request $request)
    {
        $data =  [];
        $bannerImages = [];
        $banner = Setting::where('name', 'app_dashbooard_banner')->first();
        foreach (json_decode($banner->value) as $sliderbanner) {
            $bannerImages[] =  url('images/' . $sliderbanner);
        }

        $currencycode = $request->currency_code;

        $category =  $category = Category::select('id', 'title', 'slug', 'category_image', 'category_image_banner', 'slug', 'parent_id', 'arab_description', 'arab_title')->where('parent_id', '=', 0)->get();
        if (count($category) > 0) {
            foreach ($category as $catval) {
                $catval->category_image = url('category/' . $catval->category_image);
                $catval->category_image_banner = url('category/' . $catval->category_image_banner);
            }
        }
        $prod = Product::where('product_type', '!=', 'giftcard')->where('product_type', '!=', 'card')->where('parent_id', '=', 0)->where('in_stock','>',0)->where('is_publish', '=', 1);
        if (!empty($request->location)) {
            // $prod->leftJoin('vendorsettings', 'vendorsettings.vendor_id', '=', 'products.vendor_id');
            // $prod->where('vendorsettings.value', '=', $request->location)->select('products.*','vendorsettings.name');
            $prod->leftJoin('city_user', 'city_user.user_id', '=', 'products.vendor_id')->where('city_user.city_id', $request->location);
        }

        if ($request->category_id) {
            $prod->where('products.cat_id', $request->category_id);
        }

        if ($request->search) {
            $prod->where('products.pname', 'LIKE', '%' . $request->search . '%');
        }

        if ($request->brand) {
            $prod->where('products.brand_slug', $request->brand);
        }
        if ($request->product_type) {
            $prod->where('products.product_type', $request->product_type);
        }
        if ($request->price_range) {
            $exp = explode("-", $request->price_range);
            $min_price = $exp[0];
            $max_price = $exp[1];
            $prod->whereBetween('products.s_price', [$min_price, $max_price]);
        }
        if ($request->in_stock) {
            if ($request->in_stock == true) {
                $prod->where('products.in_stock', '>', 0);
            }
        }
        if ($request->new_arrival) {
            if ($request->new_arrival == true) {
                $prod->orderBy('products.created_at', 'DESC');
            }
        }
        
        if ($request->sort_by) {
            if ($request->sort_by == "price_low_to_high") {
                $prod->orderBy('products.s_price', 'ASC');
            } elseif ($request->sort_by == "price_high_to_low") {
                $prod->orderBy('products.s_price', 'DESC');
            } elseif ($request->sort_by == "top_rated") {
                $prod->orderBy('products.avg_rating', 'DESC');
            } elseif ($request->sort_by == "recently_added") {
                $prod->orderBy('products.id', 'DESC');
            }
        }
        // if(isset($request->popular_product) && ($request->popular_product == true)){
        //     $prod->leftJoin('ordered_products', 'ordered_products.product_id', '=', 'products.id')->groupBy(['products.id'])->orderByDesc('products.*, SUM(ordered_products.quantity) AS quantity_sold');
        // }
        if (!empty($request->on_sale) && $request->on_sale == true) {
            $prod->where('products.in_offer', '=', 1);
        }
        if ($request->attr_value_id) {
            $attribueId[] = $request->attr_value_id;
            $ProductAttribute = ProductAttribute::select('product_id')->whereIn('attr_value_id', $attribueId)->groupBy('product_id')->get();
            // dd($ProductAttribute);
            if (count($ProductAttribute) > 0) {
                foreach ($ProductAttribute as $pro_attr => $pro_value) {
                    $proidmatch[] = $pro_value->product_id;
                }
            }
            if (!empty($proidmatch)) {
                $prod->whereIn('products.id', $proidmatch);
            }
        }

        $limit = isset($request->limit) ? $request->limit : 10;
        if (!empty($request->page) && !empty($request->limit)) {
            $page = $request->page;
            $product = $prod->limit($limit)->offset(($page - 1) * $limit)->get();
        } else {
            $product = $prod->limit($limit)->get();
        }
        if (count($product) > 0) {
            // $this->productCommondata($product, $currencycode, $request->device_id);
            $this->productCommondata($product, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code);
        }

        $biddings = UserBids::all();
        $top_biddings = [];
        foreach ($biddings as $key => $value) {
            (array_key_exists($value->product_id, $top_biddings)) ? ($top_biddings[$value->product_id] = $top_biddings[$value->product_id] + 1) : ($top_biddings[$value->product_id] = 1);
        }

        $user = auth()->guard('api')->user();
        $currency_code = 'USD';
        if (!empty($user)) {
            $userid = $user->id;
            $currency_code = isset($request->currency_code) ? $request->currency_code : (isset($user->currency) ? $user->currency : 'USD');
        }

        arsort($top_biddings);

        foreach ($top_biddings as $product_id => $productsv) {
            # code...
            $top_product = Product::where('id', $product_id)->first();
            if (!empty($top_product)) {
                $biding_prc = UserBids::where('product_id', $product_id)->first();
                if (!empty($biding_prc)) {
                    $top_product['biding_price'] = $biding_prc->bid_price;
                } else {
                    $top_product['biding_price'] = '';
                }
                $datass = [];
                $gallery = json_decode($top_product->gallery_image);
                if (!empty($gallery)) {
                    foreach ($gallery as $key1 => $value) {
                        $value1 = url('products/gallery/' . $value);
                        $datass[] = $value1;
                    }
                    $top_product['gallery_image'] = $datass;
                }
                if (!empty($top_product->featured_image)) {
                    $top_product['featured_image'] = url('products/feature/' . $top_product->featured_image);
                }
                

                //cart & wishlist
                if (isset($userid)) {
                    $Cart = Cart::where('user_id', $userid)->where('product_id', $top_product->id)->first();
                    if (!empty($Cart)) {
                        $top_product['in_cart'] = true;
                    } else {
                        $top_product['in_cart'] = false;
                    }
                    $wishlistcheck = Wishlist::where('user_id', $userid)->where('product_id', $top_product->id)->first();
                    if (!empty($wishlistcheck)) {
                        $top_product['in_wishlist'] = true;
                    } else {
                        $top_product['in_wishlist'] = false;
                    }
                } else {
                    $top_product['in_cart'] = false;
                    $top_product['in_wishlist'] = false;
                }
                // currency 
                if (!empty($currency_code)) {
                    $currency = $this->currencyFetch($currency_code);
                    $top_product['currency_sign'] = $currency['sign'];
                    $top_product['currency_code'] = $currency['code'];
                }

                $attributesVariants = $this->productsAttributesVariants($top_product->id,$currency_code);
                $top_product['attributes'] = $attributesVariants['attributes'];
                $top_product['variants'] = $attributesVariants['variants'];
                $top_bidding_products[] = $top_product;
            }
        }

        $bookprod = Product::where('product_type', '=', 'booking')->where('parent_id', '=', 0)->where('in_stock','>',0)->where('is_publish', '=', 1);
        if (!empty($request->location)) {
            // $prod->leftJoin('vendorsettings', 'vendorsettings.vendor_id', '=', 'products.vendor_id');
            // $prod->where('vendorsettings.value', '=', $request->location)->select('products.*','vendorsettings.name');
            $bookprod->leftJoin('city_user', 'city_user.user_id', '=', 'products.vendor_id')->where('city_user.city_id', $request->location);
        }

        if ($request->category_id) {
            $bookprod->where('products.cat_id', $request->category_id);
        }

        if ($request->search) {
            $bookprod->where('products.pname', 'LIKE', '%' . $request->search . '%');
        }

        if ($request->brand) {
            $bookprod->where('products.brand_slug', $request->brand);
        }

        if ($request->price_range) {
            $expens = explode("-", $request->price_range);
            $book_min_price = $expens[0];
            $book_max_price = $expens[1];
            $bookprod->whereBetween('products.s_price', [$book_min_price, $book_max_price]);
        }
        if ($request->in_stock) {
            if ($request->in_stock == true) {
                $bookprod->where('products.in_stock', '>', 0);
            }
        }
        if ($request->product_type) {
            $bookprod->where('products.product_type', $request->product_type);
        }
        if ($request->sort_by) {
            if ($request->sort_by == "price_low_to_high") {
                $bookprod->orderBy('products.s_price', 'ASC');
            } elseif ($request->sort_by == "price_high_to_low") {
                $bookprod->orderBy('products.s_price', 'DESC');
            } elseif ($request->sort_by == "top_rated") {
                $bookprod->orderBy('products.avg_rating', 'DESC');
            } elseif ($request->sort_by == "recently_added") {
                $bookprod->orderBy('products.id', 'DESC');
            }
        }
        // if(isset($request->popular_product) && ($request->popular_product == true)){
        //     $bookprod->leftJoin('ordered_products', 'ordered_products.product_id', '=', 'products.id')->groupBy(['products.id'])->orderByDesc('products.*, SUM(ordered_products.quantity) AS quantity_sold');
        // }
        if (!empty($request->on_sale) && $request->on_sale == true) {
            $bookprod->where('products.in_offer', '=', 1);
        }
        if ($request->attr_value_id) {
            $attribueId[] = $request->attr_value_id;
            $ProductAttributes = ProductAttribute::select('product_id')->whereIn('attr_value_id', $attribueId)->groupBy('product_id')->get();

            if (count($ProductAttributes) > 0) {
                foreach ($ProductAttributes as $pro_attrs => $pro_values) {
                    $book_proidmatch[] = $pro_values->product_id;
                }
            }
            if (!empty($book_proidmatch)) {
                $bookprod->whereIn('products.id', $book_proidmatch);
            }
        }

        $limits = isset($request->limit) ? $request->limit : 10;
        if (!empty($request->page) && !empty($request->limit)) {
            $page = $request->page;
            $book_product = $bookprod->limit($limits)->offset(($page - 1) * $limits)->get();
        } else {
            $book_product = $bookprod->limit($limits)->get();
        }
        if (count($product) > 0) {
            // $this->productCommondata($book_product, $currencycode, $request->device_id);
            $this->productCommondata($book_product, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code);
        }

        $data['banner'] = $bannerImages;
        $data['category'] = $category;
        $data['product'] = $product;
        $data['top_bidding'] = $top_bidding_products;
        $data['booking'] = $book_product;


        return response()->json(['status' => true, 'message' => "Product List", 'dashboard' => $data], 200);
    }


    public function trendingCategory(Request $request)
    {
        $product = Product::where([['product_type', '!=', 'giftcard'], ['product_type', '!=', 'card'], ['parent_id', '=', 0], ['is_publish', '=', 1], ['avg_rating', '!=', 0]])->orderBy('id', 'desc')->get();

        $catId = [];

        foreach ($product as $key => $val) {
            if (!empty($val->cat_id)) {
                $catId[] = $val->cat_id;
            }
        }
        //dd($catId);

        $category = Category::whereIn('id', $catId)->limit(5)->get();

        if (count($category) > 0) {

            foreach ($category as $catval) {
                $catval->category_image = url('category/' . $catval->category_image);
                $catval->category_image_banner = url('category/' . $catval->category_image_banner);
            }

            return response()->json(['status' => true, 'message' => "Success", 'category' => $category], 200);
        } else {

            return response()->json(['status' => false, 'message' => "unsuccess", 'category' => $category], 200);
        }
    }

    public function reletedbidproduct(Request $request)
    {
        $currencycode = $request->currency_code;
        $product  = Product::where([['product_type', '=', 'bid'], ['parent_id', '=', 0], ['is_publish', '=', 1]])->limit('5')->get();
        if (count($product) > 0) {
            // $this->productCommondata($product, $currencycode);
            $this->productCommondata($product, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code);
            return response()->json(['status' => true, 'message' => "All product list", 'product' => $product], 200);
        } else {
            return response()->json(['status' => false, 'message' => "Product Not Found", 'product' => []], 200);
        }
    }

    public function categoryProduct(Request $request)
    {
        $currencycode = $request->currency_code;
        $product  = Product::where([['cat_id', '=', $request->cat_id], ['parent_id', '=', 0], ['is_publish', '=', 1]])->limit('5')->get();
        if (count($product) > 0) {
            // $this->productCommondata($product, $currencycode);
            $this->productCommondata($product, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code);
            return response()->json(['status' => true, 'message' => "All product list", 'product' => $product], 200);
        } else {
            return response()->json(['status' => false, 'message' => "Product Not Found", 'product' => []], 200);
        }
    }

    public function attribute_List()
    {
        $attirbutes_list = Attribute::select('id','name')->get();
        $brands = Brand::select('id','title')->get();
        foreach($attirbutes_list as $value)
        {
            $attribute_value = AttributeValue::where('attr_id',$value->id)->select('id','attr_value_name')->get();
            $attributes[] = [
                'attribute_name' => $value->name,
                'attribute_value' => $attribute_value,
            ];            
        }
        return response()->json(['status' => true,'message'=>"All attributes and brands list", 'Attributes' => $attributes,'Brands'=> $brands], 200);
    }

    public function prodectcategorylist(Request $request){
        try {
            // $pagination = isset($request->pagination) ? $request->pagination : 12;
            $data = Category::where('status', 1)->get();
            if(count($data) > 0) {
                $this->response = new CategoryCollection($data);
                return response()->json(['status' => true, 'message' => "Product Category list",'data' => $data], 200);
            }
            // return ResponseBuilder::successWithPagination($data, [], trans('global.no_categories'), $this->success);
            return response()-> trans('global.no_categories');

        } catch (\Exception $e) {
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return response()->json(['status' => false, 'message' => "something went wrong"], 200);
        }
    }   

    public function productDetails($id)
    {
        try {
            $data = Product::getActiveProductDetailsByID($id);

            if(empty($data)) {
                return ResponseBuilder::error(trans('No_product'),$this->badRequest);
            }

            $this->response = new ProductResource($data);
            return ResponseBuilder::success(trans('Product Details'),$this->success,$this->response);

        } catch (\Exception $e) {
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('SOMETHING_WENT'),$this->badRequest);
        }
    }

  
    public function getAttributes()
    {
        $data = Attribute::with('getAttrvalues')->get();
        return response()->json(['status' => true, 'message' => "Attribute List",'data' => $data], 200);
    }

    public function limited_time_Sales(Request $request)
    {
        $currencycode = $request->currency_code;
        $pro = Product::inRandomOrder()->orderBy('id','desc')->where('parent_id', '=', 0)->where('product_type', '!=', 'giftcard')->where('product_type', '!=', 'card')->limit('8')->where([['is_publish', '=', 1]]);
        $product = $pro->get();
        $products = [];
        if (count($product) > 0) {



            // $this->productCommondata($product, $currencycode);
            $this->productCommondata($product, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code);
            $products['product'] = $product;
            return response()->json(['status' => true, 'message' => "success", 'product' => $products], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess", 'product' => []], 200);
        }
    }

    public function LimitedTimeDeals(Request $request)
    {
        $currencycode = $request->currency_code;
        $pro = Product::where('limited_time_deal', 1)->orderBy('id','desc')->where('parent_id', '=', 0)->where('product_type', '!=', 'giftcard')->where('product_type', '!=', 'card')->limit('8')->where([['is_publish', '=', 1]]);
        
        $product = $pro->get();
        $products = [];
        if (count($product) > 0) {
            $products['url'] = 'sfcsd';
            // $this->productCommondata($product, $currencycode);
            $this->productCommondata($product, $currencycode, $request->device_id, $request->key,$request->country_id,$request->zip_code);
            $products['product'] = $product;
            return response()->json(['status' => true, 'message' => "success", 'product' => $products], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess", 'product' => []], 200);
        }
    }

    public function viewCount(Request $request){
        try{
            $validator = Validator::make($request->all(),[
                'product_id' => 'required',
            ]);

            if($validator->fails()){
                return response()->json(['status' => false, 'message'=>'Product id is required'],200);
            }else{
                $data = Product::where('id', $request->product_id)->first();
                $data->views = isset($data->views) ? $data->views + 1 : 1;

                return response()->json(['status' => true, 'message' => "View is added", 'views' => $data], 200);
            }
        }catch (\Exceptions $exception) {

            return response()->json([
                'status' => false, 'message' => "unsuccess"
            ], 200);
        }
    }

    public function filterByPrice(Request $request){
        try{
            // $product = Product::where('parent_id',0)->where('is_publish',1);
            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
                $user_id = $user->id;
            }else{
                $user_id = $request->device_id;
            }
            
            if(!empty($user)){
                $userAddressDetail = Address::where('user_id',$user->id)->where('is_default',1)->first();
            }else{
                $userAddressDetail = GuestUserData::where('device_id',$request->device_id)->first();
            }

            $product = Product::where('vendor_id', $request->vendor_id)
            ->where('is_publish', 1)
            ->where('is_complete', 1)
            ->where(function ($query) {
                $query->where('in_stock', '>', 0)
                    ->orWhere('in_stock', '=', -1);
            })->get();

            $filterProduct = $product;

            if (!empty($request->min_price) || !empty($request->max_price)) {
                $filterProduct = [];
                foreach($product as $pro){
                    if(($pro->discount_price >= $request->min_price) && ($pro->discount_price <= $request->max_price))
                        $filterProduct[] = $pro;
                }
            }
            // $product = $product->get();
            // $data = $this->ProductCollection($filterProduct);
            $data = $this->productCollection($filterProduct, $request->device_id, 'fedexRate',$userAddressDetail->country_id,$userAddressDetail->zip_code,$userAddressDetail->city,$userAddressDetail->country);
            return response()->json(['status' => true, 'message' => "Filtered Products Are:", 'product' =>$data],200);
        }catch(\Exceptions $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('SOMETHING_WENT'),$this->badRequest);
        }
    }
    // public function filterByPrice(Request $request){
    //     try{
    //         $product = Product::where('parent_id',0)->where('is_publish',1);
    //         if(!empty($request->min_price || $request->max_price)){
    //             $product=Product::where('vendor_id',$request->vendor_id)
    //             ->where('s_price','>=',$request->min_price)
    //             ->where('s_price','<=',$request->max_price)
    //             ->where('is_publish',1)
    //             ->get();
    //         }else{
    //             $product=Product::where('vendor_id',$request->vendor_id)->where('is_publish',1)->get();
    //         }

    //         // $data = new ProductCollection($product);
    //         $data = $this->ProductCollection($product);
    //         return response()->json(['status' => true, 'message' => "Filtered Products Are:", 'product' =>$data],200);
    //     }catch(\Exceptions $e){
    //         // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
    //         return ResponseBuilder::error(trans('SOMETHING_WENT'),$this->badRequest);
    //     }
    // }

    public function searchProduct(Request $request)
    {
        $category = [];
        // $category = Category::where('title', 'like', "%{$request->search}%")->get();
        
        if (count($category) > 0) {
            $catId = $category->pluck('id')->toArray();
        }
    
        $pagination = $request->has('page') ? $request->page : 12;

        $query = Product::where('parent_id', 0)
        ->where(function($q) use ($request) {
            $q->where('pname', 'like', "%{$request->search}%")
              ->orWhere('short_description', 'like', "%{$request->search}%");
        })
            // ->where('pname','like', "%{$request->search}%")
            ->where('is_publish',1)
            ->where('is_complete',1)
            ->orderBy('created_at','desc')
            ->where(function($q) {
                $q->where('in_stock', '>', 0)
                ->orWhere('in_stock', '<', 0);
            });

        if (!empty($catId)) {
            $query->whereIn('cat_id', $catId);
        }
        // $query = Product::where('parent_id', 0)->whereNotNull('pname')->where('is_publish', '=', 1)->where('in_stock', '>', 0)->orWhere('in_stock', '<', 0)->where('is_complete',1);
    
        // if (!empty($catId)) {
        //     $query->whereIn('cat_id', $catId);
        // } else {  
        //     $query->where('pname', 'like', "%{$request->search}%");
        // }
    
        $page = $request->page ?? 1;
        $limit = $request->limit ?? 10;
    
        $products = $query->paginate($limit);

        if (count($products) > 0) {
            foreach ($products as $key => $val) {
                $data = [];
                if (!empty($val->gallery_image)) {
                    foreach (json_decode($val->gallery_image) as $key1 => $value) {
                        $value1 = $value;
                        $value1 = url('products/gallery/' . $value);
                        $data[] = $value1;
                    }
                    
                    $products[$key]['gallery_image'] = $data;

                    if (!empty($val->featured_image)) {
                        // $products[$key]['featured_image'] = $val->featured_image;
                        $products[$key]['featured_image'] = url('products/feature/' . $val->featured_image);
                    }
    
                    if(($val->s_price > 0) || ($val->p_price > 0)){
                        $valPrice = $val->p_price <= 0 ? 1 : $val->p_price;
                        $discount = ($val->s_price * 100) / $valPrice;
                        // $discount = ($val->p_price * 100) / $val->s_price;
                        $discount = 100-$discount;
                    }
                    $products[$key]['discount_percentage'] = isset($discount) ? number_format($discount,2).'%' : '0%';
                    // $products[$key]['discount_percentage'] = isset($discount) ? round($discount).'%' : '0%';
    
                    $add_to_cart = Product::where('id', $val->id)->first();
                    $addCart = User::where('id', $add_to_cart->vendor_id)->first();
                    if(!empty($addCart))
                    {
                        if ($addCart->vendor_type == 'advertisement') {
                            $products[$key]['add_to_cart'] = false;
                        }else{
                            $products[$key]['add_to_cart'] = true;
                        }
                    }

                    $averageRating = 0;
                    $ratings = Reviews::where('product_id', $val->id)->pluck('rating_number');
                    $ratingCount = $ratings->count();
                    
                    if ($ratingCount > 0) {
                        $totalRating = $ratings->sum();
                        $averageRating = $totalRating / $ratingCount;
                    }
                    
                    $products[$key]['rating'] = round($averageRating);
    
                    //cart & wishlist
                    if (Auth::guard('api')->check()) {
                        $user = Auth::guard('api')->user();
                        $user_id = $user->id;
                    }
    
                    if (isset($user_id)) {
                        $Cart =    Cart::where('user_id', $user_id)->where('product_id', $val->id)->first();
    
                        if (!empty($Cart)) {
                            $products[$key]['in_cart'] = true;
                        } else {
    
                            $products[$key]['in_cart'] = false;
                        }
    
                        $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $val->id)->first();
                        if (!empty($wishlist)) {
                            $products[$key]['in_wishlist'] = true;
                        } else {
                            $products[$key]['in_wishlist'] = false;
                        }
                    } else {
                        $products[$key]['in_cart'] = false;
                        $products[$key]['in_wishlist'] = false;
                    }
                    if (!empty($request->currency_code)) {
                        $currency = $this->currencyFetch($request->currency_code);
                        $products[$key]['currency_sign'] = $currency['sign'];
                        $products[$key]['currency_code'] = $currency['code'];
                    }

                    // currency conversion
                    // $p_price = $this->currencyConvert($request->currency_code, $val->p_price);
                    // $s_price = $this->currencyConvert($request->currency_code, $val->s_price);
                    // $val->p_price = number_format($p_price,3); //round($p_price);
                    // $val->s_price = number_format($s_price,3); //round($s_price);

                    // language
                    if (!empty($request->language) && ($request->language = "arabic")) {
                        $products[$key]['pname'] = $val->arab_pname;
                        $products[$key]['short_description'] = $val->arab_short_description;
                        $products[$key]['long_description'] = $val->arab_long_description;
                    }
                    if ($val->product_type == "variants") {
                        $productAttributes = ProductAttribute::where('product_id', $val->id)->groupBy('attr_id')->get();

                        if (count($productAttributes) > 0) {
                            foreach ($productAttributes as $attr_key => $attr_val) {

                                $attr = Attribute::select('id', 'slug')->where('id', $attr_val->attr_id)->first();
                                $attrdata[] = $attr;
                            }

                            if (!empty($attrdata)) {
                                foreach ($attrdata as $d => $dv) {
                                    $proattragain = ProductAttribute::where('attr_id', $dv->id)->get();
                                    $attrval = [];
                                    foreach ($proattragain as $ag => $proagain) {
                                        $attrval[] = $proagain->attr_value_id;
                                    }
                                    $attr_value = AttributeValue::select('id', 'attr_id', 'slug')->whereIn('id', $attrval)->get();
                                    $attrdata[$d]['attribute_value'] = $attr_value;
                                }
                            }
                            $products[$key]['attributes'] = $attrdata;
                        }
                    } else {
                        $productVariants = ProductVariants::select('parent_id', 'p_id', 'variant_value', 'variant_sku', 'variant_price', 'variant_stock', 'variant_images')->where('parent_id', $val->id)->get();
                        if (count($productVariants) > 0) {
                            $arr_attr = [];
                            $variants_img = [];
                            foreach ($productVariants as $v_k => $v_val) {
                                foreach (json_decode($v_val->variant_value) as $key_var =>   $val_var) {
                                    $attrval = AttributeValue::where('id', $val_var)->first();
                                    $arr_attr[$key_var]['key'] = $attrval->attr_value_name ?? '';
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
                            $product[$key]['variants'] = $productVariants;
                        }
                    }
                }
            }
            $this->response= $products;
            return ApiResponse::paginate($products, trans('products'), $this->success);
            
        } else {
            return ApiResponse::paginate($products, trans('products'),$this->success);
        }
    }

    public function addProductRemark(Request $request){
        try{
            $user = Auth::guard('api')->user();

            $validator = Validator::make($request->all(), [
                'product_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            } 

            $productRemark = ProductRemark::create([
                'user_id' => $user->id,
                'product_id' => $request->product_id,
                'remark'  => $request->remark,
            ]);

            return ResponseBuilder::success('Remark Added',$this->success,$productRemark);

        }catch(\Exception $e){
            return ResponseBuilder::error(trans('SOMETHING_WENT'),$this->badRequest);
        }
    }

    public function productRemarkList(Request $request){
        try{
            $user = Auth::guard('api')->user();

            $validator = Validator::make($request->all(), [
                'product_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            } 

            $productRemark = ProductRemark::where('product_id',$request->product_id)->get();
            if(!empty($productRemark)){
                $this->response = new ProductRemarkCollection($productRemark);
                return ResponseBuilder::success('Remark List',$this->success,$this->response);
            }
            return ResponseBuilder::success('Remark List',$this->success,[]);

        }catch(\Exception $e){
            // return $e->getMessage();
            return ResponseBuilder::error(trans('SOMETHING_WENT'),$this->badRequest);
        }
    }


     /**
     * get all showcase product list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function showcaseProduct(Request $request)
    // {
    //     try{
    //         // $address = Address::where('')
    //         $pro = Product::where('is_showcase', 1)->where('parent_id', 0)->where('is_publish', 1)->where('is_complete',1)->select('pname','p_price','short_description','featured_image')->limit('7')->get();
    //         // $pro = Product::where('is_showcase', 1)->where('parent_id', 0)->where('is_publish', 1)->where('is_complete',1)->select('pname','p_price','short_description','featured_image')->with('address_id'->address->country)->limit('7')->get();
            
    //         if (count($pro) > 0) {
    //             foreach ($pro as $product) {
    //                 $product->featured_image = !empty($product->featured_image) ? url('products/feature/' . $product->featured_image) : '';
    //                 $product->address_id = $product->address->country;
    //             }
    //             // $pro->featured_image = !empty($pro->featured_image) ?  url('products/feature/' . $pro->featured_image) : '';
    //             return response()->json(['status' => true, 'message' => "success", 'showcase_product' => $pro], 200);
    //         } else {
    //             return response()->json(['status' => true, 'message' => "unsuccess", 'product' => []], 200);
    //         }
    //     }catch(\Exception $e){
    //         return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
    //         return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
    //     }
    // }
 
    
    public function showcaseProduct(Request $request)
    {
        try {

            $products = Product::where('is_showcase', 1)
                ->where('parent_id', 0)
                ->where('is_publish', 1)
                ->where('is_complete', 1)
                ->select('id','vendor_id','pname', 'p_price', 'short_description', 'featured_image','address_id','cat_id') // Include 'address_id' to use it later
                ->with('address.country') 
                ->orderBy('updated_at','desc')
                ->limit(10)
                ->get();
                
    
            if ($products->isNotEmpty()) {
                foreach ($products as $product) {
                    $usercat = UserCategory::where('user_id', $product->vendor_id)->first();
                    $vendorCategory = VenderCategory::where('id',$usercat->user_vendor_category_id)->value('name');
                    $product->cat_id = $vendorCategory;
                    $vendorAddress = Address::where('user_id' ,$product->vendor_id)->where('address_type','both')->first();

                    $product->featured_image = !empty($product->featured_image) ? url('products/feature/' . $product->featured_image) : '';
    
                    $countryName = $vendorAddress->city ?? '';
    
                    $product->country_name = $countryName;
                    $product['Vendor_details'] = User::where('id',$product->vendor_id)->select('phone_country_code','phone','email')->first();
                    $product['Vendor_details']->phone_number = $product['Vendor_details']->phone_country_code . $product['Vendor_details']->phone;
                }
    
                return response()->json(['status' => true, 'message' => "success", 'showcase_product' => $products], 200);
            } else {
                return response()->json(['status' => false, 'message' => "No products found", 'showcase_product' => []], 200);
            }
        } catch (\Exception $e) {
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
            // return response()->json(['status' => false, 'message' => "Error occurred: " . $e->getMessage()], 500);
        }
    }
    

    public function jobSeekingProductList(Request $request){
        try{
            $jobProduct = Product::where('item_type','job')->where('jobseeking_or_offering','job_seeking')->where('is_complete',1)->where('is_publish',1)->paginate($request->pagination);
            // if(count($jobProduct) > 0){
                $this->response = new JobProductCollection($jobProduct);
                // foreach($jobProduct as $pro){
                //     $pro->upload_cv = !empty($pro->upload_cv) ? url('job/cv/' . $pro->upload_cv) : '';
                // }
                return response()->json(['status' => true, 'message' => "success", 'job_product' => $this->response], 200);
            // }else{
            //     return response()->json(['status' => true, 'message' => "success", 'job_product' => $this->response], 200);
            // }
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }


    public function jobHiringProductList(Request $request){
        try{
            $jobProduct = Product::where('item_type','job')->where('jobseeking_or_offering','job_hiring')->where('is_complete',1)->where('is_publish',1)->paginate($request->pagination);
            // if(count($jobProduct) > 0){
                $this->response = new JobProductCollection($jobProduct);
                // foreach($jobProduct as $pro){
                //     $pro->upload_cv = !empty($pro->upload_cv) ? url('job/cv/' . $pro->upload_cv) : '';
                // }
                return response()->json(['status' => true, 'message' => "success", 'job_product' => $this->response], 200);
            // }else{
            //     return response()->json(['status' => true, 'message' => "success", 'job_product' => $this->response], 200);
            // }
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }


    public function singleJobProduct(Request $request){
        try{
            $jobProduct = Product::where('id',$request->product_id)->where('item_type','job')->where('is_complete',1)->where('is_publish',1)->first();
            if(!empty($jobProduct)){
                $this->response = new JobProductResource($jobProduct);
                return response()->json(['status' => true, 'message' => "success", 'single_job_product' => $this->response], 200);
            }
            return response()->json(['status' => true, 'message' => "success", 'single_job_product' => []], 200);
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }


    public function singleGiveawayProduct(Request $request){
        try{
            $giveawayProduct = Product::where('id',$request->product_id)
                ->where('item_type','giveaway')
                ->where('is_complete',1)
                ->where('is_publish',1)
                ->select('id','vendor_id','address_id','cat_id','cat_id_2','pname','product_type','item_type','giveaway_item_condition','featured_image','feature_image_app','feature_image_web','gallery_image','in_stock','p_price','return_policy_desc','short_description','long_description','is_complete')->first();

            $max_shipping_days = 0;
            if (!empty($giveawayProduct)) {
                $giveawayProduct->featured_image = !empty($giveawayProduct->featured_image) ?  url('products/feature/' . $giveawayProduct->featured_image) : '';
                $giveawayProduct->feature_image_app = !empty($giveawayProduct->feature_image_app) ?  url('products/thumbnail/' . $giveawayProduct->feature_image_app) : '';
                $giveawayProduct->feature_image_web = !empty($giveawayProduct->feature_image_web) ?  url('products/thumbnail/' . $giveawayProduct->feature_image_web) : '';
                $giveawayProduct->virtual_product_file =!empty($giveawayProduct->virtual_product_file) ?   url('products/video/' . $giveawayProduct->virtual_product_file) : '';
                $gallery_data = [];
                if(!empty($giveawayProduct->featured_image)){
                    $gallery_data[] = $giveawayProduct->featured_image;
                }
            
                if (isset($giveawayProduct->gallery_image) && $giveawayProduct->gallery_image != "null") {
                    foreach (json_decode($giveawayProduct->gallery_image) as $gall_val) {
                        $value1 = url('products/gallery/' . $gall_val);
                        $gallery_data[] = $value1;
                    }
                    $giveawayProduct->gallery_image = $gallery_data;
                }

                if(!empty($giveawayProduct->cat_id)){
                    $categories = Category::whereIn('id', explode(',', $giveawayProduct->cat_id))
                        ->select('id', 'title')
                        ->get();
                    $isVenderCategory = false;
                }else{
                    $categories = VenderCategory::whereIn('id', explode(',', $giveawayProduct->cat_id_2))
                        ->select('id', 'name')
                        ->get();
                    $isVenderCategory = true;
                }
                
                $categoriesArray = $categories->map(function ($category) use ($isVenderCategory) {
                    return [
                        'id' => $category->id,
                        'title' => $isVenderCategory ? $category->name : $category->title
                    ];
                })->toArray();
                
                $giveawayProduct->cat_id = $categoriesArray;

                $currency_code = 'KWD';
                if(!empty($giveawayProduct->return_policy_desc)){
                    $giveawayProduct->return_policy_desc = ReturnPolicy::where('id',$giveawayProduct->return_policy_desc)->first();
                }else{
                    $giveawayProduct->return_policy_desc = '';
                }
    
                $giveawayProduct->views = isset($giveawayProduct->views) ? $giveawayProduct->views + 1 : 1;
                //cart & wishlist
                $user_id = NULL;
                if (Auth::guard('api')->check()) {
                    $user = Auth::guard('api')->user();
                    $user_id = $user->id;
                    $currency_code = isset($request->currency_code) ? $request->currency_code : (isset($user->currency) ? $user->currency : 'KWD');
                }
                    
                $averageRating = 0;
                $ratings = Reviews::where('product_id', $giveawayProduct->id)->pluck('rating_number');
                $ratingCount = $ratings->count();
                
                if ($ratingCount > 0) {
                    $totalRating = $ratings->sum();
                    $averageRating = $totalRating / $ratingCount;
                }
                $giveawayProduct['rating'] = round($averageRating);
                   
                if (isset($user_id)) {
                    $review = Reviews::where('user_id', $user_id)->where('product_id', $giveawayProduct->id)->first();
                    $giveawayProduct['already_review'] = !empty($review) ? true : false;
                  
                    $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $giveawayProduct->id)->first();
                    $giveawayProduct['in_wishlist'] = !empty($wishlist) ? true : false;
                } else {
                    $giveawayProduct['already_review'] = false;
                    $giveawayProduct['in_wishlist'] = false;
                }

                $giveawayProduct->short_description = $giveawayProduct->short_description ?? '';
                $giveawayProduct->giveaway_item_condition = $giveawayProduct->giveaway_item_condition ?? '';
                   
                $wishlistCount = Wishlist::where('product_id', $giveawayProduct->id)->count();
                $giveawayProduct['wishlist_count'] = $wishlistCount;

                $storedata = [];
                $storemeta = VendorSetting::where('vendor_id', $giveawayProduct->vendor_id)->pluck('value', 'name');
                // $storemeta = VendorSetting::where('vendor_id', $giveawayProduct->vendor_id)->first();
                $internationSippingDetails = InternationShippingDetail::where('product_id',$giveawayProduct->id)->first();
                if(!empty($internationSippingDetails)){
                    $totalWeight = $internationSippingDetails->weight * 1;
                }
                
                if($user_id){
                    $userAddress = Address::where('user_id',$user->id)->where('is_default',1)->first();
                }else{
                    $userAddress = GuestUserData::where('device_id',$request->device_id)->where('type','address')->first();
                }

                $vendorDetails = User::where('id',$giveawayProduct->vendor_id)->first();
                $vendorDocument = VendorProfile::where('user_id',$giveawayProduct->vendor_id)->first();

                $vendorZipCode = Address::where('id',$giveawayProduct->address_id)->first();

                $locationName = $giveawayProduct->vendor_id.' '.$vendorDetails->first_name;

                // if(!empty($vendorDocument))
                // {
                //     $userCategory = UserCategory::where('user_id',$giveawayProduct->vendor_id)->first();
                //     $vendorCategory = VenderCategory::where('id',$userCategory->user_vendor_category_id)->value('name');
                // }else{
                //     $vendorCategory = '';
                // }

                $storedata['first_name'] = isset($storemeta['first_name']) ? $storemeta['first_name'] : $vendorDetails->first_name ?? '';
                $storedata['last_name'] = isset($storemeta['last_name']) ? $storemeta['last_name'] : $vendorDetails->last_name ?? '';
                $storedata['store_id'] = $giveawayProduct->vendor_id;
                $storedata['store_name'] = $vendorDocument->store_name ?? ($vendorDetails->first_name.' '.$vendorDetails->last_name);
                $storedata['store_location'] = $vendorZipCode->country ?? '';
                $storedata['profile_img'] = isset($vendorDetails['profile_image']) ? url('images/vendor/settings/' . $vendorDetails['profile_image'] ) : '';
                $storedata['banner_profile'] = isset($vendorDetails['banner_profile']) ? url('images/vendor/settings/' . $vendorDetails['banner_profile'] ) : '';
                $storedata['commercial_license'] = isset($vendorDocument->commercial_license) ? url('vendor-shop' . $vendorDocument->commercial_license ) : '';
                $storedata['document_2'] = isset($vendorDocument->ministy_of_commerce) ? url('vendor-shop' . $vendorDocument->ministy_of_commerce ) : '';
                $storedata['store_category'] = $giveawayProduct->userVendorCategory->vendorCateogies->name ?? '';
                $storedata['is_vendor'] = boolval($vendorDetails->is_vendor);
                $storedata['verify_batch'] = boolval($vendorDetails->verify_batch);;
             
                $giveawayProduct['storemeta'] = $storedata;

                $storeInformation = [];
                $storeInformation['store_id'] = !empty($simpleProduct->vendor_id) ? $simpleProduct->vendor_id :  '';
                $storeInformation['store_name'] = !empty($vendorDocument->store_name) ? $vendorDocument->store_name :  '';
                $storeInformation['store_email'] = !empty($vendorDocument->business_email) ? $vendorDocument->business_email :  '';
                $storeInformation['store_phone'] = !empty($vendorDocument->store_phone) ? $vendorDocument->store_phone :  '';
                $storeInformation['store_logo'] = !empty($vendorDetails->store_logo) ? url('vendor-shop',$vendorDetails->store_logo) :  '';
                $storeInformation['store_image'] = !empty($vendorDetails->store_image) ? url('vendor-shop',$vendorDetails->store_image) :  ''; 
                $storeInformation['store_logo_app'] =  !empty($vendorDetails->store_logo_app) ?  url('images/vendor/thumbnail',$vendorDetails->store_logo_app) : '';
                $storeInformation['store_logo_web'] = !empty($vendorDetails->store_logo_web) ?  url('images/vendor/thumbnail',$vendorDetails->store_logo_web) : '';
                $storeInformation['banner_profile'] = !empty($vendorDetails->banner_profile) ? url('vendor-shop',$vendorDetails->banner_profile) :  '';
                $storeInformation['banner_profile_app'] = !empty($vendorDetails->banner_profile_app) ?  url('images/vendor/thumbnail',$vendorDetails->banner_profile_app) : '';
                $storeInformation['banner_profile_web'] = !empty($vendorDetails->banner_profile_web) ?  url('images/vendor/thumbnail',$vendorDetails->banner_profile_web) : '';

                $giveawayProduct['vendor_information'] = $storeInformation;
    
                $giveawayProduct['lowestDeliveryPrice'] = '';
                $giveawayProduct['shipping_date'] = '';
    
                $product_shipping_days = (isset($giveawayProduct->shippingPolicy) && isset($giveawayProduct->shippingPolicy->days)) ? $giveawayProduct->shippingPolicy->days : 0;
                $max_shipping_days = ($max_shipping_days < $product_shipping_days) ? $product_shipping_days : $max_shipping_days;
                
                $localShippinDate = Carbon::now()->addDays($max_shipping_days)->format('Y-m-d');
    
                $user_country_id = $userAddress->country_id ?? '117';
                $userCountry = Country::where('id', $userAddress->country_id)->first('sortname');

                if(isset($user_country_id) && $user_country_id == 117 && isset($vendorZipCode->country_id) && $vendorZipCode->country_id == 117)
                {
                    $icarryRate = 0;
                    $shippingDate = '';
                    $icarry_rate = Helper::iCarryGetRateApi($locationName, $userAddress, $userCountry->sortname, $request->state,  $userAddress->zip_code ?? '99999', $internationSippingDetails->weight, $internationSippingDetails->box_length, $internationSippingDetails->box_width, $internationSippingDetails->box_height, $totalWeight, $internationSippingDetails->units);
                    $data = $icarry_rate;

                    foreach ($data as $method) {
                        
                        $rate = $method['Rate'] ?? 0;
                        $transitDays = $method['MethodName'] ?? 0;
                        $name = $method['Name'] ?? 'Unknown Carrier';
                        
                        if ($rate || $icarryRate < $rate) {
                            $icarryRate = $rate;
                            $shippingDate = $shippingDate;
                        }
                    }

                    $giveawayProduct['lowestDeliveryPrice'] = $icarryRate;
                    $giveawayProduct['shipping_date'] = $shippingDate;

                }else{
                    if(empty($internationSippingDetails->weight)){
                        $giveawayProduct['shipping_date'] = 'No Internation Shipping Available';
                    }
                    $fedex_shipping_rate = Helper::fedexRate(1, 'kg', $internationSippingDetails->weight, $giveawayProduct->discount_price, $request->key,$userZipCode  ?? '99999', $userCountry->sortname, $vendorZipCode->zip_code ?? '99999', $vendorZipCode->countryID->sortname ?? 'KW', $max_shipping_days);
                    // if(isset($fedex_shipping_rate->output) && !empty($fedex_shipping_rate->output)){
                    if(isset($fedex_shipping_rate['output'])){
                        foreach ($fedex_shipping_rate['output']['rateReplyDetails'] as $serviceDetail) {
                            $deliveryPrice = $serviceDetail['ratedShipmentDetails'][0]['totalNetCharge'];
                            if (isset($serviceDetail['commit']['dateDetail'])) {
                                $deliveryDate = $serviceDetail['commit']['dateDetail']['dayFormat'];
                            } else {
                                $deliveryDate = 'N/A';
                            }

                            if (isset($deliveryPrice)) {
                                if(empty($giveawayProduct['lowestDeliveryPrice']) || $deliveryPrice < $giveawayProduct['lowestDeliveryPrice']) {
                                    $giveawayProduct['shipping_date'] = $deliveryDate;
                                    $giveawayProduct['lowestDeliveryPrice'] = $deliveryPrice;
                                }
                            }
                        }
                    }else{
                        $giveawayProduct['shipping_date'] = 'No Internation Shipping Available';
                    }
                }
        
            }
            return response()->json(['status' => true, 'message' => "success", 'single_giveaway_product' => $giveawayProduct], 200);
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }



    public function singleSimpleProduct(Request $request){
        try{
            $simpleProduct = Product::where('id',$request->product_id)
                ->whereIn('item_type',['product','service'])
                ->where('product_type','single')
                ->where('is_complete',1)
                ->where('is_publish',1)
                ->select('id','vendor_id','address_id','cat_id','pname','product_type','item_type','featured_image','feature_image_app',
                'discount_percent','fixed_discount_price','feature_image_web','gallery_image','serial_number','product_number','product_code','promotion_code','in_stock','p_price','return_policy_desc','short_description','long_description','is_complete')->first();
            $max_shipping_days = 0;
            if (!empty($simpleProduct)) {
                $simpleProduct->featured_image = !empty($simpleProduct->featured_image) ?  url('products/feature/' . $simpleProduct->featured_image) : '';
                $simpleProduct->feature_image_app = !empty($simpleProduct->feature_image_app) ?  url('products/thumbnail/' . $simpleProduct->feature_image_app) : '';
                $simpleProduct->feature_image_web = !empty($simpleProduct->feature_image_web) ?  url('products/thumbnail/' . $simpleProduct->feature_image_web) : '';
                $simpleProduct->virtual_product_file =!empty($simpleProduct->virtual_product_file) ?   url('products/video/' . $simpleProduct->virtual_product_file) : '';
                $gallery_data = [];
                if(!empty($simpleProduct->featured_image)){
                    $gallery_data[] = $simpleProduct->featured_image;
                }
            
                if (isset($simpleProduct->gallery_image) && $simpleProduct->gallery_image != "null") {
                    foreach (json_decode($simpleProduct->gallery_image) as $gall_val) {
                        $value1 = url('products/gallery/' . $gall_val);
                        $gallery_data[] = $value1;
                    }
                    $simpleProduct->gallery_image = $gallery_data;
                }


                $categories = Category::whereIn('id', explode(',', $simpleProduct->cat_id))
                    ->select('id', 'title')
                    ->get();

                $categoriesArray = $categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'title' => $category->title
                    ];
                })->toArray();

                $simpleProduct->cat_id = $categoriesArray;

                $currency_code = 'KWD';
                if(!empty($simpleProduct->return_policy_desc)){
                    $simpleProduct->return_policy_desc = ReturnPolicy::where('id',$simpleProduct->return_policy_desc)->first();
                }else{
                    $simpleProduct->return_policy_desc = '';
                }
    
                $simpleProduct->views = isset($simpleProduct->views) ? $simpleProduct->views + 1 : 1;
                //cart & wishlist
                if (Auth::guard('api')->check()) {
                    $user = Auth::guard('api')->user();
                    $user_id = $user->id;
                    $currency_code = isset($request->currency_code) ? $request->currency_code : (isset($user->currency) ? $user->currency : 'KWD');
                }
    
                    
                $averageRating = 0;
                $ratings = Reviews::where('product_id', $simpleProduct->id)->pluck('rating_number');
                $ratingCount = $ratings->count();
                
                if ($ratingCount > 0) {
                    $totalRating = $ratings->sum();
                    $averageRating = $totalRating / $ratingCount;
                }
                $simpleProduct['rating'] = round($averageRating);
        
                   
                if (isset($user_id)) {
                    $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $simpleProduct->id)->first();
                    $simpleProduct['in_wishlist'] = !empty($wishlist) ? true : false;
    
                    $review = Reviews::where('user_id', $user_id)
                        ->where('product_id', $simpleProduct->id)
                        ->first();
    
                    $simpleProduct['already_review'] = !empty($review) ? true : false;    
    
                } else {
                    $simpleProduct['already_review'] = false;
                    $simpleProduct['in_wishlist'] = false;

                }
                   
                $storedata = [];
                $storeInformation = [];
                $storemeta = VendorSetting::where('vendor_id', $simpleProduct->vendor_id)->pluck('value', 'name');
                $internationSippingDetails = InternationShippingDetail::where('product_id',$simpleProduct->id)->first();

                if(isset($user) && $user->id){
                    $userAddress = Address::where('user_id',$user->id)->where('is_default',1)->first();
                }else{
                    $userAddress = GuestUserData::where('device_id',$request->device_id)->where('type','address')->first();
                }

                $vendorDetails = User::where('id',$simpleProduct->vendor_id)->first();
                $vendorDocument = VendorProfile::where('user_id',$simpleProduct->vendor_id)->first();
                $vendorZipCode = Address::where('user_id',$simpleProduct->vendor_id)->where('address_type','both')->first();
                $locationName = $simpleProduct->vendor_id.' '.$vendorDocument->store_name;

                $icarryAdminShipping = Setting::getValueByKey('icarry_commision');
                $fedexAdminShipping = Setting::getValueByKey('fedex_commision');

                // $userCategory = UserCategory::where('user_id',$simpleProduct->vendor_id)->first();
                // $vendorCategory = VenderCategory::where('id',$userCategory->user_vendor_category_id)->first();
                $userCountry = Country::where('id', $userAddress->country_id ?? '117')->first('sortname','country_zone');

                $storedata['first_name'] = isset($storemeta['first_name']) ? $storemeta['first_name'] : $vendorDetails->first_name ?? '';
                $storedata['last_name'] = isset($storemeta['last_name']) ? $storemeta['last_name'] : $vendorDetails->last_name ?? '';
                $storedata['store_id'] = $simpleProduct->vendor_id;
                $storedata['store_name'] = $vendorDocument->store_name ?? '';
                $storedata['store_location'] = $vendorZipCode->country ?? '';
                $storedata['profile_img'] = isset($vendorDetails['profile_image']) ? url('images/vendor/settings/' . $vendorDetails['profile_image'] ) : '';
                $storedata['banner_profile'] = isset($vendorDetails['banner_profile']) ? url('images/vendor/settings/' . $vendorDetails['banner_profile'] ) : '';
                $storedata['commercial_license'] = isset($vendorDocument->commercial_license) ? url('vendor-shop' . $vendorDocument->commercial_license ) : '';
                $storedata['document_2'] = isset($vendorDocument->ministy_of_commerce) ? url('vendor-shop' . $vendorDocument->ministy_of_commerce ) : '';
                $storedata['store_category'] = $simpleProduct->userVendorCategory->vendorCateogies->name ?? '';
                $storedata['verify_batch'] = boolval($vendorDetails->verify_batch);

                $productDimenstion = InternationShippingDetail::where('product_id',$simpleProduct->id)->first();
                $totalWeight = $productDimenstion->weight ?? 1 * 1;
             
                $simpleProduct['storemeta'] = $storedata;

                $storeInformation['store_id'] = !empty($simpleProduct->vendor_id) ? $simpleProduct->vendor_id :  '';
                $storeInformation['store_name'] = !empty($vendorDocument->store_name) ? $vendorDocument->store_name :  '';
                $storeInformation['store_email'] = !empty($vendorDocument->business_email) ? $vendorDocument->business_email :  '';
                $storeInformation['store_phone'] = !empty($vendorDocument->store_phone) ? $vendorDocument->store_phone :  '';
                $storeInformation['store_logo'] = !empty($vendorDetails->store_logo) ? url('vendor-shop',$vendorDetails->store_logo) :  '';
                $storeInformation['store_image'] = !empty($vendorDetails->store_image) ? url('vendor-shop',$vendorDetails->store_image) :  ''; 
                $storeInformation['store_logo_app'] =  !empty($vendorDetails->store_logo_app) ?  url('images/vendor/thumbnail',$vendorDetails->store_logo_app) : '';
                $storeInformation['store_logo_web'] = !empty($vendorDetails->store_logo_web) ?  url('images/vendor/thumbnail',$vendorDetails->store_logo_web) : '';
                $storeInformation['banner_profile'] = !empty($vendorDetails->banner_profile) ? url('vendor-shop',$vendorDetails->banner_profile) :  '';
                $storeInformation['banner_profile_app'] = !empty($vendorDetails->banner_profile_app) ?  url('images/vendor/thumbnail',$vendorDetails->banner_profile_app) : '';
                $storeInformation['banner_profile_web'] = !empty($vendorDetails->banner_profile_web) ?  url('images/vendor/thumbnail',$vendorDetails->banner_profile_web) : '';

                $simpleProduct['vendor_information'] = $storeInformation;

                $simpleProduct['lowestDeliveryPrice'] = '';
                $simpleProduct['shipping_date'] = '';
    
                if($simpleProduct->item_type != 'service'){
                    if(!empty($userAddress->country_id))
                    {
                        $product_shipping_days = (isset($simpleProduct->shippingPolicy) && isset($simpleProduct->shippingPolicy->days)) ? $simpleProduct->shippingPolicy->days : 0;
                        $max_shipping_days = ($max_shipping_days < $product_shipping_days) ? $product_shipping_days : $max_shipping_days;
                        
                        $localShippinDate = Carbon::now()->addDays($max_shipping_days)->format('Y-m-d');
            
                        $user_country_id = $userAddress->country_id ?? 117;
                        if(isset($user_country_id) && $user_country_id == 117 && isset($vendorZipCode->country_id) && $vendorZipCode->country_id == 117)
                        {
                            $icarryRate = 0;
                            $shippingDate = '';
                            $icarry_rate = Helper::iCarryGetRateApi($locationName, $userAddress->country, $userCountry->sortname ?? 'KW', $userAddress->city, $userAddress->zipCode, $productDimenstion->weight, $productDimenstion->box_length, $productDimenstion->box_width, $productDimenstion->box_height, $totalWeight, $productDimenstion->units);
            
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
                                $icarryLowShippingPrice = $icarryRate +$icarryAdminShipping;
                                $simpleProduct['lowestDeliveryPrice'] = number_format($icarryLowShippingPrice,3);
                                $simpleProduct['shipping_date'] = $shippingDate;
                            }
                        }else{
                            if(empty($productDimenstion->weight)){
                                $simpleProduct['shipping_date'] = 'No Internation Shipping Available';
                            }
                            $userZipCode = $userAddress->zip_code ?? '99999';
                            $userCountry = Country::where('id', $userAddress->country_id ?? '117')->first('sortname');
                            $fedex_shipping_rate = Helper::fedexRate(1, 'kg', $internationSippingDetails->weight ?? 1, $simpleProduct->discount_price, $request->key, $userZipCode, $userCountry->sortname, $vendorZipCode->zip_code ?? '99999', $vendorZipCode->countryID->sortname ?? 'KW', $max_shipping_days);
                            // if(isset($fedex_shipping_rate->output) && !empty($fedex_shipping_rate->output)){
                            if(isset($fedex_shipping_rate['output'])){
                                foreach ($fedex_shipping_rate['output']['rateReplyDetails'] as $serviceDetail) {
                                    $deliveryPrice = $serviceDetail['ratedShipmentDetails'][0]['totalNetCharge'];
                                    if (isset($serviceDetail['commit']['dateDetail'])) {
                                        $deliveryDate = $serviceDetail['commit']['dateDetail']['dayFormat'];
                                    } else {
                                        $deliveryDate = 'N/A';
                                    }
                                    // Check if delivery date is available
                                    if (isset($deliveryPrice)) {
                                        if(empty($simpleProduct['lowestDeliveryPrice']) || $deliveryPrice < $simpleProduct['lowestDeliveryPrice']) {
                                            $fedexLowShippingPrice = $deliveryPrice + $fedexAdminShipping;
                                            $simpleProduct['shipping_date'] = $deliveryDate;
                                            $simpleProduct['lowestDeliveryPrice'] = number_format($fedexLowShippingPrice,3);
                                        }
                                    }
                                }
                            }else{
                                $simpleProduct['shipping_date'] = 'No Internation Shipping Available';
                            }
                        }
                    }
                }
            }
            return response()->json(['status' => true, 'message' => "success", 'simple_product' => $simpleProduct], 200);
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }


    public function singleVariableProduct(Request $request){
        try{
            $simpleProduct = Product::where('id',$request->product_id)
                ->where('item_type','product')
                ->where('product_type','variants')
                ->where('is_complete',1)
                ->where('is_publish',1)
                ->select('id','vendor_id','address_id','cat_id','pname','product_type','item_type','featured_image','feature_image_app','feature_image_web','gallery_image','serial_number','product_number','product_code','promotion_code','in_stock','p_price','return_policy_desc','short_description','long_description','is_complete')->first();

            $max_shipping_days = 0;
            if (!empty($simpleProduct)) {
                $simpleProduct->featured_image = !empty($simpleProduct->featured_image) ?  url('products/feature/' . $simpleProduct->featured_image) : '';
                $simpleProduct->feature_image_app = !empty($simpleProduct->feature_image_app) ?  url('products/thumbnail/' . $simpleProduct->feature_image_app) : '';
                $simpleProduct->feature_image_web = !empty($simpleProduct->feature_image_web) ?  url('products/thumbnail/' . $simpleProduct->feature_image_web) : '';
                $simpleProduct->virtual_product_file =!empty($simpleProduct->virtual_product_file) ?   url('products/video/' . $simpleProduct->virtual_product_file) : '';
                $gallery_data = [];
                if(!empty($simpleProduct->featured_image)){
                    $gallery_data[] = $simpleProduct->featured_image;
                }
            
                if (isset($simpleProduct->gallery_image) && $simpleProduct->gallery_image != "null") {
                    foreach (json_decode($simpleProduct->gallery_image) as $gall_val) {
                        $value1 = url('products/gallery/' . $gall_val);
                        $gallery_data[] = $value1;
                    }
                    $simpleProduct->gallery_image = $gallery_data;
                }

                $categories = Category::whereIn('id', explode(',', $simpleProduct->cat_id))
                    ->select('id', 'title')
                    ->get();

                $categoriesArray = $categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'title' => $category->title
                    ];
                })->toArray();

                $simpleProduct->cat_id = $categoriesArray;

                $currency_code = 'KWD';
                // $simpleProduct->return_policy_desc = $simpleProduct->return_days . ' Days Refund.' . ' | ' . $simpleProduct->return_policy_desc;
                if(!empty($simpleProduct->return_policy_desc)){
                    $simpleProduct->return_policy_desc = ReturnPolicy::where('id',$simpleProduct->return_policy_desc)->first();
                }else{
                    $simpleProduct->return_policy_desc = '';
                }
    
                $simpleProduct->views = isset($simpleProduct->views) ? $simpleProduct->views + 1 : 1;
                //cart & wishlist
                if (Auth::guard('api')->check()) {
                    $user = Auth::guard('api')->user();
                    $user_id = $user->id;
                    $currency_code = isset($request->currency_code) ? $request->currency_code : (isset($user->currency) ? $user->currency : 'KWD');
                }
                    
                $averageRating = 0;
                $ratings = Reviews::where('product_id', $simpleProduct->id)->pluck('rating_number');
                $ratingCount = $ratings->count();
                
                if ($ratingCount > 0) {
                    $totalRating = $ratings->sum();
                    $averageRating = $totalRating / $ratingCount;
                }
                $simpleProduct['rating'] = round($averageRating);
        
                   
                if (isset($user_id)) {
                    $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $simpleProduct->id)->first();
                    $simpleProduct['in_wishlist'] = !empty($wishlist) ? true : false;
    
                    $review = Reviews::where('user_id', $user_id)->where('product_id', $simpleProduct->id)->first();
                    $simpleProduct['already_review'] = !empty($review) ? true : false;
    
                } else {
                    $simpleProduct['already_review'] = false;
                    $simpleProduct['in_wishlist'] = false;
                }
                   
                $storedata = [];
                $storemeta = VendorSetting::where('vendor_id', $simpleProduct->vendor_id)->pluck('value', 'name');
                $internationSippingDetails = InternationShippingDetail::where('product_id',$simpleProduct->id)->first();

                if(isset($user) && $user->id){
                    $userAddress = Address::where('user_id',$user->id)->where('is_default',1)->first();
                }else{
                    $userAddress = GuestUserData::where('device_id',$request->device_id)->where('type','address')->first();
                }

                $attributesVariants = $this->productsAttributesVariants($simpleProduct->id,$currency_code);

                $simpleProduct['attributes'] = $attributesVariants['attributes'];
                $simpleProduct['variants'] = $attributesVariants['variants'];

                $icarryAdminShipping = Setting::getValueByKey('icarry_commision');
                $fedexAdminShipping = Setting::getValueByKey('fedex_commision');

                $vendorDetails = User::where('id',$simpleProduct->vendor_id)->first();
                $vendorDocument = VendorProfile::where('user_id',$simpleProduct->vendor_id)->first();
                $vendorZipCode = Address::where('user_id',$simpleProduct->vendor_id)->where('address_type','both')->first();
                $locationName = $simpleProduct->vendor_id.' '.$vendorDocument->store_name;

                $userCategory = UserCategory::where('user_id',$simpleProduct->vendor_id)->first();
                $vendorCategory = VenderCategory::where('id',$userCategory->user_vendor_category_id)->first();
                // return $vendorZipCode;

                $storedata['first_name'] = isset($storemeta['first_name']) ? $storemeta['first_name'] : $vendorDetails->first_name ?? '';
                $storedata['last_name'] = isset($storemeta['last_name']) ? $storemeta['last_name'] : $vendorDetails->last_name ?? '';
                $storedata['store_id'] = $simpleProduct->vendor_id;
                $storedata['store_name'] = $vendorDocument->store_name ?? '';
                $storedata['store_location'] = $vendorZipCode->country ?? '';
                $storedata['profile_img'] = isset($vendorDetails['profile_image']) ? url('images/vendor/settings/' . $vendorDetails['profile_image'] ) : '';
                $storedata['banner_profile'] = isset($vendorDetails['banner_profile']) ? url('images/vendor/settings/' . $vendorDetails['banner_profile'] ) : '';
                $storedata['commercial_license'] = isset($vendorDocument->commercial_license) ? url('vendor-shop' . $vendorDocument->commercial_license ) : '';
                $storedata['document_2'] = isset($vendorDocument->ministy_of_commerce) ? url('vendor-shop' . $vendorDocument->ministy_of_commerce ) : '';
                $storedata['store_category'] = $vendorCategory->name ?? '';
                $storedata['verify_batch'] = boolval($vendorDetails->verify_batch);

                // if($vendorDetails->vendor_type == 'personal'){
                //     $vendorDocument = VendorProfile::where('')
                // }
                // $storedata['banner_profile'] = isset($vendorDetails['banner_profile']) ? url('images/vendor/settings/' . $vendorDetails['banner_profile'] ) : '';
                $simpleProduct['storemeta'] = $storedata;

                $storeInformation = [];
                $storeInformation['store_id'] = !empty($simpleProduct->vendor_id) ? $simpleProduct->vendor_id :  '';
                $storeInformation['store_name'] = !empty($vendorDocument->store_name) ? $vendorDocument->store_name :  '';
                $storeInformation['store_email'] = !empty($vendorDocument->business_email) ? $vendorDocument->business_email :  '';
                $storeInformation['store_phone'] = !empty($vendorDocument->store_phone) ? $vendorDocument->store_phone :  '';
                $storeInformation['store_logo'] = !empty($vendorDetails->store_logo) ? url('vendor-shop',$vendorDetails->store_logo) :  '';
                $storeInformation['store_image'] = !empty($vendorDetails->store_image) ? url('vendor-shop',$vendorDetails->store_image) :  ''; 
                $storeInformation['store_logo_app'] =  !empty($vendorDetails->store_logo_app) ?  url('images/vendor/thumbnail',$vendorDetails->store_logo_app) : '';
                $storeInformation['store_logo_web'] = !empty($vendorDetails->store_logo_web) ?  url('images/vendor/thumbnail',$vendorDetails->store_logo_web) : '';
                $storeInformation['banner_profile'] = !empty($vendorDetails->banner_profile) ? url('vendor-shop',$vendorDetails->banner_profile) :  '';
                $storeInformation['banner_profile_app'] = !empty($vendorDetails->banner_profile_app) ?  url('images/vendor/thumbnail',$vendorDetails->banner_profile_app) : '';
                $storeInformation['banner_profile_web'] = !empty($vendorDetails->banner_profile_web) ?  url('images/vendor/thumbnail',$vendorDetails->banner_profile_web) : '';

                $simpleProduct['vendor_information'] = $storeInformation;

    
                $simpleProduct['lowestDeliveryPrice'] = '';
                $simpleProduct['shipping_date'] = '';
    
                $product_shipping_days = (isset($simpleProduct->shippingPolicy) && isset($simpleProduct->shippingPolicy->days)) ? $simpleProduct->shippingPolicy->days : 0;
                $max_shipping_days = ($max_shipping_days < $product_shipping_days) ? $product_shipping_days : $max_shipping_days;
                
                $localShippinDate = Carbon::now()->addDays($max_shipping_days)->format('Y-m-d');
    
                $user_country_id = $userAddress->country_id ?? 117;

                if(!empty($userAddress->country_id)){
                    if(isset($user_country_id) && $user_country_id == 117 && isset($vendorZipCode->country_id) && $vendorZipCode->country_id == 117)
                    {
                        $icarryRate = 0;
                        $shippingDate = '';
                        $icarry_rate = Helper::iCarryGetRateApi($locationName, $userAddress->country, $userCountry->sortname ?? 'KW', $userAddress->city, $userAddress->zipCode, $internationSippingDetails->weight, $internationSippingDetails->box_length, $internationSippingDetails->box_width, $internationSippingDetails->box_height, $internationSippingDetails->weight, $internationSippingDetails->units);
        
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
                            $icarryLowShippingPrice = $icarryRate +$icarryAdminShipping;
                            $simpleProduct['lowestDeliveryPrice'] = number_format($icarryLowShippingPrice,3);
                            $simpleProduct['shipping_date'] = $shippingDate;
                        }
                    }else{
    
                        if(empty($internationSippingDetails->weight)){
                            $simpleProduct['shipping_date'] = 'No Internation Shipping Available';
                        }
                        $userZipCode = $userAddress->zip_code ?? '99999';
                        $userCountry = Country::where('id', $userAddress->country_id ?? '117')->first('sortname');
                        $fedex_shipping_rate = Helper::fedexRate(1, 'kg', $internationSippingDetails->weight, $simpleProduct->discount_price, $request->key, $userZipCode, $userCountry->sortname, $vendorZipCode->zip_code ?? '99999', $vendorZipCode->countryID->sortname ?? 'KW', $max_shipping_days);
                        // if(isset($fedex_shipping_rate->output) && !empty($fedex_shipping_rate->output)){
                        if(isset($fedex_shipping_rate['output'])){
                            foreach ($fedex_shipping_rate['output']['rateReplyDetails'] as $serviceDetail) {
                                $deliveryPrice = $serviceDetail['ratedShipmentDetails'][0]['totalNetCharge'];
                                if (isset($serviceDetail['commit']['dateDetail'])) {
                                    $deliveryDate = $serviceDetail['commit']['dateDetail']['dayFormat'];
                                } else {
                                    $deliveryDate = 'N/A';
                                }
                                if (isset($deliveryPrice)) {
                                    if(empty($simpleProduct['lowestDeliveryPrice']) || $deliveryPrice < $simpleProduct['lowestDeliveryPrice']) {
                                        $fedexLowShippingPrice = $deliveryPrice + $fedexAdminShipping;
                                        $simpleProduct['shipping_date'] = $deliveryDate;
                                        $simpleProduct['lowestDeliveryPrice'] = number_format($fedexLowShippingPrice,3);
                                    }
                                }
                            }
                        }else{
                            $simpleProduct['shipping_date'] = 'No Internation Shipping Available';
                        }
                    }
                }
            }
            return response()->json(['status' => true, 'message' => "success", 'variant_product' => $simpleProduct], 200);
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }


    public function singleBookableProduct(Request $request){
        try{
            $simpleProduct = Product::where('id',$request->product_id)
                ->where('item_type','product')
                ->where('product_type','booking')
                ->where('is_complete',1)
                ->where('is_publish',1)
                ->select('id','vendor_id','address_id','cat_id','pname','product_type','item_type','featured_image','feature_image_app','feature_image_web','gallery_image','serial_number','product_number','product_code','promotion_code','in_stock','p_price','return_policy_desc','short_description','long_description','is_complete')->first();

            $max_shipping_days = 0;
            if (!empty($simpleProduct)) {
                $simpleProduct->featured_image = !empty($simpleProduct->featured_image) ?  url('products/feature/' . $simpleProduct->featured_image) : '';
                $simpleProduct->feature_image_app = !empty($simpleProduct->feature_image_app) ?  url('products/thumbnail/' . $simpleProduct->feature_image_app) : '';
                $simpleProduct->feature_image_web = !empty($simpleProduct->feature_image_web) ?  url('products/thumbnail/' . $simpleProduct->feature_image_web) : '';
                $simpleProduct->virtual_product_file =!empty($simpleProduct->virtual_product_file) ?   url('products/video/' . $simpleProduct->virtual_product_file) : '';
                $gallery_data = [];
                if(!empty($simpleProduct->featured_image)){
                    $gallery_data[] = $simpleProduct->featured_image;
                }
            
                if (isset($simpleProduct->gallery_image) && $simpleProduct->gallery_image != "null") {
                    foreach (json_decode($simpleProduct->gallery_image) as $gall_val) {
                        $value1 = url('products/gallery/' . $gall_val);
                        $gallery_data[] = $value1;
                    }
                    $simpleProduct->gallery_image = $gallery_data;
                }

                $categories = Category::whereIn('id', explode(',', $simpleProduct->cat_id))
                    ->select('id', 'title')
                    ->get();

                $categoriesArray = $categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'title' => $category->title
                    ];
                })->toArray();

                $simpleProduct->cat_id = $categoriesArray;

                $currency_code = 'KWD';
                if(!empty($simpleProduct->return_policy_desc)){
                    $simpleProduct->return_policy_desc = ReturnPolicy::where('id',$simpleProduct->return_policy_desc)->first();
                }else{
                    $simpleProduct->return_policy_desc = '';
                }
    
                $simpleProduct->views = isset($simpleProduct->views) ? $simpleProduct->views + 1 : 1;

                if (Auth::guard('api')->check()) {
                    $user = Auth::guard('api')->user();
                    $user_id = $user->id;
                    $currency_code = isset($request->currency_code) ? $request->currency_code : (isset($user->currency) ? $user->currency : 'KWD');
                }
                    
                $averageRating = 0;
                $ratings = Reviews::where('product_id', $simpleProduct->id)->pluck('rating_number');
                $ratingCount = $ratings->count();
                
                if ($ratingCount > 0) {
                    $totalRating = $ratings->sum();
                    $averageRating = $totalRating / $ratingCount;
                }
                $simpleProduct['rating'] = round($averageRating);
        
                   
                if (isset($user_id)) {
                    $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $simpleProduct->id)->first();
                    $simpleProduct['in_wishlist'] = !empty($wishlist) ? true : false;
    
                    $review = Reviews::where('user_id', $user_id)->where('product_id', $simpleProduct->id)->first();    
                    $simpleProduct['already_review'] = !empty($review) ? true : false;
                } else {
                    $simpleProduct['already_review'] = false;
                    $simpleProduct['in_wishlist'] = false;
                }
                   
                $storedata = [];
                $storemeta = VendorSetting::where('vendor_id', $simpleProduct->vendor_id)->pluck('value', 'name');
                $internationSippingDetails = InternationShippingDetail::where('product_id',$simpleProduct->id)->first();

                if(!empty(Auth::user()->id)){
                    $userAddress = Address::where('user_id',$user->id)->where('is_default',1)->first();
                }else{
                    $userAddress = GuestUserData::where('device_id',$request->device_id)->where('type','address')->first();
                }

                $simpleProduct['serviceTimeSloat'] = ServiceTimeSloat::where('product_id',$simpleProduct->id)->select('id','sloat_date','time_sloat','time_sloat_end')->get();
                $simpleProduct['productVacation'] = ProductVacationAvailability::where('product_id',$simpleProduct->id)->select('id','product_availability_id','vacation_type','vacation_from_date','vacation_to_date')->get();
                $simpleProduct['productAvailability'] = ProductAvailability::where('product_id',$simpleProduct->id)->select('qty','type','from_date','to_date')->first();

                $vendorDetails = User::where('id',$simpleProduct->vendor_id)->first();
                $vendorDocument = VendorProfile::where('user_id',$simpleProduct->vendor_id)->first();
                $vendorZipCode = Address::where('user_id',$simpleProduct->vendor_id)->where('address_type','both')->first();

                $userCategory = UserCategory::where('user_id',$simpleProduct->vendor_id)->first();
                $vendorCategory = VenderCategory::where('id',$userCategory->user_vendor_category_id)->first();

                $storedata['first_name'] = isset($storemeta['first_name']) ? $storemeta['first_name'] : '';
                $storedata['last_name'] = isset($storemeta['last_name']) ? $storemeta['last_name'] : '';
                $storedata['store_id'] = $simpleProduct->vendor_id;
                $storedata['store_name'] = $vendorDocument->store_name ?? '';
                $storedata['store_location'] = $vendorZipCode->country ?? '';
                $storedata['profile_img'] = isset($vendorDetails['profile_image']) ? url('images/vendor/settings/' . $vendorDetails['profile_image'] ) : '';
                $storedata['banner_profile'] = isset($vendorDetails['banner_profile']) ? url('images/vendor/settings/' . $vendorDetails['banner_profile'] ) : '';
                $storedata['commercial_license'] = isset($vendorDocument->commercial_license) ? url('vendor-shop' . $vendorDocument->commercial_license ) : '';
                $storedata['document_2'] = isset($vendorDocument->ministy_of_commerce) ? url('vendor-shop' . $vendorDocument->ministy_of_commerce ) : '';
                $storedata['store_category'] = $vendorCategory->name ?? '';
                $storedata['verify_batch'] = boolval($vendorDetails->verify_batch);

                $simpleProduct['storemeta'] = $storedata;
    
                $storeInformation = [];

                $storeInformation['store_id'] = !empty($simpleProduct->vendor_id) ? $simpleProduct->vendor_id :  '';
                $storeInformation['store_name'] = !empty($vendorDocument->store_name) ? $vendorDocument->store_name :  '';
                $storeInformation['store_email'] = !empty($vendorDocument->business_email) ? $vendorDocument->business_email :  '';
                $storeInformation['store_phone'] = !empty($vendorDocument->store_phone) ? $vendorDocument->store_phone :  '';
                $storeInformation['store_logo'] = !empty($vendorDetails->store_logo) ? url('vendor-shop',$vendorDetails->store_logo) :  '';
                $storeInformation['store_image'] = !empty($vendorDetails->store_image) ? url('vendor-shop',$vendorDetails->store_image) :  ''; 
                $storeInformation['store_logo_app'] =  !empty($vendorDetails->store_logo_app) ?  url('images/vendor/thumbnail',$vendorDetails->store_logo_app) : '';
                $storeInformation['store_logo_web'] = !empty($vendorDetails->store_logo_web) ?  url('images/vendor/thumbnail',$vendorDetails->store_logo_web) : '';
                $storeInformation['banner_profile'] = !empty($vendorDetails->banner_profile) ? url('vendor-shop',$vendorDetails->banner_profile) :  '';
                $storeInformation['banner_profile_app'] = !empty($vendorDetails->banner_profile_app) ?  url('images/vendor/thumbnail',$vendorDetails->banner_profile_app) : '';
                $storeInformation['banner_profile_web'] = !empty($vendorDetails->banner_profile_web) ?  url('images/vendor/thumbnail',$vendorDetails->banner_profile_web) : '';

                $simpleProduct['vendor_information'] = $storeInformation;

                $simpleProduct['lowestDeliveryPrice'] = '';
                $simpleProduct['shipping_date'] = '';
            }
            return response()->json(['status' => true, 'message' => "success", 'booking_product' => $simpleProduct], 200);
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }


    public function singleAdvertisingProduct(Request $request){
        try{
            $simpleProduct = Product::where('id',$request->product_id)
                ->where('is_complete',1)
                ->where('is_publish',1)
                ->where('is_showcase',1)
                ->select('id','vendor_id','address_id','cat_id','pname','product_type','item_type','featured_image','feature_image_app','feature_image_web','gallery_image','serial_number','product_number','product_code','promotion_code','in_stock','p_price','return_policy_desc','short_description','long_description','is_complete')
                ->with('address.country')
                ->first();

            $max_shipping_days = 0;
            if (!empty($simpleProduct)) {
                $simpleProduct->featured_image = !empty($simpleProduct->featured_image) ?  url('products/feature/' . $simpleProduct->featured_image) : '';
                $simpleProduct->feature_image_app = !empty($simpleProduct->feature_image_app) ?  url('products/thumbnail/' . $simpleProduct->feature_image_app) : '';
                $simpleProduct->feature_image_web = !empty($simpleProduct->feature_image_web) ?  url('products/thumbnail/' . $simpleProduct->feature_image_web) : '';
                $simpleProduct->virtual_product_file =!empty($simpleProduct->virtual_product_file) ?   url('products/video/' . $simpleProduct->virtual_product_file) : '';
                $gallery_data = [];
                if(!empty($simpleProduct->featured_image)){
                    $gallery_data[] = $simpleProduct->featured_image;
                }
            
                if (isset($simpleProduct->gallery_image) && $simpleProduct->gallery_image != "null") {
                    foreach (json_decode($simpleProduct->gallery_image) as $gall_val) {
                        $value1 = url('products/gallery/' . $gall_val);
                        $gallery_data[] = $value1;
                    }
                    $simpleProduct->gallery_image = $gallery_data;
                }


                $categories = Category::whereIn('id', explode(',', $simpleProduct->cat_id))
                    ->select('id', 'title')
                    ->get();

                $categoriesArray = $categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'title' => $category->title
                    ];
                })->toArray();

                $simpleProduct->cat_id = $categoriesArray;

                $currency_code = 'KWD';

                if(!empty($simpleProduct->return_policy_desc)){
                    $simpleProduct->return_policy_desc = ReturnPolicy::where('id',$simpleProduct->return_policy_desc)->first();
                }else{
                    $simpleProduct->return_policy_desc = '';
                }
    
                $simpleProduct->views = isset($simpleProduct->views) ? $simpleProduct->views + 1 : 1;
                //cart & wishlist
                if (Auth::guard('api')->check()) {
                    $user = Auth::guard('api')->user();
                    $user_id = $user->id;
                    $currency_code = isset($request->currency_code) ? $request->currency_code : (isset($user->currency) ? $user->currency : 'KWD');
                }
    
                    
                $averageRating = 0;
                $ratings = Reviews::where('product_id', $simpleProduct->id)->pluck('rating_number');
                $ratingCount = $ratings->count();
                
                if ($ratingCount > 0) {
                    $totalRating = $ratings->sum();
                    $averageRating = $totalRating / $ratingCount;
                }
                $simpleProduct['rating'] = round($averageRating);
        
                   
                if (isset($user_id)) {
                    $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $simpleProduct->id)->first();
                    $simpleProduct['in_wishlist'] = !empty($wishlist) ? true : false;
    
                    $review = Reviews::where('user_id', $user_id)->where('product_id', $simpleProduct->id)->first();
                    $simpleProduct['already_review'] = !empty($review) ? true : false;    
                } else {
                    $simpleProduct['already_review'] = false;
                    $simpleProduct['in_wishlist'] = false;
                }
                   
                $storedata = [];
                $storemeta = VendorSetting::where('vendor_id', $simpleProduct->vendor_id)->pluck('value', 'name');

                $vendorDetails = User::where('id',$simpleProduct->vendor_id)->first();
                $vendorDocument = VendorProfile::where('user_id',$simpleProduct->vendor_id)->first();
                $vendorZipCode = Address::where('user_id',$simpleProduct->vendor_id)->where('address_type','both')->first();

                $storedata['first_name'] = isset($storemeta['first_name']) ? $storemeta['first_name'] : '';
                $storedata['last_name'] = isset($storemeta['last_name']) ? $storemeta['last_name'] : '';
                $storedata['store_id'] = $simpleProduct->vendor_id;
                $storedata['store_name'] = $vendorDocument->store_name ?? '';
                $storedata['store_location'] = $vendorZipCode->country ?? '';
                $storedata['profile_img'] = isset($vendorDetails['profile_image']) ? url('images/vendor/settings/' . $vendorDetails['profile_image'] ) : '';
                $storedata['banner_profile'] = isset($vendorDetails['banner_profile']) ? url('images/vendor/settings/' . $vendorDetails['banner_profile'] ) : '';
                $storedata['commercial_license'] = isset($vendorDocument->commercial_license) ? url('vendor-shop' . $vendorDocument->commercial_license ) : '';
                $storedata['document_2'] = isset($vendorDocument->ministy_of_commerce) ? url('vendor-shop' . $vendorDocument->ministy_of_commerce ) : '';
                $storedata['store_category'] = $simpleProduct->userVendorCategory->vendorCateogies->name ?? '';
                $storedata['verify_batch'] = boolval($vendorDetails->verify_batch);

                $simpleProduct['storemeta'] = $storedata;
    
                $storeInformation = [];
                $storeInformation['store_id'] = !empty($simpleProduct->vendor_id) ? $simpleProduct->vendor_id :  '';
                $storeInformation['store_name'] = !empty($vendorDocument->store_name) ? $vendorDocument->store_name :  '';
                $storeInformation['store_email'] = !empty($vendorDocument->business_email) ? $vendorDocument->business_email :  '';
                $storeInformation['store_phone'] = !empty($vendorDocument->store_phone) ? $vendorDocument->store_phone :  '';
                $storeInformation['store_logo'] = !empty($vendorDetails->store_logo) ? url('vendor-shop',$vendorDetails->store_logo) :  '';
                $storeInformation['store_image'] = !empty($vendorDetails->store_image) ? url('vendor-shop',$vendorDetails->store_image) :  ''; 
                $storeInformation['store_logo_app'] =  !empty($vendorDetails->store_logo_app) ?  url('images/vendor/thumbnail',$vendorDetails->store_logo_app) : '';
                $storeInformation['store_logo_web'] = !empty($vendorDetails->store_logo_web) ?  url('images/vendor/thumbnail',$vendorDetails->store_logo_web) : '';
                $storeInformation['banner_profile'] = !empty($vendorDetails->banner_profile) ? url('vendor-shop',$vendorDetails->banner_profile) :  '';
                $storeInformation['banner_profile_app'] = !empty($vendorDetails->banner_profile_app) ?  url('images/vendor/thumbnail',$vendorDetails->banner_profile_app) : '';
                $storeInformation['banner_profile_web'] = !empty($vendorDetails->banner_profile_web) ?  url('images/vendor/thumbnail',$vendorDetails->banner_profile_web) : '';

                $simpleProduct['vendor_information'] = $storeInformation;
        
            }
            return response()->json(['status' => true, 'message' => "success", 'advertising_product' => $simpleProduct], 200);
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }

    public function singleVirtualProduct(Request $request){
        try{
            $giveawayProduct = Product::where('id',$request->product_id)
                ->where('item_type','virtual_product')
                ->where('product_type','virtual_product')
                ->where('is_complete',1)
                ->where('is_publish',1)
                ->select('id','vendor_id','address_id','cat_id','pname','product_type','item_type','giveaway_item_condition','featured_image','feature_image_app','feature_image_web','gallery_image','in_stock','p_price','return_policy_desc','short_description','long_description','is_complete','discount_percent')->first();
            // dd($giveawayProduct);

            // dd(gettype($giveawayProduct));
            $max_shipping_days = 0;
            if (!empty($giveawayProduct)) {
                $giveawayProduct->featured_image = !empty($giveawayProduct->featured_image) ?  url('products/feature/' . $giveawayProduct->featured_image) : '';
                $giveawayProduct->feature_image_app = !empty($giveawayProduct->feature_image_app) ?  url('products/thumbnail/' . $giveawayProduct->feature_image_app) : '';
                $giveawayProduct->feature_image_web = !empty($giveawayProduct->feature_image_web) ?  url('products/thumbnail/' . $giveawayProduct->feature_image_web) : '';
                $giveawayProduct->virtual_product_file =!empty($giveawayProduct->virtual_product_file) ?   url('products/video/' . $giveawayProduct->virtual_product_file) : '';
                $gallery_data = [];
                if(!empty($giveawayProduct->featured_image)){
                    $gallery_data[] = $giveawayProduct->featured_image;
                }
            
                if (isset($giveawayProduct->gallery_image) && $giveawayProduct->gallery_image != "null") {
                    foreach (json_decode($giveawayProduct->gallery_image) as $gall_val) {
                        $value1 = url('products/gallery/' . $gall_val);
                        $gallery_data[] = $value1;
                    }
                    $giveawayProduct->gallery_image = $gallery_data;
                }

                if(!empty($giveawayProduct->cat_id)){
                    $categories = Category::whereIn('id', explode(',', $giveawayProduct->cat_id))
                        ->select('id', 'title')
                        ->get();
                    // $catName = $categories->title;
                }else{
                    $categories = VenderCategory::whereIn('id', explode(',', $giveawayProduct->cat_id_2))
                        ->select('id', 'name')
                        ->get();
                    // $catName = $categories->name;
                }

                $categoriesArray = $categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'title' => !empty($giveawayProduct->cat_id) ? $category->name : $category->title
                    ];
                })->toArray();

                // dd($categoriesArray);
                $giveawayProduct->cat_id = $categoriesArray;

                $currency_code = 'KWD';
                // $giveawayProduct->return_policy_desc = $giveawayProduct->return_days . ' Days Refund.' . ' | ' . $giveawayProduct->return_policy_desc;
                if(!empty($giveawayProduct->return_policy_desc)){
                    $giveawayProduct->return_policy_desc = ReturnPolicy::where('id',$giveawayProduct->return_policy_desc)->first();
                }else{
                    $giveawayProduct->return_policy_desc = '';
                }
    
                $giveawayProduct->views = isset($giveawayProduct->views) ? $giveawayProduct->views + 1 : 1;
                //cart & wishlist
                if (Auth::guard('api')->check()) {
                    $user = Auth::guard('api')->user();
                    $user_id = $user->id;
                    $currency_code = isset($request->currency_code) ? $request->currency_code : (isset($user->currency) ? $user->currency : 'KWD');
                }
    
                    
                $averageRating = 0;
                $ratings = Reviews::where('product_id', $giveawayProduct->id)->pluck('rating_number');
                $ratingCount = $ratings->count();
                
                if ($ratingCount > 0) {
                    $totalRating = $ratings->sum();
                    $averageRating = $totalRating / $ratingCount;
                }
                $giveawayProduct['rating'] = round($averageRating);
        
                   
                if (isset($user_id)) {
                    $Cart = Cart::where('user_id', $user_id)->where('product_id', $giveawayProduct->id)->first();
                
                    $review = Reviews::where('user_id',$user_id)->first();
                    if(!empty($review)){
                        $giveawayProduct['already_review'] = true;
                    } else {
                        $giveawayProduct['already_review'] = false;
                    }

                    $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $giveawayProduct->id)->first();
                    if (!empty($wishlist)) {
                        $giveawayProduct['in_wishlist'] = true;
                    } else {
                        $giveawayProduct['in_wishlist'] = false;
                    }
    
                    $review = Reviews::where('user_id', $user_id)
                        ->where('product_id', $giveawayProduct->id)
                        ->first();
    
                    if ($review) {
                        $giveawayProduct['already_review'] = true;
                    } else {
                        $giveawayProduct['already_review'] = false;
                    }
    
    
                } else {
                    $giveawayProduct['already_review'] = false;
                    $giveawayProduct['in_wishlist'] = false;
                }

                $giveawayProduct->short_description = $giveawayProduct->short_description ?? '';
                $giveawayProduct->giveaway_item_condition = $giveawayProduct->giveaway_item_condition ?? '';
                   
                $wishlistCount = Wishlist::where('product_id', $giveawayProduct->id)->count();
                $giveawayProduct['wishlist_count'] = $wishlistCount;

                $storedata = [];
                $storemeta = VendorSetting::where('vendor_id', $giveawayProduct->vendor_id)->pluck('value', 'name');
                // $storemeta = VendorSetting::where('vendor_id', $giveawayProduct->vendor_id)->first();
                $internationSippingDetails = InternationShippingDetail::where('product_id',$giveawayProduct->id)->first();

                if(!empty(Auth::user()->id)){
                    $userAddress = Address::where('user_id',$user->id)->first();
                }else{
                    $userAddress = GuestUserData::where('device_id',$request->device_id)->first();
                }

                $vendorDetails = User::where('id',$giveawayProduct->vendor_id)->first();
                $vendorDocument = VendorProfile::where('user_id',$giveawayProduct->vendor_id)->first();
                $vendorZipCode = Address::where('user_id',$giveawayProduct->vendor_id)->where('address_type','both')->first();

                if(!empty($vendorDocument))
                {
                    $userCategory = UserCategory::where('user_id',$giveawayProduct->vendor_id)->first();
                    $vendorCategory = VenderCategory::where('id',$userCategory->user_vendor_category_id)->value('name');
                }else{
                    // $userCategory = UserCategory::where('user_id',$giveawayProduct->vendor_id)->first();
                    $vendorCategory = '';
                }

                // return $vendorZipCode;

                $storedata['first_name'] = isset($storemeta['first_name']) ? $storemeta['first_name'] : '';
                $storedata['last_name'] = isset($storemeta['last_name']) ? $storemeta['last_name'] : '';
                $storedata['store_id'] = $giveawayProduct->vendor_id;
                $storedata['store_name'] = $vendorDocument->store_name ?? ($vendorDetails->first_name.' '.$vendorDetails->last_name);
                $storedata['store_location'] = $vendorZipCode->country ?? '';
                $storedata['profile_img'] = isset($vendorDetails['profile_image']) ? url('images/vendor/settings/' . $vendorDetails['profile_image'] ) : '';
                $storedata['banner_profile'] = isset($vendorDetails['banner_profile']) ? url('images/vendor/settings/' . $vendorDetails['banner_profile'] ) : '';
                $storedata['commercial_license'] = isset($vendorDocument->commercial_license) ? url('vendor-shop' . $vendorDocument->commercial_license ) : '';
                $storedata['document_2'] = isset($vendorDocument->ministy_of_commerce) ? url('vendor-shop' . $vendorDocument->ministy_of_commerce ) : '';
                $storedata['store_category'] = $vendorCategory;
                $storedata['is_vendor'] = boolval($vendorDetails->is_vendor);
                $storedata['verify_batch'] = boolval($vendorDetails->verify_batch);

                // if($vendorDetails->vendor_type == 'personal'){
                //     $vendorDocument = VendorProfile::where('')
                // }
                // $storedata['banner_profile'] = isset($vendorDetails['banner_profile']) ? url('images/vendor/settings/' . $vendorDetails['banner_profile'] ) : '';
                $giveawayProduct['storemeta'] = $storedata;

                $storeInformation = [];
                
                $storeInformation['store_id'] = !empty($simpleProduct->vendor_id) ? $simpleProduct->vendor_id :  '';
                $storeInformation['store_name'] = !empty($vendorDocument->store_name) ? $vendorDocument->store_name :  '';
                $storeInformation['store_email'] = !empty($vendorDocument->business_email) ? $vendorDocument->business_email :  '';
                $storeInformation['store_phone'] = !empty($vendorDocument->store_phone) ? $vendorDocument->store_phone :  '';
                $storeInformation['store_logo'] = !empty($vendorDetails->store_logo) ? url('vendor-shop',$vendorDetails->store_logo) :  '';
                $storeInformation['store_image'] = !empty($vendorDetails->store_image) ? url('vendor-shop',$vendorDetails->store_image) :  ''; 
                $storeInformation['store_logo_app'] =  !empty($vendorDetails->store_logo_app) ?  url('images/vendor/thumbnail',$vendorDetails->store_logo_app) : '';
                $storeInformation['store_logo_web'] = !empty($vendorDetails->store_logo_web) ?  url('images/vendor/thumbnail',$vendorDetails->store_logo_web) : '';
                $storeInformation['banner_profile'] = !empty($vendorDetails->banner_profile) ? url('vendor-shop',$vendorDetails->banner_profile) :  '';
                $storeInformation['banner_profile_app'] = !empty($vendorDetails->banner_profile_app) ?  url('images/vendor/thumbnail',$vendorDetails->banner_profile_app) : '';
                $storeInformation['banner_profile_web'] = !empty($vendorDetails->banner_profile_web) ?  url('images/vendor/thumbnail',$vendorDetails->banner_profile_web) : '';

                $giveawayProduct['vendor_information'] = $storeInformation;

        
            }
            return response()->json(['status' => true, 'message' => "success", 'single_virtual_product' => $giveawayProduct], 200);
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }
    
}