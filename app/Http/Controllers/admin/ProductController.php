<?php

namespace App\Http\Controllers\admin;

use Intervention\Image\Exception\NotReadableException;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ProductAvailability;
use App\Models\ServiceTimeSloat;
use App\Models\ProductAttribute;
use App\Models\ProductVariants;
use App\Models\ShippingProduct;
use App\Models\AttributeValue;
use App\Models\VendorShipping;
use App\Imports\ImportProduct;
use App\Imports\ImportJobCategory;
use App\Models\ShippingMethod;
use App\Models\Cart;
use App\Models\GuestUserData;
use App\Models\ProductAvailableSlots;
use App\Models\InternationShippingDetail;
use App\Models\PickupPolicy;
use App\Models\VendorProductFiles;
use App\Models\ProductWeeklyAvailability;
use App\Models\ShippingPolicy; 
use App\Exports\ExportProduct;
use App\Models\VendorSetting;
use App\Models\ProductVacationAvailability;
use App\Models\ProductSponsor;
use Illuminate\Http\Request;
use App\Models\ProductBid;
use App\Models\Address;
use App\Models\VenderCategory;
use App\Models\Attribute;
use App\Models\JobCategory;
use Carbon\CarbonPeriod;
use App\Models\UserBids;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Helper\Helper;
use App\Models\Brand;
use App\Models\User;
use App\Models\Tax;
use App\Models\State;
use App\Models\Country;
use App\Models\City;
use App\Models\ReturnPolicy;
use App\Models\ProductRemark;
use League\Csv\Reader;
use Validator;
use Image;
use Carbon\Carbon;
use Auth;
use DB;

class ProductController extends Controller
{
  // public function index(Request $request)
  // {
  //     $d['title'] = "APPROVED PRODUCT";
  //     $d['buton_name'] = "ADD NEW";
  //     $d['category'] = Category::where('parent_id', '=', 0)->get();
  //     $d['all_vendors'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id', '=', '3')->get();
  //     $d['return_policy'] = ReturnPolicy::where('user_id',Auth::user()->id)->get();

  //     if (Auth::user()->roles->first()->title == 'Admin') {
  //        $product = Product::orderBy('id', 'DESC')->leftjoin('categories', 'categories.id', '=', 'products.cat_id')->leftjoin('users','users.id','products.vendor_id')->select('products.*', 'categories.title','users.first_name')->where('products.parent_id', '=', 0)->where('products.is_publish','=',1);
  //     } 
  //     elseif (Auth::user()->roles->first()->title == 'Vendor') {
  //        $product = Product::orderBy('id', 'DESC')->leftjoin('categories', 'categories.id', '=', 'products.cat_id')->select('products.*', 'categories.title')->where('products.parent_id', '=', 0)->where('products.vendor_id', '=', Auth::user()->id)->where('products.is_publish','=',1);
  //     } 
  //     else {
  //        $product = [];
  //     }
  //     $pagination = 10;
  //     if (isset($_GET['paginate'])) {
  //        $pagination = $_GET['paginate'];
  //     }

  //     //$q=Product::select('*');
  //     if ($request->search) {
  //        $product->where('pname', 'like', "%$request->search%")->orWhere('categories.id', 'like', "%$request->search%");
  //     }
  //     if ($request->status == 'pending') {
  //        $product->where('is_publish',0);
  //     }
  //     if ($request->status == 'publish') {
  //        $product->where('is_publish',1);
  //     }
  //     if ($request->category) {
  //        $product->where('cat_id',$request->category);
  //     }
  //     if(Auth::user()->roles->first()->title == 'Admin'){
  //       if ($request->vendor) {
  //         $product->where('products.vendor_id',$request->vendor);
  //      }
  //     }
     
  //     $d['product'] = $product->paginate($pagination)->withQueryString();
  //     return view('admin/product/index', $d);
  // }
  public function index(Request $request)
  {
      $d['title'] = "APPROVED PRODUCT";
      $d['category'] = Category::where('parent_id', '=', 0)->get();
      $d['all_vendors'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id', '=', '3')->get();
      $d['return_policy'] = ReturnPolicy::where('user_id',Auth::user()->id)->get();
      $d['product_sponsor'] = ProductSponsor::where('vendor_id' ,Auth::user()->id)->get();
      $d['pickUp_policy'] = PickupPolicy::where('vendor_id',Auth::user()->id)->get();
      $d['vendor_address'] = Address::where('user_id',Auth::user()->id)->get();

      $d['shipping_policy_desc'] = ShippingPolicy::where('vendor_id',Auth::user()->id)->get();
      $d['cities'] = City::pluck('city_name', 'city_id');
      $d['job_country_id'] = Country::pluck('name', 'id');
      $d['states'] = State::pluck('state_name', 'state_id');
      $product = Product::orderBy('id', 'DESC')
          ->leftJoin('categories', 'categories.id', '=', 'products.cat_id')
          ->select('products.*', 'categories.title');

      if (Auth::user()->roles->first()->title == 'Admin') {
          $product->leftJoin('users','users.id','products.vendor_id')
              ->select('products.*', 'categories.title', 'users.first_name')
              ->where('products.parent_id', '=', 0)
              ->where(function ($query) {
                  $query->where('products.is_publish', '=', 1);
              });
      } elseif (Auth::user()->roles->first()->title == 'Vendor') {
          $product->where('products.vendor_id', '=', Auth::user()->id)
              ->where(function ($query) {
                  $query->where('products.is_publish', '=', 1);
              });
      } elseif (Auth::user()->roles->first()->title == 'User') {
          $product->where('products.vendor_id', '=', Auth::user()->id)
              ->where(function ($query) {
                  $query->where('products.is_publish', '=', 1);
              });
      } else {
          $product = $product->where('products.id', '=', 0); // Dummy condition to ensure $product remains a query builder object
      }

      if ($request->search) {
          $product->where('pname', 'like', "%$request->search%")
              ->orWhere('categories.id', 'like', "%$request->search%");
      }
      if ($request->status == 'pending') {
          $product->where('products.is_publish', 0);
      }
      if ($request->status == 'remarked') {
          $product->where('products.is_publish', 2);
      }
      if ($request->category) {
          $product->where('cat_id', $request->category);
      }
      if (Auth::user()->roles->first()->title == 'Admin') {
          if ($request->vendor) {
              $product->where('products.vendor_id', $request->vendor);
          }
      }

      $pagination = 10;
      if (isset($_GET['paginate'])) {
          $pagination = $_GET['paginate'];
      }

      $d['product'] = $product->paginate($pagination)->withQueryString();
      return view('admin/product/index', $d);
  }


  // public function pendingProudct(Request $request)
  // {
  //     $d['title'] = "PENDING PRODUCT";
  //     $d['category'] = Category::where('parent_id', '=', 0)->get();
  //     $d['all_vendors'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id', '=', '3')->get();
  //     $d['return_policy'] = ReturnPolicy::where('user_id',Auth::user()->id)->get();

  //     if (Auth::user()->roles->first()->title == 'Admin') {
  //        $product = Product::orderBy('id', 'DESC')->leftjoin('categories', 'categories.id', '=', 'products.cat_id')->leftjoin('users','users.id','products.vendor_id')->select('products.*', 'categories.title','users.first_name')->where('products.parent_id', '=', 0)->where('products.is_publish','=',0)->orWhere('products.is_publish','=',2);
  //     } 
  //     elseif (Auth::user()->roles->first()->title == 'Vendor') {
  //        $product = Product::orderBy('id', 'DESC')->leftjoin('categories', 'categories.id', '=', 'products.cat_id')->select('products.*', 'categories.title')->where('products.parent_id', '=', 0)->where('products.vendor_id', '=', Auth::user()->id)->where('products.is_publish','=',0)->orWhere('products.is_publish','=',2);
  //     } 
  //     else {
  //       //  $product = [];
  //       $product = $product->where('products.id', '=', 0);
  //     }
  //     $pagination = 10;
  //     if (isset($_GET['paginate'])) {
  //        $pagination = $_GET['paginate'];
  //     }

  //     //$q=Product::select('*');
  //     if ($request->search) {
  //       $product->where('pname', 'like', "%$request->search%")->orWhere('categories.id', 'like', "%$request->search%");
  //     }
  //     if ($request->status == 'pending') {
  //       $product->where('products.is_publish',0);
  //     }
  //     if ($request->status == 'remarked') {
  //        $product->where('products.is_publish',2);
  //     }
  //     if ($request->category) {
  //        $product->where('cat_id',$request->category);
  //     }
  //     if(Auth::user()->roles->first()->title == 'Admin'){
  //       if ($request->vendor) {
  //         $product->where('products.vendor_id',$request->vendor);
  //      }
  //     }

  //     $d['product'] = $product->paginate($pagination)->withQueryString();
  //     return view('admin/product/pending', $d);
  // }

  public function pendingProudct(Request $request)
  {
      $d['title'] = "PENDING PRODUCT";
      $d['category'] = Category::where('parent_id', '=', 0)->get();
      $d['all_vendors'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id', '=', '3')->get();
      $d['return_policy'] = ReturnPolicy::where('user_id',Auth::user()->id)->get();
      $d['product_sponsor'] = ProductSponsor::where('vendor_id' , Auth::user()->id)->get();
      $d['pickUp_policy'] = PickupPolicy::where('vendor_id',Auth::user()->id)->get();
      $d['shipping_policy_desc'] = ShippingPolicy::where('vendor_id',Auth::user()->id)->get();
      $d['vendor_address'] = Address::where('user_id',Auth::user()->id)->get();

      $d['countryName'] = Country::where('id',$request->country)->value('name');
      $d['stateName'] = State::where('state_id',$request->state)->value('state_name');
      $d['cityName'] = City::where('city_id',$request->city)->value('city_name');

      $product = Product::orderBy('id', 'DESC')
          ->leftJoin('categories', 'categories.id', '=', 'products.cat_id')
          ->select('products.*', 'categories.title');

      if (Auth::user()->roles->first()->title == 'Admin') {
          $product->leftJoin('users','users.id','products.vendor_id')
              ->select('products.*', 'categories.title', 'users.first_name')
              ->where('products.parent_id', '=', 0)
              ->where(function ($query) {
                  $query->where('products.is_publish', '=', 0)
                      ->orWhere('products.is_publish', '=', 2);
              });
      } elseif (Auth::user()->roles->first()->title == 'Vendor') {
          $product->where('products.vendor_id', '=', Auth::user()->id)
              ->where(function ($query) {
                  $query->where('products.is_publish', '=', 0)
                      ->orWhere('products.is_publish', '=', 2);
              });
      } elseif (Auth::user()->roles->first()->title == 'User') {
          $product->where('products.vendor_id', '=', Auth::user()->id)
              ->where(function ($query) {
                  $query->where('products.is_publish', '=', 0)
                      ->orWhere('products.is_publish', '=', 2);
              });
      } else {
          $product = $product->where('products.id', '=', 0); // Dummy condition to ensure $product remains a query builder object
      }

      if ($request->search) {
          $product->where('pname', 'like', "%$request->search%")
              ->orWhere('categories.id', 'like', "%$request->search%");
      }
      if ($request->status == 'pending') {
          $product->where('products.is_publish', 0);
      }
      if ($request->status == 'remarked') {
          $product->where('products.is_publish', 2);
      }
      if ($request->category) {
          $product->where('cat_id', $request->category);
      }
      if (Auth::user()->roles->first()->title == 'Admin') {
          if ($request->vendor) {
              $product->where('products.vendor_id', $request->vendor);
          }
      }

      $pagination = 10;
      if (isset($_GET['paginate'])) {
          $pagination = $_GET['paginate'];
      }

      $d['product'] = $product->paginate($pagination)->withQueryString();
      return view('admin/product/pending', $d);
  }

  public function csvMultipleProduct(Request $request)
  {
      $d['title'] = "MULTIPLE PRODUCT";
      $d['all_vendors'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id', '=', '3')->get();

      $product = VendorProductFiles::orderBy('id', 'DESC');
  
      if (Auth::user()->roles->first()->title == 'Admin') {
          if ($request->vendor) {
              $product->where('vendor_product_files.vendor_id', $request->vendor);
          }
      }

      $pagination = 10;
      if (isset($_GET['paginate'])) {
          $pagination = $_GET['paginate'];
      }

      $d['product'] = $product->paginate($pagination)->withQueryString();
      return view('admin/product/csvproduct', $d);
  }



  public function addProduct(Request $request)
  {
      $d['title'] = "PRODUCT";
      $d['buton_name'] = "ADD NEW";

      return view('admin/product/productmenu', $d);
  }


  public function create()
  {

    $d['title'] = "Product Add";
    $d['user'] = Auth::user();
    $d['categoryies'] = [];
    $categoryId = Category::where('parent_id','=',0)->where('vendor_category','=', $d['user']->VenCategory->pluck('id')->first())->get();
    $d['categoryies'] = $categoryId;
    // dd($d['categoryies']);
    $categoryIds = $d['categoryies']->pluck('id');
    foreach($categoryIds as $key => $categories){
      $subcategory = Category::where('parent_id','=',$categories)->get();
      $d['subcategories'][$categories] = $subcategory;
    }
    $d['pickUp_policy'] = PickupPolicy::where('vendor_id',Auth::user()->id)->get();
    $d['shipping_policy_desc'] = ShippingPolicy::where('vendor_id',Auth::user()->id)->get();
    $d['vendor_address'] = Address::where('user_id',Auth::user()->id)->get();
    $d['return_policy'] = ReturnPolicy::where('user_id',$d['user']->id)->get();
    $d['product_sponsor'] = ProductSponsor::where('vendor_id', $d['user']->id)->get();
    // $d['cities'] = City::pluck('city_name', 'city_id');
    // $d['job_country_id'] = Country::pluck('name', 'id');
    // $d['states'] = City::pluck('city_name', 'city_id');
    

    $d['countries'] = Country::pluck('name', 'id');
    $d['cities'] = City::pluck('city_name', 'city_id');
    $d['states'] = State::pluck('state_name', 'state_id');
    $d['tax'] = Tax::all();
    $d['brand'] = Brand::all();
    $d['all_vendors'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id', '=', '3')->get();
    $attributes = [];
    $attribute = Attribute::all();
    $d['attrdata'] = Attribute::all();
    if (count($attribute) > 0) {
      foreach ($attribute as $key => $attr) {
        $temp = [
          'id'    => $attr->id,
          'name' => $attr->name,
          'slug' => $attr->slug,
        ];

        $attributeval = AttributeValue::where('attr_id', '=', $attr->id)->get();

        if (count($attributeval) > 0) {

          $temp['terms'] = $attributeval;
        }

        array_push($attributes, $temp);
      }
    }

    $d['attributes'] = $attributes;

    $d['shipping_method'] =  ShippingMethod::all();



    //shipping avalibality admin
    $d['ship_meth_1'] = ShippingMethod::where('id', 1)->first();
    $d['ship_meth_2'] = ShippingMethod::where('id', 2)->first();
    $d['ship_meth_3'] = ShippingMethod::where('id', 3)->first();

    //shipping vendor
    $vender_id = Auth::user()->id;
    $d['checkvendorshiipingmethod1'] = VendorShipping::where('shipping_method_id', 1)->where('vendor_id', $vender_id)->first();
    $d['checkvendorshiipingmethod2'] = VendorShipping::where('shipping_method_id', 2)->where('vendor_id', $vender_id)->first();
    $d['checkvendorshiipingmethod3'] = VendorShipping::where('shipping_method_id', 3)->where('vendor_id', $vender_id)->first();

    //categories
    $d['vendor_cats'] = VenderCategory::where('parent_id', 0)->where('status', 'active')->select('id', 'name')->get();

    $d['job_category'] = Category::where('vendor_category',85)->where('parent_id',0)->get();
    
    $d['categories'] = [];

    foreach ($d['vendor_cats'] as $vendor_cat) {
        $categories = Category::where('parent_id',0)->where('vendor_category', $vendor_cat->id)->get();
        $d['categories'] = $categories;
    }
    $d['week_arr'] = ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '7' => 'Sunday'];
    $d['vendor_availability'] =[];
    return view('admin/product/add', $d);
  }

  
  public function getSubcategories(Request $request)
  {
    // dd($request->all());
      $subCategory = [];
      $iddss = isset($request->categoryId)?$request->categoryId:$request->vcat;
      $subCategory =Category::where('vendor_category', $iddss)->where('parent_id',0)->pluck('title','id')->toArray();
      $selected_values = explode(',', $request->parentcat);     
      $result = [];
      if(count($subCategory)>0){
          foreach ($subCategory as $key => $value) {
            $subSubCategory =Category::where('vendor_category', $iddss)->where('parent_id',$key)->pluck('title','id')->toArray();

            $output= '<div class="row">';
            $output= '<div class="col-md-6">';
            $output.= '<div class="form-group">';
						$output.= '<label class="form-label">'.$value.'</label>';
						$output.= '<select name="cat_id[]" class="form-control select2 pc_1" id="subpc" multiple>';
            if(count($subSubCategory)>0){
              foreach ($subSubCategory as $k => $val) {
                $select = (isset($selected_values) && in_array($k, $selected_values)) ? 'selected' : '';
                $output .= '<option value="'.$k.'" '.$select.'>'.$val.'</option>';
                
              }
            }
            else {
              $output .= '<option value="">No Sub Category Available</option>';
            }
																								
						$output.= '</select>';
            $output.= '</div>';
            $output.= '</div>';
            $output.= '</div>';
            $result[] = $output;
          }
        
        
          // $output= "<option value=''>Select Parent Sub Category</option>";
          // foreach($subCategory as $k => $item){
          //   $select = (isset($request->parentcat) && ($k == $request->parentcat)) ? 'selected' : '';
          //     $output .= '<option value="'.$k.'" '.$select.'>'.$item.'</option>';
          
          //   //  $output .= '<option value="'.$val->id.'" '.(isset($request->parentcat) && ($k == $request->parentcat)) ? 'selected' : ''.'>'.$item->title.'</option>';
          // }
      }
      // else {
      //     $output= "<option value=''>Not Available</option>";
      // }
      // dd($output)
      return response()->json(['success' => true, 'data' => $result]);
  }

  public function getSubsubcategories(Request $request)
  {
      $iddss = ($request->categoryId != 'null')?$request->categoryId:$request->pcat;
      $subCategory = [];
      $subCategory =Category::where('parent_id',$iddss)->pluck('title','id')->toArray();
     
      if(count($subCategory)>0){
          $output= "<option value=''>Select Sub Category</option>";
          foreach($subCategory as $k => $item){
              $select = (isset($request->subcat) && ($k == $request->subcat)) ? 'selected' : '';
              $output .= '<option value="'.$k.'" '.$select.'>'.$item.'</option>';
          }
      }
      else {
          $output= "<option value=''>Not Available</option>";
      }
      return response()->json(['success' => true, 'data' => $output]);
  }
  
    // public function getJobSubcat(Request $request){
    //   $jobcatId = ($request->jobCategoryId != 'null')?$request->jobCategoryId:$request->vcat;
    //   $jobsubCategory = [];
    //   $jobsubCategory =Category::where('parent_id',$jobcatId)->pluck('title','id')->toArray();
     
    //   if(count($jobsubCategory)>0){
    //       $output= "<option value=''>Select Sub Category</option>";
    //       foreach($jobsubCategory as $k => $item){
    //           $select = (isset($request->jobsubCat) && ($k == $request->jobsubCat)) ? 'selected' : '';
    //           $output .= '<option value="'.$k.'" '.$select.'>'.$item.'</option>';
              
    //       }
    //   }
    //   else {
    //       $output= "<option value=''>Not Available</option>";
    //   }
    //   return response()->json(['success' => true, 'data' => $output]);
    // }
    public function getJobSubcat(Request $request){
      $jobcatId = ($request->jobCategoryId != 'null') ? $request->jobCategoryId : $request->vcat;
      $jobsubCategory = Category::where('parent_id', $jobcatId)->pluck('title', 'id')->toArray();
      
      $output = "";
      
      if(count($jobsubCategory) > 0){
          $output .= "<option value=''>Select Sub Category</option>";
          foreach($jobsubCategory as $k => $item){
              $selected = ($request->selected != null && $k == $request->selected) ? 'selected' : '';
              $output .= '<option value="'.$k.'" '.$selected.'>'.$item.'</option>';
          }
      }
      else {
          $output .= "<option value=''>Not Available</option>";
      }
      
      return response()->json(['success' => true, 'data' => $output]);
  }
  

  public function store(Request $request)
  { 
    // dd($request->all());
    // $validator = Validator::make($request->all(), [
      //     'featured_image' => 'nullable|mimes:jpeg,png,jpg,heic|max:2048',
      // ]);
      
      // if ($validator->fails()) {
    //     return redirect()->back()->withErrors($validator)->withInput();
    // }
    // $vacation_from_datenew = [];
    // foreach($request->vacation_from_date as $val){
    //   if(!is_null($val)){
    //     $vacation_from_datenew[] = $val;
    //   }
    // }
    // $vacation_to_date = [];
    // foreach($request->vacation_to_date as $value){
    //   if(!is_null($value)){
    //     $vacation_to_date[] = $value;
    //   }
    // }
    $publish = 0;
    $Setting = Setting::where('name', 'approval')->first();
    if (!empty($Setting) && $Setting->value == 1) {
      $publish = 1;
    } else {
      //Auth::user()->roles->first()->title == 'Admin'
      $vendor = User::where('id', $request->vendor_id)->first();
      if (!empty($vendor) && ($vendor->is_approved == 1)) {
        $vendorsettings = VendorSetting::where('name', 'product_publish')->where('vendor_id', $request->vendor_id)->first();
        if (!empty($vendorsettings) && $vendorsettings->value == 1) {
          $publish = 1;
        }
      }
    }
    $user = Auth::user();
    
    $setting = Setting::getAllSettingData();
    $order_commision = $setting['order_commision'];
    
    // $p_price = $request->input("p_price") + $request->input("p_price") * $order_commision/100;
    // $s_price = $request->input("selling") + $request->input("selling") * $order_commision/100;
    
    $pPrice = $request->input("p_price");
    $sPrice = $request->input("selling");
    // $pPrice = $request->p_price ?? $request->product_price ?? $request->service_price ?? '';
    
    if (!isset($product) || $pPrice != $product->p_price) {
        $pPriceToUpdate = $pPrice + $pPrice * $order_commision / 100;
      } else {
        $pPriceToUpdate = $product->p_price;
      }

      if (!isset($product) || $sPrice != $product->s_price) {
        $sPriceToUpdate = $sPrice + $sPrice * $order_commision / 100;
    } else {
      $sPriceToUpdate = $product->s_price;
    }

    
    $address = Address::updateOrCreate(
      [
        'id' => $request->id
      ],
      [
        'user_id'    => $user->id,
        'address'    =>$request->input('street'),
        'country'    =>$request->input('country'),
        'city'       =>$request->input('city'),
        'state'      =>$request->input('state'),
        'zip_code'   =>$request->input('zip_code'),
        'town'       =>$request->input('town'),
        'instruction' =>$request->input('special_instruction'),
      ]);
// dd($address);  
      if($request->item_type == 'giveaway'){
        $giveaway_stock = '1';
      }
      if($request->product_no_need_stock || $request->no_need_stock == 'on'){
        $in_stock = '-1';
      }
      if($request->item_type == 'giveaway' || $request->item_type == 'service' || $request->item_type == 'job'){
        $product_type ='single';
      }

      if(empty($request->return_policy_desc)){
        $return_policy = ReturnPolicy::where('user_id',1)->first();
      }

      if(empty($request->shipping_policy_desc)){
        $shipping_policy = ShippingPolicy::where('vendor_id',1)->first();
      }

      if(empty($request->pickup_policy_id)){
        $pickUpPolicy = PickupPolicy::where('vendor_id',1)->first();
      }

      // if(empty($request->return_policy_desc) && empty($request->product_return_policy_desc)){
      //   $shipping_policy = ShippingPolicy::where('vendor_id',1)->first();
      // }


      $product = Product::updateOrCreate(
      ['id' => $request->id],
      
      [
        'address_id'                  =>$address->id ?? '',
        // 'address_id'                  =>$request->input('address_id') ?? '',
        'vendor_id'                   => !empty($request->vendorid) ? $request->vendorid :  $user->id,
        'pname'                       => isset($request->pname) ? $request->pname : (isset($request->giveway_product_name) ? $request->giveway_product_name : (isset($request->service_product_name) ? $request->service_product_name : (isset($request->virtual_product_name) ? $request->virtual_product_name : (isset($request->job_product_name) ? $request->job_product_name : (isset($request->hiring_name) ? $request->hiring_name : ''))))),
        'item_type'                   => $request->item_type,
        'booking_product_type'        => $request->booking_product_type,
        'cat_id'                      => implode(',',$request->input('cat_id') ?? []),
        'cat_id_2'                    => $request->input('cat_id_2'),
        'job_cat'                     => $request->input('job_cat'),
        'sku_id'                      => $request->input('sku'),
        'p_price'                     => $request->p_price ?? $request->product_price ?? $request->service_price ?? '',
        'commission'                  => $request->input("commission"),
        'giveaway_item_condition'     => $request->input('giveaway_item_condition'),   
        'service_start_time'          => $request->service_start_time ?? $request->month_service_start_time ?? $request->travel_service_start_time ?? $request->webinar_service_start_time ?? $request->webinar_specific_service_start_time ??
        $request->seminar_service_start_time ?? $request->seminar_specific_service_start_time ?? '',
        'service_end_time'            => $request->service_end_time ?? $request->travel_service_end_time ?? $request->webinar_service_end_time ?? $request->webinar_specific_service_end_time ?? $request->seminar_service_end_time ?? 
        $request->seminar_specific_service_end_time ??'',
        'service_duration'            => $request->service_duration,
        'meta_title'                  => isset($request->meta_title) ? $request->meta_title : (isset($request->service_meta_title) ? $request->service_meta_title : (isset($request->virtual_meta_title) ? $request->virtual_meta_title : (isset($request->product_meta_title) ? $request->product_meta_title : ''))),
        'meta_keyword'                => $request->input('meta_keyword'),
        'meta_description'            => isset($request->meta_description) ? $request->meta_description : (isset($request->service_meta_description) ? $request->service_meta_description : (isset($request->virtual_meta_description) ? $request->virtual_meta_description : (isset($request->product_meta_description) ? $request->product_meta_description : ''))),
        'best_saller'                 => !empty($request->input('best_saller')) && ($request->input('best_saller') == 'on') ? '1' : '0',
        'featured'                    => !empty($request->input('featured')) && ($request->input('featured') == 'on') ? '1' : '0',
        'arab_pname'                  => $request->input('arab_pname'),
        'arab_short_description'      => $request->input('arab_short_description'),
        'arab_long_description'       => $request->input('arab_long_description'),
        'is_publish'                  => $publish,
        'brand_slug'                  => $request->brand,
        'weight'                      => $request->weight ?? '',
        'weight_unit'                 => $request->weight_unit ?? '',
        'time'                        => $request->time ??' ',
        'time_period'                 => $request->time_period ?? '',
        'virtual_product_type'        => $request->virtual_product_type ?? '',
        'in_stock'                    => $in_stock ?? $giveaway_stock ?? $request->in_stock ?? $request->service_in_stock ?? $request->virtual_in_stock ?? '',
        'in_offer'                    => !empty($request->input('offer_product')) && ($request->input('offer_product') == 'on') ? '1' : '0',
        'stock_alert'                 => $request->stock_alert ?? $request->service_stock_alert ?? $request->virtual_stock_alert ??  '',
        'keyword'                     => $request->keyword ?? '',
        'return_policy_desc'          => $request->return_policy_desc ??$request->service_return_policy_desc ??  $request->product_return_policy_desc ?? $return_policy->id,

        'delivery_size'               => $request->delivery_size ?? $request->product_delivery_size ?? '',
        'long_description'            => $request->long_description ?? $request->service_long_description ?? $request->virtual_long_description ?? $request->product_long_description,
        'serial_number'               => $request->input('serial_number') ?? $request->product_serial_number ?? $request->virtual_serial_number ?? $request->service_serial_number ?? '',
        'product_code'                => $request->product_code ?? $request->product_product_code ?? $request->virtual_product_code ?? '',
        'discount_percent'            => $request->discount_percent ?? $request->virtual_discount_percent ?? $request->product_discount_percent ?? '',
        'fixed_discount_price'        => $request->fixed_discount_price ?? $request->virtual_fixed_discount_price ?? $request->product_fixed_discount_price ?? 0,
        'promotion_code'              => $request->promotion_code ?? $request->product_promotion_code ?? $request->virtual_promotion_code ?? '',
        'package_detail'              => $request->package_detail ?? $request->virtual_packge_detail ?? '',
        'product_number'              => $request->product_number ?? $request->product_product_number ?? $request->virtual_product_number ?? $request->service_product_number ?? '',
        'product_type'                => $product_type ?? $request->extra_product_type ?? $request->product_type ?? '',
        'job_country_id'              => $request->job_country_id ?? $request->job_hiring_country_id ?? '',
        'job_state_id'                => $request->job_state_id ?? $request->job_hiring_state_id ?? '',
        'job_city_id'                 => $request->job_city_id ?? $request->job_hiring_city_id ?? '',
        'special_instruction'         => $request->input('special_instruction'),
        'jobseeking_or_offering'      => $request->input('jobseeking_or_offering'),
        'job_type'                    => $request->input('job_type'),
        'job_model'                   => $request->job_model ?? $request->job_model_hiring ?? '',
        'job_hours'                   => $request->input('job_hours'),
        'linkdin_url'                 => $request->linkdin_url ?? $request->hiring_linkdin_url ?? '',
        'exp_period'                  => $request->input('exp_period'), 
        'salary'                      => $request->salary ?? $request->hiring_salary ?? '',
        'about_yourself'              => $request->input('about_yourself'),
        'experience'                  => $request->experience ?? $request->job_experience ?? '',
        'upload_cv'                   => $request->input('upload_cv'),
        'describe_job_role'           => $request->input('describe_job_role'),
        'short_description'           => $request->short_description ?? $request->product_short_description ?? $request->virtual_product_short_description ?? '' ,
        'is_onsale'                   => $request->virtual_is_onsale ?? $request->is_onsale ?? $request->virtual_is_onsale ?? '',
        'seo_tags'                    => $request->seo_tags ?? $request->service_seo_tags ?? $request->virtual_seo_tags ?? '',
        'meta_tags'                   => $request->service_meta_tags ?? $request->virtual_meta_tags ?? $request->product_meta_tags ?? '',
        'shipping_pay'                => $request->input('shipping_pay'),
        'bookable_product_location'   => $request->bookable_product_location ?? $request->monthly_bookable_product_location ?? $request->webinar_bookable_product_location ?? $request->seminar_bookable_product_location ?? $request->academic_product_location ??$request->tour_location ??'',
        'host_name'                   => $request->appointement_host_name ?? $request->monthly_host_name ?? $request->travel_host_name ?? $request->webinar_host_name ?? $request->seminar_host_name ?? $request->academic_host_name ?? '',
        'program_name'                => $request->program_name ?? $request->monthly_program_name ?? $request->travel_program_name ?? $request->webinar_program_name ?? $request->seminar_program_name ?? $request->academic_program_name ?? '',
        'program_goal'                => $request->program_goal ??  $request->travel_program_goal ?? $request->webinar_program_goal ?? $request->seminar_program_goal ??$request->academic_program_goal ??'',
        'program_desc'                => $request->program_desc ?? $request->travel_program_desc ?? $request->webinar_program_desc ??$request->seminar_program_desc ?? $request->monthly_program_desc ?? $request->academic_program_desc ?? '',
        'eligible_min_age'            =>  $request->eligible_min_age ?? $request->monthly_min_age ?? $request->travel_min_age ??$request->webinar_min_age ?? $request->seminar_min_age ?? $request->academic_min_age ?? '',
        'eligible_max_age'            =>  $request->eligible_max_age ?? $request->monthly_max_age ?? $request->travel_max_age ??$request->webinar_max_age ?? $request->seminar_max_age ?? $request->academic_max_age ?? '',
        'eligible_gender'             => $request->eligible_gender ?? $request->monthly_eligible_gender ?? $request->travel_eligible_gender ??$request->webinar_eligible_gender ?? $request->seminar_eligible_gender ?? $request->academic_eligible_gender ?? '', 
        'spot'                        => $request->spot ?? $request->service_spot ?? $request->webinar_spot ?? '',
        'from_location'               => $request->input('from_location'),  
        'from_extra_notes'            => $request->input('from_extra_notes'),  
        'to_location'                 => $request->input('to_location'),   
        'to_extra_notes'              => $request->input('to_extra_notes'),    
        'start_location'              => $request->input('start_location'),   
        'end_location'                => $request->input('end_location'),    
        'timing_extra_notes'          => $request->timing_extra_notes ?? $request->webinar_timing_extra_notes ?? $request->specific_webinar_extra_notes ?? $request->seminar_specific_timing_extra_notes ??'',
        'pickup_policy_id'            => $request->pickup_policy_id ?? $pickUpPolicy->id,    
        'shipping_policy_desc'        => $request->shipping_policy_desc ?? $shipping_policy->id,    
        // 'product_sponsors_id'         => implode(',',$request->input('product_sponsors_id') ?? []),   
        'product_sponsors_id'         => implode(',', $request->product_sponsors_id ??  $request->monthly_product_sponsors_id ?? 
        $request->travel_product_sponsors_id ?? $request->webinar_product_sponsors_id ?? $request->seminar_product_sponsors_id ?? 
        $request->academic_product_sponsors_id ??  []), 
        'meeting_platform'            => $request->meeting_platform ?? $request->webianr_timing_meeting_platform ?? '',    
        'meeting_link'                => $request->input('meeting_link'),    
        'optional_link'               => $request->input('optional_link'),    
        'link_share_via'              => $request->input('link_share_via'),   
        'seminar_full_refund'         => $request->seminar_full_refund ?? $request->monthly_seminar_full_refund ?? '',   
        'no_need_stock'               => $request->has('no_need_stock') || $request->has('product_no_need_stock') || $request->has('virtualproduct_no_need_stock') ? 1 : 0,
        'address_needed'              =>$request->has('address_needed')? 1: 0,
         'is_complete'                => 1,
      ]); 
     
       
      
  //   if(isset($request->product_type) && $request->product_type == 'booking'){
  //     $product_available_id = ProductWeeklyAvailability::where('user_id', $user->id)->where('product_id', $request->id)->pluck('id')->toArray();

  //     $data = array();

  //     for ($i=1; $i <= 7; $i++) { 
  //         $data[] = [
  //             'user_id' => $user->id,
  //             'product_id' => $request->id,
  //             'week_day' => $i, 
  //             'start_time' => (isset($request->start_time[$i-1])) ? $request->start_time[$i-1] : '09:00', 
  //             'end_time' => (isset($request->end_time[$i-1])) ? $request->end_time[$i-1] : '17:00',
  //             'start_break_time' => (isset($request->start_break_time[$i-1])) ? $request->start_break_time[$i-1] : '09:00',
  //             'end_break_time' => (isset($request->end_break_time[$i-1])) ? $request->end_break_time[$i-1] : '17:00',
  //             'status' => (isset($request->status[$i-1])) ? $request->status[$i-1] : 0,
  //         ]
  //         + (['id' => count($product_available_id) > 0 ? $product_available_id[$i-1] : NULL]);
  //     }  
  //     // return $data;
  //     ProductWeeklyAvailability::upsert($data, ['id','user_id','product_id','week_day'],['start_time','end_time','start_break_time','end_break_time','status']);
  // }
     
      if (isset($request->weight) || isset($request->weight_unit) || isset($request->material) || isset($request->type_of_packages) || isset($request->description) || isset($request->number_of_package) || isset($request->box_height)||isset($request->service_box_height)||isset($request->product_box_height)||isset($request->box_width) || isset($request->box_length) || isset($request->units)) {

        // if (isset($request->weight_unit)) {
        //     $unit = explode("/", $request->weight_unit);
        //     $weightUnit = isset($unit[1]) ? $unit[1] : '';
        //     $units = strtoupper($unit[0]);
        // } else {
        //     $weightUnit = '';
        //     $units = '';
        // }
        // if($unit[0] == 'cm')
        // {
        //     $unit[0] = 'CM';
        // }else{
        //     $unit[0] = 'IN';
        // }
    
   
      $intenationalShipping = InternationShippingDetail::updateOrCreate(
          [
              'product_id' => $request->id
          ],
          [
              'product_id' => $product->id ?? 0,
              // 'user_id' => Auth::user()->id,
              'weight' => $request->weight ?? $request->service_weight ?? $request->product_weight ?? '',
              // 'weight_unit' => $unit[1], 
              'weight_unit'=> $request->weight_unit ?? $request->service_weight_unit ?? $request->product_weight_unit ?? '',
              'material'   => $request->material ?? $request->service_material ?? $request->product_material ?? '',
              'type_of_packages' => $request->type_of_packages ?? $request->service_type_of_packages ?? $request->product_type_of_packages ?? '',
              'units'      => $request->units ?? $request->service_units ?? $request->product_units ?? '',
              'description'=> $request->description ?? $request->service_description ?? $request->product_description ?? '',
              'box_height' => $request->giveaway_box_height ?? $request->service_box_height ?? $request->product_box_height ?? '',
              'box_width'  => $request->giveaway_box_width ?? $request->service_box_width ?? $request->product_box_width ?? '',
              'box_length' => $request->giveaway_box_length ?? $request->service_box_length ?? $request->product_box_length ?? '',
      
              // 'units' => $units,
          ]);
    }

      if ($request->product_type == 'variants') {
        $this->saveVarient($request,$product->id);
    //    return response()->json(['status' => true, 'message' => "fasdfadsf", "data" => $asdfg], 200);
      }


      if ($request->product_type == 'booking') {
        // dd($request->all());
          // $qty = $request->qty;
          $single_date = $request->single_date;
          $from_date = $request->from_date ?? $request->traveling_start_date;
          $to_date = $request->to_date ?? $request->traveling_end_date;
          
          $vacation_single_date = $request->vacation_single_date;
          $vacation_from_date = $request->vacation_from_date;
          $vacation_to_date = $request->vacation_to_date;

          $recovery_block_time = $request->recovery_block_time ?? 0;

          if(isset($request->from_date) && isset($request->to_date)){
            ProductAvailability::where('product_id',$product->id)->delete();
            if ($request->group == 'date') {
                $product_availability_id = ProductAvailability::updateOrCreate([
                    'id'            => $request->product_availability_id,
                    'product_id'    => $request->id,
                ],[
                    'vendor_id'     => $user->id,
                    'product_id'    => $product->id,
                    'qty'           => $request->input('in_stock'),
                    'type'          => 'date',
                    'from_date'     => $single_date,
                    'to_date'       => $single_date,
                    'preparation_block_time' => $request->preparation_block_time,
                    'recovery_block_time' => $request->recovery_block_time,
                    'interval_type'=>$request->interval_type,
                    'interval'=>$request->interval,
                  
                ]);
            } else {

                $product_availability_id = ProductAvailability::updateOrCreate([
                    'id'            => $request->product_availability_id,
                    'product_id' => $request->id
                ],[
                    'product_id'    => $product->id,
                    'vendor_id'     =>  $user->id,
                    'qty'           =>  $request->input('in_stock'),
                    'type'          => 'range',
                    'from_date'     => $from_date,
                    'to_date'       => $to_date,
                    'preparation_block_time' => $request->preparation_block_time,
                    'recovery_block_time' => $request->recovery_block_time,
                    'interval_type'=>$request->interval_type,
                    'interval'=>$request->interval,
                    
                ]);
            }
        }

        if (!empty($request->vacation_type) && ($request->booking_product_type == 'appointment')) {
          foreach ($request->vacation_type as $key => $val) {
              $criteria = [
                  'vendor_id' => $user->id,
                  'product_id' => $product->id,
                  'product_availability_id' => $product_availability_id->id,
              ];
      
              if (!empty($val) && $val == 'date') {
                  $criteria['vacation_from_date'] = $vacation_single_date[$key];
                  $criteria['vacation_to_date'] = $vacation_single_date[$key];
      
                  ProductVacationAvailability::updateOrCreate($criteria, [
                      'vacation_type' => 'date',
                  ]);
              } elseif (!empty($val) && $val == 'range') {
                  $criteria['vacation_from_date'] = $vacation_from_date[$key];
                  $criteria['vacation_to_date'] = $vacation_to_date[$key];
      
                  ProductVacationAvailability::updateOrCreate($criteria, [
                      'vacation_type' => 'range',
                  ]);
              }
          }
      }
          
      //tour and travel date

        if(isset($request->traveling_start_date) && isset($request->traveling_end_date)){
          ProductAvailability::where('product_id',$product->id)->delete();
              $product_availability_id = ProductAvailability::updateOrCreate([
                  'id'            => $request->product_availability_id,
                  'product_id' => $request->id
              ],[
                  'product_id'    => $product->id,
                  'vendor_id'     =>  $user->id,
                  'qty'           =>  $request->input('in_stock'),
                  'from_date'     => $request->traveling_start_date,
                  'to_date'       => $request->traveling_end_date,
                  
              ]);
          }

        if($request->booking_product_type == 'monthly_program' || $request->booking_product_type == 'tour_travel' || $request->booking_product_type == 'seminar' || $request->booking_product_type == 'webinar'){
          if(!empty($request->product_availability_id)){
              $product_date_range = ProductAvailability::where('id',$request->product_availability_id)->where('product_id',$request->id)->first();
              $days = carbon::parse($product_date_range->from_date)->diffInDays(carbon::parse($product_date_range->to_date));

              
              $loop_limit = $days < 7 ? $days : 7;
              $startTime = $request->start_time;
              $endTime = $request->end_time;

              for ($i=1; $i <= $loop_limit; $i++) { 
                  ProductAvailableSlots::updateOrCreate([
                      'product_id'                => $request->id,
                      'week_day'                  => Carbon::parse($product_date_range->from_date)->addDays($i-1)->dayOfWeekIso,
                  ],[
                      'week_day'                  => Carbon::parse($product_date_range->from_date)->addDays($i-1)->dayOfWeekIso,
                      'product_id'                => $d['product']->id,
                      'product_availability_id'   => $request->product_availability_id,
                      'vendor_id'                 => $user->id,
                      'time_sloat'                => $startTime ?? '',
                      'time_sloat_end'            => $request->end_time ?? $endTime,
                      'date'                      => NULL
                  ]);
              }
              
              if (isset($request->date)) {
                  // $dates = is_array($request->date) ? $request->date : [$request->date];
                  $dates = explode(',', $request->date);
                  
                  if (count($dates) > 0) {
                      foreach ($dates as $date) {
                          // dd($date);
                          ProductAvailableSlots::updateOrCreate([
                              'product_id'                => $request->id,
                              'date'                      => $date
                          ],[
                              'week_day'                  => Carbon::parse($date)->dayOfWeekIso,
                              'product_id'                => $d['product']->id,
                              'product_availability_id'   => $request->product_availability_id,
                              'vendor_id'                 => $user->id,
                              'time_sloat'                => $request->additional_start_time ?? '',
                              'time_sloat_end'            => $request->additional_end_time ?? '',
                              'date'                      => $date
                          ]);
                      }
                  }
              }
           
          }

      }

      if($request->booking_product_type == 'seminar' || $request->booking_product_type == 'webinar'){
          if (!empty($request->off_days)) {
              $product_available_id = ProductWeeklyAvailability::where('user_id', $user->id)
                  ->where('product_id', $request->id)
                  ->pluck('id', 'week_day')
                  ->toArray();
          
              $data = [];
              $off_days = $request->off_days;
          
              for ($i = 1; $i <= 7; $i++) {
                  $data[] = [
                      'id' => $product_available_id[$i] ?? null,
                      'user_id' => $user->id,
                      'product_id' => $request->id,
                      'week_day' => $i,
                      'status' => $off_days[$i-1] ?? 0,
                  ];
              }
          
              ProductWeeklyAvailability::upsert($data, ['id'], ['status']);
          }
          
        }

          if($request->booking_product_type=='academic_program' ||$request->booking_product_type == 'appointment'){
            $store = array();
                for ($i=1; $i <= 7; $i++) { 
                    $shop[] = [
                        'user_id' => $user->id,
                        'product_id' => $product->id,
                        'week_day' => $i, 
                        'start_time' => !empty($request->start_time[$i]) ? $request->start_time[$i] : '09:00', 
                        'end_time' => !empty($request->end_time[$i]) ? $request->end_time[$i] : '17:00',
                        'start_break_time' => !empty($request->start_break_time[$i]) ? $request->start_break_time[$i] : '09:00',
                        'end_break_time' => !empty($request->end_break_time[$i]) ? $request->end_break_time[$i] : '17:00',
                        'status' => isset($request->weekday[$i]) ? $request->weekday[$i] : 0,
                    ]
                    + (!empty($request->vendor_available_id) ? ['id' => $request->vendor_available_id[$i-1]] : []);
                }
                ProductWeeklyAvailability::upsert($shop, ['id','user_id','week_day'],['start_time','end_time','start_break_time','end_break_time','status']);
          }
      }
      

    if ($request->product_type == 'booking' && $request->booking_product_type == 'appointment') {
      $this->createSloats( $product->id,$request->interval,$request->interval_type ,$request->preparation_block_time , $request->preparation_block_time_type,$request->recovery_block_time,$request->recovery_block_time_type,$request->vacation_single_date, $request->vacation_from_date, $request->vacation_to_date );
    }

    
    if($request->virtual_product_file){
      $file = $request->virtual_product_file;
      $extension = $file->extension();
      $destinationPath = 'products/video';
      $name = time().'-'.$file->getClientOriginalName();
      $file->move($destinationPath, $name);
      Product::where('id', $product->id)->update([
        'virtual_product_file' => $name,
        'virtual_product_file_type' => $extension,
        'virtual_product_file_language' => $request->virtual_product_file_language,
      ]);

  }
  
  if ($request->hasfile('featured_image')) {
      $file = $request->file('featured_image');
      $input['imagename'] = time() . '.' . $file->getClientOriginalExtension();
      $destinationPath = 'products/feature';
      $img = Image::make($file->getRealPath());
      $img->resize(600, 540, function ($constraint) {
        $constraint->aspectRatio();
        $constraint->upsize();
      })->save($destinationPath . '/' . $input['imagename'], 90);

      Product::where('id', $product->id)->update([
        'featured_image' => $input['imagename']
      ]);
    }

    if (!empty($request->file('featured_image'))) {
        $thumbnail = Helper::imageThumbnail($request->file('featured_image'), 'products/thumbnail/', 150, 110);
        $product['feature_image_app'] = $thumbnail;
        $thumbnail_web = Helper::imageThumbnail($request->file('featured_image'), 'products/thumbnail/', 350, 140);
        $product['feature_image_web'] = $thumbnail_web;

        $product->save();
    }

    // for uplod cv
    if ($request->hasFile('upload_cv')) {
      $file = $request->file('upload_cv');
  
      // Validate file type
      $allowedFileTypes = ['jpg', 'jpeg', 'png', 'pdf'];
      $extension = $file->getClientOriginalExtension();
      if (!in_array($extension, $allowedFileTypes)) {
          return back()->with(['error' => 'Invalid file type. Allowed types: jpg, jpeg, png, pdf']);
      }
  
      $fileName = time() . '.' . $file->getClientOriginalExtension();
      $destinationPath = public_path('job/cv'); 
      $file->move($destinationPath, $fileName);
  
      Product::where('id', $product->id)->update([
          'upload_cv' => $fileName
      ]);
  }
  
    // if (!empty($request->file('upload_cv'))) {
    //   $thumbnail = Helper::imageThumbnail($request->file('upload_cv'), 'job/cv/', 150, 110);
    //   $product['upload_cv_app'] = $thumbnail;
    //   $thumbnail_web = Helper::imageThumbnail($request->file('upload_cv'), 'job/cv/', 350, 140);
    //   $product['upload_cv_web'] = $thumbnail_web;

  // }

    if ($request->hasfile('gallery_image')) {
        $file1 = $request->file('gallery_image');
        foreach ($file1 as $image) {
          $name = $image->getClientOriginalName();
          $destinationPath = 'products/gallery';

          $image->move($destinationPath, $name);
          $gallery_image_name[] =  $name;
        }
    }
    $result = [];
   
    $varimg = json_decode($request->gallery_image1);
    if (!empty($gallery_image_name) && !empty($varimg)) {
      $result = array_merge($gallery_image_name, $varimg);
    } else if (!empty($gallery_image_name)) {
      $result = $gallery_image_name;
    } else {
      $result = $varimg;
    }
    
    Product::where('id', '=', $product->id)->update([
      'gallery_image' => json_encode($result)

    ]);

    if (Auth::user()->roles->first()->title == 'Vendor') {
      $type = 'Product';

      \Helper::addToLog('Product Created or Updated', $type);
    }

   
   
      if($request->id)
        {
            $sussus = 'Product Updated Successfully';
        }
        else
        {
             $sussus='Product Added Successfully';
        }
    return redirect('/dashboard/product')->with(['sussus'=>$sussus]);
  }


  public function getAllStates($countryId)
  {
      $states = State::where('country_id', $countryId)->pluck('state_name', 'state_id');
      return response()->json($states);
  }
  
  public function getAllCities($stateId)
  {
      $cities = City::where('state_id', $stateId)->pluck('city_name', 'city_id');
      return response()->json($cities);
  }
  
   public function createSloats($product,$interval,$interval_type ,$preparation_block_time , $preparation_block_time_type,$recovery_block_time,$recovery_block_time_type ,$vacation_single_date, $vacation_from_date, $vacation_to_date )
    {
        try {
            $user = Auth::user();
            $product_available = ProductAvailability::where('vendor_id', $user->id)
                ->where('product_id', $product)
                ->first();

            // if (!isset($product_available)) {
            //     return response()->json('Product not found', $this->notFound);
            // }
            $product_available->update(['interval'=>$interval, 'interval_type'=>$interval_type, 'preparation_block_time'=>$preparation_block_time, 'preparation_block_time_type'=>$preparation_block_time_type, 'recovery_block_time'=>$recovery_block_time, 'recovery_block_time_type'=>$recovery_block_time_type]);

            $product_available_slots = ProductAvailableSlots::where('product_id',$product)->delete();

            $vacations = ProductVacationAvailability::where('product_id', $product)
                ->where('vacation_from_date', '>=', $product_available->from_date)
                ->where('vacation_to_date', '<=', $product_available->to_date)
                ->get();
            
            if (!empty($vacations)) {
                $current_date = Carbon::parse($product_available->from_date);

                while ($current_date->format('Y-m-d') <= $product_available->to_date) {
                    $is_vacation = false;

                    foreach ($vacations as $vacation) {
                        if ($current_date->between(Carbon::parse($vacation->vacation_from_date), Carbon::parse($vacation->vacation_to_date))) {
                            $is_vacation = true;
                            break;
                        }
                    }

                    if (!$is_vacation) {
                        // $date[] = $current_date->format('Y-m-d');
                        $date[] = $current_date->format('N');
                    }

                    $current_date->addDay();

                }
            } else {
                $current_date = Carbon::parse($product_available->from_date);

                while ($current_date->format('Y-m-d') <= $product_available->to_date) {
                    // $date[] = $current_date->format('Y-m-d');
                    $date[] = $current_date->format('N');
                    $current_date->addDay();
                }
            }

            $timeSlots = [];
            // $processedWeekDays = [];

            foreach (array_unique($date) as $dayOfWeek) {
                // $dayOfWeek = Carbon::parse($currentDate)->format('N');
                
                $productWeekAvailability = ProductWeeklyAvailability::where('user_id', $user->id)
                    ->where('product_id', $product)
                    ->where('week_day', $dayOfWeek)
                    ->where('status', 1)
                    ->first();

                if(!empty($productWeekAvailability)) {
                    $interval = $interval;
                    $startTime = $productWeekAvailability->start_time;
                    $endTime = $productWeekAvailability->end_time;
                    $startBreakTime = $productWeekAvailability->start_break_time;
                    $endBreakTime = $productWeekAvailability->end_break_time;
                    $slotStartTime = NULL;

                    $recovery_block_time = $product_available->recovery_block_time ?? 0;
                    $slotEndingTime = date('H:i:s', strtotime('+' . $interval . ' minutes', strtotime(isset($slotStartTime) ? $slotStartTime : $startTime)));
                    // $slotEndingTime = date('H:i:s', strtotime('+' . $interval . ' minutes', strtotime(isset($slotStartTime) ? $slotStartTime : $startTime)));
                    $afterBreakCount = 1;

                    while ((strtotime($startTime) < strtotime($endTime)) && (strtotime($slotEndingTime) <= strtotime($endTime))) {
                        $slotStartTime = isset($slotStartTime) ? date('H:i:s', strtotime('+' . $recovery_block_time . ' minutes', strtotime($slotEndingTime))) : $startTime;
                        $slotEndingTime = date('H:i:s', strtotime('+' . $interval . ' minutes', strtotime($slotStartTime)));
                        if((isset($startBreakTime)) || (isset($endBreakTime))) {
                            if((strtotime($slotEndingTime) <= strtotime($startBreakTime)) && (strtotime($slotStartTime) < strtotime($startBreakTime)) && (strtotime($slotEndingTime) <= strtotime($endTime))) {
                                $timeSlots[] = [
                                    'product_id' => $product,
                                    'week_day' => $dayOfWeek,
                                    'product_availability_id' => $product_available->id,
                                    'vendor_id' => Auth::user()->id,
                                    'time_sloat' => $slotStartTime,
                                    'time_sloat_end' => $slotEndingTime,
                                ];

                            }
                            if((strtotime($slotEndingTime) > strtotime($endBreakTime)) && (strtotime($slotStartTime) >= strtotime($endBreakTime)) && (strtotime($slotEndingTime) <= strtotime($endTime))) {
                                if($afterBreakCount == 1) {
                                    $slotStartTime = $endBreakTime;
                                    $slotEndingTime = date('H:i:s', strtotime('+' . $interval . ' minutes', strtotime($slotStartTime)));
                                }
                                $afterBreakCount++;
                                
                                $timeSlots[] = [
                                    'product_id' => $product,
                                    'week_day' => $dayOfWeek,
                                    'product_availability_id' => $product_available->id,
                                    'vendor_id' => Auth::user()->id,
                                    'time_sloat' => $slotStartTime,
                                    'time_sloat_end' => $slotEndingTime,
                                ];
                            }
                        }
                        elseif(strtotime($slotEndingTime) <= strtotime($endTime)) {
                            $timeSlots[] = [
                                'product_id' => $product,
                                'week_day' => $dayOfWeek,
                                'product_availability_id' => $product_available->id,
                                'vendor_id' => Auth::user()->id,
                                'time_sloat' => $slotStartTime,
                                'time_sloat_end' => $slotEndingTime,
                            ];
                        }
                    }
                }
            }
            if (!empty($timeSlots)) {
                ProductAvailableSlots::insert($timeSlots);
            }
             return response()->json(["success" => "created.", $this->success,$timeSlots], 201);

            // return ResponseBuilder::success('Time slots created successfully', $this->success,$timeSlots);
        } catch (\Exception $e) {
          return response()->json(["sloats not created"]);
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            // return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }
  // public function createSloats(Request $request)
  // {
  //   $i = 0;
  //   $time = [];
  //   $interval = $request->interval;
  //   $startTime = $request->start_time;
  //   $endTime = $request->end_time;
  //   while (strtotime($startTime) <= strtotime($endTime)) {
  //     $start = $startTime;
  //     $end = date('H:i:s', strtotime('+' . $interval . ' minutes', strtotime($startTime)));
  //     $startTime = date('H:i:s', strtotime('+' . $interval . ' minutes', strtotime($startTime)));
  //     $i++;
  //     if (strtotime($startTime) <= strtotime($endTime)) {
  //       $time[$i]['slot_start_time'] = $start;
  //       $time[$i]['slot_end_time'] = $end;
  //     }
  //   }
  //   // $html = '<label class="form-label">Time Sloat</label>'; 
  //   // $html .= '<select class="form-control select2" name="availability_product[1][availabile_sloat]" multiple>';
  //   // foreach($time as $key => $val){
  //   //    $html .= '<option value ="'.$val['slot_start_time'].'">'.$val['slot_start_time'].'</option>';
  //   // }

  //   // $html .= '</select>';
  //   return response()->json(["success" => "created.", 'slots' => $time], 201);
  // }



  public function createVarient(Request $request)

  {

    $pid = $request->pid;

    $data = $request->except('pid', '_token');

    $variants = array();

    foreach ($data as $key => $value) {

      if ($value[0]) {

        $variants[$key] = explode(',', $value[0]);
      }
    }

    $combinations = $this->get_combinations($variants);

    $html = '';



    foreach ($combinations as $key => $value) {

      $html .= '<tr id="variant_row_' . ($key + 1) . '">

                  <!-- <td>' . ($key + 1) . '</td> -->

                  <td>';



      foreach ($value as $k => $v) {



        $variant = DB::table('attributes_value')->where('id', $v)->first();

        $html .= '<strong>' . $k . '</strong>:' . $variant->attr_value_name  . ',<br>';
      }

      $html .= '</td>

                  <td><input type="text" class="form-control" required name="variant_sku[' . $key . '][]"></td>

                  <td><input type="text" class="form-control" required name="variant_price[' . $key . '][]"></td>

                  <td><input type="text" class="form-control" required name="variant_stock[' . $key . '][]"></td>

                  <td><input type="file" class="form-control" required name="variant_images[' . $key . '][]">

                  <input type="hidden" name="variant_value[' . $key . '][]" value=\'' . json_encode($value) . '\'></td>

                  <td><button class="delete_variant fa fa-trash btn btn-danger btn-sm" data-row="' . ($key + 1) . '"></button></td>';

      $html .= '</tr>';
    }

    return response()->json(["success" => "created.", 'variants' => $variants, 'html' => $html], 201);
  }



  public function get_combinations($arrays)
  {

    $result = array(array());

    foreach ($arrays as $property => $property_values) {

      $tmp = array();

      foreach ($result as $result_item) {

        foreach ($property_values as $property_value) {

          $tmp[] = array_merge($result_item, array($property => $property_value));
        }
      }

      $result = $tmp;
    }

    return $result;
  }



  public function saveVarient($request, $pid)
  {
    $products = Product::where('parent_id', '=', $pid)->get();
    foreach ($products as $pk => $pv) {

      if ($pv->id != null) {

        DB::table('products_variants')->where('p_id', '=', $pv->id)->delete();

        Product::destroy($pv->id);
      }
    }

    $parent_product = Product::where('id', '=', $pid)->first();

    $variant_sku = $request->variant_sku;

    $variant_price = $request->variant_price;

    $variant_stock = $request->variant_stock;

    $variant = $request->variant_value;
    if(!empty($variant_sku)){
      foreach ($variant_sku as $k => $v) {
        // $product = Product::create([
        //   'vendor_id'         => $parent_product->vendor_id,
        //   'p_id'              => $parent_product->id,
        //   'product_type'    => $parent_product->product_type,
        //   'pname'             => $parent_product->pname,
        //   'cat_id'             => $parent_product->cat_id,
        //   'cat_id_2'             => $parent_product->cat_id_2,
        //   'cat_id_3'             => $parent_product->cat_id_3,
        //   'sku_id'            =>  $variant_sku[$k][0],
        //   'commission'        => $parent_product->commission,
        //   'p_price'           => $parent_product->p_price,
        //   's_price'           => $variant_price[$k][0],
        //   'tax_apply'       => $parent_product->tax_apply,
        //   'tax_type'       => $parent_product->tax,
        //   'short_description' => $parent_product->short_description,
        //   'long_description' => $parent_product->content,
        //   'offer_start_date'    => $parent_product->discount_start,
        //   'offer_end_date'          => $parent_product->discount_end,
        //   'offer_discount'          => $parent_product->offer_discount,
        //   'in_stock'          => $variant_stock[$k][0],
        //   'shipping_type'    => $parent_product->shipping_type,
        //   'shipping_charge'    => $parent_product->shipping_price,
        //   'meta_title'         => $parent_product->meta_title,
        //   'meta_keyword'          => $parent_product->meta_keyword,
        //   'meta_description'      => $parent_product->meta_description,
        //   'parent_id'             => $parent_product->id,
        //   'arab_pname'          => $parent_product->arab_pname,
        //   'arab_short_description'          => $parent_product->arab_short_description,
        //   'arab_long_description'          => $parent_product->arab_long_description,
        //   'stock_alert'            => $request->stock_alert
        // ]);
        // dd($product);
        $thumb = [];
        $i = 0;
        $updateVariants = [
          'parent_id' => $pid,
          'p_id' => $parent_product->id,
          'variant_id' => $variant[$k][0], //$variant->variant_id,
          'variant_value' => $variant[$k][0], //$variant->id,
          'variant_sku' => $variant_sku[$k][0],
          'variant_price' => $variant_price[$k][0],
          'variant_stock' => $variant_stock[$k][0],
        ];
        // $updateVariants = [
        //   'parent_id' => $pid,
        //   'p_id' => $product->id,
        //   'variant_id' => $variant[$k][0], //$variant->variant_id,
        //   'variant_value' => $variant[$k][0], //$variant->id,
        //   'variant_sku' => $variant_sku[$k][0],
        //   'variant_price' => $variant_price[$k][0],
        //   'variant_stock' => $variant_stock[$k][0],
        // ];

        if (isset($request->file('variant_images')[$k]) && $request->file('variant_images')[$k]) {
          $files = $request->file('variant_images')[$k];
          if (isset($files)) {
            foreach ($files as $file) {
              $name = uniqid() . $file->getClientOriginalName();
              $file->move('products/gallery', $name);
              $thumb[$i++] = $name;
            }
            $parent_product->gallery_image = $thumb;
            $parent_product->update();
            $updateVariants['variant_images'] = '["' . implode(",", $thumb) . '"]';
          }
        } else {
          $prv_img = $request->prv_img[$k];
          $updateVariants['variant_images'] = implode(',', $prv_img);
        }
        $variant_values = json_decode($variant[$k][0]);
        $variant_value = [];
        $products_variants_id = DB::table('products_variants')->insertGetId($updateVariants);
        foreach ($variant_values as $key => $value) {
          $variant_values = DB::table('attributes_value')->where('id', '=', $value)->first();
          $variant_value[$key] = $variant_values->attr_value_name;
          $pa = ProductAttribute::firstOrNew(
            array(
              'product_id' => $pid,
              'attr_value_id' => $value,
            )
          );
          $pa->attr_id = $variant_values->attr_id;
          $pa->save();
          DB::table('variations')->insert([
            'product_id' => $parent_product->id,
            'parent_id' => $pid,
            'variant_id' => $products_variants_id,
            'attribute_id' => $variant_values->attr_id, //$variant->variant_id,
            'attribute_term_id' => $value, //$variant->id,
          ]);
        }
      }
    }
  }


  public function show(Request $request,$id)
  {
    $d['ServiceTimeSloat'] = ServiceTimeSloat::where('product_id',$id)->get();
    $d['title'] = "Product";

    $product = Product::findOrFail($id);

    $d['user'] = User::where('id',$product->vendor_id)->first();

    $d['brand'] = Brand::all();

    if(Auth::user()->roles->first()->title == 'Admin'){
      $d['return_policy'] = ReturnPolicy::where('user_id',$product->vendor_id)->get();
      $d['shipping_policy'] = ShippingPolicy::where('vendor_id',$product->vendor_id)->get();
      $d['pickUp_policy'] = PickupPolicy::where('vendor_id',$product->vendor_id)->get();
      $d['shipping_policy_desc'] = ShippingPolicy::where('vendor_id',Auth::user()->id)->get();
      $d['vendor_address'] = Address::where('user_id',Auth::user()->id)->get();

    }else{
      $d['return_policy'] = ReturnPolicy::where('user_id',Auth::user()->id)->get();
      $d['shipping_policy'] = ShippingPolicy::where('vendor_id',Auth::user()->id)->get();
      $d['pickUp_policy'] = PickupPolicy::where('vendor_id',Auth::user()->id)->get();
      $d['vendor_address'] = Address::where('user_id',Auth::user()->id)->get();

      $d['shipping_policy_desc'] = ShippingPolicy::where('vendor_id',Auth::user()->id)->get();
    }
    $d['job_category'] = Category::where('vendor_category',85)->where('parent_id',0)->get();

    $d['product'] = $product;
    $categoryId = Category::where('id',json_decode($d['product']->cat_id))->select('parent_id','vendor_category')->first();
    $d['venor_cat_id'] = $categoryId->vendor_category ?? 0;
    $d['parent_cat'] = $categoryId->parent_id ?? 0;

    $d['all_vendors'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id', '=', '3')->get();

    $d['child_product'] = Product::where('parent_id', $id)->get();

    $product_attr = [];

    foreach ($product->product_attr as $val) {
      $product_attr[$val->attr_id][] = $val->attr_value_id;
    }

    $d['categoryies'] = [];
    $categoryId = Category::where('parent_id','=',0)->where('vendor_category','=', $d['user']->VenCategory->pluck('id')->first())->get();
    $d['categoryies'] = $categoryId;

    $categoryIds = $d['categoryies']->pluck('id');

    foreach($categoryIds as $key => $categories){
      $subcategory = Category::where('parent_id','=',$categories)->get();
      $d['subcategories'][$categories] = $subcategory;
    }
    
    $d['product_attr'] = $product_attr;

    $d['tax'] = Tax::all();
    $d['attrdata'] = Attribute::all();
    $prodductVariants = ProductVariants::where('parent_id', $id)->get();

    foreach ($prodductVariants as $key => $pval) {
      $arra = [];
      foreach (json_decode($pval->variant_value) as $key_var => $val_var) {
        $attrval = AttributeValue::where('id', $val_var)->first();
        $arra[$key_var] = $attrval->attr_value_name ?? '';
      }
      $pval['variants'] = $arra;
    }

    $d['prodductVariants'] = $prodductVariants;
    $d['shipping_method'] =  ShippingMethod::all();
    
    $d['vendor_availability'] = ProductWeeklyAvailability::where('product_id', $id)->get();
    $d['availability_product'] = ProductAvailability::where('product_id', '=', $id)->get();
    foreach ($d['availability_product'] as $time => $sloat) {
      $time_sloats = ServiceTimeSloat::where('product_availability_id', '=', $sloat->id)->pluck('time_sloat');
      $d['availability_product'][$time]['time_sloats'] =  $time_sloats;
    }

    $d['product_available_slots'] = ProductAvailableSlots::where('product_id',$id)->limit('5')->get();
    // dd($d['product_available_slots']);

    $d['vendor_cats'] = VenderCategory::where('parent_id', 0)->where('status', 'active')->select('id', 'name')->get();
    $d['categories'] = [];
    $d['subCategory'] = [];
    
    foreach ($d['vendor_cats'] as $vendor_cat) {
        $categories = Category::where('vendor_category', $vendor_cat->id)->get();
        $d['categories'] = $categories;
    }
    // Retrieve the giveaway with the given ID for editing
    $d['giveaway'] = Product::findOrFail($id);
    $d['address'] = Address::where('id', $product->address_id)->first();
    $d['internationalShipping'] = InternationShippingDetail::where('product_id' , $id)->first();
    $d['remark'] = ProductRemark::where('product_id',$id)->get();
    // $d['product_sponsor'] = Product::where('id', $product->id)->select('product_sponsors_id')->first();
    // $d['sponsor'] = [];

    // foreach (explode(',',$d['product_sponsor']->product_sponsors_id) as $sponsor) {
    //   // dd($d['product_sponsor']);
    //   $productSponsor = ProductSponsor::where('id', $sponsor)->first();
    //   $d['sponsor'] = $productSponsor;
    // }

    $d['week_arr'] = ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '7' => 'Sunday'];
    return view('admin/product/show2', $d);

  }

  public function remarkProduct(Request $request,$id){
    $product= Product::where('id',$id)->first();

    if(!empty($request->remark)){
      $d['remark'] = ProductRemark::create([
        'user_id' => Auth::user()->id,
        'product_id' => $id,
        'remark' => $request->remark
      ]);
  
      $product->is_publish = 2;
      $product->save();
    }

    // if(($request->is_trending || $request->is_popular || $request->featured || $request->is_showcase))

      $product->is_trending = !empty($request->input('is_trending')) && ($request->input('is_trending') == 'on') ? '1' : '0';
      $product->is_popular = !empty($request->input('is_popular')) && ($request->input('is_popular') == 'on') ? '1' : '0';
      // $product->featured = !empty($request->input('featured')) && ($request->input('featured') == 'on') ? '1' : '0';
      $product->is_showcase = !empty($request->input('is_showcase')) && ($request->input('is_showcase') == 'on') ? '1' : '0';
      $product->save();

    return redirect('/dashboard/product')->with(['sussus'=>'Remark added']);
  }




  public function edit($id)
  {
    
    
    $d['ServiceTimeSloat'] = ServiceTimeSloat::where('product_id',$id)->get();
    $d['title'] = "Product Edit";

    $product = Product::findOrFail($id);
    // dd($product);
    $d['parrent_cat'] = Category::where('id',$product->job_cat)->pluck('parent_id')->first();
    // dd($d['parrent_cat']);

    $d['user'] = User::where('id',$product->vendor_id)->first();

    $d['brand'] = Brand::all();

    if(Auth::user()->roles->first()->title == 'Admin'){
      $d['return_policy'] = ReturnPolicy::where('user_id',$product->vendor_id)->get();
      $d['pickUp_policy'] = PickupPolicy::where('vendor_id',$product->vendor_id)->get();
      $d['shipping_policy_desc'] = ShippingPolicy::where('vendor_id',Auth::user()->id)->get();
      $d['vendor_address'] = Address::where('user_id',Auth::user()->id)->get();

    }else{
      $d['return_policy'] = ReturnPolicy::where('user_id',Auth::user()->id)->get();
      $d['pickUp_policy'] = PickupPolicy::where('vendor_id',Auth::user()->id)->get();
      $d['shipping_policy_desc'] = ShippingPolicy::where('vendor_id',Auth::user()->id)->get();
      $d['vendor_address'] = Address::where('user_id',Auth::user()->id)->get();

    }

    $d['product'] = $product;
    $categoryId = Category::where('id',json_decode($d['product']->cat_id))->select('parent_id','vendor_category')->first();
    $d['venor_cat_id'] = $categoryId->vendor_category ?? 0;
    $d['parent_cat'] = $categoryId->parent_id ?? 0;

    $d['all_vendors'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id', '=', '3')->get();

    $d['child_product'] = Product::where('parent_id', $id)->get();
    $d['product_sponsor'] = ProductSponsor::where('vendor_id', $d['user']->id)->get();
    $product_attr = [];

    // $d['job_city_id'] = City::pluck('city_name', 'city_id');
    // $d['job_country_id'] = Country::pluck('name', 'id');
    // $d['job_state_id'] = State::pluck('state_name', 'state_id');

    $d['countries'] = Country::pluck('name', 'id');
    $d['states'] = State::where('country_id', $product->job_country_id)->pluck('state_name', 'state_id'); 
    $d['cities'] = City::where('state_id', $product->job_state_id)->pluck('city_name', 'city_id');

    // $d['countries'] = Country::pluck('name', 'id');
    // $d['states'] = City::pluck('city_name', 'city_id');
    // $d['cities'] = State::pluck('state_name', 'state_id');

    foreach ($product->product_attr as $val) {

      $product_attr[$val->attr_id][] = $val->attr_value_id;
    }


    $d['job_category'] = Category::where('vendor_category',85)->where('parent_id',0)->get();
    $d['product_attr'] = $product_attr;

    // $d['category'] = Category::where("parent_id", 0)->get();

    $d['categoryies'] = [];
    $categoryId = Category::where('parent_id','=',0)->where('vendor_category','=', $d['user']->VenderCategory->pluck('id')->first())->get();
    $d['categoryies'] = $categoryId;
    $categoryIds = $d['categoryies']->pluck('id');
    foreach($categoryIds as $key => $categories){
      $subcategory = Category::where('parent_id','=',$categories)->get();
      $d['subcategories'][$categories] = $subcategory;
    }

    $d['tax'] = Tax::all();

    $d['attrdata'] = Attribute::all();

    $prodductVariants = ProductVariants::where('parent_id', $id)->get();
    $setting = Setting::getAllSettingData();
    $order_commision = $setting['order_commision'];
    $d['final_price'] = number_format($product->p_price - ($product->p_price * $order_commision / 100), 3, '.', '');
// dd($d['final_price']);

    foreach ($prodductVariants as $key => $pval) {

      $arra = [];
      foreach (json_decode($pval->variant_value) as $key_var => $val_var) {

        $attrval = AttributeValue::where('id', $val_var)->first();

        $arra[$key_var] = $attrval->attr_value_name;
      }

      $pval['variants'] = $arra;
    }

    $d['prodductVariants'] = $prodductVariants;

    $d['shipping_method'] =  ShippingMethod::all();



    
    $d['vendor_availability'] = ProductWeeklyAvailability::where('product_id', $id)->get();
    // dd($d['vendor_availability']);
    $d['product_availability'] = ProductAvailability::where('product_id', '=', $id)->first();
    $d['vacationAvailabilities'] = ProductVacationAvailability::where('product_id', $id)->get();
// dd( $d['vacationAvailabilities']);
    $d['availability_product'] = ProductAvailability::where('product_id', '=', $id)->get();
    foreach ($d['availability_product'] as $time => $sloat) {
      $time_sloats = ServiceTimeSloat::where('product_availability_id', '=', $sloat->id)->pluck('time_sloat');
      $d['availability_product'][$time]['time_sloats'] =  $time_sloats;
    }

    //  dd($d['availability_product'][0]['time_sloats']);
    $d['vendor_cats'] = VenderCategory::where('parent_id', 0)->where('status', 'active')->select('id', 'name')->get();
    
    $d['categories'] = [];
    $d['subCategory'] = [];
    

    foreach ($d['vendor_cats'] as $vendor_cat) {
        $categories = Category::where('vendor_category', $vendor_cat->id)->get();
        $d['categories'] = $categories;
    }

    // Retrieve the giveaway with the given ID for editing
    $d['giveaway'] = Product::findOrFail($id);
    $d['address'] = Address::where('id', $product->address_id)->first();
    
    $d['internationalShipping'] = InternationShippingDetail::where('product_id' , $id)->first();
    $d['week_arr'] = ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '7' => 'Sunday'];

    // dd($d['vendor_availability']);
    return view('admin/product/add', $d);
  }


  public function update(Request $request, $id)

  {
  }



  public function getCategory($id)

  {

    if (request()->ajax()) {

      $cat = Category::where('parent_id', $id)->get();

      $html = '<option value="0">Select Category</option>';

      if (count($cat) > 0) {

        foreach ($cat as $ck => $cv) {



          $html .= '<option value="' . $cv->id . '">' . $cv->title . '</option>';
        }

        $status = true;
      } else {

        $html = '<option value="0">Category not found</option>';

        $status = false;
      }



      return response()->json(['d' => $cat, 'status' => $status, 'html' => $html]);
    }
  }



  public function getAtrValue(Request $request)
  {



    $attrval = AttributeValue::where('attr_id', '=', $request->attrid)->get();



    return response()->json($attrval);
  }



  public function getAtrValueSelect(Request $request)
  {

    $resultHtml = '';

    foreach ($request->attrid as $val) {

      $attr = Attribute::where('id', '=', $val)->first();

      $attrval = AttributeValue::where('attr_id', '=', $attr->id)->get();

      $html = '<div class="col-md-6">

        <div class="form-group attrs">

          <label class="form-label">' . $attr["name"] . '</label>

          <select name="' . $attr['slug'] . '[]" class="form-control select2" id="selectattr" multiple="">';

      if (count($attrval) > 0) {

        foreach ($attrval as $key => $attrv) {

          $html .=  '<option value="' . $attrv->id . '">' . $attrv->attr_value_name . '</option>';
        }
      }

      $html .=  '</select>

        </div>

        </div>';

      $resultHtml .= $html;
    }







    return response()->json($resultHtml);
  }



  public function getAtrValueSingleSelect(Request $request)
  {

    $resultHtml = '';

    foreach ($request->attrid as $val) {

      $attr = Attribute::where('id', '=', $val)->first();

      $attrval = AttributeValue::where('attr_id', '=', $attr->id)->get();

      $html = '<div class="col-md-6">

          <div class="form-group attrs">

            <label class="form-label">' . $attr["name"] . '</label>

            <select name="attrvalid[' . $attr["id"] . '][]" class="form-control select2" id="selectattr" multiple="">';

      if (count($attrval) > 0) {

        foreach ($attrval as $key => $attrv) {

          $html .=  '<option value="' . $attrv->id . '">' . $attrv->attr_value_name . '</option>';
        }
      }



      $html .=  '</select>

            </div>

          </div>';

      $resultHtml .= $html;
    }

    return response()->json($resultHtml);
  }


  public function productapprove($id)
  {
    $product = Product::where('id', $id)->first();
    $product->is_publish = 1;
    $product->save();
    $vendorId = $product->vendor_id;
 
    $approved_products = DB::table('products')
    ->where(function($query) use ($vendorId) {
        return $query->where('item_type','!=','giveaway')
                    ->where('product_type', 'single')
                    ->orWhere('product_type', 'variants');
            })
 
    ->where('vendor_id', $vendorId)
    ->where('is_publish', 1)
    ->where('is_complete', 1)
    ->count();
    // $approved_products = DB::table('products')
    // ->where(function($query) use ($vendorId) {
    //     return $query->where('item_type', 'giveaway')
    //         ->where('vendor_id', $vendorId)
    //         ->orWhere(function($q) use ($vendorId) {
    //             return $q->where('product_type', 'single')
    //                 ->where('vendor_id', $vendorId)
    //                 ->orWhere('product_type', 'variants');
    //         });
    // })
    // ->where('is_publish', 1)
    // ->where('is_complete', 1)
    // ->count();
 
    // $approved_products = DB::table('products')->where(function($query) {return $query->where('item_type', 'giveaway')->where('vendor_id',$vendorId)->orWhere(function($q) {return $q->where('product_type', 'single')->where('vendor_id',$vendorId)->orWhere('product_type', 'variants');});})->where('is_publish', 1)->where('is_complete',1)->count();
 
 
    if($product->item_type == 'giveaway'){
      $address = DB::table('address')->where('id', $product->address_id)->first();
      $locationName = $product->vendor_id.' '.$product->user->first_name.' '.time();
      $phoneNumber = $product->user->phone_country_code.$product->user->phone;
 
      $product->icarry_warehouse_name = $locationName;
      $product->save();
      Helper::iCarryCreateWarehouseApi($locationName, $product->user->first_name, $product->user->last_name, $product->user->email, $address->country, $address->city, $address->address1 ?? '', $address2 = NULL, $zipCode = NULL, $phoneNumber);
 
    }elseif($approved_products == 1){
      $address = DB::table('address')->where('user_id', $product->vendor_id)->where('address_type', 'both')->first();
      $locationName = $product->vendor_id.' '.$product->user->VendorProfile->store_name;
      $phoneNumber = $product->user->phone_country_code.$product->user->phone;
 
      $vendor = User::where('id',$product->vendor_id)->update(['icarry_warehouse_name'=>$locationName]);
      // Helper::iCarryCreateWarehouseApi($locationName, $product->user->first_name, $product->user->last_name, $product->user->email, $country= $address->country ?? "Kuwait", $address->city ?? "Abdali", $address->address1 ?? "Abdali, Kuwait", $address2 = NULL, $zipCode = NULL, $phoneNumber);
      Helper::iCarryCreateWarehouseApi($locationName, $product->user->first_name, $product->user->last_name, $product->user->email, $address->country, $address->city, $address->address1 ?? '', $address2 = NULL, $zipCode = NULL, $phoneNumber);
    }
 
    return redirect('/dashboard/pending-product')->with('status', 'Product Approved');
  }

  public function rejectapprove($id)
  {
    $vendor = Product::where('id', $id)->update([
      'is_publish' => 0
    ]);

    return redirect('/dashboard/product')->with('status', 'Product Rejected');
  }





  public function importView(Request $request)
  {

    return redirect('/dashboard/product');
  }



  // public function importproduct(Request $request)
  // {
  //   $fileName = time() . '_' . request()->importfile->getClientOriginalName();
  //   $data = Excel::import(new ImportProduct, $request->file('importfile')->storeAs('product/csv-file/', $fileName));
  //   dd($data);
  //   // Excel::import(new ImportProduct, $request->file('importfile')->storeAs('product-csv', $fileName));
  //   return redirect()->back()->with('success', 'CSV file imported successfully.');
  // }

  public function importProduct(Request $request)
  {
      // $user = auth()->guard('api')->user();
      $user = Auth::user();

      $request->validate([
          'importfile' => 'required|file|mimes:csv,txt,excel,xlsx|max:5120', // Adjust validation as needed
      ]);

      $fileName = time() . '_' . $request->file('importfile')->getClientOriginalName();

      $filePath = $request->file('importfile')->storeAs('product/csv-file', $fileName);

      Excel::import(new ImportProduct, storage_path('app/' . $filePath));

      if($request->importfile){
        VendorProductFiles::create([
            'vendor_id' => $user->id,
            'csv_file' => $fileName,
        ]);
      }

      return redirect()->back()->with('success', 'CSV file imported successfully.');
  }


  // public function importproduct(Request $request)
  // {
  //   $fileName = time() . '_' . request()->importfile->getClientOriginalName();

  //   Excel::import(new ImportJobCategory, $request->file('importfile')->storeAs('job-category-csv', $fileName));

  //   return redirect()->back();
  //   // $request->validate([
  //   //   'importfile' => 'required|mimes:csv,txt|max:2048',
  //   // ]);
    
  //   // $csv = array_map("str_getcsv", file($request->importfile,FILE_SKIP_EMPTY_LINES));
  //   // $keys = array_shift($csv);

  //   // if (($handle = fopen($request->importfile, "r")) !== false) {
  //   //   $filesize = filesize($request->importfile);
  //   //   $firstRow = true;
  //   //   $aData = array();
  //   //   while (($data = fgetcsv($handle, $filesize, ";")) !== false) {
  //   //       if($firstRow) {
  //   //           $aData = $data;
  //   //           $firstRow = false;
  //   //       } else {
  //   //           for($i = 0;$i < count($data); $i++) {
  //   //               $aData[$i] = $data[$i];
  //   //               $fileName = time() . '_' . request()->importfile->getClientOriginalName();
  //   //               Excel::import(new ImportJobCategory, $request->file('importfile')->storeAs('job-category-csv', $fileName));
  //   //           }
  //   //       }
  //   //   }
  //   //   fclose($handle);
  //   // }
  //     // return redirect()->back()->with('success', 'CSV file imported successfully.');
  // }


  public function exportProduct(Request $request)
  {

    return Excel::download(new ExportProduct, 'product.xlsx');
  }

  public function destroy($id)
  {

    $product = Product::where('id', $id)->first();

    if ($product != null) {
        $product->delete();
        $product->warehouse_transaction()->delete();

        ProductAttribute::where('product_id', $id)->delete();

        ProductVariants::where('parent_id', $id)->delete();
        Cart::where('product_id', $id)->delete(); 
        GuestUserData::where('product_id', $id)->delete(); 
        InternationShippingDetail::where('product_id', $id)->delete();

        DB::table('variations')->where('parent_id', $id)->delete();

        $delete = 'Product Deleted Successfully'; 

        return redirect('dashboard/product')->with(['delete' => $delete]);
    }

    if (Auth::user()->roles->first()->title == 'Vendor') {
        $type = 'Product';
        \Helper::addToLog('Product Deleted', $type);
    }

    return redirect('dashboard/product')->with(['error' => 'Product not found']);
}
     
  public function massDelete(Request $request)
  {
      $ids = $request->input('ids');
      ProductVariants::whereIn('parent_id',$ids)->delete();
      ProductAttribute::whereIn('product_id', $ids)->delete();
      DB::table('variations')->whereIn('parent_id', $ids)->delete();
      Cart::whereIn('product_id',$ids)->delete();
      GuestUserData::whereIn('product_id',$ids)->delete();
      InternationShippingDetail::where('product_id', $ids)->delete();

      Product::whereIn('id', $ids)->delete();

      return response()->json(['message' => 'Products deleted successfully']);
  }

}