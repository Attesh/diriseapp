<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Category;
use App\Models\VenderType;
use App\Models\News;
use App\Models\UserCareerForm;
use App\Models\NewsLike;
use App\Models\NewsReview;
use App\Models\VenderCategory;
use App\Models\ProductSponsor;
use App\Models\JobsCareers;
use App\Models\VendorSetting;
use App\Models\Setting;
use App\Models\DepartmentOfDirise;
use App\Models\Address;
use App\Models\WantToSell;
// use App\Models\DhubDeliveryStatus;
use App\Http\Resources\AuthersCollection;
use App\Http\Resources\Admin\VenderCategoryCollection;
use App\Http\Resources\Admin\CareersResource;
use App\Http\Resources\Admin\DepartmentResource;
use App\Http\Resources\Admin\CareersCollection;
use App\Http\Resources\Admin\DepartmentCollection;
use App\Http\Resources\Admin\ProductSponsorResource;
use App\Http\Resources\Admin\ProductSponsorCollection;
use App\Helper\ResponseBuilder;
use App\Helper\Helper;
use Validator;
use Image as Img;
use Auth;
use DB;
class CommanController extends Controller
{
   public function getAutherList(){

    $data = User::whereHas('VenderCategory',function($data){
        // $data->where('id' , 2)->orWhere('first_name','Author');
        $data->where('id' , 2);
    })->with('products')->get();
    $this->response = new AuthersCollection($data);
    return ResponseBuilder::successMessage('Success', $this->success,$this->response); 
   }

   public function subCategory(Request $request)
   {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required',   
          ]);

        if($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        } 

        $data = Category::where('id',$request->category_id)->select('id','parent_id','vendor_category','title','slug','category_image','category_image_banner')->first();
        $data['sub_categories'] = Category::where('parent_id',$request->category_id)->get()->map( function($value){
            return [
                'id' => $value->id,
                'title' => $value->title,
                'slug' => $value->slug,
                'category_image' => !empty($value->category_image) ?  url('category',$value->category_image) : '',
                'category_image_banner' => !empty($value->category_image_banner) ?  url('category',$value->category_image_banner) : '',
              
            ];
        });
        return response()->json(['status' => true, 'message' => "success",'data' => $data], 200);
   }

   public function vendorSubcategory(Request $request)
   {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required',
        ]);

        if($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        } 

        $data = VenderType::where('vendor_category_id',$request->category_id)->get()->map(function($value)
        {
            return [
                     'id'=>$value->id,
                     'title'=>$value->title,
                     'vendor_category_id'=>$value->vendor_category_id,
            ];
        });
        return response()->json(['status' => true, 'message' => "success",'data' => $data], 200);
       
   }

   public function getNews(Request $request)
   {
        // $pagination = $request->input('pagination', 7); // Get pagination parameter from request, default to 7
        $news = News::orderBy('id', 'desc')->get();
        // $news = News::orderBy('id', 'desc')->paginate($pagination);
        $user = Auth::guard('api')->user();
   
        foreach ($news as $item) {
            $item->file = !empty($item->file) ? url('news/image/' . $item->file) : '';
            $userData = User::where('id', $item->user_id)->select('first_name', 'last_name', 'profile_image', 'email')->first();
    
            $item->user_details = [
                'profile_image' => !empty($userData->profile_image) ? url('user-profile/' . $userData->profile_image) : '',
                'email' => !empty($userData->email) ? $userData->email : '',
                'name' => !empty($userData->first_name) ? $userData->first_name . ' ' . $userData->last_name : '',
            ];
    
            $item->like_count = NewsLike::where('post_id', $item->id)->count();
            if ($user) {
                $liked = NewsLike::where('user_id', $user->id)->where('post_id', $item->id)->exists();
                $item->is_like = $liked;
    
                $myAccount = News::where('id', $item->id)->where('user_id', $user->id)->exists();
                $item->my_account = $myAccount;
            } else {
                $item->is_like = false;
                $item->my_account = false;
            }
    
        //    if (!empty($item->file)) {
            //    $thumbnail = Helper::imageThumbnail($item->file, 'news/image/', 50, 100);
        $item->thumbnail = !empty($thumbnail) ? url('news/image/' . $thumbnail) : '';
        //    }
        }
   
       return response()->json(["status" => true,"message" => trans('global.all_news'),"all_news" => $news]);
   }
   



    public function createNews(Request $request){
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }

        $user_id = $user->id;
        $destinationPath = ''; // Default value
        $name1 = '';
        
        // Create news related to the authenticated user
        $news = News::create([
            'user_id' => $user_id,
            'title' => $request->title,
            'discription' => $request->discription,
            // 'file' => $request->file,
            // 'file_type' => $request->file_type,
        ]);

        if($request->file){
            $file = $request->file;
            $destinationPath = 'news/image';
            $name1 = time().'-'.$file->getClientOriginalName();
            $file->move($destinationPath, $name1);
            $news->file=$name1;
            $news->save();
        }

        $filePath = $destinationPath . '/' . $name1;
        if (file_exists($filePath)) {
            $fileMimeType = mime_content_type($filePath);
            $news->file_type = $fileMimeType;
            $news->save();
        }


        if (!empty($request->file)) {
            $thumbnail = Helper::imageThumbnail($request->file, 'news/image/', 50, 100);
            $news->thumbnail = !empty($thumbnail) ? url('news/image/' . $thumbnail) : '';
        }
        $news->save();
        // $news->save();

        if(empty($news)){
            return response()->json(['status' => false, 'message' => 'SOMETHING WENT WRONG','prodect' => $news], 200);
        }
        return response()->json(['status' => true, 'message' => 'News created successfully','data' => $news], 200);
    } 


    public function addRemoveLike(Request $request) {
        DB::beginTransaction();
        try {
            $user = Auth::guard('api')->user();

            $validator = Validator::make($request->all(), [

                'post_id' => 'required'
    
            ]);
    
            if ($validator->fails()) {
    
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            }

            if(isset($request->post_id)) {
                $newsPost = News::find($request->post_id);
                if(!$newsPost) {
                    return ResponseBuilder::error(trans('INVALID_POST_ID'),$this->success);
                }
            }

            $newsLike = NewsLike::getDataByUserAndStoreId($user->id, $request->post_id);

            if($newsLike) {
                $newsLike->delete();
                DB::commit();
                return ResponseBuilder::successMessage(trans('LIKE_REMOVED'), $this->success); 
            }

            NewsLike::create([
                'user_id' => $user->id,
                'post_id' => $request->post_id,
            ]);

            DB::commit();
            return ResponseBuilder::successMessage(trans('LIKE_ADDED'), $this->success); 
        } catch (\Exception $e) {
            DB::rollback();
            return ResponseBuilder::error(trans('SOMETHING_WENT'),$this->badRequest);
        }
    }

    public function newsReview(Request $request){
        DB::beginTransaction();
        try {
            $user = Auth::guard('api')->user();

            $validator = Validator::make($request->all(), [

                'news_id' => 'required'
    
            ]);
    
            if ($validator->fails()) {
    
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            }

            if(isset($request->news_id)) {
                $newsPost = News::find($request->news_id);
                if(!$newsPost) {
                    return ResponseBuilder::error(trans('INVALID_NEWS_ID'),$this->success);
                }
            }

            NewsReview::create([
                'user_id' => $user->id,
                'news_id' => $request->post_id,
                'review'  => $request->review,
            ]);

            DB::commit();
            return ResponseBuilder::successMessage(trans('REVIEW_ADDED'), $this->success); 
        } catch (\Exception $e) {
            DB::rollback();
            // return $e->getMessage();
            return ResponseBuilder::error(trans('SOMETHING_WENT'),$this->badRequest);
        }
    }

    public function starVendors()
    {
        $vendorCategory = VenderCategory::where('of_the_month','!=',NULL)->get();
        $var = new VenderCategoryCollection($vendorCategory);

        return ResponseBuilder::successMessage(trans('Star Vendors'), $this->success, $var);
    }

    public function careersList(){
        try{
            $career = JobsCareers::all();
            if($career){
                $this->respones = new CareersCollection($career);
                return ResponseBuilder::successMessage('JOBS & CAREER',$this->success,$this->respones);
            }else {
                return ResponseBuilder::error(trans('NO_JOBS'), $this->badRequest);
            }
        } catch(\Exception $e){
            // return $e->getMessage();
            return ResponseBuilder::error(trans('SOMETHING_WENT'),$this->badRequest);
        }
    }

    public function departmentList(){
        try{
            $career = DepartmentOfDirise::all();
            if($career){
                $this->respones = new DepartmentCollection($career);
                return ResponseBuilder::successMessage('Department Of Dirise',$this->success,$this->respones);
            }else {
                return ResponseBuilder::error(trans('NO_JOBS'), $this->badRequest);
            }
        } catch(\Exception $e){
            // return $e->getMessage();
            return ResponseBuilder::error(trans('SOMETHING_WENT'),$this->badRequest);
        }
    }

    public function userCareerForm(Request $request)
    {
        try{
            $validator = Validator::make($request->all(), [
                'job_id' => 'required',
                'first_name' => 'required',
                'last_name' => 'required',
                'phone' => 'required',
                'email' => 'required|email',
                'resume' => 'required|mimes:jpg,jpeg,png,pdf,heif,doc,docx'
            ]);
    
            if ($validator->fails()) {
    
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            }        

            $career = UserCareerForm::create([
                'job_id' => $request->job_id,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone' => $request->phone,
                'email'  => $request->email,
                'message' => $request->message,
            ]);

            if ($request->hasfile('resume')) {
                $image = $request->file('resume'); // Use file() method to get the file
                $userResume = time() . '.' . $image->getClientOriginalName();
                $destinationPath = 'resume';
                $image->move($destinationPath, $userResume);
                $career->resume = $userResume; // Use $career instead of $users
                $career->save();
            }
            
            

            return ResponseBuilder::successMessage('Career Form Filled Successfully', $this->success); 
        } catch (\Exception $e) {
            DB::rollback();
            // return $e->getMessage();
            return ResponseBuilder::error(trans('SOMETHING_WENT'),$this->badRequest);
        }
    }

    public function singleCareer(Request $request)
    {
        try{
            $validator = Validator::make($request->all(), [
                'id' => 'required',
            ]);
    
            if ($validator->fails()) {
    
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            } 
            $singlejob = JobsCareers::where('id',$request->id)->first();
            if(!empty($singlejob)){
                $this->respones = new CareersResource($singlejob);
                return ResponseBuilder::successMessage('Single Career Details', $this->success, $this->respones);
            }else{
                return ResponseBuilder::error('Invalid Job Id',$this->badRequest);
            }

        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('SOMETHING_WENT'),$this->badRequest);
        }
    }

    public function contactUs()
    {
        try{
            $setting = Setting::getAllSettingData();
            $data['chatbot_number'] = $setting['chatbot_number'];
            $data['support_email'] = $setting['support_email'];
            $data['help_number'] = $setting['help_number'];
            $data['instagram'] = $setting['instagram'];
            $data['twitter'] = $setting['twitter'];
            $data['facebook'] = $setting['facebook'];
            return ResponseBuilder::successMessage('Contact Us details', $this->success,$data);
        } catch(\Exception $e){
            return ResponseBuilder::error(trans('SOMETHING_WENT'), $this->badRequest);
        }
    }

    public function singleDepartment(Request $request)
    {
        try{
            $validator = Validator::make($request->all(), [
                'id' => 'required',
            ]);
    
            if ($validator->fails()) {
    
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            } 
            $singledepartment = DepartmentOfDirise::where('id',$request->id)->first();
            if(!empty($singledepartment)){
                $this->respones = new DepartmentResource($singledepartment);
                return ResponseBuilder::successMessage('Single Department Details', $this->success, $this->respones);
            }else{
                return ResponseBuilder::error('Invalid Department Id',$this->badRequest);
            }

        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('SOMETHING_WENT'), $this->badRequest);
        }
    }

    public function updateAppVersion(Request $request)
    {
        $valid = [
            'version_code' => 'required'
        ];

        $isInvalid = $this->isValidPayload($request, $valid);
        if ($isInvalid) {
            return ResponseBuilder::error($isInvalid, $this->badRequest);
        }

        try {
            $setting = Setting::where('name', 'app_version')->update(['value' => $request->version_code]);
            return ResponseBuilder::successMessage('Version Updated', $this->success);
        } catch (\Throwable $e) {
            // return ResponseBuilder::error($e->getMessage() . ' at line ' . $e->getLine() . ' at file ' . $e->getFile(), $this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }

    public function getVersion(Request $request)
    {
        $valid = [
            'version_code' => 'required'
        ];

        $isInvalid = $this->isValidPayload($request, $valid);
        if ($isInvalid) {
            return ResponseBuilder::error($isInvalid, $this->badRequest);
        }

        try {
            $setting = Setting::where('name', 'app_version')->first();
            $link = '';
            
            if ($setting && $setting->value == $request->version_code) {
                $is_update = false;
                return ResponseBuilder::successMessage('Success', $this->success,['link' => $link, 'is_update' => $is_update]);
            } else {
                $is_update = true;
                return ResponseBuilder::successMessage('You are running old version, please update to new version', $this->success, ['link' => $link, 'is_update' => $is_update]);
            }
        } catch (\Throwable $e) {
            // return ResponseBuilder::error($e->getMessage() . ' at line ' . $e->getLine() . ' at file ' . $e->getFile(), $this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }

    // public function newsTrends(){
    //     $news = News::orderBy('id', 'desc')->take(3)->get();
     
    //     foreach ($news as $item) {
    //         $item->file = !empty($item->file) ? url('news/image/' . $item->file) : '';

    //         $userData = User::where('id', $item->user_id)->select('name', 'profile_image', 'email')->first();
 
    //         $item->userId = [
    //             'profile_image' => !empty($userData->profile_image) ? url('user-profile/' . $userData->profile_image) : '',
    //             'email' => !empty($userData->email) ? $userData->email : '',
    //             'name' => !empty($userData->first_name) ? $userData->first_name.''.$userData->last_name : '' ,
    //         ];
     
    //         if (!empty($item->file)) {
    //             $thumbnail = Helper::imageThumbnail($item->file, 'news/image/', 50, 100);
    //             $item->thumbnail = !empty($thumbnail) ? url('news/image/' . $thumbnail) : '';
    //         }
    //     }
     
    //     return response()->json(['status' => true, 'message' => "News & Trends", 'data' => $news], 200);
    // }

    public function wantToSell(){
        $homepage = WantToSell::first();
        
        $data = json_decode($homepage->content);
        
        if (!empty($data)) {
            
            foreach ($data->slider as $key => $val) {
                // dd($val);
                $val->logo = url('img/slider/' . $val->logo);
            }
          
            return response()->json(['status' => true, 'message' => "Want To Sale", 'home' => $data], 200);
        } else {

            return response()->json(['status' => false, 'message' => "Want To Sale", 'home' => []], 200);
        }
    }

    public function deleteNews(Request $request){
        try {
            $user = Auth::guard('api')->user();

            $validator = Validator::make($request->all(), [

                'news_id' => 'required'
    
            ]);
    
            if ($validator->fails()) {
    
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            }

            if(isset($request->news_id)) {
                $bookmark = News::find($request->news_id);
                if(!$bookmark) {
                    return ResponseBuilder::error(trans('INVALID_POST_ID'),$this->success);
                }
            }

            $newsPost = News::getDataByUserAndStoreId($user->id, $request->news_id);

            if($newsPost) {
                $newsPost->delete();
                return ResponseBuilder::successMessage(trans('News & Blogs Removed'), $this->success); 
            }else{
                return ResponseBuilder::error(trans('Invalid Post Id'), $this->badRequest);
            }

        } catch (\Exception $e) {
            DB::rollback();
            // return $e->getMessage();
            return ResponseBuilder::error(trans('SOMETHING_WENT'),$this->badRequest);
        }
    }
    
    // public function defaultAddress(Request $request)
    // {
    //     if (Auth::guard('api')->check()) {
    //         $user = Auth::guard('api')->user();
    //     }
    //     if (!isset($user)) {
    //         return response()->json(['status' => true, 'message' => "user not found", 'data' => []], 200);
    //     }

    //     $validator = Validator::make($request->all(), [
    //         'address_id'     => 'required'
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
    //     }
        
    //     $adress = Address::where('id',$request->address_id)->first();

    //     if($adress){
    //         $user->default_address = $request->address_id;
    //         $user->save();
            
    //         $adress->is_default = 1;
    //         $adress->save();
    //     }
        
    //     else{
    //         return ResponseBuilder::error(trans('Invalid Address Id'), $this->badRequest);
    //     }
       
    //     return ResponseBuilder::successMessage(trans('Default Address Saved Successfully'), $this->success);
    // }

    public function defaultAddress(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        if (!isset($user)) {
            return response()->json(['status' => true, 'message' => "user not found", 'data' => []], 200);
        }

        $validator = Validator::make($request->all(), [
            'address_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }
        
        $newDefaultAddress = Address::where('id', $request->address_id)->first();

        if ($newDefaultAddress) {
            $currentDefaultAddress = Address::where('user_id', $user->id)
                ->where('is_default', 1)
                ->first();

            if ($currentDefaultAddress) {
                $currentDefaultAddress->is_default = 0;
                $currentDefaultAddress->save();
            }

            $user->default_address = $request->address_id;
            $user->save();
            
            $newDefaultAddress->is_default = 1;
            $newDefaultAddress->save();
        } else {
            return ResponseBuilder::error(trans('Invalid Address Id'), $this->badRequest);
        }
    
        return ResponseBuilder::successMessage(trans('Default Address Saved Successfully'), $this->success);
    }


    public function addProductSponsor(Request $request){
        try{
            $user = Auth::guard('api')->user();

            $validator = Validator::make($request->all(), [
                'sponsor_type' => 'required',
                'sponsor_name' => 'required',
                'sponsor_logo' => 'required|mimes:jpg,jpeg,png,heif'
            ]);
    
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            } 

            $product_sponsor = ProductSponsor::updateOrCreate([
                'id' => $request->id
            ],[
                'vendor_id' => $user->id,
                'sponsor_type' => $request->sponsor_type ?? '',
                'sponsor_name' => $request->sponsor_name ?? '',
            ]);
    
            if ($request->hasfile('sponsor_logo')) {
                $image = $request->file('sponsor_logo');
                $sponsorLogo = time() . '.' . $image->getClientOriginalName();
                $destinationPath = 'product-sponsor';
                $image->move($destinationPath, $sponsorLogo);
                $product_sponsor->sponsor_logo = $sponsorLogo;
                $product_sponsor->save();
            }

            $this->response = new ProductSponsorResource($product_sponsor);
            if($request->id)
            {
                $message = ' Updated Successfully';
            }
            else
            {
                $message=' Added Successfully';
            }
            return response()->json(['status' => true, 'message' =>$message, 'data'=>$this->response], 200);
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }

    public function productSponsorList(Request $request){
        try{
            $user = Auth::guard('api')->user();

            $sponsorList = ProductSponsor::where('vendor_id',$user->id)->get();
            if(!empty($sponsorList)){
                $this->response = new ProductSponsorCollection($sponsorList);
                return response()->json(['status' => true, 'message' =>'Sponsors Details', 'data'=>$this->response], 200);
            }else{
                return response()->json(['status' => true, 'message' =>'Sponsors Details', 'data'=>[]], 200);
            }
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }

    public function dhubOrderStatusChange(Request $request){
        try{
            DB::table('dhub_delivery_status')->insert(['data' => json_encode($request->all())]);
        }catch(\Exception $e){
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }

    public function featuredStores(Request $request) {
        try {
            $userDetails = User::where('feature_vendor', 1)
                ->orderBy('id','desc')
                ->select('id', 'store_logo', 'store_image', 'banner_profile', 'store_name', 'email', 'store_phone', 'store_logo_app', 'store_logo_web', 'banner_profile_app', 'banner_profile_web', 'description')
                ->get();
    
            $response = [];
            foreach ($userDetails as $user) {
                $user->store_logo = !empty($user->store_logo) ? url('vendor-shop', $user->store_logo) : '';
                $user->store_image = !empty($user->store_image) ? url('vendor-shop', $user->store_image) : '';
                $user->banner_profile = !empty($user->banner_profile) ? url('vendor-shop', $user->banner_profile) : '';
                $user->store_logo_app = !empty($user->store_logo_app) ? url('images/vendor/thumbnail', $user->store_logo_app) : '';
                $user->store_logo_web = !empty($user->store_logo_web) ? url('images/vendor/thumbnail', $user->store_logo_web) : '';
                $user->banner_profile_app = !empty($user->banner_profile_app) ? url('images/vendor/thumbnail', $user->banner_profile_app) : url('images/vendor/thumbnail/dirise_logo.PNG');
                // $user->banner_profile_app = !empty($user->banner_profile_app) ? url('images/vendor/thumbnail', $user->banner_profile_app) : '';
                $user->banner_profile_web = !empty($user->banner_profile_web) ? url('images/vendor/thumbnail', $user->banner_profile_web) : '';
    
                $social_login_keys = [
                    'instagram' => '',
                    'facebook' => '',
                    'youtube' => '',
                    'twitter' => '',
                    'pinterest' => '',
                    'linkedin' => '',
                    'snapchat' => '',
                    'tiktok' => '',
                    'threads' => ''
                ];
    
                $vendorSettings = VendorSetting::where('vendor_id', $user->id)
                    ->whereIn('name', array_keys($social_login_keys))
                    ->pluck('value', 'name')
                    ->toArray();
    
                foreach ($vendorSettings as $key => $value) {
                    $social_login_keys[$key] = $value ?? '';
                }
    
                $response[] = [
                    'user' => $user,
                    'social_login_keys' => $social_login_keys
                ];
            }
    
            return response()->json(['status' => true, 'message' => 'success', 'data' => $response], 200);
        } catch (\Exception $e) {
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }

    public function insertErrorLog(Request $request){
        $result = json_encode($request->payload);
        $user = auth()->guard('api')->user();
        DB::table('error_logs')->insert([
            'user_id' => $user->id ?? '',
            'device_id' => $request->device_id ?? NULL,
            'type' => $request->type ?? '',
            'payload' => $result ?? ''
        ]);

        return ResponseBuilder::successMessage('Response Inserted Successfully',$this->success);
    }
    
}


