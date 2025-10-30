<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\CategoryCollection;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\VendorPromotion;
use App\Models\VenderCategory;
use App\Models\VendorSetting;
use App\Models\VenderSubcategory;
use App\Models\ServiceTimeSloat;
use App\Models\ProductAvailability;
use App\Helper\Helper;
use App\Models\User;
use App\Helper\ResponseBuilder;
use Auth;
use Validator;
use DB;


class CategoryApiController extends Controller
{

    public function index(Request $request)
    {
        $category = Category::select('id', 'title', 'slug', 'category_image', 'category_image_banner', 'slug', 'parent_id', 'vendor_category', 'arab_description', 'arab_title')->where('parent_id', '=', 0)->get();

        foreach ($category as $key => $val) {

            if (!empty($request->language) && $request->language == "arabic") {
                $val->title = $val->arab_title;
                $val->discription = $val->arab_description;
            }

            $val['count'] = Product::where([['cat_id', '=', $val->id], ['is_publish', '=', 1]])->where('product_type','!=', 'booking')->count();
            $val->category_image_banner = url('category/' . $val->category_image_banner);
            $val['category_image'] = url('category/' . $val->category_image);
            $category_child = Category::select('id', 'title', 'slug', 'category_image', 'slug', 'parent_id', 'arab_description', 'arab_title')->where('parent_id', '=', $val->id)->get();

            foreach ($category_child as $key => $value) {
                if (!empty($request->language) && $request->language == "arabic") {
                    $value->title = $val->arab_title;
                    $value->discription = $val->arab_description;
                }

                if (!empty($request->arabic) && $request->arabic == "arabic") {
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
        return response()->json(['status' => true, 'message' => "All category list", 'data' => $category], 200);
    }



    public function catSubcat(Request $request)
    {
        $cat = Category::where([['parent_id', 0], ['status', 'active']])->get();

        foreach ($cat as $key => $val) {

            $sub_cat = Category::where([['parent_id', $val->id], ['status', 'active']])->get();

            foreach ($sub_cat as $sub_key => $sub_val) {

                $sub_sub_cat = Category::where([['parent_id', $sub_val->id], ['status', 'active']])->get();

                $sub_cat[$sub_key]['sub_sub_cat'] = $sub_sub_cat;
            }

            $cat[$key]['sub_cat'] = $sub_cat;
        }

        if (count($cat) > 0) {

            return response()->json(['status' => true, 'message' => "All category list", 'data' => $cat], 200);
        } else {

            return response()->json(['status' => false, 'message' => "category not found", 'data' => []], 200);
        }
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function categorylist()
    {
        $categorylist = Category::all('id', 'title', 'slug', 'category_image', 'slug', 'parent_id');
        foreach ($categorylist as $key => $val) {
        }
        return response()->json(['status' => true, 'message' => "All category list", 'data' => $categorylist], 200);
    }


    public function create()
    {
        //
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */


    public function store(Request $request)
    {
        //
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function productCategory(Request $request)
    {
        $category = null;
        if ($request->category_id) {
            $category = Category::where('parent_id', 0)->where('vendor_category', $request->category_id)->get();
        } 
        elseif ($request->child_id) {
            $category = Product::where(function ($q) use ($request) {
                foreach (explode(',',$request->child_id) as $key => $value) {
                    $q->whereRaw('FIND_IN_SET(?,cat_id)',$value);
                }
            })->get();
        } elseif ($request->sub_category_id) {
            $category = VenderSubcategory::where('sub_category_id',$request->sub_category_id)->get();
        } elseif ($request->super_sub_category_id) {
            $category = Category::where('parent_id', $request->child_id)->where('id',$request->super_sub_category_id)->get();
        }
        // dd($category);

        $vendors = [];
        if (!$category->isEmpty()) {
            foreach ($category as $key => $val) {
                $category_child = Category::select('id', 'title', 'slug', 'parent_id', 'arab_title')->where('parent_id', '=', $val->id)->get();
                $val['child_category'] = $category_child;

                $sub_child = VenderCategory::select('id', 'name', 'parent_id', 'description')->where('parent_id', '=', $request->category_id)->get();
                $val['sub_category'] = $sub_child;

                $super_sub_child = Category::select('id', 'title', 'slug', 'parent_id', 'arab_title')->where('parent_id', '=', $request->category_id)->get();
                $val['super_sub_category'] = $super_sub_child;

                $vendors[] = $val->vendor_id;
            }
        }
       
        $user = User::whereIn('id',array_unique($vendors))->select('id','store_logo', 'store_image', 'banner_profile','store_logo_app','store_logo_web','banner_profile_app','banner_profile_web','store_name', 'email', 'store_phone', 'description')->where('id','!=',1)->paginate($request->pagination ?? 10);
        foreach($user as $items){
            $items->store_logo = !empty($items->store_logo) ?  url('vendor-shop',$items->store_logo) : '';
            $items->store_image = !empty($items->store_image) ?  url('vendor-shop/',$items->store_image) : '';
            $items->banner_profile = !empty($items->banner_profile) ?  url('vendor-shop',$items->banner_profile) : '';
            $items->store_logo_app = !empty($items->store_logo_app) ?  url('images/vendor/thumbnail',$items->store_logo_app) : '';
            $items->store_logo_web = !empty($items->store_logo_web) ?  url('images/vendor/thumbnail',$items->store_logo_web) : '';
            $items->banner_profile_app = !empty($items->banner_profile_app) ?  url('images/vendor/thumbnail',$items->banner_profile_app) : '';
            $items->banner_profile_web = !empty($items->banner_profile_web) ?  url('images/vendor/thumbnail',$items->banner_profile_web) : '';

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
        $pro = Product::where('parent_id', 0)->where('cat_id',$request->child_id);
        // $pro = Product::where('parent_id', 0)->where('cat_id',$request->super_sub_category_id);
        $product = $this->productCollection($pro->get());
        // return response()->json(['status' => true, 'message' => "All category list", 'data' => $category, 'vendor' => $vendors ,'goldData' => $goldData,'silverData' => $silverData,'bronzeData' => $bronzeData], 200);
        return response()->json(['status' => true, 'message' => "All category list", 'user' => $user, 'total_page'=>$user->lastPage() ,'product'=>$product ??[], 'goldData' => $goldData,'silverData' => $silverData,'bronzeData' => $bronzeData], 200);
    }

    public function productCollection($products){
        $productData = [];
        foreach($products as $product){
            $product['pname'] =   $product->pname;
       
            if (!empty($product)) {
                // 
                $product->featured_image = !empty($product->featured_image) ?  url('products/feature/' . $product->featured_image) : '';
               
                $product->virtual_product_file =!empty($product->virtual_product_file) ?   url('products/video/' . $product->virtual_product_file) : '';
                $gallery_data = [];
                if(!empty($product->gallery_image)){
                    if (isset($product->gallery_image) != "null") {
                        foreach (json_decode($product->gallery_image) as $gall_val) {
                            $value1 = url('products/gallery/' . $gall_val);
                            $gallery_data[] = $value1;
                        }
                        $product->gallery_image = $gallery_data;
                    }
                }
                $currency_code = 'KWD';
                
                $product->return_policy_desc = $product->return_days . ' Days Refund.' . ' | ' . $product->return_policy_desc;
                //cart & wishlist
                // if (Auth::guard('api')->check()) {
                //     $user = Auth::guard('api')->user();
                //     $user_id = $user->id;
                //     $currency_code = isset($request->currency_code) ? $request->currency_code : (isset($user->currency) ? $user->currency : 'USD');
                // }
               
                $add_to_cart = Product::where('id', $product->id)->first();
                $addCart = User::where('id', $add_to_cart->vendor_id)->first();
                if(isset($addCart->vendor_type) && $addCart->vendor_type == 'advertisement')
                {
                    $product['add_to_cart'] = false;
                }else{
                    $product['add_to_cart'] = true;
                }

                if (isset($user_id)) {
                    $Cart =    Cart::where('user_id', $user_id)->where('product_id', $product->id)->first();
                    if (!empty($Cart)) {
                        $product['in_cart'] = true;
                        $product['quantity'] = $Cart->quantity;
                    } else {
                        $product['in_cart'] = false;
                        $product['quantity'] = null;
                    }
                    $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $product->id)->first();
                    if (!empty($wishlist)) {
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
    
                // currency conversion
                // $p_price = $this->currencyConvert($currency_code, $product->p_price);
                $s_price = $this->currencyConvert($currency_code, $product->s_price);
                // $product->p_price = round($p_price);
                $product->s_price = round($s_price);
    
                //Store
                $storedata = [];
                $storemeta = VendorSetting::where('vendor_id', $product->vendor_id)->pluck('value', 'name');
                // dd($storemeta);
                //$storeCat = Category::where('vendor_id',$product->vendor_id)->get();
                $storedata['first_name'] = isset($storemeta['first_name']) ? $storemeta['first_name'] : '';
                $storedata['last_name'] = isset($storemeta['last_name']) ? $storemeta['first_name'] : '';
                $storedata['store_id'] = $product->vendor_id;
                $storedata['profile_img'] = isset($storemeta['profile_img']) ? url('images/vendor/settings/' . $storemeta['profile_img'] ) : '';
                $storedata['banner_img'] = isset($storemeta['banner_img']) ? url('images/vendor/settings' . $storemeta['banner_img'] ) : '';
                //$storedata['store_category'] = $storeCat;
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

                $productData[] = $product;
            }
        }
        return $productData;
    }

    public function productCategoryList(Request $request){
        try{
            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
            }
            if (!isset($user)) {
                return response()->json(['status' => true, 'message' => "user not found", 'data' => []], 200);
            }
            $validator = Validator::make($request->all(), [
                'id' => 'required'     
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            }

            $categoryId = VenderCategory::find($request->id);
                if(!$categoryId) {
                    return ResponseBuilder::error(trans('Invalid Vendor CategoryId'),$this->success);
                }

            $category = Category::where('parent_id',0)->where('vendor_category',$request->id)->get();
            // $categoryList = new CategoryCollection($category);
            if (!$category->isEmpty()) {
                foreach ($category as $key => $val) {

                    if (!empty($request->language) && $request->language == "arabic") {
                        $val->title = $val->arab_title;
                        $val->discription = $val->arab_description;
                    }

                    $val['count'] = Product::where([['cat_id', '=', $val->id], ['is_publish', '=', 1]])->whereNotIn('product_type', ['card', 'giftcard', 'booking'])->count();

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
            return response()->json(['status' => true, 'message' => 'Category Show Successfully','data'=>$category], 200);
            
        }catch(\Exception $e){
            return response()->json(['status' => true, 'message' => 'Something went Wrong'], 200);
        }
    }

    public function jobCategoryList(){
        try{
            $jobCategory = Category::where('vendor_category',85)->where('parent_id',0)->get();
            if(!empty($jobCategory)){
                $this->response = new CategoryCollection($jobCategory);
                return response()->json(['status' => true, 'message' => 'JobCategories List','data' => $this->response], 200);
            }
        }catch(\Exception $e){
            return response()->json(['status' => true, 'message' => 'Something went Wrong'], 200);
        }
    }

    public function jobSubCategoryList(Request $request){
        try{
            $jobSubCategory = Category::where('vendor_category',85)->where('parent_id',$request->category_id)->get();
            if(!empty($jobSubCategory)){
                $this->response = new CategoryCollection($jobSubCategory);
                return response()->json(['status' => true, 'message' => 'Job Sub-Categories List','subCategory' => $this->response], 200);
            }
        }catch(\Exception $e){
            return response()->json(['status' => true, 'message' => 'Something went Wrong'], 200);
        }
    }

}