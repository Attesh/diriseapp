<?php

namespace App\Http\Controllers\Admin;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Controllers\Controller;
use App\Models\BlogsCategory;
use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Category;
use App\Models\VenderCategory;
use App\Models\User;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Author;
use App\Models\Role;
use App\Models\VendorSetting;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Models\VendorShipping;
use App\Models\VendorProfile;
use App\Models\CityPriceVendor;
use App\Models\VendorAvailability;
use App\Models\VenderSubcategory;
use App\Models\Product;
use App\Helper\Helper;
use Gate;
use Auth;
use DB;




class VendorController extends Controller
{
    public function index(Request $request)
    {   
        // return 'df';
        abort_if(Gate::denies('user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Author";
        $buton_name = "Add New";
        $pagination=10;
        if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
        }
      
        // $q = User::select('*')->orderBy('id','DESC')->whereHas('roles', function ($query) {
        //     return $query->where('id', '=', 3);
        // });

        $category = Category::select('*')->orderBy('id','DESC'); 
        $q = User::select('*')
            ->where('is_vendor','!=',0)
            ->orderBy('id','DESC');

        if($request->vendor_publish_status == 'pending'){
            $q->where('vendor_publish_status', 'pending');
        }
        if($request->vendor_publish_status == 'approved'){
            $q->where('vendor_publish_status', 'approved');
        }
        if($request->vendor_publish_status == 'rejected'){
            $q->where('vendor_publish_status', 'rejected');
        } 
        if ($request->search) {
            $q->where('is_vendor', 1) ->where(function($query) use ($request) {
                  $query->where('id', 'like', "%{$request->search}%")
                        ->orWhere('first_name', 'like', "%{$request->search}%")
                        ->orWhere('email', 'like', "%{$request->search}%")
                        ->orWhere('phone', 'like', "%{$request->search}%");
              });
        }
        
        // if($request->search){
        //     $q->where('id', 'like' ,"%$request->search%")->orWhere('first_name', 'like', "%$request->search%")->orWhere('email', 'like', "%$request->search%")->orWhere('phone', 'like', "%$request->search%");
        // }
        $users=$q->paginate($pagination)->withQueryString();
        
    
        return view('admin.vendor.index', compact('users','buton_name','category'));
       
    }

    public function index2()
    {
        $vender_id = Auth::user()->id;
        $data['title'] = "Vendor-settings";
        $data['bankList'] = Helper::getBanks();
        $data['setting'] = VendorSetting::where('vendor_id', '=', $vender_id)->first();
        $data['vendors'] = VenderSubcategory::where('vendor_id', '=', $vender_id)->first();
        $data['user'] = User::where('id',$vender_id)->first();
        $data['vendor_profile'] = VendorProfile::where('user_id',$vender_id)->first();        
        $data['vendor_details'] = VendorSetting::where('vendor_id', '=', $vender_id)->pluck('value', 'name');
        $data['data'] = $this->getVendorMeta($vender_id);
        $data['countries'] = Country::get(["name", "id"]);
        if (isset($data['vendor_details']['country']) && !empty($data['vendor_details']['country'])) {
            $data['states'] = State::where("country_id", $data['vendor_details']['country'])->get(["state_name", "state_id"]);
        } else {

            $data['states'] = State::where("country_id", $request->country_id)->get(["state_name", "state_id"]);
        }

        if (isset($data['vendor_details']['state']) && !empty($data['vendor_details']['state'])) {


            $data['cities'] = City::where("state_id", $data['vendor_details']['state'])->get(["city_name", "city_id"]);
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
        // $data['sub_category'] = VenderCategory::where('parent_id','=',$data['user']->VenCategory->pluck('id')[0])->get();

        return view('admin.vendor-setting', $data);
    }

    public function create()
    {
        //  abort_if(Gate::denies('role_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        //  $roles = Role::all()->pluck('title', 'id');
        //  //$d['cat'] = Category::all();
        //  $vendorcategory = VenderCategory ::all();
 
        //  $title = ' Roles';

        // return view('admin.vendor.create', compact('title','roles','vendorcategory'));
       

        $data['title'] = "Create Vendor";
        $data['countries'] = Country::get(["name", "id"]);
        $data['states'] = State::get(["state_name", "state_id"]);
        $data['cities'] = City::get(["city_name", "city_id"]);
        $data['week_arr'] = ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '7' => 'Sunday']; 
        return view('admin.vendor.create', $data);

    }

    public function store(Request $request)
    {   
      
        $vendor_id = $request->vendor_id;
      
        if($request->form_no == 1){
            $user = User::updateOrCreate([
                'id' => $vendor_id,
            ], [
                'name'          => $request->username,
                'phone'         => $request->phone,
                'first_name'    => $request->first_name,
                'last_name'     => $request->last_name,
                'store_name'    => $request->store_name,
                'store_url'     => $request->store_url,
                'store_phone'   => $request->store_phone,
                'vendor_wallet' => $request->vendor_wallet,
                'store_logo'    => $request->store_logo,
                'store_image'   => $request->stroe_image,
                'store_banner_desccription' => $request->store_banner_desccription,
                'subscription_status' => $request->subscription_status,
            ]);
            if($user->venderPlan->business_type == 'personal'){
                $home_address = $request->home_address2;
            }
            if($user->venderPlan->business_type == 'advertisement'){
                $home_address = $request->home_address1;
            }

            $users = VendorProfile::updateOrCreate([
                'user_id' => $vendor_id,
            ],[
                'partners'      => $request->partners,
                'owner_name'    => $request->owner_name,
                'ceo_name'      => $request->ceo_name,
                'home_address'  => $home_address ?? '',
                'work_address'  => $request->work_address,
                'work_email'    => $request->work_email,
                'tax_number'    => $request->tax_number,
                'business_number' => $request->business_number,
            ]);

            $user->roles()->sync(3);
            $vendor_id = $user->id;
            $role = 'Admin';
            $user->VenderCategory()->sync($request->input('VenderCategory'));

        }


        if($request->form_no == 6){
            $user = User::updateOrCreate([
                'id' => $vendor_id,
            ],[
                'first_name'    => $request->first_name,
                'last_name'     => $request->last_name,
                'phone'         => $request->phone,
                'vendor_type'   => $request->business_type,
                'store_name'    => $request->store_name,
                'store_phone'   => $request->store_phone,
                'commision_value' => $request->commision_value,
                'comm_percentage' => $request->comm_percentage,
                'store_address' => $request->store_addresss,
                'street_name'   => $request->street_name,
                'shipping_address'     => $request->shipping_address,
                'shipping_store_address'     => $request->shipping_store_address,
                'shipping_street_1'     => $request->shipping_street_1,
                'shipping_street_2'     => $request->shipping_street_2,
                'country_id'     => $request->country_id,
                'status'          => $request->status,
                'vendor_publish_status'     => $request->vendor_publish_status ?? $user->vendor_publish_status,
            ]);

            $usersss = VenderSubcategory::updateOrCreate([
                'vendor_id' => $vendor_id,
            ],[
                'sub_category_id'    => $request->input('sub_category_id'),
            ]);

            if(!empty($user->active_plan_id)){
                $subscription = UserPlanInventory::where('user_id',$user->id)->first();
                if(!empty($subscription)){
                    $user->subscription_status = $subscription->status;
                    $user->save();
                }else{
                    $user->subscription_status = 'pending';
                }
            }

            if(!empty($user->active_plan_id)){
                $user->vendor_type = $user->venderPlan->business_type;
                $user->save();
            }


            $user->roles()->sync(3);
            $vendor_id = $user->id;
            $role = 'Admin';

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

            // dd($request->all());
            $users = VendorProfile::updateOrCreate([
                'user_id' => $vendor_id,
            ],[
                'partners'  => $request->partners,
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

        }



        if($request->form_no == 2){
            $user = User::updateOrCreate([
                'id' => $vendor_id,
            ], [
            'store_address' => $request->store_addresss,
            'street_name'   => $request->street_name,
            'shipping_address'     => $request->shipping_address,
            'shipping_store_address'     => $request->shipping_store_address,
            'shipping_street_1'     => $request->shipping_street_1,
            'shipping_street_2'     => $request->shipping_street_2,
            'vendor_wallet' => $request->vendor_wallet,
            'country_id' => $request->country_id,
        ]);

        $user->roles()->sync(3);
        
        $user->cities()->sync($request->citystatecountry, []);
        $vendor = User::where('id', $vendor_id)->first();
        }
                
        if($request->form_no == 5){
            if(isset($request->isTimeUpdate) && $request->isTimeUpdate =='yes'){
                $store = array();
                for ($i=1; $i <= 7; $i++) { 
                    $shop[] = [
                        'user_id' => $vendor_id,
                        'week_day' => $i, 
                        'start_time' => !empty($request->start_time[$i]) ? $request->start_time[$i] : '09:00', 
                        'end_time' => !empty($request->end_time[$i]) ? $request->end_time[$i] : '17:00',
                        'status' => isset($request->weekday[$i]) ? $request->weekday[$i] : 0,
                    ]
                    + (!empty($request->vendor_available_id) ? ['id' => $request->vendor_available_id[$i-1]] : []);
                }
                VendorAvailability::upsert($shop, ['id','user_id','week_day'],['start_time','end_time','status']);
            }
        }

        if($request->form_no == 4){
            $vendor = User::where('id', $vendor_id)->update(['feature_vendor' => 1]);
        }
        
            
        

        $data = $request->except('_token');
        if (isset($data['selling']))
            $data['selling'] = 1;
        else
            $data['selling'] = 0;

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

    public function savevalue($vendor_id, $key, $value = "")
    {

        $name = $key;
        if ($key == 'citystatecountry' || $key == 'ship_city') {
            $setting = VendorSetting::updateOrCreate([
                'vendor_id' => $vendor_id,

                'name' => $key,
            ], [
                'value' => json_encode($value)
            ]);
        } else {
            $setting = VendorSetting::updateOrCreate([
                'vendor_id' => $vendor_id,

                'name' => $key,
            ], [
                'value' => json_encode($value)
            ]);
        }

        $lastid = $setting->id;
      
        if ($key == 'profile_img') {

            $file = $value;
            $extention = $value->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('images/vendor/settings', $filename);
            VendorSetting::where('id', $lastid)->where('name', '=', 'profile_img')->update([
                'value' => $filename
            ]);
        }
        if ($key == 'banner_img') {
            $file = $value;
            $extention = $value->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('images/vendor/settings', $filename);
            VendorProfile::where('id', $lastid)->where('name', '=', 'banner_img')->update([
                'value' => $filename
            ]);
        }
        if ($key == 'payment_certificate') {
            $file = $value;
            $extention = $value->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('vendor-shop', $filename);
            VendorProfile::where('id', $vendor_id)->where('payment_certificate', '=', 'payment_certificate')->update([
                'payment_certificate' => $filename
            ]);
        }
        if ($key == 'memorandum_of_association') {
            $file = $value;
            $extention = $value->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('product/gallery', $filename);
            VendorProfile::where('id', $vendor_id)->where('memorandum_of_association', '=', 'memorandum_of_association')->update([
                'memorandum_of_association' => $filename
            ]);
        }
        if ($key == 'commercial_license') {
            $file = $value;
            $extention = $value->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('vendor-shop', $filename);
            VendorProfile::where('id', $vendor_id)->where('commercial_license', '=', 'commercial_license')->update([
                'commercial_license' => $filename
            ]);
        }
        if ($key == 'signature_approval') {
            $file = $value;
            $extention = $value->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('vendor-shop', $filename);
            VendorProfile::where('id', $vendor_id)->where('signature_approval', '=', 'signature_approval')->update([
                'signature_approval' => $filename
            ]);
        }
        if ($key == 'ministy_of_commerce') {
            $file = $value;
            $extention = $value->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('vendor-shop', $filename);
            VendorProfile::where('id', $vendor_id)->where('ministy_of_commerce', '=', 'ministy_of_commerce')->update([
                'ministy_of_commerce' => $filename
            ]);
        }
        if ($key == 'original_civil_information') {
            $file = $value;
            $extention = $value->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('vendor-shop', $filename);
            VendorProfile::where('id', $vendor_id)->where('original_civil_information', '=', 'original_civil_information')->update([
                'original_civil_information' => $filename
            ]);
        }
        if ($key == 'company_bank_account') {
            $file = $value;
            $extention = $value->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('vendor-shop', $filename);
            VendorProfile::where('id', $vendor_id)->where('company_bank_account', '=', 'company_bank_account')->update([
                'company_bank_account' => $filename
            ]);
        }
    }


    public function edit(Request $request, $id)
    {
        // dd($id);
        $vender_id=  $data['vender_id'] = $id;
        $data['bankList'] = Helper::getBanks();
        // $data['vendor'] = User::findorfail($id);
        $data['user'] = User::where('id',$vender_id)->first();
        $data['vendor_profile'] = VendorProfile::where('user_id',$vender_id)->first();
        $data['vendors'] = VenderSubcategory::where('vendor_id', '=', $data['user']->id)->first();
        // $data['user'] = User::where('id',$vender_id)
        // ->join('vendor_profile','vendor_profile.user_id','id')->first();

        $data['title'] = "Vendor-details";
        $data['setting'] = VendorSetting::where('vendor_id', '=', $id)->get();
       
        $data['countries'] = Country::select('name','id')->get();
        $data['data'] = $this->getVendorMeta($id);
        $stateCity = State::where('country_id', '121')->get();
        foreach ($stateCity as $s_k => $s_v) {
            $city = City::select('city_id', 'city_name')->where('state_id', $s_v->state_id)->get();
            $stateCity[$s_k]['city'] = $city;
        }
        $data['stateCity'] = $stateCity;
        $data['VenderCategory'] = VenderCategory::all();
        $VendorCategory = VenderCategory::where('parent_id', '=', $data['user']->VenCategory->pluck('id')[0])->get();
        $data['VendorCategory'] = $VendorCategory;
        $sub_cat = $data['VendorCategory']->pluck('id');
        foreach($sub_cat as $key => $categories){
          $subcategory = VenderCategory::where('parent_id','=',$categories)->get();
          $data['sub_category'][$categories] = $subcategory;
        }
        $data['week_arr'] = ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '7' => 'Sunday']; 
       
       return view(' admin.vendor.create',$data);
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        return $request;
        $user->update($request->all());
        $user->roles()->sync($request->input('roles', []));

    }

    public function countrylist()
    {
        $data['countries'] = Country::get(["name", "id"]);

        return view('admin.vendor.create', $data);
    }

    public function show(Request  $request ,$id)
    {
        // abort_if(Gate::denies('role_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // $role->load('permissions');

        // return view('admin.roles.show', compact('role'));
        
            $vender_id=  $data['vender_id'] = $id;
            $data['bankList'] = Helper::getBanks();
            // $data['vendor'] = User::findorfail($id);
            $data['user'] = User::where('id',$vender_id)->first();
            $data['vendor_profile'] = VendorProfile::where('user_id',$vender_id)->first();
            $data['vendors'] = VenderSubcategory::where('vendor_id', '=', $data['user']->id)->first();
            // $data['user'] = User::where('id',$vender_id)
            // ->join('vendor_profile','vendor_profile.user_id','id')->first();
    
            $data['title'] = "Vendor-details";
            $data['setting'] = VendorSetting::where('vendor_id', '=', $id)->get();
           
            $data['countries'] = Country::select('name','id')->get();
            $data['data'] = $this->getVendorMeta($id);
            $stateCity = State::where('country_id', '121')->get();
            foreach ($stateCity as $s_k => $s_v) {
                $city = City::select('city_id', 'city_name')->where('state_id', $s_v->state_id)->get();
                $stateCity[$s_k]['city'] = $city;
            }
            $data['stateCity'] = $stateCity;
            $data['VenderCategory'] = VenderCategory::all();
            $VendorCategory = VenderCategory::where('parent_id', '=', $data['user']->VenCategory->pluck('id')[0])->get();
            $data['VendorCategory'] = $VendorCategory;
            $sub_cat = $data['VendorCategory']->pluck('id');
            foreach($sub_cat as $key => $categories){
              $subcategory = VenderCategory::where('parent_id','=',$categories)->get();
              $data['sub_category'][$categories] = $subcategory;
            }
            $data['week_arr'] = ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '7' => 'Sunday']; 
           
           return view(' admin.vendor.show',$data);
        }
    

    public function destroy($id)
    {
        
        abort_if(Gate::denies('user_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $user = User::findOrFail($id);
        $user_role = DB::table('role_user')->where('user_id',$id)->delete();
        $product = Product::where('vendor_id',$id)->get();
        foreach($product as $item)
        {
            $item->delete();
        }
        $user->delete();
        if($user)
        {
            $delete ='Vendor Delete Successfully';
        }
        return redirect()->route('dashboard.vendor.index')->with(['delete'=>$delete]);

    }

    public function massDestroy(MassDestroyRoleRequest $request)
    {
        // Role::whereIn('id', request('ids'))->delete();

        // return response(null, Response::HTTP_NO_CONTENT);

    }
}
