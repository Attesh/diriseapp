<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;
use App\Models\VendorSetting;
use Illuminate\Support\Facades\Http;
use App\Models\Setting;
use App\Models\Role;
use App\Models\User;
use App\Models\State;
use App\Models\Country;
use App\Models\VenderCategory;
use App\Models\City;
use App\Models\ShippingMethod;
use App\Models\VendorShipping;
use App\Models\VendorProfile;
use App\Models\CityPriceVendor;
use App\Models\VendorAvailability;
use App\Models\UserPlanInventory;
use App\Models\UserCategory;
use App\Models\VenderSubcategory;
use Auth;
use Hash;
use Redirect;
use Validator;
use App\Models\Mails;
use App\Mail\OrderMail;
use Mail;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ImportVendor;
use App\Helper\Helper;
class VendorSettingController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = "Vendors";
        $data['buton_name'] = "Add New";
        $pagination = 10;
        if (isset($_GET['paginate'])) {
            $pagination = $_GET['paginate'];
        }
        $setting = Role::where('title', 'Vendor')->first()->users()->orderBy('id','DESC');
        if ($request->status) {
            $setting->where('is_approved', $request->status);
        }
        if ($request->search) {
            $setting->where('first_name', 'like', "%$request->search%");
        }

        $data['setting'] = $setting->paginate($pagination)->withQueryString();
        return view('admin.vendor-details.vendor-list', $data);
    }

    public function index2(Request $request)
    {
        $vender_id = Auth::user()->id;
        $data['vender_id'] = $vender_id;
        $data['bankList'] = Helper::getBanks();
        // return $data['bankList'];
        $data['title'] = "Vendor-settings";
        // $data['setting'] = VendorSetting::where('vendor_id', '=', $vender_id)->first();
        $data['vendors'] = VenderSubcategory::where('vendor_id', '=', $vender_id)->first();
        $data['user'] = User::where('id',$vender_id)->first();
        $data['vendor_profile'] = VendorProfile::where('user_id',$vender_id)->first();  
        $data['vendor_details'] = VendorSetting::where('vendor_id', '=', $vender_id)->pluck('value', 'name');
        $data['data'] = $this->getVendorMeta($vender_id);
        $data['countries'] = Country::pluck("name", "id");
        if (isset($data['user']['country_id']) && !empty($data['user']['country_id'])) {
            $data['states'] = State::where("country_id", $data['user']['country_id'])->get(["state_name", "state_id"]);
        } else {

            $data['states'] = State::where("country_id", $request->country_id)->get(["state_name", "state_id"]);
        }

        if (isset($data['user']['state_id']) && !empty($data['user']['state_id'])) {

            $data['cities'] = City::where("state_id", $data['user']['state_id'])->get(["city_name", "city_id"]);
        } else {
            $data['cities'] = City::where("state_id", $request->state_id)->get(["city_name", "city_id"]);
        }
        //check method
        $data['avaliablesettings'] = Setting::pluck('value', 'name');

        //dd($data['setting']);
        $state = [2150, 2151, 2152, 2153, 2154, 2155, 2156, 2157, 2158];
        $data['city_list'] = City::whereIn('state_id', $state)->get();
        
        $stateCity = State::where('country_id', '121')->get();
        foreach ($stateCity as $s_k => $s_v) {
            $city = City::select('city_id', 'city_name')->where('state_id', $s_v->state_id)->get();
            $stateCity[$s_k]['city'] = $city;
        }
        $data['stateCity'] = $stateCity;
        $data['week_arr'] = ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '7' => 'Sunday']; 
        $data['VenderCategory'] = VenderCategory::all();
        $VendorCategory = VenderCategory::where('parent_id', '=', Auth::user()->VenCategory->pluck('id')[0])->get();
        $data['VendorCategory'] = $VendorCategory;
        $sub_cat = $data['VendorCategory']->pluck('id');
        foreach($sub_cat as $key => $categories){
          $subcategory = VenderCategory::where('parent_id','=',$categories)->get();
          $data['sub_category'][$categories] = $subcategory;
        }
        return view('admin.vendor-setting', $data);
    }

//social media
    public function socialMedia(Request $request)
    {
        $vender_id = Auth::user()->id;
        $data['vender_id'] = $vender_id;
        $data['title'] = "Social-Media-Details";
        // $data['setting'] = VendorSetting::where('vendor_id', '=', $vender_id)->first();

        $data['vendor_details'] = VendorSetting::where('vendor_id', '=', $vender_id)->pluck('value', 'name');
        $data['data'] = $this->getVendorMeta($vender_id);
       
        return view('admin.social-links.create', $data);
    }

    public function storeTime(Request $request){

    $vender_id = Auth::user()->id;
    $data['vender_id'] = $vender_id;
    $data['bankList'] = Helper::getBanks();
    // return $data['bankList'];
    $data['title'] = "Store-timing";
    // $data['setting'] = VendorSetting::where('vendor_id', '=', $vender_id)->first();
    $data['vendors'] = VenderSubcategory::where('vendor_id', '=', $vender_id)->first();
    $data['user'] = User::where('id',$vender_id)->first();
    $data['vendor_profile'] = VendorProfile::where('user_id',$vender_id)->first();  
    $data['vendor_details'] = VendorSetting::where('vendor_id', '=', $vender_id)->pluck('value', 'name');
    $data['data'] = $this->getVendorMeta($vender_id);
   
    //check method
    $data['avaliablesettings'] = Setting::pluck('value', 'name');

    //dd($data['setting']);
    $state = [2150, 2151, 2152, 2153, 2154, 2155, 2156, 2157, 2158];
    $data['city_list'] = City::whereIn('state_id', $state)->get();
    
    $stateCity = State::where('country_id', '121')->get();
    foreach ($stateCity as $s_k => $s_v) {
        $city = City::select('city_id', 'city_name')->where('state_id', $s_v->state_id)->get();
        $stateCity[$s_k]['city'] = $city;
    }
    $data['stateCity'] = $stateCity;
    $data['week_arr'] = ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '7' => 'Sunday']; 
    $data['VenderCategory'] = VenderCategory::all();
    $VendorCategory = VenderCategory::where('parent_id', '=', Auth::user()->VenCategory->pluck('id')[0])->get();
    $data['VendorCategory'] = $VendorCategory;
    $sub_cat = $data['VendorCategory']->pluck('id');
    foreach($sub_cat as $key => $categories){
      $subcategory = VenderCategory::where('parent_id','=',$categories)->get();
      $data['sub_category'][$categories] = $subcategory;
    }
    return view('admin.vendor-store-time.create', $data);
}

    public function storeLogo(Request $request){
    // dd($request->all());
        $vender_id = Auth::user()->id;
        $data['vender_id'] = $vender_id;
        $data['bankList'] = Helper::getBanks();
        // return $data['bankList'];
        $data['title'] = "Store-logo";
        // $data['setting'] = VendorSetting::where('vendor_id', '=', $vender_id)->first();
        $data['vendors'] = VenderSubcategory::where('vendor_id', '=', $vender_id)->first();
        $data['user'] = User::where('id',$vender_id)->first();
        $data['vendor_profile'] = VendorProfile::where('user_id',$vender_id)->first();  
        $data['vendor_details'] = VendorSetting::where('vendor_id', '=', $vender_id)->pluck('value', 'name');
        $data['data'] = $this->getVendorMeta($vender_id);
        $data['countries'] = Country::get(["name", "id"]);
        if (isset($data['user']['country_id']) && !empty($data['user']['country_id'])) {
            $data['states'] = State::where("country_id", $data['user']['country_id'])->get(["state_name", "state_id"]);
        } else {

            $data['states'] = State::where("country_id", $request->country_id)->get(["state_name", "state_id"]);
        }

        if (isset($data['user']['state_id']) && !empty($data['user']['state_id'])) {

            $data['cities'] = City::where("state_id", $data['user']['state_id'])->get(["city_name", "city_id"]);
        } else {
            $data['cities'] = City::where("state_id", $request->state_id)->get(["city_name", "city_id"]);
        }
        //check method
        $data['avaliablesettings'] = Setting::pluck('value', 'name');

        //dd($data['setting']);
        $state = [2150, 2151, 2152, 2153, 2154, 2155, 2156, 2157, 2158];
        $data['city_list'] = City::whereIn('state_id', $state)->get();
        
        $stateCity = State::where('country_id', '121')->get();
        foreach ($stateCity as $s_k => $s_v) {
            $city = City::select('city_id', 'city_name')->where('state_id', $s_v->state_id)->get();
            $stateCity[$s_k]['city'] = $city;
        }
        $data['stateCity'] = $stateCity;
        $data['week_arr'] = ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '7' => 'Sunday']; 
        $data['VenderCategory'] = VenderCategory::all();
        $VendorCategory = VenderCategory::where('parent_id', '=', Auth::user()->VenCategory->pluck('id')[0])->get();
        $data['VendorCategory'] = $VendorCategory;
        $sub_cat = $data['VendorCategory']->pluck('id');
        foreach($sub_cat as $key => $categories){
          $subcategory = VenderCategory::where('parent_id','=',$categories)->get();
          $data['sub_category'][$categories] = $subcategory;
        }
        return view('admin.store-logo.create', $data);
    }
    public function index3()
    {
        $data['title'] = "Vendor-settings";
        return view('admin.vendor-setting-admin', $data);
    }


    public function vendoradd(Request $request)
    {
        
        $data['title'] = "Add-vendor";
        return view('admin.vendor-details.add-vendor', $data);
    }


    public function vendoradded(Request $request)
    {

        $us = User::where("email", $request->email)->first();
        $user = new User;
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        if ($request->password) {
            $pass = Hash::make($request->password);
            $user->password = $pass;
        }
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->save();
        $success['token'] =  $user->createToken('API Token')->accessToken;
        $user->roles()->sync(3);
        $vendor_id = $user->id;
        $vendordetail = array('store_url' => $request->store_url, 'store_name' => $request->store_name, 'store_rating' => $request->store_rating);
        foreach ($vendordetail as $key => $value) {
            $this->savevalue($vendor_id, $key, $value);
        }
        return redirect('dashboard/vendorsettings');
    }


    public function create()
    {
        
        $data['title'] = "Create Vendor";
        $data['countries'] = Country::pluck("name", "id");
        $data['states'] = State::pluck("state_name", "state_id");
        $data['cities'] = City::pluck("city_name", "city_id");
        $data['week_arr'] = ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '7' => 'Sunday']; 
        return view('admin.vendor-setting', $data);
    }



    public function store(Request $request)
    {
        $vendor_id = $request->vendor_id;
      
        if($request->form_no == 1){
            $user = User::updateOrCreate([
                'id' => $vendor_id,
            ], [
                'name'          => $request->username,
                'last_name'     => $request->last_name,
                'store_url'     => $request->store_url,
                'vendor_wallet' => $request->vendor_wallet,
                'store_image'   => $request->store_image,
                'vendor_wallet'  => $request->vendor_wallet,
                'store_banner_desccription' => $request->store_banner_desccription,
                'referral_email'     => $request->referral_email,
            ]);

            if($user->vendor_type == 'personal'){
                $home_address = $request->home_address2;
            }
            if($user->vendor_type == 'advertisement'){
                $home_address = $request->home_address1;
            }

            $users = VendorProfile::updateOrCreate([
                'user_id' => $vendor_id,
            ],[
                'owner_name' => $request->owner_name,
                'work_email' => $request->work_email,
                'tax_number' => $request->tax_number,
                'label2'     => $request->label2,
            ]);

            $vendor = User::where('id', $vendor_id)->first();
            if(!empty($user->active_plan_id)){
                $subscription = UserPlanInventory::where('user_id',$user->id)->first();
                if(!empty($subscription)){
                    $user->subscription_status = $subscription->status;
                    $user->save();
                }else{
                    $user->subscription_status = 'pending';
                }
            }

            if ($user->wasChanged('vendor_type')) {
                $user->vendor_publish_status = 'pending';
                $user->save();
            }
           

            $user->roles()->sync(3);
            $vendor_id = $user->id;
            $role = 'Admin';
        }


        if($request->form_no == 6){
            $user = User::updateOrCreate([
                'id' => $vendor_id,
            ],[
                'first_name'    => $request->first_name,
                'last_name'     => $request->last_name,
                'phone'         => $request->phone,
                'store_name'    => $request->store_name,
                'store_phone'   => $request->store_phone,
                'comm_percentage' => $request->comm_percentage ?? 0,
                'store_address' => $request->store_addresss,
                'street_name'   => $request->street_name,
                'shipping_address'     => $request->shipping_address,
                'shipping_store_address'     => $request->shipping_store_address,
                'shipping_street_1'     => $request->shipping_street_1,
                'shipping_street_2'     => $request->shipping_street_2,
                'country_id'     => $request->country_id,
                'state_id'     => $request->state_id,             
                'city'     => $request->city,
                'shipping_zip'     => $request->shipping_zip,
                'description'    => $request->description,
                'status'          => $request->status ?? 1,
                'checkBox'       => $request->checkBox ?? 0,
            ]);
    
            // dd($request->state_id);
            $usersss = VenderSubcategory::updateOrCreate([
                'vendor_id' => $vendor_id,
            ],[
                'sub_category_id'    => implode(',',$request->input('sub_category_id') ?? []),
            ]);

            if(!empty($user->active_plan_id)){
                $subscription = UserPlanInventory::where('user_id',$user->id)->first();
                if(!empty($subscription)){
                    $user->subscription_status = $subscription->status;
                    $user->save();
                }else{
                    $user->subscription_status = 'success';
                    // $user->subscription_status = 'pending';
                }
            }

            if(!empty($user->active_plan_id)){
                $user->vendor_type = $user->venderPlan->business_type;
                // $user->venderPlan->business_type = $user->vendor_type;
                $user->save();
            }

            if ($user->wasChanged('vendor_type')) {
                $user->vendor_publish_status = 'pending';
                $user->save();
            }

            $user->roles()->sync(3);
            $vendor_id = $user->id;
            $role = 'Admin';

            if($user->active_plan_id == null){
                
                if($user->vendor_type == 'personal'){
                    $home_address = $request->home_address2;
                }
                if($user->vendor_type == 'advertisement'){
                    $home_address = $request->home_address1;
                }

                if($user->vendor_type == 'company'){
                    $account_number = $request->account_number1;
                    $account_holder_name = $request->account_holder_name1;
                    $ibn_number = $request->ibn_number1;
                    $bank_name = $request->bank_name1;
                }
                if($user->vendor_type == 'personal'){
                    $account_number = $request->account_number2;
                    $account_holder_name = $request->account_holder_name2;
                    $ibn_number = $request->ibn_number2;
                    $bank_name = $request->bank_name2;
                }
            }else{
                if($user->venderPlan->business_type == 'personal'){
                    $home_address = $request->home_address2;
                }
                if($user->venderPlan->business_type == 'advertisement'){
                    $home_address = $request->home_address1;
                }
    
                if($user->venderPlan->business_type == 'company'){
                    $account_number = $request->account_number1;
                    $account_holder_name = $request->account_holder_name1;
                    $ibn_number = $request->ibn_number1;
                    $bank_name = $request->bank_name1;
                }
                if($user->venderPlan->business_type == 'personal'){
                    $account_number = $request->account_number2;
                    $account_holder_name = $request->account_holder_name2;
                    $ibn_number = $request->ibn_number2;
                    $bank_name = $request->bank_name2;
                }
            }

            $users = VendorProfile::updateOrCreate([
                'user_id' => $vendor_id,
            ],[
                'partners'  => $request->partners,
                'partner_name' => $request->partner_name,
                'owner_name' => $request->owner_name,
                'ceo_name' => $request->ceo_name,
                'company_name' => $request->company_name,
                'home_address' => $home_address ?? '',
                'work_address' => $request->work_address,
                'work_email' => $request->work_email,
                'tax_number' => $request->tax_number,
                'business_number' => $request->business_number,
                'account_number' => $account_number ?? '',
                'ibn_number'    => $ibn_number ?? '',
                'bank_name' => $bank_name ?? $request->bank_name,
                'account_holder_name' => $account_holder_name ?? '',
                'is_complete' => 'true' ?? 'false',
                'label1'   => $request->label1,
            ]);

            $vendor = User::where('id', $vendor_id)->first();

            if ($request->hasfile('payment_certificate')) {
                $image = $request->payment_certificate;
                $paymentCertificate = time() . '.' .$image->getClientOriginalName();
                $destinationPath = 'vendor-shop';
                $image->move($destinationPath, $paymentCertificate);
                $users->payment_certificate =  $paymentCertificate;
                $users->save();

            }

            if ($request->hasfile('id_proof')) {
                $image = $request->id_proof;
                $idProof = time() . '.' .$image->getClientOriginalName();
                $destinationPath = 'vendor-shop';
                $image->move($destinationPath, $idProof);
                $users->id_proof =  $idProof;
                $users->save();

            }
                if ($request->hasfile('commercial_license')) {
                $image = $request->commercial_license;
                $commercialLicense = time() . '.' .$image->getClientOriginalName();
                $destinationPath = 'vendor-shop';
                $image->move($destinationPath, $commercialLicense);
                $users->commercial_license =  $commercialLicense;
                $users->save();

            }
            if ($request->hasfile('memorandum_of_association')) {
                $image = $request->memorandum_of_association;
                $memorandum = time() . '.' .$image->getClientOriginalName();
                $destinationPath = 'vendor-shop';
                $image->move($destinationPath, $memorandum);
                $users->memorandum_of_association =  $memorandum;
                $users->save();

            }
            if ($request->hasfile('signature_approval')) {
                $image = $request->signature_approval;
                $signatureApproval = time() . '.' .$image->getClientOriginalName();
                $destinationPath = 'vendor-shop';
                $image->move($destinationPath, $signatureApproval);
                $users->signature_approval =  $signatureApproval;
                $users->save();

            }
            if ($request->hasfile('ministy_of_commerce')) {
                $image = $request->ministy_of_commerce;
                $ministyCommerce = time() . '.' .$image->getClientOriginalName();
                $destinationPath = 'vendor-shop';
                $image->move($destinationPath, $ministyCommerce);
                $users->ministy_of_commerce =  $ministyCommerce;
                $users->save();

            }
            if ($request->hasfile('original_civil_information')) {
                $image = $request->original_civil_information;
                $civilInformation = time() . '.' .$image->getClientOriginalName();
                $destinationPath = 'vendor-shop';
                $image->move($destinationPath, $civilInformation);
                $users->original_civil_information =  $civilInformation;
                $users->save();

            }
            if ($request->hasfile('company_bank_account')) {
                $image = $request->company_bank_account;
                $bankAccount = time() . '.' .$image->getClientOriginalName();
                $destinationPath = 'vendor-shop';
                $image->move($destinationPath, $bankAccount);
                $users->company_bank_account =  $bankAccount;
                $users->save();

            }

            // return $vendor;
            $mes = $user->description;
            if($vendor->status == 0){
                $basicinfo = [
                    '{contant}' =>  "Hello vendor, Your seller account is de-activated by admin due to $mes. Thank you for connecting with us",
                ];

                // $setting = Setting::getAllSettingData();
                // $logo =  url('images/logo').'/'.$setting['logo'] ?? '';

                // $mail_data = Mails::where('msg_category', 'vendor approve')->first();
                // $msg = $mail_data->message;
                // foreach ($basicinfo as $key => $info) {
                //     $msg = str_replace($key, $info, $msg);
                // }
        
                // $config = [
                //     'from_email' => $mail_data->mail_from,
                //     "reply_email" => $mail_data->reply_email,
                //     'subject' => $mail_data->subject,
                //     'name' => $mail_data->name,
                //     // 'message' => $msg,
                //     'message' => str_replace(['{logo}'], [$logo], $msg),
                // ];
        
                // Mail::to($vendor->email)->send(new OrderMail($config));

                $setting = Setting::getAllSettingData();
                $logo = url('images/logo') . '/' . ($setting['logo'] ?? '');

                $mail_data = Mails::where('msg_category', 'vendor approve')->first();
                    $msg = $mail_data->message;
                    
                    foreach ($basicinfo as $key => $info) {
                        $msg = str_replace($key, $info, $msg);
                    }

                    $msg = str_replace('{logo}', $logo, $msg);

                    $config = [
                        'from_email' => $mail_data->mail_from,
                        'reply_email' => $mail_data->reply_email,
                        'subject' => $mail_data->subject,
                        'name' => $mail_data->name,
                        'message' => $msg,
                    ];
                    
                    Mail::to($vendor->email)->send(new OrderMail($config));

                    return response()->json([
                        'status' => true,
                        'message' => "Vendor approval email sent successfully",
                    ], 200);
                

            }
        }

        if($request->form_no == 2){
            $user = User::updateOrCreate([
                'id' => $vendor_id,
            ], [
            
        ]);

        $user->roles()->sync(3);
        
        $user->cities()->sync($request->citystatecountry, []);
        $vendor = User::where('id', $vendor_id)->first();
        }
                
        if($request->form_no == 5){
            // dd($request->all());
            if(isset($request->isTimeUpdate) && $request->isTimeUpdate =='yes'){
                $store = array();
                for ($i=1; $i <= 7; $i++) { 
                    $shop[] = [
                        'user_id' => $vendor_id,
                        'week_day' => $i, 
                        'start_time' => !empty($request->start_time[$i]) ? $request->start_time[$i] : '09:00', 
                        'end_time' => !empty($request->end_time[$i]) ? $request->end_time[$i] : '17:00',
                        'start_break_time' => !empty($request->start_break_time[$i]) ? $request->start_break_time[$i] : '09:00',
                        'end_break_time' => !empty($request->end_break_time[$i]) ? $request->end_break_time[$i] : '17:00',
                        'status' => isset($request->weekday[$i]) ? $request->weekday[$i] : 0,
                    ]
                    + (!empty($request->vendor_available_id) ? ['id' => $request->vendor_available_id[$i-1]] : []);
                }
                VendorAvailability::upsert($shop, ['id','user_id','week_day'],['start_time','end_time','start_break_time','end_break_time','status']);
            }

        }
            
        

        $data = $request->except('_token');
        if (isset($data['selling']))
            $data['selling'] = 1;
        else
            $data['selling'] = 0;

        if (isset($data['checkBox']))
            $data['checkBox'] = 1;
        else
            $data['checkBox'] = 0;

        if (isset($data['product_publish']))
            $data['product_publish'] = 1;
        else
            $data['product_publish'] = 0;


        if (isset($data['feature_vendor']))
            $data['feature_vendor'] = 1;
        else
            $data['feature_vendor'] = 0;

        // if (isset($data['store_banner_desccription']))
        //     $data['store_banner_desccription'] = $request->store_banner_desccription;

        if (isset($data['notify']))
            $data['notify'] = 1;
        else
            $data['notify'] = 0;

        if (isset($data['free_shipping_is_applied']))
            $data['free_shipping_is_applied'] = "on";
        else
            $data['free_shipping_is_applied'] = "off";

        if (isset($data['normal_shipping_is_applied']))
            $data['normal_shipping_is_applied'] = "on";
        else
            $data['normal_shipping_is_applied'] = "off";

        if (isset($data['shipping_by_city_is_applied']))
            $data['shipping_by_city_is_applied'] = "on";
        else
            $data['shipping_by_city_is_applied'] = "off";
        foreach ($data as $key => $value) {
            $this->savevalue($vendor_id, $key, $value);
        }

        $type = 'Vendor';

        \Helper::addToLog('Vendor Settings Changes', $type);
        if (!empty($request->ship_city)) {
            foreach ($request->ship_city as $c_key => $c_val) {
                CityPriceVendor::updateOrCreate([
                    'city_id' => $c_val['city_id'],
                    'vendor_id' => Auth::user()->id,
                ], [
                    'vendor_id' => Auth::user()->id,
                    'city_id' => $c_val['city_id'],
                    'normal_price' => !empty($c_val['admin_normal_price']) ? $c_val['admin_normal_price'] : 0,
                    'priority_price' => !empty($c_val['admin_city_wise_price']) ? $c_val['admin_city_wise_price'] : 0,
                ]);
            }
        }
           
        if (Auth::user()->roles->first()->title == 'Admin') {
            return redirect('/dashboard/vendor');
        } else {
            return back();
        }
        
    }


    public function approveVendor(Request $request, $id)
    {
        $vendor = User::where('id', $id)->update([

            'vendor_publish_status' => 'approved'

        ]);
        $vendor = User::where('id', $id)->first();

        $arr1 = array('{user}');
        $arr2 = array($vendor->first_name);
        $msg = str_replace($arr1, $arr2, trans('notifications.VENDOR_APPROVAL'));

        Helper::fireBasePushNotification($vendor->id, 'Dirise Account',$msg);
        
        $basicinfo = [
            '{contant}' =>  "Hello vendor, Your seller account successfully Approved. Enjoy our services",
        ];
        $mail_data = Mails::where('msg_category', 'vendor approve')->first();
        $msg = $mail_data->message;
        foreach ($basicinfo as $key => $info) {
            $msg = str_replace($key, $info, $msg);
        }

        $config = [
            'from_email' => $mail_data->mail_from,
            "reply_email" => $mail_data->reply_email,
            'subject' => $mail_data->subject,
            'name' => $mail_data->name,
            'message' => $msg,
        ];

        Mail::to($vendor->email)->send(new OrderMail($config));

        return Redirect::back()->with('status', 'Vendor Approved');
    }

    public function verifyBatch($id){
        $vendor = User::where('id', $id)->update([

            'verify_batch' => 1

        ]);
        $vendor = User::where('id', $id)->first();

        $arr1 = array('{user}');
        $arr2 = array($vendor->first_name);
        $msg = str_replace($arr1, $arr2, trans('notifications.VENDOR_APPROVAL'));

        Helper::fireBasePushNotification($vendor->id, 'Dirise Account',$msg);
        
        $basicinfo = [
            '{contant}' =>  "Hello vendor, Your seller account successfully Verified. Enjoy our services",
        ];
        $mail_data = Mails::where('msg_category', 'vendor approve')->first();
        $msg = $mail_data->message;
        foreach ($basicinfo as $key => $info) {
            $msg = str_replace($key, $info, $msg);
        }

        $config = [
            'from_email' => $mail_data->mail_from,
            "reply_email" => $mail_data->reply_email,
            'subject' => $mail_data->subject,
            'name' => $mail_data->name,
            'message' => $msg,
        ];

        Mail::to($vendor->email)->send(new OrderMail($config));

        return Redirect::back()->with('status', 'Vendor Approved');
    }

    public function rejectVendor($id)
    {

        User::where('id', $id)->update([
            'is_approved' => 2

        ]);
        $vendor = User::where('id', $id)->first();

        $arr1 = array('{user}');
        $arr2 = array($vendor->first_name);
        $msg = str_replace($arr1, $arr2, trans('notifications.VENDOR_REJECT'));

        Helper::fireBasePushNotification($vendor->id, 'Dirise Account',$msg);
        
        //Reject Mail
        $basicinfo = [
            '{status}' =>  "rejected",
        ];
        $mail_data = Mails::where('msg_category', 'vendor approve')->first();
        $msg = $mail_data->message;
        foreach ($basicinfo as $key => $info) {
            $msg = str_replace($key, $info, $msg);
        }
        $config = [
            'from_email' => $mail_data->mail_from,
            "reply_email" => $mail_data->reply_email,
            'subject' => $mail_data->subject,
            'name' => $mail_data->name,
            'message' => $msg,
        ];

        Mail::to($vendor->email)->send(new OrderMail($config));

        return Redirect::back()->with('status', 'Vendor Approved');
    }

    public function vendorReject(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'description' => 'required'
        ]);
        User::where('id', $request->user_id)->update([
            'vendor_publish_status' => 'rejected'
        ]);
        $vendor = User::where('id', $request->user_id)->first();
        $mes = $request->description;
        $basicinfo = [
            '{contant}' =>  "Hello vendor, Your seller account verification request is rejected due to $mes. Thank you for connecting with us",
        ];
        $mail_data = Mails::where('msg_category', 'vendor approve')->first();
        $msg = $mail_data->message;
        foreach ($basicinfo as $key => $info) {
            $msg = str_replace($key, $info, $msg);
        }

        $config = [
            'from_email' => $mail_data->mail_from,
            "reply_email" => $mail_data->reply_email,
            'subject' => $mail_data->subject,
            'name' => $mail_data->name,
            'message' => $msg,
        ];

        Mail::to($vendor->email)->send(new OrderMail($config));

        return Redirect::back()->with('status', 'Vendor Rejected Successfully');
    }
    public function vendorBatchReject(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'description' => 'required'
        ]);
        User::where('id', $request->user_id)->update([
            'verify_batch' => 0
        ]);
        $vendor = User::where('id', $request->user_id)->first();
        $mes = $request->description;
        $basicinfo = [
            '{contant}' =>  "Hello vendor, Your seller account verification request is rejected due to $mes. Thank you for connecting with us",
        ];
        $mail_data = Mails::where('msg_category', 'vendor approve')->first();
        $msg = $mail_data->message;
        foreach ($basicinfo as $key => $info) {
            $msg = str_replace($key, $info, $msg);
        }

        $config = [
            'from_email' => $mail_data->mail_from,
            "reply_email" => $mail_data->reply_email,
            'subject' => $mail_data->subject,
            'name' => $mail_data->name,
            'message' => $msg,
        ];

        Mail::to($vendor->email)->send(new OrderMail($config));

        return Redirect::back()->with('status', 'Vendor Rejected Successfully');
    }


    public function savevalue($vendor_id, $key, $value = "")
    {
        $name = $key;
        if ($key == 'citystatecountry' || $key == 'ship_city') {
            $setting = VendorSetting::updateOrCreate([
                'vendor_id' => $vendor_id,

                'name' => $key,
            ], [
                'value' => gettype($value) == 'array'? json_encode($value) : $value
            ]);
        } else {
            $setting = VendorSetting::updateOrCreate([
                'vendor_id' => $vendor_id,

                'name' => $key,
            ], [
                'value' => gettype($value) == 'array'? json_encode($value) : $value,
            ]);
        }

        $lastid = $setting->id;
    }



    public function edit($id)
    {
        $vender_id = $id;
        $data['user'] = User::where('id',$vender_id)->first();
        $data['vendor_profile'] = VendorProfile::where('user_id',$vender_id)->first();
        $data['title'] = "Vendor-details";
        $data['setting'] = VendorSetting::where('vendor_id', '=', $id)->get();
       
       
        $data['data'] = $this->getVendorMeta($id);
        $stateCity = State::where('country_id', $data['user']->country_id)->get();
        foreach ($stateCity as $s_k => $s_v) {
            $city = City::select('city_id', 'city_name')->where('state_id', $s_v->state_id)->get();
            $stateCity[$s_k]['city'] = $city;
        }
        $data['stateCity'] = $stateCity;
        $data['VenderCategory'] = VenderCategory::all();
        if(Auth::user()->roles->first()->title == 'Admin'){
            $data['sub_category'] = VenderCategory::where('parent_id','=',$data['user']->VenCategory->pluck('id'))->get();
        }else{
            $data['sub_category'] = VenderCategory::where('parent_id','=',Auth::user()->VenCategory->pluck('id')[0])->get();
        }
        $data['week_arr'] = ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '7' => 'Sunday']; 

       return view('admin.vendor-details.vendor-setting',$data);
    }


    public function update(Request $request, $id)
    {
        $vendor_id = $id;
        if($vendor_id->role == 'User'){
            $vendor_id->role = 'Vendor';
        }
    }

    public function importView(Request $request)
    {
        return redirect('/dashboard/product');
    }

    public function importvendor(Request $request)
    {
        $fileName = time() . '_' . request()->importfile->getClientOriginalName();
        Excel::import(new ImportVendor, $request->file('importfile')->storeAs('product-csv', $fileName));
        return redirect()->back();
    }



    public function show($id)
    {
        $userId = Auth::user()->id;
        $data['title'] = "Vendors";
        $data['data'] = User::where('id',$userId)->with('vendor_availability','vendor_availability')->first();
        if(!$data['data']) {
            return redirect()->back()->with('error', 'Invalid User');
        }
        $data['week_arr'] = ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '7' => 'Sunday']; 
        return view('admin.vendor-setting',$data);
    }



    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->back();
    }


    // public function countrylist()
    // {
    //     $data['countries'] = Country::pluck("name", "id");

    //     return view('admin.address.add', $data);
    // }



    public function fetchState($countryId)
    {
        $states = State::where('country_id', $countryId)->pluck('state_name', 'state_id');
        return response()->json($states);
    }
    public function fetchCity($stateId)
    {
        $cities = City::where('state_id', $stateId)->pluck('city_name', 'city_id');
        return response()->json($cities);
    }

    public function upload(Request $request)
    {   
        $request->validate([
            'image' => 'required|image|max:2048',
        ]);
        
        
        $image = $request->file('image');
        $filename = time() . '.' . $image->getClientOriginalExtension();
        $baseImageUrl = url('vendor-shop/' . $filename);

        
        $croppedImage = Image::make($image)->resize(300, 300, function ($constraint) {
            $constraint->aspectRatio();
        })->save(public_path('vendor-shop/' . $filename));
        Auth::user()->store_logo = $filename;

        if (!empty($filename)) {
            $thumbnail = Helper::imageThumbnail($baseImageUrl, 'images/vendor/thumbnail/', 105, 75);
            Auth::user()->store_logo_app = $thumbnail;
            
            $thumbnail_web = Helper::imageThumbnail($baseImageUrl, 'images/vendor/thumbnail/', 227, 251);
            Auth::user()->store_logo_web = $thumbnail_web;
        }
        
        Auth::user()->save();
        return response()->json(['status' => 'success', 'filename' => $filename]);
    }


    public function showUploadForm()
    {
        return view('upload');
    }

    public function uploads(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048',
        ]);

        $image = $request->file('image');
        $filename1 = time() . '.' . $image->getClientOriginalExtension();
        $baseImageUrl = url('vendor-shop/' . $filename1);

        
        $croppedImage = Image::make($image)->resize(300, 300, function ($constraint) {
            $constraint->aspectRatio();
        })->save(public_path('vendor-shop/' . $filename1));
        Auth::user()->banner_profile = $filename1;
        
        if (!empty($filename1)) {
            $thumbnail = Helper::imageThumbnail($baseImageUrl, 'images/vendor/thumbnail/', 335, 151);
            Auth::user()->banner_profile_app = $thumbnail;

            $thumbnail_web = Helper::imageThumbnail($baseImageUrl, 'images/vendor/thumbnail/', 1440, 196);
            Auth::user()->banner_profile_web = $thumbnail_web;
        }

        Auth::user()->save();
        return response()->json(['status' => 'success', 'filename' => $filename1]);
    }

    public function showUpload()
    {
        return view('uploads');
    }


    // public function testUploadDoc($id, Request $request) {
    //     $vender_id = $id;
    //     $user = VendorProfile::where('user_id',$vender_id)->first();
    //     $curl = curl_init();
    //     $apiKey = env("FATOORAH_API_KEY", "");
    //     curl_setopt_array($curl, array(
    //         CURLOPT_URL => 'https://apitest.myfatoorah.com/v2/UploadSupplierDocument',
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_ENCODING => '',
    //         CURLOPT_MAXREDIRS => 10,
    //         CURLOPT_TIMEOUT => 0,
    //         CURLOPT_FOLLOWLOCATION => true,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => 'PUT',
    //         CURLOPT_POSTFIELDS => array('FileUpload'=> new CURLFILE('/C:/Users/HP/Downloads/download.pdf'),
    //         'FileType' => '5',
    //         'ExpireDate' => '2023-09-29T03:04:00',
    //         'SupplierCode' => "'.$vendor->supplier_code.'"
    //     ),
    //         CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
    //     ));
        
    //     $response = curl_exec($curl);
        
    //     curl_close($curl);
    //     return json_decode($response);
    // }
    public function testUploadDoc($id, Request $request) {
        $vender_id = $id;
        $user = User::where('id',$vender_id)->first();
        $vendor = VendorProfile::where('user_id',$vender_id)->first();
        $apiKey = env("FATOORAH_API_KEY", ""); // Replace with your actual API key
        $apiURL = 'https://apitest.myfatoorah.com/v2/UploadSupplierDocument';

        // dd($request->all());
        $documentTypes = [
            'Civil_Id' => 1,
            'Commercial_License' => 2,
            'Articles_of_Association' => 3,
            'Signature_Authorization' => 4,
            'Payment_Certificate' => 5,
            'Id_Proof' => 6,
            'Commercial_Register' => 20,
            'Bank_Account_Letter' => 21
        ]; 
        $data = [];
        if($user->vendor_type == 'company'){
            $data = $request->except('_token','vendor_id','vendor_type','Id_Proof','Payment_Certificate');
        }
        if($user->vendor_type == 'personal'){
            $data = $request->input('Payment_Certificate');
        }
        if($user->vendor_type == 'advertisement'){
            $data = $request->input('Id_Proof');
        }
        if($data == null){
            return redirect()->back()->with('error', 'No image selected, try again!');
        }



        foreach ($data as $key => $value) {

            // echo $key;
            $value = str_replace(' ', '', $value);
            $fileContents = file_get_contents(url('vendor-shop/'.$value));
            $base64Encoded = base64_encode($fileContents);

            $requestData = [
                'FileUpload' => [
                    'FileName' => $value ?? '',
                    'MediaType' => pathinfo(url('vendor-shop/'.$value), PATHINFO_EXTENSION), // Adjust based on your image types
                    // 'MediaType' => 'jpg', // Adjust based on your image types
                    'Buffer' => $base64Encoded,
                ],
                'FileType' => $documentTypes[$key], // Adjust based on your file type
                'SupplierCode' => "$vendor->supplier_code", // Replace with your supplier code
            ];

            // dd($requestData);
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
                ])
                ->PUT($apiURL, $requestData);
                

            // $status = []
            if (!$response->successful()) {
            //     // Handle the successful response, e.g., log the result or store the document link
            //     $result = $response->json();
            //     $status = $result['IsSuccess'];
            //     // return $result;
            //     // Store $result->DocumentLink or other relevant information in your database
            // } else {
                // Handle errors or failed requests
                $errorResponse = $response->json();
                return redirect()->back()->with('error', 'Something went wrong, try again!');
                // Log or handle the error response as needed
            }
        }
        return redirect()->back()->with('success', 'Documents uploaded successfully!');

    }


// FileController.php
    public function uploaded(Request $request)
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);

            return response()->json(['message' => 'File uploaded successfully']);
        } else {
            return response()->json(['error' => 'No file uploaded'], 400);
        }
    }

    public static function createSupplier($id){
        $vender_id = $id;
        $user = User::where('id',$vender_id)->first();
        $vendor = VendorProfile::where('user_id',$user->id)->first();
        $curl = curl_init();
        $apiKey = env("FATOORAH_API_KEY", "");
        $data = [
            'SupplierName' => $user->first_name ?? $vendor->company_name,
            'Mobile' => $user->phone ?? 0,
            'Email' => $user->email,
            'CommissionValue' => $user->commision_value ?? 0,
            'CommissionPercentage' => $user->comm_percentage ?? 0,
            'IsActive' => true,
        ];

        // $vendor->supplier_code = $data->supplier_code;
        // $vendor->save();
        // Make the POST request
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])
            ->post('https://apitest.myfatoorah.com/v2/CreateSupplier', $data);
            
        // Check the response
        if ($response->successful()) {
            // Request was successful
            $responseData = $response->json();
            $vendor->supplier_code = $responseData['Data']['SupplierCode'];
            $vendor->save();
            return $responseData;
        } else {
            // Handle errors or failed requests
            $errorResponse = $response->json();
            return $errorResponse;
            // You can log or handle the error response as needed
        }
    }  

    public static function getRecurringPayment(){
        $apiKey = env("FATOORAH_API_KEY", "");

        $response = Http::withHeaders([
            // You can set the Authorization header if needed
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])
        ->get('https://apitest.myfatoorah.com/v2/GetRecurringPayment');
    
        // dd($response);
        if ($response->successful()) {
            // Request was successful
            return $response->json();
        } else {
            // Handle errors or failed requests
            return null;
        }
    }

    function cancelRecurringPayment($id) {
        $vender_id = $id;
        $user = User::where('id',$vender_id)->first();
        $users = UserPlanInventory::where('user_id',$vender_id)->orderBy('created_at','desc')->first();
        $apiKey = env("FATOORAH_API_KEY", "");

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])
        ->post('https://apitest.myfatoorah.com/v2/CancelRecurringPayment?recurringId='.$users->RecurringId
        // , [
        //     'recurringId' => $users->RecurringId,
        // ]
    );

        if ($response->successful()) {
            // Request was successful
            return $response->json();
        } else {
            // Handle errors or failed requests
            return $response->json();
        }
    }

   
    // function cancelRecurringPayment($id) {
    //     $user = User::where('id', $id)->first();
    //     $users = UserPlanInventory::where('user_id', $id)->orderBy('id', 'desc')->first();
    
    //     $apiKey = env("FATOORAH_API_KEY");
    //     $apiURL = env("FATOORAH_API_URL");
    
    //     if (!$apiKey || !$apiURL) {
    //         return "API key or URL not provided.";
    //     }
    
    //     $curl = curl_init();
    
    //     curl_setopt_array($curl, array(
    //         CURLOPT_URL => $apiURL . '/v2/CancelRecurringPayment?recurringId=' . $users->RecurringId,
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_ENCODING => '',
    //         CURLOPT_MAXREDIRS => 10,
    //         CURLOPT_TIMEOUT => 0,
    //         CURLOPT_FOLLOWLOCATION => true,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => 'POST', // Use uppercase 'POST'
    //         CURLOPT_VERBOSE => true, // Enable verbose mode
    //         CURLOPT_SSL_VERIFYPEER => true, // Verify SSL certificate
    //         CURLOPT_SSL_VERIFYHOST => 2, // Verify SSL certificate hostname
    //         CURLOPT_HTTPHEADER => array(
    //             'Authorization: Bearer ' . $apiKey,
    //             'Content-Length: ' . strlen($users->RecurringId),
    //             'Cookie: ApplicationGatewayAffinity=3ef0c0508ad415fb05a4ff3f87fb97da; ApplicationGatewayAffinityCORS=3ef0c0508ad415fb05a4ff3f87fb97da'
    //         ),
    //     ));
    
    //     $response = curl_exec($curl);
    
    //     if(curl_errno($curl)) {
    //         $error_message = curl_error($curl);
    //         return "cURL Error: $error_message";
    //     }
    
    //     curl_close($curl);
    //     return $response;
    // }
    
    
    function resumeRecurringPayment() {
        $users = UserPlanInventory::where('user_id',Auth::user()->id)->orderBy('created_at','desc')->first();
        $apiKey = env("FATOORAH_API_KEY", ""); // Replace with your actual API key

        // Define the request data
        $requestData = [
            'recurringId' => $users->RecurringId
        ];


        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])
        ->post('https://apitest.myfatoorah.com/v2/ResumeRecurringPayment', $requestData);

        // dd($response);

        if ($response->successful()) {
            // Request was successful
            return $response->json();
        } else {
            // Handle errors or failed requests
            return $response->json();
        }
    }       

}
