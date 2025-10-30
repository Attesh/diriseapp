<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Admin\VenderCategoryCollection;
use App\Http\Resources\Admin\ProductWeeklyAvailabilityCollection;
use App\Http\Resources\Admin\ProductSlotCollection;
use App\Notifications\PasswordResetRequest;
use App\Notifications\PasswordResetSuccess;
use App\PasswordReset as AppPasswordReset;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use App\Models\ProductAvailability;
use App\Models\ServiceTimeSloat;
use App\Models\Setting;
use App\Helper\Helper;
use App\Helper\ResponseBuilder;
use App\Models\UserWalletTransection;
use App\Models\ProductVacationAvailability;
use App\Models\ProductAvailableSlots;
use App\Models\VendorAvailability;
use App\Models\VendorProductFiles;
use App\Http\Controllers\Controller;
use App\Notifications\UserRegister;
use App\Models\UserDeviceToken;
use DrewM\MailChimp\MailChimp;
use App\Models\VendorSetting;
use App\Models\ShippingPolicy;
use App\Models\UserCategory;
use App\Models\PasswordReset;
use App\Models\VenderSubcategory;
use App\Models\ReferralUser;
use App\Models\ReturnPolicy;
use App\Models\City;
use App\Models\InternationShippingDetail;
use App\Models\ProductWeeklyAvailability;
use App\Models\VenderCategory;
use App\Models\State;
use App\Models\ProductSponsor;
use App\Models\Country;
use App\Models\SocialAccount;
use App\Models\ProductAttribute;
use App\Models\VendorProfile;
use App\Models\Withdrow;
use App\Models\GuestUserData;
use App\Models\UserPlanInventory;
use Illuminate\Http\Request;
use App\Models\GiftCardUser;
use App\Newsletter as Chimp;
use App\Models\GiftCardLog;
use App\Models\Wishlist;
use App\UserVerifyToken;
use Twilio\Rest\Client;
use App\Models\Address;
use App\Models\VendorEarnings;
use App\Models\Reviews;
use App\Models\Product;
use App\Models\UserOtp;
use App\Mail\Mailtemp;
use App\Notifications;
use App\MailTemplate;
use App\Models\Mails;
use App\Models\User;
use App\Mail\Signup;
use App\Models\Cart;
use App\Models\UserCurrentAddress;
// use Salman\GeoCode\GeoCode;
use App\PhoneTemp;
use Carbon\Carbon;
use Image as Img;
// use Intervention\Image\Image;
use Newsletter;
use Validator;
use App\Role;
use Config;
use Str;
use DB;
use Carbon\CarbonPeriod;
use Salman\GeoCode\Services\GeoCode;

class UserApiController extends Controller
{

    /**
     * product creation api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addvendorprodect(Request $request)
    {
        // return response()->json(['status' => true, 'message' =>$request->item_type, 'job_details'=>$request->all()], 200);
        $validator = Validator::make($request->all(), [
            'item_type' => 'nullable|in:giveaway,product,job,service,virtual_product',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 200);
        }
        if (empty($request->id)) {
            $validator = Validator::make($request->all(), [
                'featured_image' => 'nullable|mimes:jpg,png,jpeg,heic',
                'gallery_image' => 'nullable|array',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()], 200);
            }
        }

        $user = Auth::guard('api')->user();


        // $category = UserCategory::where('user_id',$user->id)->first();
        $Setting = Setting::where('name', 'approval')->first();
        if (!empty($Setting) && $Setting->value == 1) {
            $publish = 1;
        }
        // else {
        //     if (!empty($user->id) && ($user->is_approved == 1)) {
        //         $vendorsettings = VendorSetting::where('name', 'product_publish')->where('vendor_id', $user->id)->first();
        //         if (!empty($vendorsettings) && $vendorsettings->value == 1) {
        //             $publish = 0;
        //         }
        //     }
        // }

        // $setting = Setting::getAllSettingData();
        // $order_commision = $setting['order_commision'];

        // $p_price = $request->input("p_price") + $request->input("p_price") * $order_commision/100;

        if ($request->tax_apply == 'Including tax') {
            $tax_apply = 'include';
        } else {
            $tax_apply = 'exclude';
        }

        if (isset($request->street) || isset($request->city) || isset($request->state) || isset($request->country) || isset($request->zip_code) || isset($request->town) || isset($request->special_instruction)) {
            // $counryId = Country::where('name',$request->country)->first();
            $country = Country::where('sortname', $request->country_sort_name)->first();
            $state = State::where('state_name', $request->state)->first();
            $city = City::where('city_name', $request->city)->first();
            $country_id = null;
            $state_id = null;
            $city_id = null;
            if (!empty($country) || !empty($state) || !empty($city)) {
                $country_id = $country->id ?? '';
                $state_id = $state->state_id ?? '';
                $city_id = $city->city_id ?? '';
            }

            $d['address'] = Address::updateOrCreate(
                [
                    'id' => $request->address_id,
                ],
                [
                    'user_id' => Auth::user()->id,
                    'address' => $request->street,
                    'city' => $request->city,
                    'state' => $request->state,
                    'country' => $request->country,
                    'city_id' => $city_id,
                    'country_id' => $country_id,
                    'state_id' => $state_id,
                    'zip_code' => $request->zip_code,
                    'town' => $request->town,
                    'is_product' => $request->is_product ?? 'false',
                    'instruction' => $request->special_instruction,
                ]
            );
        }

        $productDetails = Product::where('id', $request->id)->first();
        if ($request->no_return) {
            $return_policy = ReturnPolicy::where('user_id', 1)->first();
        }

        if (empty($request->shipping_policy_desc)) {
            $shipping_policy = ShippingPolicy::where('vendor_id', 1)->first();
        }

        // if(!empty($request->input('category_id'))){
        //     $commaSeparatedIds = implode(',', $request->input('category_id'));          
        // }
        // return response()->json(['status' => true, 'message' =>$request->return_policy_desc ?? $return_policy->id, 'product_details'=>$request->all()], 200);

        if (isset($user->id))
            $product_data['vendor_id'] = $user->id;
        if (isset($d['address']->id) || isset($request->address_id))
            $product_data['address_id'] = $request->address_id ?? $request->product_address_id ?? $d['address']->id;
        if (isset($request->product_name))
            $product_data['pname'] = $request->input('product_name');
        if (isset($request->product_type))
            $product_data['product_type'] = $request->product_type ?? 'single';
        if (isset($request->item_type))
            $product_data['item_type'] = $request->item_type;

        if (isset($request->giveaway_item_condition))
            $product_data['giveaway_item_condition'] = $request->giveaway_item_condition;

        if (isset($request->virtual_product_type))
            $product_data['virtual_product_type'] = $request->virtual_product_type ?? '';
        // if(isset($request->sku_id))
        //     $product_data['sku_id']                      = $request->sku_id;
        if (isset($request->category_id))
            $product_data['cat_id'] = $request->input('category_id') ?? '';
        if (isset($request->category_id_2))
            $product_data['cat_id_2'] = $request->input('category_id_2') ?? '';
        if (isset($request->category_id_3))
            $product_data['cat_id_3'] = $request->input('category_id_3') ?? '';
        if (isset($request->sku_id))
            $product_data['sku_id'] = $request->input('sku_id');
        if (isset($request->p_price))
            $product_data['p_price'] = $request->input('p_price');
        if (isset($s_price))
            $product_data['s_price'] = $s_price ?? '';
        // 'virtual_product_file        => $request->input('virtual_product_file'),
        if (isset($request->virtual_product_file_type))
            $product_data['virtual_product_file_type'] = $request->input('virtual_product_file_type');
        if (isset($request->virtual_product_file_language))
            $product_data['virtual_product_file_language'] = $request->input('virtual_product_file_language');
        if (isset($request->return_days))
            $product_data['return_days'] = $request->input('return_days');
        // if(isset($request->return_policy_desc))
        //     $product_data['return_policy_desc']          = $request->input('return_policy_desc');
        // if(isset($request->return_policy_desc))
        //     $product_data['return_policy_desc']          = $request->input('return_policy_desc');
        if (isset($request->short_description))
            $product_data['short_description'] = $request->short_description;

        if ($request->has('long_description')) {
            $product_data['long_description'] = $request->long_description ?? '';
        }


        if (isset($request->in_stock) || isset($request->no_need_stock))
            $product_data['in_stock'] = (isset($request->no_need_stock) && $request->no_need_stock == 'true') ? '-1' : $request->input('in_stock');

        if (isset($request->weight))
            $product_data['weight'] = $request->weight;
        if (isset($request->weight_unit))
            $product_data['weight_unit'] = $request->input('weight_unit');
        if (isset($request->time))
            $product_data['time'] = $request->time ?? '';
        if (isset($request->time_period))
            $product_data['time_period'] = $request->input('time_period');
        if (isset($publish))
            $product_data['is_publish'] = $publish ?? 0;
        if (isset($request->brand))
            $product_data['brand_slug'] = $request->brand ?? '';
        if (isset($tax_apply))
            $product_data['tax_apply'] = $tax_apply ?? '';
        if (isset($request->tax_type))
            $product_data['tax_type'] = $request->tax_type ?? 'exclude';
        if (isset($request->stock_alert) || isset($request->no_need_stock))
            $product_data['stock_alert'] = (isset($request->no_need_stock) && $request->no_need_stock == 'true') ? '0' : $request->stock_alert;
        if (isset($request->keyword))
            $product_data['keyword'] = $request->keyword ?? '';
        // if(isset($request->return_policy_desc))
        if (isset($request->return_policy_desc) || isset($request->no_return))
            $product_data['return_policy_desc'] = isset($request->no_return) && $request->no_return ? $return_policy->id : $request->return_policy_desc;
        // if(isset($request->return_policy_desc))
        //     $product_data['return_policy_desc']          = $request->return_policy_desc ?? '';
        // if(isset($request->shipping_policy_desc))
        $product_data['shipping_policy_desc'] = $request->shipping_policy_desc ?? $shipping_policy->id;

        if (isset($request->booking_product_type))
            $product_data['booking_product_type'] = $request->booking_product_type ?? null;
        if (isset($request->delivery_size))
            $product_data['delivery_size'] = $request->delivery_size;
        // 'long_description      => $request->long_description,
        if (isset($request->serial_number))
            $product_data['serial_number'] = $request->input('serial_number');
        if (isset($request->product_number))
            $product_data['product_number'] = $request->input('product_number');
        if (isset($request->meta_title))
            $product_data['meta_title'] = $request->input('meta_title');
        if (isset($request->meta_description))
            $product_data['meta_description'] = $request->meta_description;
        if (isset($request->special_instruction))
            $product_data['special_instruction'] = $request->special_instruction;
        //job column
        if (isset($request->jobseeking_or_offering))
            $product_data['jobseeking_or_offering'] = $request->jobseeking_or_offering;
        if (isset($request->job_type))
            $product_data['job_type'] = $request->input('job_type');
        if (isset($request->job_model))
            $product_data['job_model'] = $request->input('job_model');
        if (isset($request->linkdin_url))
            $product_data['linkdin_url'] = $request->input('linkdin_url');
        if (isset($request->experience))
            $product_data['experience'] = $request->input('experience');
        if (isset($request->salary))
            $product_data['salary'] = $request->input('salary');
        if (isset($request->job_hours))
            $product_data['job_hours'] = $request->input('job_hours');
        if (isset($request->upload_cv))
            $product_data['upload_cv'] = $request->input('upload_cv');
        if (isset($request->job_cat))
            $product_data['job_cat'] = $request->input('job_cat');
        if (isset($request->describe_job_role))
            $product_data['describe_job_role'] = $request->input('describe_job_role');
        if (isset($request->job_country_id))
            $product_data['job_country_id'] = $request->input('job_country_id');
        if (isset($request->job_state_id))
            $product_data['job_state_id'] = $request->input('job_state_id');
        if (isset($request->job_city_id))
            $product_data['job_city_id'] = $request->input('job_city_id');
        if (isset($request->about_yourself))
            $product_data['about_yourself'] = $request->input('about_yourself');
        //service column
        if (isset($request->is_onsale))
            $product_data['is_onsale'] = ($request->is_onsale == "true") ? 1 : 0;

        if (isset($request->discount_percent))
            $product_data['discount_percent'] = $request->input('discount_percent') ?? 0;
        if (isset($request->fixed_discount_price))
            $product_data['fixed_discount_price'] = $request->input('fixed_discount_price') ?? 0;
        if (isset($request->seo_tags))
            $product_data['seo_tags'] = $request->input('seo_tags');
        if (isset($request->meta_tags))
            $product_data['meta_tags'] = $request->input('meta_tags');
        if (isset($request->product_code))
            $product_data['product_code'] = $request->input('product_code');
        if (isset($request->promotion_code))
            $product_data['promotion_code'] = $request->input('promotion_code');
        if (isset($request->package_detail))
            $product_data['package_detail'] = $request->input('package_detail');
        if (isset($request->shipping_pay))
            $product_data['shipping_pay'] = $request->input('shipping_pay');
        //bookable product
        if (isset($request->bookable_product_location))
            $product_data['bookable_product_location'] = $request->input('bookable_product_location');
        if (isset($request->host_name))
            $product_data['host_name'] = $request->input('host_name');
        if (isset($request->program_name))
            $product_data['program_name'] = $request->input('program_name');
        if (isset($request->program_goal))
            $product_data['program_goal'] = $request->input('program_goal');
        if (isset($request->program_desc))
            $product_data['program_desc'] = $request->input('program_desc');
        if (isset($request->eligible_min_age))
            $product_data['eligible_min_age'] = $request->input('eligible_min_age');
        if (isset($request->eligible_max_age))
            $product_data['eligible_max_age'] = $request->input('eligible_max_age');
        if (isset($request->eligible_gender))
            $product_data['eligible_gender'] = $request->input('eligible_gender');
        if (isset($request->spot))
            $product_data['spot'] = $request->input('spot');
        if (isset($request->from_location))
            $product_data['from_location'] = $request->input('from_location');
        if (isset($request->from_extra_notes))
            $product_data['from_extra_notes'] = $request->input('from_extra_notes');
        if (isset($request->to_location))
            $product_data['to_location'] = $request->input('to_location');
        if (isset($request->to_extra_notes))
            $product_data['to_extra_notes'] = $request->input('to_extra_notes');

        if (isset($request->start_location))
            $product_data['start_location'] = $request->input('start_location');
        if (isset($request->end_location))
            $product_data['end_location'] = $request->input('end_location');
        if (isset($request->timing_extra_notes))
            $product_data['timing_extra_notes'] = $request->input('timing_extra_notes');
        if (isset($request->timing_extra_notes_2))
            $product_data['timing_extra_notes_2'] = $request->input('timing_extra_notes_2');

        // if(isset($request->pickup_policy_id))
        $product_data['pickup_policy_id'] = $request->input('pickup_policy_id');
        // return $product_data;
        if (isset($request->product_sponsors_id))
            $product_data['product_sponsors_id'] = $request->input('product_sponsors_id');
        if (isset($request->meeting_platform))
            $product_data['meeting_platform'] = $request->input('meeting_platform');
        if (isset($request->meeting_platform_2))
            $product_data['meeting_platform_2'] = $request->input('meeting_platform_2');
        if (isset($request->meeting_link))
            $product_data['meeting_link'] = $request->input('meeting_link');
        if (isset($request->optional_link))
            $product_data['optional_link'] = $request->input('optional_link');
        if (isset($request->link_share_via))
            $product_data['link_share_via'] = $request->input('link_share_via');
        if (isset($request->is_complete))
            $product_data['is_complete'] = ($request->is_complete == true) ? 1 : 0;
        if (isset($request->no_need_stock))
            $product_data['no_need_stock'] = ($request->no_need_stock == "true") ? 1 : 0;
        if (isset($request->address_needed))
            $product_data['address_needed'] = ($request->address_needed == true) ? 1 : 0;
        // 'is_default'            => ($request->is_default == 'true') ? 1 : 0,

        // dd($product_data['bookable_product_location']);

        // return response()->json(['status' => true, 'message' =>'success fetch', 'product_details'=>$product_data], 200);
        $d['product'] = Product::updateOrCreate(
            ['id' => $request->id],
            $product_data
        );


        // if(!empty($request->input('category_id_2'))){
        //     $d['product']['cat_name'] = VenderCategory::where('id',$request->category_id_2)->value('name');
        // }else{
        //     $d['product']['cat_name'] = '';
        // }

        if (isset($request->product_type) && $request->product_type == 'booking') {
            $product_available_id = ProductWeeklyAvailability::where('user_id', $user->id)->where('product_id', $request->id)->pluck('id')->toArray();

            $data = array();

            for ($i = 1; $i <= 7; $i++) {
                $data[] = [
                    'user_id' => $user->id,
                    'product_id' => $request->id,
                    'week_day' => $i,
                    'start_time' => (isset($request->start_time[$i - 1])) ? $request->start_time[$i - 1] : '09:00',
                    'end_time' => (isset($request->end_time[$i - 1])) ? $request->end_time[$i - 1] : '17:00',
                    'start_break_time' => (isset($request->start_break_time[$i - 1])) ? $request->start_break_time[$i - 1] : NuLL,
                    'end_break_time' => (isset($request->end_break_time[$i - 1])) ? $request->end_break_time[$i - 1] : NULL,
                    'status' => (isset($request->status[$i - 1])) ? $request->status[$i - 1] : 1,
                ]
                    + (['id' => count($product_available_id) > 0 ? $product_available_id[$i - 1] : NULL]);
            }
            // return $data;
            ProductWeeklyAvailability::upsert($data, ['id', 'user_id', 'product_id', 'week_day'], ['start_time', 'end_time', 'start_break_time', 'end_break_time', 'status']);
        }

        if ($request->virtual_product_file) {
            $file = $request->virtual_product_file;
            $extension = $file->extension();
            $destinationPath = 'products/video';
            $name = time() . '-' . $file->getClientOriginalName();
            $file->move($destinationPath, $name);
            Product::where('id', $d['product']->id)->update([
                'virtual_product_file' => $name,
                'virtual_product_file_type' => $extension,
                'virtual_product_file_language' => $request->virtual_product_file_language,
            ]);

        }

        // for uplod cv
        if ($request->hasFile('upload_cv')) {
            $file = $request->file('upload_cv');

            // Validate file type
            $allowedFileTypes = ['jpg', 'jpeg', 'png', 'pdf'];
            $extension = $file->getClientOriginalExtension();
            if (!in_array($extension, $allowedFileTypes)) {
                return response()->json(['error' => 'Invalid file type. Allowed types: jpg, jpeg, png, pdf'], 400);
            }

            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('job/cv'); // or use 'storage_path' for storage folder
            $file->move($destinationPath, $fileName);

            Product::where('id', $d['product']->id)->update([
                'upload_cv' => $fileName
            ]);
        }


        if ($request->hasfile('featured_image')) {
            // dd('helo');
            $file = $request->file('featured_image');
            $input['imagename'] = time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = 'products/feature';
            $img = Img::make($file->getRealPath());
            $img->resize(600, 540, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($destinationPath . '/' . $input['imagename'], 90);

            Product::where('id', $d['product']->id)->update([
                'featured_image' => $input['imagename']
            ]);
        }
        // return response()->json(['status' => true, 'message' =>'featured_image_testing', 'featured_image'=>$request->all()], 200);

        if (!empty($request->file('featured_image'))) {
            $thumbnail = Helper::imageThumbnail($request->file('featured_image'), 'products/thumbnail/', 150, 110);
            $d['product']['feature_image_app'] = $thumbnail;
            $thumbnail_web = Helper::imageThumbnail($request->file('featured_image'), 'products/thumbnail/', 500, 400);
            $d['product']['feature_image_web'] = $thumbnail_web;

            $d['product']->save();
        }

        $gallery_image_name = [];

        // if(count($request->gallery_image_old > 0)){
        //     foreach ($request->gallery_image_old as $value) {
        //         $gallery_image_name[] = basename($value);
        //     }
        // }

        if ($request->hasfile('gallery_image')) {
            $file1 = $request->file('gallery_image');
            foreach ($file1 as $image) {

                $name = $image->getClientOriginalName();
                $destinationPath = 'products/gallery';

                $image->move($destinationPath, $name);
                $gallery_image_name[] = $name;
                // dd($gallery_image_name);
            }
        }


        // else {
        //     foreach ($request->gallery_image as $value) {
        //         $gallery_image_name[] = basename($value);
        //     }
        // }
        // dd($gallery_image_name);

        if (!empty($request->galleryTempData) && !empty($gallery_image_name)) {
            // dd($request->galleryTempData);
            $galleryTempData = explode(',', $request->galleryTempData);
            $gallery_image_name = array_merge($galleryTempData, $gallery_image_name);
        } elseif (!empty($request->galleryTempData) && empty($gallery_image_name)) {
            $galleryTempData = explode(',', $request->galleryTempData);
            $gallery_image_name = $galleryTempData;
        }


        if (!empty($gallery_image_name)) {
            Product::where('id', $d['product']->id)->update([
                'gallery_image' => json_encode($gallery_image_name)
            ]);
        }
        // else{
        //     Product::where('id', $d['product']->id)->update([
        //         'gallery_image' => []
        //     ]);
        // }

        if (isset($request->weight) || isset($request->weight_unit) || isset($request->material) || isset($request->type_of_packages) || isset($request->description) || isset($request->number_of_package) || isset($request->box_height) || isset($request->box_width) || isset($request->box_length) || isset($request->units)) {

            $unit = explode("/", $request->weight_unit);

            if ($unit[0] == 'Cm' || $unit[0] == 'cm') {
                $unit[0] = 'CM';
            } else {
                $unit[0] = 'IN';
            }

            if ($unit[1] == 'Kg' || $unit[1] == 'kg') {
                $unit[1] = 'kg';
            } else {
                $unit[1] = 'lb';
            }


            $d['internaionalShipping'] = InternationShippingDetail::updateOrCreate([
                'product_id' => $request->id
            ], [
                'product_id' => $d['product']->id ?? 0,
                'weight' => $request->weight,
                'weight_unit' => $unit[1],
                'material' => $request->material,
                'type_of_packages' => $request->type_of_packages,
                'description' => $request->description,
                'number_of_package' => $request->number_of_package,
                'box_height' => $request->box_height,
                'box_width' => $request->box_width,
                'box_length' => $request->box_length,
                'units' => $unit[0],
            ]);
        }




        if ($request->product_type == 'variants') {
            $this->saveVarient($request, $d['product']->id);
            //    return response()->json(['status' => true, 'message' => "fasdfadsf", "data" => $asdfg], 200);
        }


        if ($request->product_type == 'booking') {
            // $qty = $request->qty;
            $single_date = $request->single_date;
            $from_date = $request->from_date;
            $to_date = $request->to_date;

            $vacation_single_date = $request->vacation_single_date;
            $vacation_from_date = $request->vacation_from_date;
            $vacation_to_date = $request->vacation_to_date;

            $recovery_block_time = $request->recovery_block_time ?? 0;
            $recovery_block_time_type = $request->recovery_block_time_type;

            if (isset($request->from_date) && isset($request->to_date)) {
                // $sloat = $request->sloat;
                ProductAvailability::where('product_id', $d['product']->id)->delete();
                // ServiceTimeSloat::where('product_id',$d['product']->id)->delete();
                if ($request->group == 'date') {
                    $d['product_availability_id'] = ProductAvailability::updateOrCreate([
                        'id' => $request->product_availability_id,
                        'product_id' => $request->id,
                    ], [
                        'vendor_id' => $user->id,
                        'product_id' => $d['product']->id,
                        'qty' => $request->input('in_stock'),
                        'type' => 'date',
                        'from_date' => $single_date,
                        'to_date' => $single_date,
                        // 'preparation_block_time' => $request->preparation_block_time,
                        // 'recovery_block_time' => $recovery_block_time,
                    ]);
                    // } elseif ($request->group == 'range') {
                } else {

                    $d['product_availability_id'] = ProductAvailability::updateOrCreate([
                        'id' => $request->product_availability_id,
                        'product_id' => $request->id
                    ], [
                        'product_id' => $d['product']->id,
                        'vendor_id' => $user->id,
                        'qty' => $request->input('in_stock'),
                        'type' => 'range',
                        'from_date' => $from_date,
                        'to_date' => $to_date,
                        // 'preparation_block_time' => $request->preparation_block_time,
                        // 'recovery_block_time' => $recovery_block_time,
                    ]);
                }
            }

            if (!empty($request->vacation_type)) {
                foreach ($request->vacation_type as $key => $val) {
                    if (!empty($val) && ($val == 'date')) {
                        $product_vacation = ProductVacationAvailability::updateOrCreate([
                            'vendor_id' => $user->id,
                            'product_id' => $d['product']->id,
                        ], [
                            'vendor_id' => $user->id,
                            'product_id' => $d['product']->id,
                            'product_availability_id' => $d['product_availability_id']->id,
                            'vacation_type' => 'date',
                            'vacation_from_date' => $vacation_single_date[$key],
                            'vacation_to_date' => $vacation_single_date[$key],
                        ]);

                    } elseif (!empty($val) && ($val == 'range')) {
                        $product_vacation = ProductVacationAvailability::updateOrCreate([
                            'vendor_id' => $user->id,
                            'product_id' => $d['product']->id,
                        ], [
                            'vendor_id' => $user->id,
                            'product_id' => $d['product']->id,
                            'product_availability_id' => $d['product_availability_id']->id,
                            'vacation_type' => 'range',
                            'vacation_from_date' => $vacation_from_date[$key],
                            'vacation_to_date' => $vacation_to_date[$key]
                        ]);
                    }
                }
            }

            if ($request->booking_product_type == 'monthly_program' || $request->booking_product_type == 'tour_travel' || $request->booking_product_type == 'seminar' || $request->booking_product_type == 'webinar') {
                if (!empty($request->product_availability_id)) {
                    $product_date_range = ProductAvailability::where('id', $request->product_availability_id)->where('product_id', $request->id)->first();
                    $days = carbon::parse($product_date_range->from_date)->diffInDays(carbon::parse($product_date_range->to_date));

                    // $from_date = $product_date_range->from_date;
                    // $to_date = $product_date_range->to_date;

                    // $timing = ProductAvailableSlots::updateOrCreate([
                    //     'product_id' => $request->id
                    // ],[
                    //     'week_day' => $dayNameShort,
                    //     'product_id'    => $d['product']->id,
                    //     'product_availability_id' => $request->product_availability_id,
                    //     'vendor_id'     =>  $user->id,
                    //     'time_sloat'    => $startTime ?? '',
                    //     'time_sloat_end' => $request->end_time ?? $endTime,
                    //     'date'          => $request->date ?? ''
                    // ]);

                    // if($days <= 7){
                    // $data = array();
                    $loop_limit = $days < 7 ? $days : 7;
                    $startTime = $request->start_time;
                    $endTime = $request->end_time;

                    for ($i = 1; $i <= $loop_limit; $i++) {
                        ProductAvailableSlots::updateOrCreate([
                            'product_id' => $request->id,
                            'week_day' => Carbon::parse($product_date_range->from_date)->addDays($i - 1)->dayOfWeekIso,
                        ], [
                            'week_day' => Carbon::parse($product_date_range->from_date)->addDays($i - 1)->dayOfWeekIso,
                            'product_id' => $d['product']->id,
                            'product_availability_id' => $request->product_availability_id,
                            'vendor_id' => $user->id,
                            'time_sloat' => $startTime ?? '',
                            'time_sloat_end' => $request->end_time ?? $endTime,
                            'date' => NULL
                        ]);
                    }

                    if (isset($request->date)) {
                        // $dates = is_array($request->date) ? $request->date : [$request->date];
                        $dates = explode(',', $request->date);

                        if (count($dates) > 0) {
                            foreach ($dates as $date) {
                                // dd($date);
                                ProductAvailableSlots::updateOrCreate([
                                    'product_id' => $request->id,
                                    'date' => $date
                                ], [
                                    'week_day' => Carbon::parse($date)->dayOfWeekIso,
                                    'product_id' => $d['product']->id,
                                    'product_availability_id' => $request->product_availability_id,
                                    'vendor_id' => $user->id,
                                    'time_sloat' => $request->additional_start_time ?? '',
                                    'time_sloat_end' => $request->additional_end_time ?? '',
                                    'date' => $date
                                ]);
                            }
                        }
                    }


                    // if(isset($request->date) && count($request->date) > 0) {
                    //     foreach ($request->date as $date) {
                    //     ProductAvailableSlots::updateOrCreate([
                    //             'product_id'                => $request->id,
                    //             'date'                      => $date
                    //         ],[
                    //             'week_day'                  => Carbon::parse($date)->dayOfWeekIso,
                    //             'product_id'                => $d['product']->id,
                    //             'product_availability_id'   => $request->product_availability_id,
                    //             'vendor_id'                 => $user->id,
                    //             'time_sloat'                => $request->additional_start_time ?? '',
                    //             'time_sloat_end'            => $request->additional_end_time ?? '',
                    //             'date'                      => $date
                    //         ]);
                    //     }
                    // }
                }





                //     $data[] = [
                //         'vendor_id' => $user->id,
                //         'product_id' => $request->id,
                //         'week_day' => $i, 
                //         'product_availability_id' => $request->product_availability_id, 
                //         'time_sloat'    => $request->start_time ?? '',
                //         'time_sloat_end' => $request->end_time ?? '',
                //         'date'          => $request->date ?? ''
                //     ]
                //     + (['id' => count($product_available_id) > 0 ? $product_available_id[$i-1] : NULL]);
                // }  
                // ProductAvailableSlots::upsert($data, ['id','vendor_id','product_id','week_day'],['time_sloat','time_sloat_end']);
                // }

                // while(($from_date < $to_date) && ($count <=7)) {
                //     $data[] = [
                //         'vendor_id' => $user->id,
                //         'product_id' => $request->id,
                //         'week_day' => $from_date->toWeekDayIso, 
                //         'product_availability_id' => $request->product_availability_id, 
                //         'time_sloat'    => $request->start_time[0] ?? '',
                //         'time_sloat_end' => $request->end_time[0] ?? '',
                //         'date'          => NULL
                //     ]
                //     + (['id' => count($product_available_id) > 0 ? $product_available_id[$i-1] : NULL]);
                // }
                // // foreach($product_date_range as )

                // foreach($request->date as $date){
                //     $dayNameShort = Carbon::parse($date)->dayOfWeekIso;

                //     $interval = (int)$request->interval;

                //     $endTime = $request->end_time;
                //     $timing = ProductAvailableSlots::updateOrCreate([
                //         'product_id' => $request->id
                //     ],[
                //         'week_day' => $dayNameShort,
                //         'product_id'    => $d['product']->id,
                //         'product_availability_id' => $request->product_availability_id,
                //         'vendor_id'     =>  $user->id,
                //         'time_sloat'    => $startTime ?? '',
                //         'time_sloat_end' => $request->end_time ?? $endTime,
                //         'date'          => $request->date ?? ''
                //     ]);
                // }
                // dd($dayNameShort);

            }

            if ($request->booking_product_type == 'seminar' || $request->booking_product_type == 'webinar') {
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
                            'status' => $off_days[$i - 1] ?? 0,
                        ];
                    }

                    ProductWeeklyAvailability::upsert($data, ['id'], ['status']);
                }

            }


        }
        if ($request->id) {
            $sussus = ' Updated Successfully';
        } else {
            $sussus = ' Added Successfully';
        }
        return response()->json(['status' => true, 'message' => $sussus, 'product_details' => $d], 200);
    }


    /**
     * store product variants.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function saveVarient($request, $pid)
    {
        try {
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

            $variant_short_description = $request->variant_short_description;
            $variant_long_description = $request->variant_long_description;

            if (!empty($variant_sku)) {
                foreach ($variant_sku as $k => $v) {
                    $product = Product::create([
                        'vendor_id' => $parent_product->vendor_id,
                        'pname' => $parent_product->pname,
                        'product_type' => $parent_product->product_type,
                        'sku_id' => $variant_sku[$k],
                        'cat_id' => $parent_product->cat_id,
                        'cat_id_2' => $parent_product->cat_id_2,
                        'cat_id_3' => $parent_product->cat_id_3,
                        'p_price' => $parent_product->p_price,
                        's_price' => $parent_product->s_price,
                        'return_days' => $parent_product->return_days,
                        'short_description' => $parent_product->short_description,
                        'long_description' => $parent_product->long_description,
                        'in_stock' => $variant_stock[$k],
                        'is_publish' => $parent_product->is_publish,
                        'stock_alert' => $parent_product->stock_alert,
                        'return_policy_desc' => $parent_product->return_policy_desc,
                        // 'return_days'                 => $parent_product->return_days,
                        'booking_product_type' => $parent_product->booking_product_type ?? null,
                        'parent_id' => $parent_product->id,
                    ]);



                    $thumb = [];
                    $i = 0;

                    $updateVariants = [
                        'parent_id' => $pid,
                        'p_id' => $product->id,
                        'variant_id' => $variant[$k], //$variant->variant_id,
                        'variant_value' => $variant[$k], //$variant->id,
                        'variant_sku' => $variant_sku[$k],
                        'variant_price' => $variant_price[$k],
                        'variant_stock' => $variant_stock[$k],
                        'short_description' => $variant_short_description[$k],
                        'long_description' => $variant_long_description[$k],
                    ];

                    $updateVariants['variant_images'] = '["no_image_available.jpg"]';
                    if (isset($request->variant_images[$k]) && $request->variant_images[$k]) {

                        $file = $request->variant_images[$k];
                        if (isset($file) && !empty($file)) {

                            $position = strpos($file, url('products/gallery'));
                            if ($position !== false) {

                                $fileNew = explode(url('products/gallery/'), $file);
                                $updateVariants['variant_images'] = '["' . $fileNew[1] . '"]';
                            } else {

                                if (isset($file) && !empty($file)) {
                                    $name = uniqid() . $file->getClientOriginalName();
                                    $file->move('products/gallery', $name);
                                    $product->gallery_image = $name;
                                    $product->update();
                                    $updateVariants['variant_images'] = '["' . $name . '"]';
                                }
                            }
                        }
                    }

                    $variant_values = json_decode($variant[$k]);
                    $variant_value = [];


                    $products_variants_id = DB::table('products_variants')->insertGetId($updateVariants);

                    if (!empty($variant_values)) {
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
                                'product_id' => $product->id,
                                'parent_id' => $pid,
                                'variant_id' => $products_variants_id,
                                'attribute_id' => $variant_values->attr_id, //$variant->variant_id,
                                'attribute_term_id' => $value, //$variant->id,
                            ]);
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }

        //   return true;
    }


    /**
     * add review api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function review(Request $request)
    {
        $userid = Auth::user()->token()->user_id;
        $User = User::where('id', '=', $userid)->first();
        // $validator = Validator::make($request->all(), [
        //     // 'comment' => 'required',
        //     'product_id' => 'required'
        // ]);

        // if ($validator->fails()) {
        //     return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        // }

        if (!empty($request->product_id)) {
            $product = Product::where('id', $request->product_id)->first();
            $preRated = Reviews::where('user_id', $User->id)->where('product_id', $request->product_id)->exists();
            if ($preRated) {
                return response()->json(['status' => false, 'message' => "Already Rated this product"], 200);
            }
        } else {
            $product = User::where('id', $request->vendor_id)->first();
            $preRated = Reviews::where('user_id', $User->id)->where('vendor_id', $request->vendor_id)->exists();
            if ($preRated) {
                return response()->json(['status' => false, 'message' => "Already Rated this vendor"], 200);
            }
        }

        $feedback = Reviews::create([
            'user_id' => $User->id,
            'comment' => $request->comment,
            'name' => $User->first_name ?? 'User',
            'email' => $User->email,
            'product_id' => $request->product_id,
            'vendor_id' => $request->vendor_id,
            'rating_number' => $request->rating
        ]);

        return response()->json(['status' => true, 'message' => "success", "data" => $feedback], 200);
    }


    /**
     * review list api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function reviewlist(Request $request)
    {
        $reviews = Reviews::where('product_id', '=', $request->product_id)->get();
        $validator = Validator::make($request->all(), [
            'product_id' => 'required'

        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        if (count($reviews) > 0) {
            $count = Reviews::where('product_id', $request->product_id)->count();
            $reviews = Reviews::where('product_id', '=', $request->product_id)->get();
            return response()->json(['status' => true, 'message' => "success", "data" => $reviews, 'reviewCount' => $count], 200);
        } else {
            return response()->json(['status' => false, 'message' => "no reviews"], 200);
        }
    }

    /**
     * to show auth user account details api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function userdetails()
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }

        $user_id = $user->id;
        $data = User::where('id', '=', $user_id)->first();
        // dd($data);
        $userAddress = Address::where('user_id', '=', $user_id)->where('address_type', 'both')->first();
        $userPlanDetails = UserPlanInventory::where('user_id', $user_id)->orderBy('id', 'desc')->first();
        if (!empty($userPlanDetails)) {
            if ($userPlanDetails->status == 'success') {
                $user->subscription_status == 'success';
            } else {
                $user->subscription_status == 'success';
                // $user->subscription_status == 'pending';
            }
        }

        // $country = $userAddress->countryID->sortname;
        // $data->phone_country_code = $country;


        $data->is_vendor = $data->is_vendor == '1' ? true : false;
        $data->name = !empty($data->name) ? $data->name : $data->first_name . ' ' . $data->last_name;

        $data->country_id = $userAddress->country_id ?? '';
        $data->state_id = $userAddress->state_id ?? '';
        $data->city = $userAddress->city_id ?? '';

        // $city_name = City::where('city_id', '=', $data->city)->first();
        // $state_name = State::where('state_id', '=', $data->state_id)->first();
        // $country_name = Country::where('id', '=', $data->country_id)->first();
        $country_code = Country::where('id', '=', $data->country_id)->first();
        // dd($country_code);
        $data['city_name'] = $userAddress->city ?? $city_name->city_name ?? '';
        $data['state_name'] = $userAddress->state ?? $state_name->state_name ?? '';
        $data['country_name'] = $userAddress->country ?? $country_name->name ?? '';
        $data['country_code'] = $country_code->sortname ?? '';
        // $data['city_name'] = $city_name->city_name ?? '';
        // $data['state_name'] =  $state_name->state_name ?? '';
        // $data['country_name'] =  $country_name->name ?? '';

        $data['street_name'] = $userAddress->town ?? '';

        if (!empty($data)) {
            $data->profile_image = !empty($user->profile_image) ? url('user-profile/' . $user->profile_image) : "";
            $data->banner_profile = !empty($user->banner_profile) ? url('images/vendor/settings' . $user->banner_profile) : "";
            $data->store_logo = !empty($user->store_logo) ? url('vendor-shop/' . $user->store_logo) : "";
            $data->store_image = !empty($user->store_image) ? url('vendor-shop/' . $user->store_image) : "";

            return response()->json(['status' => true, 'message' => "success", 'user' => $data], 200);
        } else {

            return response()->json(['status' => true, 'message' => "unsuccess"], 200);
        }
    }

    /**
     * edit user account details api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function edituserdetails(Request $request)
    {
        $userid = Auth::user();
        if (empty($userid)) {
            return response()->json(['status' => false, 'message' => "user not found"], 200);
        }
        $phoneRule = $userid->phone === null ? 'required' : '';

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => $phoneRule,
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        if ($request->password) {
            $pass = Hash::make($request->password);
        }

        $existingUserWithPhone = User::where('phone', $request->phone)
            ->where('id', '!=', $userid->id)
            ->first();

        if ($request->filled('phone')) {
            if ($request->phone !== $userid->phone) {
                if (!empty($existingUserWithPhone)) {
                    return response()->json(['status' => false, 'message' => "This Number is registered for another account"], 200);
                }
                $userid->phone = $request->phone;
                $userid->save();
            }
        }

        $code = Country::where('id', $request->country_id)->first();

        $profileImageOld = Auth::user()->profile_image;
        $imagePath = 'user-profile/';
        $update = [
            'name' => $request->name,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'referral_email' => $request->referral_email ?? '',
            'phone' => $request->phone,
            'country_id' => $request->country_id,
            'state_id' => $request->state_id,
            'profile_image' => $request->hasfile('profile_image') ? Helper::imageUpload($request->file('profile_image'), $imagePath, $profileImageOld) : (isset($profileImageOld) ? $profileImageOld : ''),
            'city' => $request->city_id,
            'street_name' => $request->street_name,
            'country_code' => $code->sortname ?? '',
            'phone_country_code' => $request->phone_country_code
        ];

        User::where('id', $userid->id)->update($update);
        return response()->json(['status' => true, 'message' => "Profile updated successfully."], 200);
    }

    /**
     * to get auth user address api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function myaddress()
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }

        if (!isset($user)) {
            return response()->json(['status' => true, 'message' => "user not found", 'data' => []], 200);
        }

        $user_id = $user->id;
        $newarray = [];
        $billing = Address::where('user_id', $user_id)->whereIn('address_type', ['billing', 'both'])->orderBy('id', 'desc')->get();
        $shipping = Address::where('user_id', $user_id)->whereIn('address_type', ['shipping', 'both'])->orderBy('id', 'desc')->get();
        // dd($billing);
        foreach ($billing as $address) {
            if ($user->default_address == $address->id) {
                $address->is_default = 1;
            } else {
                $address->is_default = 0;
            }
            $address->address = $address->address ?? '';
            $address->address2 = $address->address2 ?? '';
        }

        foreach ($shipping as $address) {
            if ($user->default_address == $address->id) {
                $address->is_default = 1;
            } else {
                $address->is_default = 0;
            }
            $address->address = $address->address ?? '';
            $address->address2 = $address->address2 ?? '';
        }


        $newarray['billing'] = $billing;
        $newarray['shipping'] = $shipping;

        if (count($newarray) > 0) {
            return response()->json(['status' => true, 'message' => "success", 'address' => $newarray], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess", 'address' => []], 200);
        }
    }

    /**
     * add/edit auth user address api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function editaddresses(Request $request)
    // {
    //     if (Auth::guard('api')->check()) {
    //         $user = Auth::guard('api')->user();
    //     }
    //     if (!isset($user)) {
    //         return response()->json(['status' => true, 'message' => "user not found", 'data' => []], 200);
    //     }

    //     $validator = Validator::make($request->all(), [
    //         'address_type'   => 'required',
    //         // 'country'        => 'required',
    //         // 'city'                => 'required',
    //         // 'state'                => 'required',
    //         // 'zip_code'            => 'required',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
    //     }

    //     $country = Country::where('name',$request->country)->first();
    //     $state = State::where('state_name',$request->state)->first();
    //     $city = City::where('city_name',$request->city)->first();
    //     $country_id = null;
    //     $state_id = null;
    //     $city_id = null;
    //     if(!empty($country) || !empty($state) || !empty($city)){
    //         $country_id = $country->id ?? '';
    //         $state_id = $state->state_id ?? '';
    //         $city_id = $city->city_id ?? '';
    //     }

    //     $Address = Address::updateOrCreate([
    //         'id' => $request->id,
    //         'user_id'           => $user->id,
    //         'address_type'      => 'both',
    //     ], [
    //         'user_id'           => $user->id,
    //         'first_name'        => $request->first_name,
    //         'last_name'         => $request->last_name,
    //         'phone'             => $request->phone,
    //         'address2'          => $request->address2,
    //         'alternate_phone'   => $request->alternate_phone,
    //         'address_type'      => $request->address_type,
    //         'address'           => $request->address,
    //         'city'              => $request->city,
    //         'country'           => $request->country,
    //         'state'             => $request->state,
    //         'city_id'           => $city_id,
    //         'country_id'        => $country_id,
    //         'state_id'          => $state_id,
    //         'zip_code'          => $request->zip_code,
    //         'town'          => $request->town,
    //         'email'             => $request->email,
    //         // 'company_name'      => $request->company_name,
    //         'title'             => $request->title,
    //         // 'country_code'      => $country_code,
    //         'phone_country_code' => $request->phone_country_code,
    //         'alter_phone_country_code' => $request->alter_phone_country_code,
    //     ]);

    //     $message = 'Address ' . (isset($request->id) ? 'updated' : 'added') . ' successfully.';

    //     return response()->json(['status' => true, 'message' => $message], 200);
    // }
    public function editaddresses(Request $request)
    {
        try {

            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
            }
            // if (!isset($user)) {
            //     return response()->json(['status' => true, 'message' => "user not found", 'data' => []], 200);
            // }

            $validator = Validator::make($request->all(), [
                'address_type' => 'required',
                // 'country'        => 'required',
                // 'city'                => 'required',
                // 'state'                => 'required',
                // 'zip_code'            => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            }

            $country = Country::where('sortname', $request->country_sort_name)->first();
            $state = State::where('state_name', $request->state)->first();
            if ($request->country_sort_name == 'KW') {
                $city = City::where('arab_city_name', $request->city)->first();
            } else {
                $city = City::where('city_name', $request->city)->first();
            }
            $country_id = null;
            $state_id = null;
            $city_id = null;
            if (!empty($country) || !empty($state) || !empty($city)) {
                $country_id = $country->id ?? '';
                $state_id = $state->state_id ?? '';
                $city_id = $city->city_id ?? '';
            }

            if (!empty($request->device_id)) {
                $Address = GuestUserData::updateOrCreate([
                    'device_id' => $request->device_id,
                    'type' => 'address'
                ], [
                    'device_id' => $request->device_id,
                    'city' => $request->city,
                    'state' => $request->state,
                    'zip_code' => $request->zip_code,
                    'country' => $country->name,
                    'country_id' => $country->id,
                    'type' => 'address'
                ]);
            } else {
                $update_contition = [
                    'id' => $request->id,
                    'user_id' => $user->id,
                ];
                if ($request->type != 'checkout')
                    $update_contition['address_type'] = 'both';


                $Address = Address::updateOrCreate($update_contition, [
                    'user_id' => $user->id,
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'phone' => $request->phone,
                    'address2' => $request->address2,
                    'alternate_phone' => $request->alternate_phone,
                    'address_type' => $request->address_type,
                    'address' => $request->address,
                    'city' => $request->city,
                    'country' => $request->country,
                    'state' => $request->state,
                    'city_id' => $city_id,
                    'country_id' => $country_id,
                    'state_id' => $state_id,
                    'zip_code' => $request->zip_code,
                    'town' => $request->town,
                    // 'is_default'        =>$is_default,
                    'email' => $request->email,
                    // 'company_name'      => $request->company_name,
                    'title' => $request->title,
                    // 'country_code'      => $country_code,
                    'phone_country_code' => $request->phone_country_code,
                    'alter_phone_country_code' => $request->alter_phone_country_code,
                ]);

                if ($Address->address_type == 'Both') {
                    $user->default_address = $Address->id;
                    $user->save();

                    $Address->is_default = 1;
                    $Address->save();
                }
            }
            $message = 'Address ' . (isset($request->id) ? 'updated' : 'added') . ' successfully.';
            $address_id = $Address->id;
            return response()->json(['status' => true, 'message' => $message, 'address_id' => $address_id], 200);
        } catch (\Exception $e) {
            return ResponseBuilder::error($e->getMessage() . ' at line ' . $e->getLine() . ' at file ' . $e->getFile(), $this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }

    /**
     * delete auth user address from address list api by request id.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deleteaddresses(Request $request)
    {
        $address = Address::where('id', $request->id)->first();
        if ($address != null) {
            $address->delete();
            return response()->json(['status' => true, 'message' => 'Address removed successfully'], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'address not found'], 200);
        }
    }

    /**
     * login user by email and password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        // Validate the request input
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
            // 'fcm_token' => 'required', // Uncomment if needed
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => implode(" ", $validator->errors()->all())
            ], 200);
        }

        // Check if the user exists
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Email is incorrect',
                'data' => null
            ], 200);
        }

        // Check if the user is blocked
        if ($user->block == 1) {
            return response()->json([
                'status' => false,
                'message' => 'Your account is blocked by the administrator',
                'data' => null
            ], 200);
        }

        // Attempt to log in the user
        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return response()->json([
                'status' => false,
                'message' => 'Password is incorrect',
                'data' => null
            ], 200);
        }

        $user = Auth::user();

        // Prevent admin access
        if ($user->roles->first()->title == 'Admin') {
            return response()->json([
                'status' => false,
                'message' => 'Cannot access Admin',
                'data' => null
            ], 200);
        }

        // Check if the user's email is verified
        if ($user->is_mobile_verified != 1) {
            return response()->json([
                'status' => false,
                'message' => 'User email is not verified',
                'data' => null
            ], 200);
        }

        // Handle FCM token (if provided)
        if (!empty($request->fcm_token)) {
            $this->handleDeviceToken($request->fcm_token, $user->id);
            $this->addDataToCartAndWishlist($request->fcm_token, $user->id);
        }

        // Generate Bearer Token and Vendor Access URL
        $bearerToken = $user->createToken('API Token');
        $token = $bearerToken->accessToken;

        $vendorAccessURL = $user->roles->contains('id', 3)
            ? url('login-vendor-with-token?token=') . $bearerToken->token->id
            : url('login-customer-with-token?token=') . $bearerToken->token->id;

        // Prepare user data
        $user->profile_image = $user->profile_image ? url($user->profile_image) : "";
        $user->login_method = "manually";
        $user->name = $user->name ?: $user->first_name . ' ' . $user->last_name;
        $user['already_registered'] = true;

        // Return success response
        return response()->json([
            'status' => true,
            'message' => "Your account logged in successfully",
            'token' => $token,
            'user' => $user,
            'vendorAccessURL' => $vendorAccessURL
        ], 200);
    }

    // Handle FCM token logic
    private function handleDeviceToken($fcmToken, $userId)
    {
        $existingToken = UserDeviceToken::where('device_id', $fcmToken)->first();

        if (!$existingToken) {
            UserDeviceToken::create([
                'user_id' => $userId,
                'device_id' => $fcmToken
            ]);
        }
    }


    /**
     * add to cart & wishlist api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addDataToCartAndWishlist($deviceId, $userId)
    {
        $getguestData = GuestUserData::where('device_id', $deviceId)->get();
        foreach ($getguestData as $key => $val) {
            $Product = Product::where('id', $val->product_id)->first();
            if ($val->type == 'wishlist') {
                $exist = Wishlist::where([['user_id', $userId], ['product_id', $val->product_id]])->first();
                if (empty($exist)) {
                    Wishlist::create([
                        'user_id' => $userId,
                        'product_id' => $val->product_id
                    ]);
                    GuestUserData::where('id', $val->id)->delete();
                }
            } elseif ($val->type == 'cart') {
                if ($Product->product_type == 'variants') {
                    $exist = Cart::where([['user_id', $userId], ['product_id', $val->product_id], ['variation', $val->variation]])->first();
                } else {
                    $exist = Cart::where([['user_id', $userId], ['product_id', $val->product_id]])->first();
                }

                if (empty($exist)) {
                    Cart::create([
                        'user_id' => $userId,
                        'product_id' => $val->product_id,
                        'quantity' => $val->quantity,
                        'variation' => !empty($val->variation) ? $val->variation : null,
                        "price" => $val->price,
                        "vendor_id" => $Product->vendor_id
                    ]);
                    GuestUserData::where('id', $val->id)->delete();
                } else {
                    $q = (int) $val->quantity;
                    $quant = $q + $exist->quantity;
                    $price = $quant * $Product->s_price;
                    $cart_added = Cart::where('id', $exist->id)->update([
                        "quantity" => $quant,
                        "price" => $price
                    ]);
                    GuestUserData::where('id', $val->id)->delete();
                }
            }
        }
    }

    /**
     * new user register api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required | unique:users,email,NULL,is_mobile_verified,is_mobile_verified,NULL',
            'password' => 'required|min:8, same:confirm_password',
            // 'confirm_password' => 'required|min:8',
            'referral_email' => 'nullable|exists:users,email',
            // 'phone' => 'required'
        ]);

        if ($validator->fails()) {
            $er = [];
            $i = 0;
            foreach ($validator->errors() as $err) {
                $er[$i++] = $err[0];
                return $err;
            }
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        $usemail = User::where("email", $request->email)->first();

        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        $customer = $stripe->customers->create([
            'description' => 'My First Test Customer (created for API docs)',
            'email' => $request->email,
            'name' => $request->first_name . ' ' . $request->last_name
        ]);
        $customer_id = $customer->id;
        $pro_image = "Admin_Profile.png";
        if (!empty($usemail)) {
            // dd($usemail->phone);
            $checkverify = $usemail->is_mobile_verified;

            $otp = rand(1000, 9999);
            // $userOtpPhone = $this->sendOTP($usemail->phone,$otp,'register');
            // return $userOtpPhone;

            if ($checkverify == '0') {
                $setting = Setting::getAllSettingData();
                $logo = url('images/logo') . '/' . $setting['logo'] ?? '';
                $mail_data1 = Mails::where('msg_category', 'otp-send')->first();


                $configs = [
                    'from_email' => $mail_data1->from_email,
                    "reply_email" => $mail_data1->reply_email,
                    'subject' => $mail_data1->subject,
                    'name' => $mail_data1->name,
                    'message' => str_replace(['{otp}', '{logo}'], [$otp, $logo], $mail_data1->message),
                    // 'message' => str_replace('{otp}',$logo, $otp, $mail_data1->message),
                ];
                // dd($configs);
                Mail::to($request->email)->send(new Mailtemp($configs));
                $userotp = UserOtp::updateOrCreate(
                    [
                        'email' => $request->email,
                    ],
                    [
                        'otp' => $otp,
                    ]
                );
                $usemail->first_name = $request->first_name;
                $usemail->last_name = $request->last_name;
                $usemail->name = $request->name;
                $usemail->email = $request->email;
                $usemail->phone = $request->phone;
                $usemail->phone_country_code = $request->phone_country_code;
                $usemail->referral_email = $request->referral_email ?? '';
                $usemail->dob = $request->dob;
                $usemail->customer_id = $customer_id;
                $usemail->profile_image = isset($request->profile_image) ? $request->profile_image : $pro_image;
                $usemail->save();

                $users = User::where('email', $usemail->referral_email)->first();
                $refer = ReferralUser::create(
                    [
                        'referral_to' => $usemail->id,
                        'referral_by' => $users->id ?? ''
                    ]
                );

                return response()->json(['status' => true, 'message' => "please verify otp"], 200);
            } else {
                return response()->json(['status' => false, 'message' => "Your account with this email already registerd.", 'otp' => ''], 200);
            }
        } else {
            $user = new User;
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->email = $request->email;
            $user->referral_email = $request->referral_email ?? '';
            if ($request->password) {
                $pass = Hash::make($request->password);
                $user->password = $pass;
            }
            // $user->confirm_password = $request->confirm_password;
            $user->name = $request->name;
            $user->phone = $request->phone;
            $user->phone_country_code = $request->phone_country_code;
            $user->dob = $request->dob;
            $user->customer_id = $customer_id;
            $user->profile_image = isset($request->profile_image) ? $request->profile_image : $pro_image;
            $user->save();
            $success['token'] = $user->createToken('API Token')->accessToken;
            $user->roles()->sync(4);

            //save device token
            if (!empty($request->fcm_token)) {
                $existtoken = UserDeviceToken::where('device_id', $request->fcm_token)->first();
                if (!empty($existtoken)) {
                    UserDeviceToken::create([
                        'user_id' => $user->id,
                        'device_id' => $request->fcm_token
                    ]);
                }
            }

            $otp = rand(1000, 9999);
            // $userOtpPhone = $this->sendOTP($user->phone,$otp,'register');
            // return $userOtpPhone;

            $setting = Setting::getAllSettingData();
            $logo = url('images/logo') . '/' . $setting['logo'] ?? '';

            $mail_data1 = Mails::where('msg_category', 'otp-send')->first();
            $configs = [
                'from_email' => $mail_data1->from_email,
                "reply_email" => $mail_data1->reply_email,
                'subject' => $mail_data1->subject,
                'name' => $mail_data1->name,
                'message' => str_replace(['{otp}', '{logo}'], [$otp, $logo], $mail_data1->message),

                // 'message' => str_replace('{otp}',{'logo'}, $otp, $mail_data1->message),
            ];
            // dd($configs);

            Mail::to($request->email)->send(new Mailtemp($configs));

            $userotp = UserOtp::updateOrCreate(
                [
                    'email' => $request->email,
                ],
                [
                    'otp' => $otp,
                ]
            );

            $users = User::where('email', $user->referral_email)->first();

            $refer = ReferralUser::create(
                [
                    'referral_to' => $user->id,
                    'referral_by' => $users->id ?? ''
                ]
            );

            return response()->json(['status' => true, 'message' => "Otp send on your registered email address check in spam", 'otp' => $otp], 200);
        }
    }

    /**
     * verify new user register by email & otp.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function verifyemail_otp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'otp' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())]);
        } else {
            $user = User::where('email', $request->email)->first();
            if (!empty($user)) {
                $u_otp = UserOtp::where('email', $request->email)->first();
                $vrfy_otp = $u_otp->otp;
            } else {
                if (auth('api')->check()) {
                    $user = auth('api')->user();
                    $vendor = VendorProfile::where('user_id', $user->id)->first();
                    if (!empty($vendor)) {
                        $u_otp = UserOtp::where('email', $vendor->business_email)->first();
                        // dd($u_otp);
                        $vrfy_otp = $u_otp->otp;
                        $users = VendorProfile::where('user_id', $user->id)->first();
                    }
                }
            }

            if (isset($vrfy_otp) && $vrfy_otp == $request->otp) {
                $user->is_mobile_verified = 1;
                if ($user->roles->contains('title', 'Vendor')) {
                    $user->is_vendor = 1;
                    if ($request->key != 'forget') {

                        $mail_data = Mails::where('msg_category', 'vendor-signup')->first();
                        $u_otp->delete();
                        $config = [
                            'from_email' => $mail_data->from_email,
                            "reply_email" => $mail_data->reply_email,
                            'subject' => $mail_data->subject,
                            'name' => $mail_data->name,
                            'message' => $mail_data->message,
                        ];

                        Mail::to($request->email)->send(new Mailtemp($config));
                    }
                }
                $user->save();
                if ($user->roles->contains('title', 'User')) {
                    if ($request->key != 'forget') {
                        $setting = Setting::getAllSettingData();
                        $logo = url('images/logo') . '/' . $setting['logo'] ?? '';

                        $mail_data = Mails::where('msg_category', 'signup')->first();
                        $u_otp->delete();
                        $config = [
                            'from_email' => $mail_data->from_email,
                            "reply_email" => $mail_data->reply_email,
                            'subject' => $mail_data->subject,
                            'name' => $mail_data->name,
                            'message' => str_replace('{logo}', $logo, $mail_data->message),
                            // 'message' => $mail_data->message,
                        ];

                        Mail::to($request->email)->send(new Mailtemp($config));
                    }
                }

                $arr1 = array('{user}');
                $arr2 = array($user->first_name);
                $msg = str_replace($arr1, $arr2, trans('notifications.VERIFICATION'));

                Helper::fireBasePushNotification($user->id, 'DIRISE VERIFICATION', $msg);

                if ($user->roles->contains('id', 4)) {
                    $bearor = $user->createToken('API Token');
                    $token = $bearor->accessToken;
                    $vendorAccessURL = url('login-vendor-with-token?token=') . $bearor->token->id;

                    return response()->json(['status' => true, 'message' => "Your account logged in successfully", 'token' => $token, 'user' => $user, 'vendorAccessURL' => $vendorAccessURL], 200);
                } else {
                    return response()->json([
                        'status' => true,
                        'message' => "Otp Verified successfully",
                        'redirect_to' => url('/dashboard/product')
                    ], 200);
                }
            } else {
                return response()->json(['status' => false, 'message' => 'Please Enter valid Otp'], 200);
            }

        }
    }

    /**
     * get auth user wallet balance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function myWallet(Request $request)
    {
        $user = Auth::user();
        $vendor = VendorEarnings::where('vendor_id', Auth::user()->id)->where('payment_status', 'success')->sum('amount');
        $vendorWithdrawl = Withdrow::where('vendor_id', Auth::user()->id)->where('status', true)->sum('amount');
        $list = Withdrow::where('vendor_id', Auth::user()->id)->orderBy('id', 'desc')->get()->map(function ($data) {
            if ($data->status == '0') {
                $status = 'pending';
            }
            if ($data->status == '0') {
                $status = 'pending';
            }
            if ($data->status == '1') {
                $status = 'approved';
            }
            if ($data->status == '2') {
                $status = 'rejected';
            }
            return [
                'id' => $data->id,
                'status' => $status,
                'amount' => number_format($data->amount, 2),
                'date' => date('Y-m-d', strtotime($data->created_at)),
            ];
        });
        $netBalance = number_format(($vendor ?? 0) - ($vendorWithdrawl ?? 0), 2);
        return response()->json(['status' => true, 'message' => 'Success', 'wallet' => $netBalance, 'list' => $list], 200);
    }

    /**
     * resend otp for verification api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function resendOTP(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|exists:users,email',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())]);
            } else {

                if ($request->key == 'forget') {
                    $otp = rand(1000, 9999);

                    // $userOtpPhone = $this->sendOTP($usemail->phone,$otp,'forget');
                    $setting = Setting::getAllSettingData();
                    $logo = url('images/logo') . '/' . $setting['logo'] ?? '';

                    $mail_data = Mails::where('msg_category', 'forget resend otp')->first();
                    $arr1 = array('{logo}');
                    $arr2 = array($logo);
                    $config = [
                        'from_email' => $mail_data->from_email,
                        "reply_email" => $mail_data->reply_email,
                        'subject' => $mail_data->subject,
                        'name' => $mail_data->name,
                        'message' => str_replace('{otp}', '{logo}', $otp, $mail_data->message),

                    ];

                    Mail::to($request->email)->send(new Mailtemp($config));
                    $userotp = UserOtp::updateOrCreate(
                        [
                            'email' => $request->email,
                        ],
                        [
                            'otp' => $otp,
                        ]
                    );

                } else {
                    $otp = rand(1000, 9999);
                    // $userOtpPhone = $this->sendOTP($usemail->phone,$otp,'resend');
                    $setting = Setting::getAllSettingData();
                    $logo = url('images/logo') . '/' . $setting['logo'] ?? '';

                    $mail_data = Mails::where('msg_category', 'resend-otp')->first();
                    $arr1 = array('{logo}');
                    $arr2 = array($logo);
                    $config = [
                        'from_email' => $mail_data->from_email,
                        "reply_email" => $mail_data->reply_email,
                        'subject' => $mail_data->subject,
                        'name' => $mail_data->name,
                        // 'message' => str_replace('{otp}','{logo}', $otp, $mail_data->message),
                        'message' => str_replace(['{otp}', '{logo}'], [$otp, $logo], $mail_data->message),
                    ];

                    Mail::to($request->email)->send(new Mailtemp($config));
                    $userotp = UserOtp::updateOrCreate(
                        [
                            'email' => $request->email,
                        ],
                        [
                            'otp' => $otp,
                        ]
                    );
                }
                return response()->json(['status' => true, 'message' => "OTP successfully sent on mail", 'otp' => $otp], 200);
            }
        } catch (\Exceptions $exception) {

            return response()->json(['status' => false, 'message' => "Error to send Otp"], 200);
        }
    }

    public function sendOTP($phone, $registerOTP, $apiType)
    {
        try {

            $sid = env("TWILIO_SID");
            $token = env("TWILIO_TOKEN");
            $from = env("TWILIO_FROM");
            // $service = env("TWILIO_SERVICE");
            // $phone = '+96560063334';
            if ($apiType == 'register')
                $body = 'This is your OTP to complete your registration:' . $registerOTP;
            if ($apiType == 'vendor_register')
                $body = 'OTP For Complete Your Vendor Registration :' . $registerOTP;
            if ($apiType == 'forget')
                $body = 'This is Your Forget Resend OTP To Complete Your Registration :' . $registerOTP;
            if ($apiType == 'resend')
                $body = 'This is Your Resend OTP To Complete Your Registration :' . $registerOTP;


            $twilio = new Client($sid, $token);
            // $otp = rand(1000, 9999);

            $twilio->messages->create(
                $phone,
                array(
                    'from' => $from,
                    'body' => $body
                    // 'body' => $otp
                )
            );

            // $verification = $twilio->verify->v2->services($service)
            // ->verifications
            // ->create(
            //     $phone,
            //     "sms",
            // );
            return response()->json([
                'status' => true,
                'message' => "OTP successfully send to user registered mobile number",
                'twilio' => $twilio
            ], 200);
        } catch (\Twilio\Exceptions\RestException $exception) {
            // return $exception->getMessage();
            return response()->json(['status' => false, 'message' => "Enterd mobile number is invalid"], 200);
        }
    }

    /**
     * verify otp api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function verifyOTP(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'phone' => 'required',
            'otp' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        try {

            $sid = env("TWILIO_SID");
            $token = env("TWILIO_TOKEN");
            $from = env("TWILIO_FROM");
            $service = env("TWILIO_SERVICE");


            $twilio = new Client($sid, $token);


            $verification_check = $twilio->verify->v2->services($service)
                ->verificationChecks
                ->create(
                    $req->otp, // code
                    ["to" => $req->phone],
                );



            if ($verification_check->status == 'approved') {

                $user = User::where('phone', $req->phone)->update([
                    'is_mobile_verified' => 1
                ]);


                return response()->json([
                    'status' => true,
                    'message' => " Your mobile number verified successfully"
                ], 200);
            } else {

                return response()->json([
                    'status' => false,
                    'message' => " Invalid OTP, Please enter valid OTP or Resend OTP"
                ], 200);
            }
        } catch (\Twilio\Exceptions\RestException $e) {
            // return $e;
            return response()->json(['status' => false, 'message' => " Invalid OTP, Please enter valid OTP or Resend OTP"], 200);
        }
    }

    /**
     * new user register api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function vendorlogin(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'email' => 'required',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'code' => $succcessCode, 'message' => implode("", $validator->errors()->all())], 200);
        }

        $user = User::where('email', '=', $req->email)->first();
        if (Auth::attempt(['email' => request('email'), 'password' => request('password')])) {
            $user = Auth::user();
            $token = auth()->user()->createToken('API Token')->accessToken;
            if ($user->is_approved) {
                return response()->json(['status' => true, 'message' => "Your account logged in successfully", 'token' => $token, 'user' => $user], 200);
            } else {
                return response()->json(['status' => true, 'message' => "Your account not approved"], 200);
            }
        } else {
            return response()->json(['status' => false, 'message' => 'User not registered', 'user' => Null], 200);
        }
    }

    /**
     * new vendor register api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function vendorregister(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'vendor_type' => 'required|in:advertisement,personal,company',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['status' => false,  'message' => $validator->errors()->first()], 200);
    //     }

    //     $user = Auth::guard('api')->user();
    //     if (!isset($user)) {
    //         return response()->json(['status' => true, 'message' => "user not found", 'data' => []], 200);
    //     }
    //     $vendordetail = array(
    //         'store_name' => $request->store_name,
    //         'store_url' => ($request->store_url) ?? '',
    //         'vendor_id' => $user->id,
    //         'store_location' => $request->store_location,
    //     );

    //     $user->store_about_us = $request->store_about_us ?? '';
    //     $user->store_about_me = $request->store_about_me ?? '';
    //     $user->vendor_type = $request->vendor_type ?? '';
    //     $user->name = $request->name ?? null;
    //     $user->first_name = $request->first_name ?? null;
    //     $user->last_name = $request->last_name ?? null;
    //     // $user->email = $request->email ?? null;
    //     $user->store_name = $request->store_name ?? null;
    //     $user->phone = $request->phone ?? null;
    //     $user->country_id = $request->country_id ?? null;
    //     $user->state_id = $request->state_id ?? null;
    //     $user->city = $request->city ?? null;
    //     $user->vendor_publish_status =  $request->vendor_type == 'advertisement' ? 'pending' : 'pending';

    //     $user->save();

    //     VendorProfile::updateOrCreate([
    //         'user_id' => $user->id,
    //         'business_email' => $request->email,
    //         'label1' => $request->label1 ?? null,
    //         'is_complete' => true ?? false,
    //     ]);

    //     $user->roles()->sync(['3']);
    //     if(!empty($request->category_id)){
    //         $categoryData = explode(",",$request->category_id);
    //         $user->VenderCategory()->sync($categoryData);
    //     }
    //     if(!empty($request->sub_category_id)){
    //         $subCategoryData = explode(",",$request->sub_category_id);
    //         $user->VenderSubCategory()->sync($subCategoryData);
    //     }

    //     if ($request->hasfile('store_image')) {
    //         $file = $request->file('store_image');
    //         $input['imagename'] = time() . '.' . $file->getClientOriginalExtension();
    //         $destinationPath = 'vendor-shop';
    //         $img = Img::make($file->getRealPath());
    //         $img->resize(600, 540, function ($constraint) {
    //             $constraint->aspectRatio();
    //             $constraint->upsize();
    //         })->save($destinationPath . '/' . $input['imagename'], 90);

    //         $user->store_image = $input['imagename'];
    //         $user->save();
    //     }
    //     if ($request->hasfile('store_logo')) {
    //         $file = $request->file('store_logo');
    //         $imageName = time() . '.' . $file->getClientOriginalExtension();
    //         $destinationPath = 'vendor-shop';
    //         $img = Img::make($file->getRealPath());
    //         $img->resize(600, 540, function ($constraint) {
    //             $constraint->aspectRatio();
    //             $constraint->upsize();
    //         })->save($destinationPath . '/' . $imageName, 90);
    //         $user->store_logo = $imageName;
    //         $user->save();
    //     }

    //     $vendor_id = $user->id;
    //     foreach ($vendordetail as $key => $value) {
    //         $this->savevalue($vendor_id, $key, $value);
    //     }

    //     // Send OTP

    //     $mail_data1 = Mails::where('msg_category', 'vendor verification otp')->first();

    //     $otp = rand(1000, 9999);
    //     $configs = [
    //         'from_email' => $mail_data1->from_email,
    //         "reply_email" => $mail_data1->reply_email,
    //         'subject' => $mail_data1->subject,
    //         'name' => $mail_data1->name,
    //         'message' => str_replace('{otp}', $otp, $mail_data1->message),
    //     ];

    //     Mail::to($request->email)->send(new Mailtemp($configs));
    //     $userotp = UserOtp::updateOrCreate(
    //         [
    //             'email' => $request->email,
    //         ],
    //         [
    //             'otp' => $otp,
    //         ]
    //     );

    //     return response()->json([
    //         'status' => true,
    //         'message' => "You are successfully registered as a seller , Please check your mail for verify your account.",
    //         'user' => $user,
    //         'otp' => $otp,
    //         'redirect_to' => url('/dashboard/product')
    //     ], 200);
    // }


    public function vendorregister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vendor_type' => 'required|in:advertisement,personal,company',
            'store_name' => 'required',
            'store_email' => 'required|email',
            'store_number' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 200);
        }

        $user = Auth::guard('api')->user();
        if (!isset($user)) {
            return response()->json(['status' => true, 'message' => "user not found", 'data' => []], 200);
        }
        $approval = 0;

        $Setting = Setting::where('name', 'vendor_approval')->first();
        if (!empty($Setting) && $Setting->value == 1) {
            $approval = 1;
        }


        $user->vendor_type = $request->vendor_type ?? '';
        $user->vendor_publish_status = $request->vendor_type == 'advertisement' ? 'pending' : 'pending';
        $user->store_name = $request->store_name ?? '';
        $user->vendor_publish_status = $approval;
        $user->is_vendor = 1;

        $user->save();

        VendorProfile::updateOrCreate([
            'user_id' => $user->id,
        ], [
            'user_id' => $user->id,
            'store_name' => $request->store_name ?? '',
            'business_email' => $request->store_email ?? '',
            'store_number' => $request->store_number ?? '',
            'is_complete' => true ?? false,
        ]);

        $user->roles()->sync(['4', '3']);
        if (!empty($request->category_id)) {
            $categoryData = explode(",", $request->category_id);
            $user->VenderCategory()->sync($categoryData);
        }
        if (!empty($request->sub_category_id)) {
            $subCategoryData = explode(",", $request->sub_category_id);
            $user->VenderSubCategory()->sync($subCategoryData);
        }


        $vendor_available_id = VendorAvailability::where('user_id', $user->id)->pluck('id')->toArray();

        $data = array();

        for ($i = 1; $i <= 7; $i++) {
            $data[] = [
                'user_id' => $user->id,
                'week_day' => $i,
                'start_time' => ($request->start_time[$i - 1] ?? '09:00'),
                'end_time' => ($request->end_time[$i - 1] ?? '17:00'),
                'start_break_time' => ($request->start_break_time[$i - 1] ?? '00:00'),
                'end_break_time' => ($request->end_break_time[$i - 1] ?? '00:00'),
                'status' => ($request->status[$i - 1] ?? 1),
            ]
                + (!empty($vendor_available_id) ? ['id' => $vendor_available_id[$i - 1]] : []);
        }

        VendorAvailability::upsert($data, ['id', 'user_id', 'week_day'], ['start_time', 'end_time', 'start_break_time', 'end_break_time', 'status']);

        $store_timing = VendorAvailability::getStoreAvailabilityByUser($user->id);



        // Send OTP
        $otp = rand(1000, 9999);

        // $userOtpPhone = $this->sendOTP($request->store_number,$otp,'vendor_register');
        $setting = Setting::getAllSettingData();
        $logo = url('images/logo') . '/' . $setting['logo'] ?? '';
        // dd($logo);
        $mail_data1 = Mails::where('msg_category', 'vendor verification otp')->first();
        // $logo = Setting::getAllSettingData();
        // $img = $logo['logo'];

        $configs = [
            'from_email' => $mail_data1->from_email,
            "reply_email" => $mail_data1->reply_email,
            'subject' => $mail_data1->subject,
            'name' => $mail_data1->name,
            // 'message' => str_replace('{otp}','{logo}', $otp, $mail_data1->message),
            'message' => str_replace(['{otp}', '{logo}'], [$otp, $logo], $mail_data1->message),
        ];
        // dd($configs);
        Mail::to($request->store_email)->send(new Mailtemp($configs));
        $userotp = UserOtp::updateOrCreate(
            [
                'email' => $request->store_email,
            ],
            [
                'otp' => $otp,
            ]
        );

        return response()->json([
            'status' => true,
            'message' => "You are successfully registered as a seller Please check in spam for verify your account.",
            'user' => $user,
            'otp' => $otp,
            'redirect_to' => url('/dashboard/product')
        ], 200);
    }

    /**
     * edit vendor details api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function editvendordetails(Request $request)
    {
        $user = Auth::user()->token()->user;
        $userid = $user->id;
        if (empty($userid)) {
            return response()->json(['status' => false, 'message' => "user not found"], 200);
        }

        if ($request->password) {
            $pass = Hash::make($request->password);
        }

        $update = [
            'name' => $request->filled('name') ? $request->name : $user->name,
            'first_name' => $request->filled('first_name') ? $request->first_name : $user->first_name,
            'last_name' => $request->filled('last_name') ? $request->last_name : $user->last_name,
            'phone' => $request->filled('phone') ? $request->phone : $user->phone,
            'phone_country_code' => $request->filled('phone_country_code') ? $request->phone_country_code : $user->phone_country_code,
            'country_code' => $request->filled('country_code') ? $request->country_code : $user->country_code,

            'store_name' => $request->filled('store_name') ? $request->store_name : $user->store_name,
            // 'store_business_id' => $request->filled('store_business_id') ? $request->store_business_id : $user->store_business_id,
            'store_address' => $request->filled('store_address') ? $request->store_address : $user->store_address,
            'store_phone' => $request->filled('store_phone') ? $request->store_phone : $user->store_phone,
            'store_about_us' => $request->filled('store_about_us') ? $request->store_about_us : $user->store_about_us,
            // 'store_about_me'=> $request->filled('store_about_me') ? $request->store_about_me : $user->store_about_me,
            'store_url' => $request->filled('store_url') ? $request->store_url : $user->store_url,
            'country_id' => $request->filled('country_id') ? $request->country_id : $user->country_id,
            'state_id' => $request->filled('state_id') ? $request->state_id : $user->state_id,
            'city' => $request->filled('city') ? $request->city : $user->city,
            'description' => $request->filled('description') ? $request->description : $user->description,
            'vendor_type' => isset($request->vendor_type) ? $request->vendor_type : $user->vendor_type,
            // 'vendor_wallet'   => $request->vendor_wallet,
            'store_banner_desccription' => $request->filled('store_banner_desccription') ? $request->store_banner_desccription : $user->store_banner_desccription
        ];
        // dd($update);

        if (isset($request->password)) {
            $update['password'] = $pass;
        }

        //update base on type
        // if($userid->type == 'store_image'){
        // $home_address = $request->home_address2;

        if ($request->hasfile('store_image')) {
            $file = $request->file('store_image');
            $input['imagename'] = time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = 'vendor-shop';
            $img = Img::make($file->getRealPath());
            $img->resize(600, 540, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($destinationPath . '/' . $input['imagename'], 90);
            $update['store_image'] = $input['imagename'];
        }
        // }


        if (!empty($request->profile)) {
            $img2 = 'data:image/jpeg;base64,' . $request->profile;
            $path = 'user-profile/';
            $image = $this->createImage($img2, $path);
            $update['profile_image'] = $image;
        }
        if (!empty($request->category_id)) {
            $categoryData = explode(",", $request->category_id);
            Auth::user()->VenderCategory()->sync($categoryData);
        }
        if ($request->hasfile('store_logo')) {

            $file1 = $request->file('store_logo');
            $imageName = time() . '11.' . $file1->getClientOriginalExtension();
            $destinationPath = 'vendor-shop';
            $img1 = Img::make($file1->getRealPath());
            $img1->resize(600, 540, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($destinationPath . '/' . $imageName, 90);

            $update['store_logo'] = $imageName;
        }

        if ($request->hasfile('banner_profile')) {

            $file1 = $request->file('banner_profile');
            $imageName = time() . '11.' . $file1->getClientOriginalExtension();
            $destinationPath = 'vendor-shop';
            $img1 = Img::make($file1->getRealPath());
            $img1->resize(600, 540, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($destinationPath . '/' . $imageName, 90);

            $update['banner_profile'] = $imageName;
        }

        if (!empty($request->store_logo)) {
            $thumbnail = Helper::imageThumbnail($request->store_logo, 'images/vendor/thumbnail/', 105, 75);
            $update['store_logo_app'] = $thumbnail;

            $thumbnail_web = Helper::imageThumbnail($request->store_logo, 'images/vendor/thumbnail/', 227, 251);
            $update['store_logo_web'] = $thumbnail_web;
        }

        if (!empty($request->banner_profile)) {
            $thumbnail = Helper::imageThumbnail($request->banner_profile, 'images/vendor/thumbnail/', 335, 151);
            $update['banner_profile_app'] = $thumbnail;

            $thumbnail_web = Helper::imageThumbnail($request->banner_profile, 'images/vendor/thumbnail/', 1440, null);
            $update['banner_profile_web'] = $thumbnail_web;
        }

        $user->update($update);
        // User::where('id', $userid)->update($update);

        $vendorInfo = VendorProfile::where('user_id', $userid)->first();

        $updateInfo = [
            'work_email' => $request->filled('work_email') ? $request->work_email : $vendorInfo->work_email,
            'owner_name' => $request->filled('owner_name') ? $request->owner_name : $vendorInfo->owner_name,
            'company_name' => $request->filled('company_name') ? $request->company_name : $vendorInfo->company_name,
            'ceo_name' => $request->filled('ceo_name') ? $request->ceo_name : $vendorInfo->ceo_name,
            'home_address' => $request->filled('home_address') ? $request->home_address : $vendorInfo->home_address,
            'partners' => $request->filled('partners') ? $request->partners : $vendorInfo->partners,
            'partner_name' => $request->filled('partner_name') ? $request->partner_name : $vendorInfo->partner_name ?? '',
            'work_address' => $request->filled('work_address') ? $request->work_address : $vendorInfo->work_address,
            'business_number' => $request->filled('business_number') ? $request->business_number : $vendorInfo->business_number,
            'tax_number' => $request->filled('tax_number') ? $request->tax_number : $vendorInfo->tax_number,
            'account_number' => $request->filled('account_number') ? $request->account_number : $vendorInfo->account_number,
            'ibn_number' => $request->filled('ibn_number') ? $request->ibn_number : $vendorInfo->ibn_number,
            'bank_name' => $request->filled('bank_name') ? $request->bank_name : $vendorInfo->bank_name,
            'account_holder_name' => $request->filled('account_holder_name') ? $request->account_holder_name : $vendorInfo->account_holder_name,
            'label1' => $request->filled('label1') ? $request->label1 : $vendorInfo->label1 ?? '',
            'label2' => $request->filled('label2') ? $request->label2 : $vendorInfo->label2 ?? '',
            'is_complete' => 'true' ?? 'false',
        ];


        $request->validate([
            'payment_certificate' => 'mimes:jpg,png,pdf,jpeg',
            'commercial_license' => 'mimes:jpg,png,pdf,jpeg',
            'memorandum_of_association' => 'mimes:jpg,png,pdf,jpeg',
            'ministy_of_commerce' => 'mimes:jpg,png,pdf,jpeg',
            'original_civil_information' => 'mimes:jpg,png,pdf,jpeg',
            'signature_approval' => 'mimes:jpg,png,pdf,jpeg',
            'company_bank_account' => 'mimes:jpg,png,pdf,jpeg',
            'id_proof' => 'mimes:jpg,png,pdf,jpeg',
        ]);


        if ($request->hasfile('payment_certificate')) {
            $image = $request->file('payment_certificate');
            $paymentCertificate = time() . '.' . $image->getClientOriginalExtension();
            // $paymentCertificate = time() . '.' .$image->getClientOriginalName();
            $destinationPath = 'vendor-shop';
            $image->move($destinationPath, $paymentCertificate);
            $updateInfo['payment_certificate'] = $paymentCertificate;
        }

        if ($request->hasfile('commercial_license')) {
            $image = $request->file('commercial_license');
            $commercialLicense = time() . '.' . $image->getClientOriginalExtension();
            // $commercialLicense = time() . '.' .$image->getClientOriginalName();
            $destinationPath = 'vendor-shop';
            $image->move($destinationPath, $commercialLicense);
            $updateInfo['commercial_license'] = $commercialLicense;
        }


        if ($request->hasfile('memorandum_of_association')) {
            $image = $request->file('memorandum_of_association');
            $memorandum = time() . '.' . $image->getClientOriginalExtension();
            // $memorandum = time() . '.' .$image->getClientOriginalName();
            $destinationPath = 'vendor-shop';
            $image->move($destinationPath, $memorandum);
            $updateInfo['memorandum_of_association'] = $memorandum;
        }

        if ($request->hasfile('ministy_of_commerce')) {
            $image = $request->file('ministy_of_commerce');
            $ministyCommerce = time() . '.' . $image->getClientOriginalExtension();
            // $ministyCommerce = time() . '.' .$image->getClientOriginalName();
            $destinationPath = 'vendor-shop';
            $image->move($destinationPath, $ministyCommerce);
            $updateInfo['ministy_of_commerce'] = $ministyCommerce;
        }

        if ($request->hasfile('original_civil_information')) {
            $image = $request->file('original_civil_information');
            $civilInformation = time() . '.' . $image->getClientOriginalExtension();
            // $civilInformation = time() . '.' .$image->getClientOriginalName();
            $destinationPath = 'vendor-shop';
            $image->move($destinationPath, $civilInformation);
            $updateInfo['original_civil_information'] = $civilInformation;
        }

        if ($request->hasfile('signature_approval')) {
            $image = $request->file('signature_approval');
            $signatureApproval = time() . '.' . $image->getClientOriginalExtension();
            // $signatureApproval = time() . '.' .$image->getClientOriginalName();
            $destinationPath = 'vendor-shop';
            $image->move($destinationPath, $signatureApproval);
            $updateInfo['signature_approval'] = $signatureApproval;
        }

        if ($request->hasfile('company_bank_account')) {
            $image = $request->file('company_bank_account');
            $bankAccount = time() . '.' . $image->getClientOriginalExtension();
            // $bankAccount = time() . '.' .$image->getClientOriginalName();
            $destinationPath = 'vendor-shop';
            $image->move($destinationPath, $bankAccount);
            $updateInfo['company_bank_account'] = $bankAccount;
        }

        if ($request->hasfile('id_proof')) {
            $image = $request->file('id_proof');
            $bankAccount = time() . '.' . $image->getClientOriginalExtension();
            // $bankAccount = time() . '.' .$image->getClientOriginalName();
            $destinationPath = 'vendor-shop';
            $image->move($destinationPath, $bankAccount);
            $updateInfo['id_proof'] = $bankAccount;
        }
        // dd($updateInfo);
        $vendorInfo->update($updateInfo);
        // VendorProfile::where('user_id', $userid)->update($updateInfo);

        $updateInfos = [
            'vendor_id' => Auth::user()->id,
            'sub_category_id' => $request->sub_category_id,
        ];
        VenderSubcategory::where('vendor_id', $userid)->updateOrCreate($updateInfos);

        return response()->json(['status' => true, 'message' => "Vendor profile updated successfully."], 200);
    }

    // public function editvendordetails(Request $request)
    // {
    //     $userid = Auth::user()->token()->user_id;
    //     if (empty($userid)) {
    //         return response()->json(['status' => false, 'message' => "user not found"], 200);
    //     }

    //     if ($request->password) {
    //         $pass = Hash::make($request->password);
    //     }

    //     $update = [
    //         // 'name'       => $request->name,
    //         // 'first_name' => $request->first_name,
    //         // 'last_name'  => $request->last_name,
    //         // 'phone' => $request->phone,
    //         // 'store_name' => $request->store_name,
    //         // 'store_business_id' => $request->store_business_id,
    //         // 'store_address' => $request->store_address,
    //         // 'store_phone'   => $request->store_phone,
    //         // 'store_about_us'=> $request->store_about_us,
    //         // 'store_about_me'=> $request->store_about_me,
    //         // 'store_url'=> $request->store_url,
    //         // 'country_id'=> $request->country_id,
    //         // 'state_id'=> $request->state_id,
    //         // 'city'=> $request->city,
    //         // 'description'   => $request->description,
    //         // 'vendor_type'   => $request->vendor_type,
    //         // 'vendor_wallet'   => $request->vendor_wallet,
    //         // 'store_banner_desccription' => $request->store_banner_desccription
    //         'store_details'      => $request->store_details,
    //         'vendor_information' => $request->vendor_information,
    //         // 'return_policy'      => $request->return_policy,

    //     ];


    //     if (isset($request->password)) {
    //         $update['password'] = $pass;
    //     }
    //     if ($request->hasfile('store_image')) {
    //         $file = $request->file('store_image');
    //         $input['imagename'] = time() . '.' . $file->getClientOriginalExtension();
    //         $destinationPath = 'vendor-shop';
    //         $img = Img::make($file->getRealPath());
    //         $img->resize(600, 540, function ($constraint) {
    //             $constraint->aspectRatio();
    //             $constraint->upsize();
    //         })->save($destinationPath . '/' . $input['imagename'], 90);
    //         $update['store_image'] =  $input['imagename'];
    //     }


    //     if (!empty($request->profile)) {
    //         $img2 = 'data:image/jpeg;base64,' . $request->profile;
    //         $path = 'user-profile/';
    //         $image = $this->createImage($img2, $path);
    //         $update['profile_image'] = $image;
    //     }
    //     if(!empty($request->category_id)){
    //         $categoryData = explode(",",$request->category_id);
    //         Auth::user()->VenderCategory()->sync($categoryData);
    //     }
    //     if ($request->hasfile('store_logo')) {

    //         $file1 = $request->file('store_logo');
    //         $imageName = time() . '11.' .$file1->getClientOriginalExtension();
    //         $destinationPath = 'vendor-shop';
    //         $img1 = Img::make($file1->getRealPath());
    //         $img1->resize(600, 540, function ($constraint) {
    //             $constraint->aspectRatio();
    //             $constraint->upsize();
    //         })->save($destinationPath . '/' . $imageName, 90);

    //         $update['store_logo'] =  $imageName;
    //     }

    //     if ($request->hasfile('banner_profile')) {

    //         $file1 = $request->file('banner_profile');
    //         $imageName = time() . '11.' .$file1->getClientOriginalExtension();
    //         $destinationPath = 'vendor-shop';
    //         $img1 = Img::make($file1->getRealPath());
    //         $img1->resize(600, 540, function ($constraint) {
    //             $constraint->aspectRatio();
    //             $constraint->upsize();
    //         })->save($destinationPath . '/' . $imageName, 90);

    //         $update['banner_profile'] =  $imageName;
    //     }

    //     if (!empty($request->store_logo)) {
    //         $thumbnail = Helper::imageThumbnail($request->store_logo, 'images/vendor/thumbnail/', 105, 75);
    //         $update['store_logo_app'] = $thumbnail;

    //         $thumbnail_web = Helper::imageThumbnail($request->store_logo, 'images/vendor/thumbnail/', 227, 251);
    //         $update['store_logo_web'] = $thumbnail_web;
    //     }

    //     if (!empty($request->banner_profile)) {
    //         $thumbnail = Helper::imageThumbnail($request->banner_profile, 'images/vendor/thumbnail/', 335, 151);
    //         $update['banner_profile_app'] = $thumbnail;

    //         $thumbnail_web = Helper::imageThumbnail($request->banner_profile, 'images/vendor/thumbnail/',1440 , null);
    //         $update['banner_profile_web'] = $thumbnail_web;
    //     }

    //     User::where('id', $userid)->update($update);

    //     $updateInfo = [
    //         'work_email'   => $request->work_email,
    //         'owner_name'   => $request->owner_name,
    //         'company_name' => $request->company_name,
    //         'ceo_name'     => $request->ceo_name,
    //         'home_address' => $request->home_address,
    //         'partners'     => $request->partners,
    //         'partner_name'     => $request->partner_name,
    //         'work_address' => $request->work_address,
    //         'business_number' => $request->business_number,
    //         'tax_number'   => $request->tax_number,
    //         'account_number'       => $request->account_number,
    //         'ibn_number'   => $request->ibn_number,
    //         'bank_name'    => $request->bank_name,
    //         'account_holder_name' => $request->account_holder_name,
    //         'label1'       => $request->label1,
    //         'label2'       => $request->label2,
    //         'is_complete'  => 'true' ?? 'false',
    //     ];


    //     $request->validate([
    //         'payment_certificate'       => 'mimes:jpg,png,pdf',
    //         'commercial_license'        => 'mimes:jpg,png,pdf',
    //         'memorandum_of_association' => 'mimes:jpg,png,pdf',
    //         'ministy_of_commerce'       => 'mimes:jpg,png,pdf',
    //         'original_civil_information'=> 'mimes:jpg,png,pdf',
    //         'signature_approval'        => 'mimes:jpg,png,pdf',
    //         'company_bank_account'      => 'mimes:jpg,png,pdf',
    //         'id_proof'                  => 'mimes:jpg,png,pdf',
    //     ]);


    //     if ($request->hasfile('payment_certificate')) {
    //         $image = $request->file('payment_certificate');
    //         $paymentCertificate = time() . '.' .$image->getClientOriginalExtension();
    //         // $paymentCertificate = time() . '.' .$image->getClientOriginalName();
    //         $destinationPath = 'vendor-shop';
    //         $image->move($destinationPath, $paymentCertificate);
    //         $updateInfo['payment_certificate'] =  $paymentCertificate;
    //     }

    //     if ($request->hasfile('commercial_license')) {
    //         $image = $request->file('commercial_license');
    //         $commercialLicense = time() . '.' .$image->getClientOriginalExtension();
    //         // $commercialLicense = time() . '.' .$image->getClientOriginalName();
    //         $destinationPath = 'vendor-shop';
    //         $image->move($destinationPath, $commercialLicense);
    //         $updateInfo['commercial_license'] =  $commercialLicense;
    //     }


    //     if ($request->hasfile('memorandum_of_association')) {
    //         $image = $request->file('memorandum_of_association');
    //         $memorandum = time() . '.' .$image->getClientOriginalExtension();
    //         // $memorandum = time() . '.' .$image->getClientOriginalName();
    //         $destinationPath = 'vendor-shop';
    //         $image->move($destinationPath, $memorandum);
    //         $updateInfo['memorandum_of_association'] =  $memorandum;
    //     }

    //     if ($request->hasfile('ministy_of_commerce')) {
    //         $image = $request->file('ministy_of_commerce');
    //         $ministyCommerce = time() . '.' .$image->getClientOriginalExtension();
    //         // $ministyCommerce = time() . '.' .$image->getClientOriginalName();
    //         $destinationPath = 'vendor-shop';
    //         $image->move($destinationPath, $ministyCommerce);
    //         $updateInfo['ministy_of_commerce'] =  $ministyCommerce;
    //     }

    //     if ($request->hasfile('original_civil_information')) {
    //         $image = $request->file('original_civil_information');
    //         $civilInformation = time() . '.' .$image->getClientOriginalExtension();
    //         // $civilInformation = time() . '.' .$image->getClientOriginalName();
    //         $destinationPath = 'vendor-shop';
    //         $image->move($destinationPath, $civilInformation);
    //         $updateInfo['original_civil_information'] =  $civilInformation;
    //     }

    //     if ($request->hasfile('signature_approval')) {
    //         $image = $request->file('signature_approval');
    //         $signatureApproval = time() . '.' .$image->getClientOriginalExtension();
    //         // $signatureApproval = time() . '.' .$image->getClientOriginalName();
    //         $destinationPath = 'vendor-shop';
    //         $image->move($destinationPath, $signatureApproval);
    //         $updateInfo['signature_approval'] =  $signatureApproval;
    //     }

    //     if ($request->hasfile('company_bank_account')) {
    //         $image = $request->file('company_bank_account');
    //         $bankAccount = time() . '.' .$image->getClientOriginalExtension();
    //         // $bankAccount = time() . '.' .$image->getClientOriginalName();
    //         $destinationPath = 'vendor-shop';
    //         $image->move($destinationPath, $bankAccount);
    //         $updateInfo['company_bank_account'] =  $bankAccount;
    //     }

    //     if ($request->hasfile('id_proof')) {
    //         $image = $request->file('id_proof');
    //         $bankAccount = time() . '.' .$image->getClientOriginalExtension();
    //         // $bankAccount = time() . '.' .$image->getClientOriginalName();
    //         $destinationPath = 'vendor-shop';
    //         $image->move($destinationPath, $bankAccount);
    //         $updateInfo['id_proof'] =  $bankAccount;
    //     }
    //     // dd($updateInfo);
    //     VendorProfile::where('user_id', $userid)->update($updateInfo);

    //     $updateInfos = [
    //         'vendor_id'         => Auth::user()->id,
    //         'sub_category_id'   => $request->sub_category_id,
    //     ];
    //     VenderSubcategory::where('vendor_id', $userid)->updateOrCreate($updateInfos);

    //     return response()->json(['status' => true, 'message' => "Vendor profile updated successfully."], 200);
    // }

    public function savevalue($vendor_id, $key, $value = "")
    {

        $name = $key;

        $setting = VendorSetting::updateOrCreate([

            'vendor_id' => $vendor_id,

            'name' => $key,

        ], [

            'value' => $value

        ]);
    }


    /**
     * add wallet in vendor account api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function addWalletAmounty(Request $request)
    // {

    //     if (Auth::guard('api')->check()) {
    //         $user = Auth::guard('api')->user();
    //         $user_id = $user->id;
    //     }

    //     if (!isset($user_id)) {
    //         return response()->json(['status' => false, 'message' => 'user not found'], 200);
    //     }
    //     $validator = Validator::make($request->all(), [
    //         'type' => 'required',
    //         'giftcardcode' => 'required|exists:user_giftcard,gift_card_code'
    //     ]);
    //     if ($validator->fails()) {
    //         $er = [];
    //         $i = 0;
    //         foreach ($validator->errors() as $err) {
    //             $er[$i++] = $err[0];
    //             return $err;
    //         }
    //         return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all()), 'user' => Null], 200);
    //     }
    //     $giftcaradamount = GiftCardUser::where('gift_card_code', $request->giftcardcode)->first();
    //     $alreadyused = GiftCardLog::where('gift_card_code', $request->giftcardcode)->first();
    //     if (!empty($alreadyused)) {
    //         return response()->json(['status' => false, 'message' => "card Already used"], 200);
    //     }
    //     if (!empty($giftcaradamount)) {
    //         $userwallet = User::where('id', $user_id)->first();
    //         if (empty($userwallet)) {
    //             return response()->json(['status' => false, 'message' => "user not found"], 200);
    //         }
    //         $updatewalletamount = $userwallet->user_wallet + $giftcaradamount->gift_card_amount;
    //         User::where('id', $user_id)->update([
    //             'user_wallet' => $updatewalletamount
    //         ]);
    //         GiftCardUser::where('id', $giftcaradamount->id)->update([
    //             'gift_card_amount' => 0
    //         ]);
    //         GiftCardLog::create([
    //             'user_id' => $user_id,
    //             'card_id' => $giftcaradamount->card_id,
    //             'gift_card_code' => $request->giftcardcode,
    //             'gift_card_amount' => $giftcaradamount->gift_card_amount,
    //             'note' => 'gift card redeem to user wallet',
    //         ]);
    //         UserWalletTransection::create([
    //             'user_id' => $user_id,
    //             'amount' => $giftcaradamount->gift_card_amount,
    //             'amount_type' => 'gift card transaction',
    //             'description' => 'Gift Card',
    //             'title' => 'Paid from',
    //             'status' => 'paid'
    //         ]);
    //         return response()->json(['status' => true, 'message' => "gift card amount added successfully"], 200);
    //     } else {
    //         return response()->json(['status' => false, 'message' => "gift card not found"], 200);
    //     }
    // }


    /**
     * social login api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function social(Request $request)
    // {
    //     try {

    //         $validator = Validator::make($request->all(), [
    //             'provider' => 'in:google,apple',
    //             'access_token' => 'required',
    //         ]);
    //         $social_user = Socialite::driver($request->provider)->stateless()->userFromToken($request->input('access_token'));
    //         if (!$social_user) {
    //             throw new Error(Str::replaceArray('?', [$request->provider], __('messages.invalid_social')));
    //         }

    //         $token = Str::random(80);
    //         $account = SocialAccount::where("provider_user_id", $social_user->getId())
    //             ->where("provider", $request->provider)
    //             ->with('user')->first();

    //         if ($account && isset($account->user->id)) {
    //             $user = User::where(["id" => $account->user->id])->first();
    //             $user->api_token = hash('sha256', $token);
    //             $user->device_id = $request->input('device_id') ? $request->input('device_id') : "";
    //             $user->device_token = $request->input('device_token') ? $request->input('device_token') : "";
    //             $user->save();
    //             $user->login_method = "social";
    //             $data = new \stdClass();
    //             $token = $user->createToken(env('APP_NAME'))->accessToken;
    //             // $data = new \stdClass();
    //             // $data->token = $user->createToken(env('APP_NAME'))->accessToken;

    //             if (isset($request->fcm_token)) {
    //                 $this->addDataToCartAndWishlist($request->fcm_token, $user->id);
    //             }

    //             // $mail_data1 = Mails::where('msg_category', 'Signup')->first();

    //             // $configs = [
    //             //     'from_email' => $mail_data1->from_email,
    //             //     "reply_email" => $mail_data1->reply_email,
    //             //     'subject' => $mail_data1->subject,
    //             //     'name' => $mail_data1->name,
    //             //     'message' => $mail_data1->message,
    //             // ];

    //             // Mail::to($user->email)->send(new Mailtemp($configs));

    //             return response()->json(['status' => true, 'message' => 'verify_success','token' => $token, 'user' => $user]);
    //         } else {
    //             // 
    //             $fname = $social_user->getName() ? $social_user->getName() : "Dirise User";
    //             $lname = $social_user->getNickname() ? $social_user->getNickname() : "";
    //             $loginEmail = $social_user->getEmail() ? $social_user->getEmail() : $social_user->getId() . '@' . $request->provider . '.com';
    //             $loginName =  $fname . $lname;
    //             // create new user and social login if user with social id not found.
    //             $user = User::where("email", $loginEmail)->first();
    //             if (!$user) {
    //                 $user = new User;
    //                 $user->first_name = $loginName;
    //                 $user->social_id = $social_user->getId();
    //                 $user->profile_image = $social_user->getAvatar();
    //                 $user->password = Hash::make('social');
    //                 $user->api_token = hash('sha256', $token);
    //                 $user->device_id = $request->input('device_id') ? $request->input('device_id') : "";
    //                 $user->device_token = $request->input('device_token') ? $request->input('device_token') : "";
    //                 $user->new_social_user = 'yes';
    //                 $user->save();

    //                 $em = Str::random(8) . $user->id;
    //                 $user->email = $social_user->getEmail() ? $social_user->getEmail() :  $em . '@dirise.com';;
    //                 $user->save();

    //             }

    //             // Assign User Role
    //             $user->roles()->sync(4);

    //             $social_account = new SocialAccount;
    //             $social_account->provider = $request->provider;
    //             $social_account->provider_user_id = $social_user->getId();
    //             $social_account->user_id = $user->id;
    //             $social_account->save();
    //             // $data = new \stdClass();
    //             // $data->token = $user->createToken(env('APP_NAME'))->accessToken;
    //             $data = new \stdClass();
    //             $token = $user->createToken(env('APP_NAME'))->accessToken;

    //             if (isset($request->fcm_token)) {
    //                 $this->addDataToCartAndWishlist($request->fcm_token, $user->id);
    //             }
    //             $user->login_method = "social";

    //             $mail_data1 = Mails::where('msg_category', 'Signup')->first();

    //             $configs = [
    //                 'from_email' => $mail_data1->from_email,
    //                 "reply_email" => $mail_data1->reply_email,
    //                 'subject' => $mail_data1->subject,
    //                 'name' => $mail_data1->name,
    //                 'message' => $mail_data1->message,
    //             ];

    //             Mail::to($user->email)->send(new Mailtemp($configs));

    //             return response()->json(['status' => true, 'message' => 'Your account logged in successfully', 'token'=>$token, 'user' => $user]);
    //         }
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             "message" => $e->getMessage(),
    //         ], 400);
    //     }
    // }
    public function social(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'provider' => 'in:google,apple',
                'access_token' => 'required',
            ]);

            $social_user = Socialite::driver($request->provider)->stateless()->userFromToken($request->input('access_token'));

            if (!$social_user) {
                throw new Error(Str::replaceArray('?', [$request->provider], __('messages.invalid_social')));
            }

            $token = Str::random(80);
            $account = SocialAccount::where("provider_user_id", $social_user->getId())
                ->where("provider", $request->provider)
                ->with('user')
                ->first();

            if ($account && isset($account->user->id)) {
                $user = User::where(["id" => $account->user->id])->first();
                $user->api_token = hash('sha256', $token);
                $user->device_id = $request->input('device_id') ? $request->input('device_id') : "";
                $user->device_token = $request->input('device_token') ? $request->input('device_token') : "";
                $user->save();
                $user->login_method = "social";
                $data = new \stdClass();
                $token = $user->createToken(env('APP_NAME'))->accessToken;

                if (isset($request->fcm_token)) {
                    $this->addDataToCartAndWishlist($request->fcm_token, $user->id);
                }

                return response()->json(['status' => true, 'message' => 'verify_success', 'token' => $token, 'user' => $user]);
            } else {
                $fname = $social_user->getName() ? $social_user->getName() : "Dirise User";
                $lname = $social_user->getNickname() ? $social_user->getNickname() : "";
                $loginEmail = $social_user->getEmail() ? $social_user->getEmail() : $social_user->getId() . '@' . $request->provider . '.com';
                $loginName = $fname . $lname;

                $user = User::where("email", $loginEmail)->first();

                if (!$user) {
                    $user = new User;
                    $user->first_name = $loginName;
                    $user->social_id = $social_user->getId();
                    $user->profile_image = $social_user->getAvatar();
                    $user->password = Hash::make('social');
                    $user->api_token = hash('sha256', $token);
                    $user->device_id = $request->input('device_id') ? $request->input('device_id') : "";
                    $user->device_token = $request->input('device_token') ? $request->input('device_token') : "";
                    $user->new_social_user = 'yes'; // Marking as new social user
                    $user->save();

                    $em = Str::random(8) . $user->id;
                    $user->email = $social_user->getEmail() ? $social_user->getEmail() : $em . '@dirise.com';
                    $user->save();

                    // Assign User Role
                    $user->roles()->sync(4);
                }

                // Only send signup email if the user is new
                if ($user->new_social_user == 'yes') {
                    $setting = Setting::getAllSettingData();
                    $logo = url('images/logo') . '/' . $setting['logo'] ?? '';
                    $mail_data1 = Mails::where('msg_category', 'signup')->first();

                    $configs = [
                        'from_email' => $mail_data1->from_email,
                        "reply_email" => $mail_data1->reply_email,
                        'subject' => $mail_data1->subject,
                        'name' => $mail_data1->name,
                        'message' => str_replace('{logo}', $logo, $mail_data1->message),
                        // 'message' => $mail_data1->message,
                    ];

                    Mail::to($user->email)->send(new Mailtemp($configs));

                    $user->new_social_user = 'no';
                    $user->save();
                }

                $social_account = new SocialAccount;
                $social_account->provider = $request->provider;
                $social_account->provider_user_id = $social_user->getId();
                $social_account->user_id = $user->id;
                $social_account->save();

                $token = $user->createToken(env('APP_NAME'))->accessToken;

                if (isset($request->fcm_token)) {
                    $this->addDataToCartAndWishlist($request->fcm_token, $user->id);
                }

                $user->login_method = "social";

                return response()->json(['status' => true, 'message' => 'Your account logged in successfully', 'token' => $token, 'user' => $user]);
            }
        } catch (\Exception $e) {
            return response()->json([
                "message" => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * update currency code api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateUserCurrencyCode(Request $request)
    {
        # code...
        $validator = Validator::make($request->all(), [
            'currency' => 'required',
        ]);

        if ($validator->fails()) {
            $er = [];
            $i = 0;
            foreach ($validator->errors() as $err) {
                $er[$i++] = $err[0];
                return $err;
            }
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
            $user->currency = $request->currency;
            $user->save();
            return response()->json(['status' => true, 'message' => 'Currency Updated!'], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'User not valid!'], 200);
        }
    }

    /**
     * change user password api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function changepassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'current_password' => 'required',
            'change_password' => 'required|min:6'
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

        $pass = Hash::make($request->change_password);
        $user = User::where('id', '=', $request->user_id)->first();
        $check_pass = Hash::check($pass, $user->password);

        if ($user->active_status == 'active') {
            if (!empty($user->password)) {
                if (Auth::attempt(['id' => request('user_id'), 'password' => request('current_password')])) {

                    User::where('id', '=', $request->user_id)->update(['password' => $pass, 'new_social_user' => 'no']);

                    return response()->json(['status' => true, 'message' => "Your password changed successfully"], 200);
                } else {
                    return response()->json(['status' => false, 'message' => "Your given Current password is wrong"], 200);
                }
            } else {
                return response()->json(["status" => false, 'message' => "Social Login"], 200);
            }
        } else {
            return response()->json(['status' => false, 'message' => "This account is currently in inactive mode.to active your account mail on  customerservices@office-share.io", 'user' => Null], 200);
        }
    }

    /**
     * send forget otp api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function sendforgetotp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile_email' => 'required'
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
        $user = User::where('email', '=', $request->mobile_email)

            ->orWhere('phone', '=', $request->mobile_email)

            ->first();

        if ($user->active_status == "active") {

            if (!empty($user->email) && $user->remember_token != null) {

                $otp = mt_rand(100000, 999999);

                $userotp = ForgetOtp::create([

                    'user_id' => $user->id,

                    'otp' => $otp,

                ]);
                $sid = env("TWILIO_SID");
                $token = env("TWILIO_TOKEN");
                $from = env("TWILIO_FROM");
                $twilio = new Client($sid, $token);
                $message = $twilio->messages
                    ->create(
                        $user->phone, // to
                        ["body" => $otp . " is your code to reset your password. Don't reply to this message with your code.", "from" => $from]

                    );

                // send mail
                $m = $this->forgetPasswordEmail($user, $otp);
                if ($m['status'] == true) {
                    Mail::to($user->email)->send(new Signup($m));
                }
                return response()->json(['status' => true, 'message' => "otp send succcessfully, check in spam", 'otp' => $userotp], 200);
            } else {
                return response()->json(['status' => false, 'message' => "user not registered or email not verified", 'otp' => null], 200);
            }
        } else {
            return response()->json(['status' => false, 'message' => "The email has already been registred. currently in inactive mode.to active your account mail on  customerservices@office-share.io", 'user' => Null], 200);
        }
    }

    /**
     * verfiy forget otp api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function verifyforgetotp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required',
            'user_id' => 'required'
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
        $userotp = ForgetOtp::where('otp', '=', $request->otp)
            ->where('user_id', '=', $request->user_id)
            ->first();
        if (!empty($userotp)) {
            return response()->json(['status' => true, 'message' => "OTP verified"], 200);
        } else {
            return response()->json(['status' => false, 'message' => "Invalid otp"], 200);
        }
    }

    /**
     * forget password api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function forgetpassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile_email' => 'required',
            'password' => 'required'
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
        $user = User::where('email', '=', $request->mobile_email)
            ->orWhere('phone', '=', $request->mobile_email)
            ->first();

        $hash = Hash::make($request->password);

        if (!empty($user)) {
            if ($user->active_status == 'active') {
                User::where('id', '=', $user->id)
                    ->update([
                        'password' => $hash
                    ]);
                return response()->json(['status' => true, 'message' => "Your Password Updated Successfully", 'user' => $user], 200);
            } else {
                return response()->json(['status' => false, 'message' => "The email has already been registred. currently in inactive mode.to active your account mail on  customerservices@office-share.io", 'user' => Null], 200);
            }
        } else {
            return response()->json(['status' => true, 'message' => "user not found", 'user' => Null], 200);
        }
    }

    /**
     * get user account details api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function myaccount(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'user_id' => 'required'
        ]);

        if ($validator->fails()) {
            return ResponseBuilder::error($validator->errors()->first(), $this->badRequest);
        }

        $user = User::where('id', '=', $request->user_id)->first();
        // return $user;
        if (!empty($user)) {
            return response()->json(['status' => true, 'message' => "success", 'user' => $user], 200);
        } else {
            return response()->json(['status' => false, 'message' => "success", 'user' => Null], 200);
        }
    }

    /**
     * user logout api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        $user = User::where('id', '=', $request->user_id)->first();
        if (!empty($user)) {
            $location = DB::table('user_device_token')
                ->where('user_id', '=', $request->user_id)

                ->where('device_token', '=', $request->firebase_token)
                ->where('device_id', '=', $request->device_id)
                ->delete();
            return response()->json([
                'status' => true,
                'message' => 'Your account logout successfully'

            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'user not found'
            ]);
        }
    }


    public function userforgot_bk(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->all(), 'token' => '']);
        } else {

            $email = $request->email;
            $userData = User::where('email', $email)->get()->first();
            if (!empty($userData)) {
                $token = Str::random(100);
                $name = $userData->first_name;
                $userData->remember_token = $token;
                $userData->save();

                $setting = Setting::getAllSettingData();
                $logo = url('images/logo') . '/' . $setting['logo'] ?? '';
                $mail_data = Mails::where('msg_category', 'Password reset')->first();
                $url = url('/userresetpassword') . '/' . $token;
                if (!empty($email)) {
                    $details = ['email' => $email, 'url' => $url, 'first_name' => $name];
                    $message = str_replace('{{reset_password}}', $url, $mail_data->message);
                    $config = [
                        'from_email' => $mail_data->from_email,
                        "reply_email" => $mail_data->reply_email,
                        'subject' => $mail_data->subject,
                        'name' => $mail_data->name,
                        // 'message' => $message,
                        'message' => str_replace('{logo}', $message),
                    ];

                    Mail::to($request->email)->send(new Mailtemp($config, $details, function ($message) use ($details) {
                        $message->to($details['email'])->subject('Reset Password')->from(env('MAIL_FROM_ADDRESS'));
                    }));
                }
                return response()->json(['token' => $token, 'status' => true, 'message' => 'Reset Password Link Send Your Email', 'url' => $url]);
            } else {
                return response()->json(['status' => false, 'message' => 'Invalid Email']);
            }
        }
    }

    /**
     * user forget otp api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function userforgototp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required | exists:users,email',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        } else {

            $email = $request->email;
            $userData = User::where('email', $email)->first();
            if (!empty($userData)) {

                try {
                    $setting = Setting::getAllSettingData();
                    $logo = url('images/logo') . '/' . $setting['logo'] ?? '';
                    $mail_data1 = Mails::where('msg_category', 'forgot-password-otp')->first();

                    $otp = rand(1000, 9999);
                    $configs = [
                        'from_email' => $mail_data1->from_email,
                        "reply_email" => $mail_data1->reply_email,
                        'subject' => $mail_data1->subject,
                        'name' => $mail_data1->name,
                        'message' => str_replace(['{otp}', '{logo}'], [$otp, $logo], $mail_data1->message),
                        // 'message' => str_replace('{otp}', $otp, $mail_data1->message),
                    ];

                    Mail::to($request->email)->send(new Mailtemp($configs));
                    $userotp = UserOtp::updateOrCreate(
                        [
                            'email' => $request->email,
                        ],
                        [
                            'otp' => $otp,
                        ]
                    );

                    return response()->json([
                        'status' => true,
                        'message' => "OTP successfully send to user email address"
                    ], 200);
                } catch (\Twilio\Exceptions\RestException $exception) {

                    return response()->json([
                        'status' => false,
                        'message' => "enable to send otp"
                    ], 200);
                }
            } else {
                return response()->json(['status' => false, 'message' => 'Invalid User']);
            }
        }
    }

    /**
     * verify foret otp api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function verifyforgototp(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'phone' => 'required',
            'otp' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        try {

            $sid = env("TWILIO_SID");
            $token = env("TWILIO_TOKEN");
            $from = env("TWILIO_FROM");
            $service = env("TWILIO_SERVICE");


            $twilio = new Client($sid, $token);


            $verification_check = $twilio->verify->v2->services($service)
                ->verificationChecks
                ->create(
                    $req->otp, // code
                    ["to" => $req->phone],
                );

            if ($verification_check->status == 'approved') {

                return response()->json([
                    'status' => true,
                    'message' => " Your mobile number verified successfully"
                ], 200);
            } else {

                return response()->json([
                    'status' => false,
                    'message' => " Invalid OTP, Please enter valid OTP or Resend OTP"
                ], 200);
            }
        } catch (\Twilio\Exceptions\RestException $e) {

            return response()->json([
                'status' => false,
                'message' => " Invalid OTP, Please enter valid OTP or Resend OTP"
            ], 200);
        }
    }

    /**
     * user reset password api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function userresetpassword(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $user_id = $user->id;

        $validator = Validator::make($request->all(), [
            'old_password' => 'required|min:6|max:20',
            'new_password' => 'required|min:6|max:20',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()]);
        } else {
            $data = User::where('id', $user_id)->first();
            if (!empty($data)) {
                if (Hash::check($request->old_password, $data->password)) {
                    $data->password = Hash::make($request->new_password);
                    $data->new_social_user = 'no';
                    $data->save();
                    return response()->json(['status' => true, 'message' => 'Your Password has been changed successfully']);
                } else {
                    return response()->json(['status' => false, 'message' => 'Your Old Password does not match']);
                }
            } else {
                return response()->json(['status' => false, 'message' => 'Invalid User']);
            }
        }
    }

    /** 
     * user change password api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function userchangepassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|min:8|max:20',
            'email' => 'required|email',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()]);
        } else {
            $user = User::where('email', $request->email)->first();
            if (!empty($user)) {
                $user->password = Hash::make($request->password);
                $user->new_social_user = 'no';
                $user->save();

                $setting = Setting::getAllSettingData();
                $logo = url('images/logo') . '/' . $setting['logo'] ?? '';
                $mail_data1 = Mails::where('msg_category', 'password change')->first();

                // $otp = rand(1000, 9999);
                $configs = [
                    'from_email' => $mail_data1->from_email,
                    "reply_email" => $mail_data1->reply_email,
                    'subject' => $mail_data1->subject,
                    'name' => $mail_data1->name,
                    'message' => str_replace('{logo}', $logo, $mail_data1->message),

                    // 'message' => ('{logo}', $mail_data1->message),
                    // 'message' => $mail_data1->message,
                ];

                Mail::to($request->email)->send(new Mailtemp($configs));

                return response()->json(['status' => true, 'message' => 'Your Password has been changed successfully']);
            } else {
                return response()->json(['status' => false, 'message' => 'User not found']);
            }
        }
    }

    /**
     * create image api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function createImage($image, $folderPath)
    {
        $name = time() . '.' . $image->getClientOriginalExtension();
        $destinationPath = public_path($folderPath);
        $image->move($destinationPath, $name);
        return $name;
    }

    /**
     * delete already register with auth token api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function delete_user()
    // {
    //     try {
    //         if (Auth::guard('api')->check()) {
    //             $user = Auth::guard('api')->user();
    //             $user_id = $user->id;
    //         }

    //         $user['users']   = User::where('id', $user_id)->first();
    //         $user['product'] =Product::where('vendor_id' , $user_id)->delete();
    //         $user['cart']    = Cart::where('user_id' ,$user_id)->delete();
    //         $user['address'] = Address::where('user_id' ,$user_id)->delete();
    //         $user['international_shipping'] = InternationShippingDetail::where('product_id' ,$getproduct_id->id)->delete();


    //         if (!empty($user)) {
    //             $user->delete();
    //             return response()->json(['status' => true, 'message' => 'User Deleted successfully']);
    //         } else {
    //             return response()->json(['status' => false, 'message' => 'No User Found']);
    //         }
    //     } catch (\Exceptions $e) {
    //         return response()->json(['status' => false, 'message' => $e->getMessage()]);
    //     }
    // }
    public function delete_user()
    {
        try {
            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
                $user_id = $user->id;
            } else {
                return response()->json(['status' => false, 'message' => 'Unauthorized'], 401);
            }

            $products = Product::where('vendor_id', $user_id)->get();
            $productIds = $products->pluck('id')->toArray();
            // dd($productIds);
            InternationShippingDetail::whereIn('product_id', $productIds)->delete();

            $user = User::find($user_id);
            if ($user) {
                $user->delete();
                Product::where('vendor_id', $user_id)->delete();
                Cart::where('user_id', $user_id)->delete();
                Address::where('user_id', $user_id)->delete();

                return response()->json(['status' => true, 'message' => 'User Deleted successfully']);
            } else {
                return response()->json(['status' => false, 'message' => 'No User Found']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }



    /**
     * get vendor information by passing user-id api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getVendorInformation(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();

            $user_id = $user->id;
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        $today = now();

        $userCategory = UserCategory::where('user_id', $request->user_id)->first();
        $category = VenderCategory::where('id', $userCategory->user_vendor_category_id)->first();

        $data = User::where('id', $request->user_id)
            ->select('id', 'store_logo', 'store_image', 'banner_profile', 'store_name', 'email', 'store_url', 'store_phone', 'store_logo_app', 'store_logo_web', 'banner_profile_app', 'banner_profile_web', 'description', 'store_banner_desccription')
            ->first();

        $data['login_user_id'] = $user_id ?? NULL;
        $vendorProfile = VendorProfile::where('user_id', $request->user_id)->select('ceo_name')->first();
        $data->store_name = ($data->store_name) ?? '';
        $data->description = ($data->description) ?? '';
        $data->store_phone = ($data->store_phone) ?? '';
        $data->email = ($data->email) ?? '';
        $data->store_url = ($data->store_url) ?? '';
        $data->store_logo = !empty($data->store_logo) ? url('vendor-shop', $data->store_logo) : '';
        $data->store_image = !empty($data->store_image) ? url('vendor-shop', $data->store_image) : '';
        $data->banner_profile = !empty($data->banner_profile) ? url('vendor-shop', $data->banner_profile) : '';
        $data->store_logo_app = !empty($data->store_logo_app) ? url('images/vendor/thumbnail', $data->store_logo_app) : '';
        $data->store_logo_web = !empty($data->store_logo_web) ? url('images/vendor/thumbnail', $data->store_logo_web) : '';
        $data->banner_profile_app = !empty($data->banner_profile_app) ? url('images/vendor/thumbnail', $data->banner_profile_app) : '';
        $data->banner_profile_web = !empty($data->banner_profile_web) ? url('images/vendor/thumbnail', $data->banner_profile_web) : '';

        $availability = $data->vendor_availability->where('week_day', $today->dayOfWeekIso)->first();

        if (isset($availability->status) && $availability->status == 1) {
            $data->day = isset($availability) ? now()->englishDayOfWeek : '';
            $data->start = isset($availability) ? $availability->start_time : '';
            $data->end = isset($availability) ? $availability->end_time : '';
            $data->start_break_time = isset($availability) ? $availability->start_break_time : '';
            $data->end_break_time = isset($availability) ? $availability->end_break_time : '';
            $data->status = isset($availability) ? $availability->status : '';
        } else {
            $data->day = '';
            $data->start = '';
            $data->end = '';
            $data->start_break_time = '';
            $data->end_break_time = '';
            $data->status = isset($availability) ? $availability->status : '';
        }
        $data->vendor_availability->all();
        $productsCount = DB::table('products')
            ->where('vendor_id', $data->id)
            ->where('parent_id', 0)
            ->where('item_type', '!=', 'job')
            ->where('is_publish', 1)
            ->where('is_complete', 1)
            ->where('in_stock', '!=', 0)
            ->count();

        $temp = VendorSetting::where('vendor_id', $data->id)->pluck('value', 'name');
        $this->response->instagram = $temp['instagram'] ?? '';
        $this->response->facebook = $temp['facebook'] ?? '';
        $this->response->youtube = $temp['youtube'] ?? '';
        $this->response->twitter = $temp['twitter'] ?? '';
        $this->response->pinterest = $temp['pinterest'] ?? '';
        $this->response->linkedin = $temp['linkedin'] ?? '';
        $this->response->snapchat = $temp['snapchat'] ?? '';
        $this->response->tiktok = $temp['tiktok'] ?? '';
        $this->response->threads = $temp['threads'] ?? '';

        if (!empty($data)) {
            return response()->json(['status' => true, 'message' => "success", 'user' => $data, 'vendor_profile' => $vendorProfile, 'social_links' => $this->response, 'product_count' => $productsCount, 'vendor_category' => $category->name, 'vendor_category_arab' => $category->arab_name ?? ''], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess"], 200);
        }
    }

    /**
     * get auth vendor details api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function vendordetails()
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $user_id = $user->id;
        $data = User::where('id', $user_id)->first();

        // $user_country_code = $data->country_id;
        $country_sortname = Country::where('id', $data->country_id)->first();
        // dd($country_sortname);
        $country_code = Address::where('user_id', $user_id)->where('address_type', '=', 'both')->first();
        $country = $country_code->countryID->sortname ?? $country_sortname->sortname;

        $data->country_code = $country;

        if (!isset($data->VendorProfile) || empty($data->VendorProfile)) {
            return response()->json(['status' => true, 'message' => "You are not a vendor"], 200);
        }

        if (!empty($data->active_plan_id)) {
            $subscription = UserPlanInventory::where('user_id', $user_id)->orderBy('id', 'desc')->first();
            if (!empty($subscription)) {
                $data->subscription_status = $subscription->status;
                $data->save();
            } else {
                $data->subscription_status = 'success';
                // $data->subscription_status = 'pending';
            }
        }

        $data->vendor_category = $data->VenderCategory->pluck('name')[0] ?? '';
        $data->sub_category = $data->vendorSub->id ?? '';
        // $data->vendor_type = $data->venderPlan->business_type ?? 'Payment Not Done';
        if ($data->vendor_type == 'advertisement') {
            $vendorType = 'Showcasing Cloud Space';
        } elseif ($data->vendor_type == 'personal') {
            $vendorType = 'Cloud Office Space';
        } else {
            $vendorType = 'Enterprise Cloud Space';
        }
        $data->vendor_type = $vendorType;
        // $user->vendor_type = $data->venderPlan->business_type ?? '';
        $data->store_logo = !empty($data->store_logo) ? url('vendor-shop', $data->store_logo) : '';
        $data->store_image = !empty($data->store_image) ? url('vendor-shop', $data->store_image) : '';
        $data->banner_profile = !empty($data->banner_profile) ? url('vendor-shop', $data->banner_profile) : '';


        $data->store_logo_app = !empty($data->store_logo_app) ? url('images/vendor/thumbnail', $data->store_logo_app) : '';
        $data->store_logo_web = !empty($data->store_logo_web) ? url('images/vendor/thumbnail', $data->store_logo_web) : '';
        $data->banner_profile_app = !empty($data->banner_profile_app) ? url('images/vendor/thumbnail', $data->banner_profile_app) : '';
        $data->banner_profile_web = !empty($data->banner_profile_web) ? url('images/vendor/thumbnail', $data->banner_profile_web) : '';


        $data->VendorProfile->memorandum_of_association = !empty($data->VendorProfile->memorandum_of_association) ? url('vendor-shop', $data->VendorProfile->memorandum_of_association) : '';
        $data->VendorProfile->commercial_license = !empty($data->VendorProfile->commercial_license) ? url('vendor-shop', $data->VendorProfile->commercial_license) : '';
        $data->VendorProfile->payment_certificate = !empty($data->VendorProfile->payment_certificate) ? url('vendor-shop', $data->VendorProfile->payment_certificate) : '';
        $data->VendorProfile->ministy_of_commerce = !empty($data->VendorProfile->ministy_of_commerce) ? url('vendor-shop', $data->VendorProfile->ministy_of_commerce) : '';
        $data->VendorProfile->original_civil_information = !empty($data->VendorProfile->original_civil_information) ? url('vendor-shop', $data->VendorProfile->original_civil_information) : '';
        $data->VendorProfile->signature_approval = !empty($data->VendorProfile->signature_approval) ? url('vendor-shop', $data->VendorProfile->signature_approval) : '';
        $data->VendorProfile->company_bank_account = !empty($data->VendorProfile->company_bank_account) ? url('vendor-shop', $data->VendorProfile->company_bank_account) : '';
        $data->VendorProfile->id_proof = !empty($data->VendorProfile->id_proof) ? url('vendor-shop', $data->VendorProfile->id_proof) : '';
        if (!empty($data)) {
            $data->profile_image = !empty($user->profile_image) ? url($user->profile_image) : "";

            return response()->json(['status' => true, 'message' => "success", 'user' => $data], 200);
        } else {
            return response()->json(['status' => true, 'message' => "unsuccess"], 200);
        }
    }

    public function defaultAddress()
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $user_id = $user->id;
        $data = User::where('id', $user_id)->select('default_address')->first();
        $defaultAddress = Address::where('id', $data->default_address)->first();
        if (!empty($defaultAddress)) {
            return response()->json(['status' => true, 'message' => "success", 'default_address' => $defaultAddress], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess"], 200);
        }
    }

    public function addUserCurrentAddrss(Request $request)
    {
        try {
            $user = $this->lookForPoints($request->zip_code);
            if ($user && isset($user['formatted_address'])) {
                $currentAddress = $user['formatted_address'];
                $parts = explode(',', $currentAddress);
                // $parts = collect(explode(',', $currentAddress));

                // $partsLength = $parts->count();

                $city = trim($parts[0]);
                $state = trim($parts[1]);
                $country = trim($parts[2]);

                $stateZip = explode(' ', $state);

                $countryId = Country::where('name', $country)->pluck('id')->first();

                if (!empty($request->device_id)) {
                    $data = GuestUserData::updateOrCreate([
                        'device_id' => $request->device_id
                    ], [
                        'device_id' => $request->device_id,
                        'city' => $city,
                        'state' => $stateZip[0],
                        'zip_code' => $stateZip[1],
                        'country' => $country,
                        'country_id' => $countryId
                    ]);
                }

                $response = [
                    'city' => $city,
                    'state' => $stateZip[0],
                    'zip_code' => $stateZip[1],
                    'country' => $country,
                    'country_id' => $countryId
                ];

                return ResponseBuilder::success('Current Location', $this->success, $response);
            } else {
                return ResponseBuilder::error('Location not found', $this->badRequest);
            }

        } catch (\Exception $e) {
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }

    // public function createSlots(Request $request)
    // {
    //     try {
    //         $user = auth()->guard('api')->user();

    //         $dateString = $request->todayDate;
    //         $currentDate = Carbon::parse($dateString);

    //         $product_available = ProductAvailability::where('vendor_id', $user->id)
    //             ->where('product_id', $request->product_id)
    //             ->first();

    //         if (!isset($product_available)) {
    //             return ResponseBuilder::error('Product not found', $this->notFound);
    //         }
    //         $product_available->update(['interval'=>$request->interval, 'interval_type'=>$request->interval_type, 'preparation_block_time'=>$request->preparation_block_time, 'preparation_block_time_type'=>$request->preparation_block_time_type, 'recovery_block_time'=>$request->recovery_block_time, 'recovery_block_time_type'=>$request->recovery_block_time_type]);
    //         $date = ProductAvailability::where('product_id', $request->product_id)
    //             ->whereDate('from_date', '<=', $currentDate)
    //             ->whereDate('to_date', '>=', $currentDate)
    //             ->get();


    //         $vacationDate = ProductVacationAvailability::where('vendor_id', $user->id)
    //             ->where('product_id', $request->product_id)
    //             ->whereDate('vacation_from_date', '<=', $currentDate)
    //             ->whereDate('vacation_to_date', '>=', $currentDate)
    //             ->exists();

    //         if ($vacationDate) {
    //             return ResponseBuilder::success('Slots not available', $this->success, $currentDate);
    //         } else {
    //             $dayOfWeek = (int)$currentDate->format('N');

    //             $productWeekAvailability = ProductWeeklyAvailability::where('user_id', $user->id)
    //                 ->where('product_id', $request->product_id)
    //                 ->where('week_day', $dayOfWeek)
    //                 ->where('status', 1)
    //                 ->first();

    //             if (!$productWeekAvailability) {
    //                 return ResponseBuilder::error('Product not available for today', $this->notFound);
    //             } else {
    //                 $timeSlots = [];
    //                 if($request->interval_type == 'hours'){
    //                     $interval = $request->interval * 60;    
    //                 }else{
    //                     $interval = $request->interval;
    //                 }

    //                 $interval_type = $request->interval_type;
    //                 $startTime = $productWeekAvailability->start_time;
    //                 $endTime = $productWeekAvailability->end_time;
    //                 $startBreakTime = $productWeekAvailability->start_break_time;
    //                 $endBreakTime = $productWeekAvailability->end_break_time;

    //                 if($product_available->recovery_block_time_type == 'hours'){
    //                     $recovery_block_time = !empty($product_available->recovery_block_time) ? $product_available->recovery_block_time * 60 : 0;
    //                 }else{
    //                     $recovery_block_time = $product_available->recovery_block_time ?? 0;
    //                 }
    //                 $slotEndingTime = date('H:i:s', strtotime('+' . $interval . ' minutes', strtotime(isset($slotStartTime) ? $slotStartTime : $startTime)));
    //                 $afterBreakCount = 1;

    //                 while ((strtotime($startTime) < strtotime($endTime)) && (strtotime($slotEndingTime) <= strtotime($endTime))) {
    //                     $slotStartTime = isset($slotStartTime) ? date('H:i:s', strtotime('+' . $recovery_block_time . ' minutes', strtotime($slotEndingTime))) : $startTime;
    //                     $slotEndingTime = date('H:i:s', strtotime('+' . $interval . ' minutes', strtotime($slotStartTime)));
    //                     // if((strtotime($slotEndingTime) >= strtotime($startBreakTime)) && (strtotime($slotStartTime) <= strtotime($startBreakTime)) && (strtotime($slotEndingTime) <= strtotime($endTime))) {
    //                     if((strtotime($slotEndingTime) <= strtotime($startBreakTime)) && (strtotime($slotStartTime) < strtotime($startBreakTime)) && (strtotime($slotEndingTime) <= strtotime($endTime))) {
    //                         // dd($startBreakTime);
    //                         $timeSlots[] = [
    //                             'product_id' => $request->product_id,
    //                             'week_day' => $dayOfWeek,
    //                             'product_availability_id' => $product_available->id,
    //                             'vendor_id' => Auth::user()->id,
    //                             'time_sloat' => $slotStartTime,
    //                             'time_sloat_end' => $slotEndingTime,
    //                         ];

    //                     }
    //                     if((strtotime($slotEndingTime) > strtotime($endBreakTime)) && (strtotime($slotStartTime) >= strtotime($endBreakTime)) && (strtotime($slotEndingTime) <= strtotime($endTime))) {
    //                         if($afterBreakCount == 1) {
    //                             $slotStartTime = $endBreakTime;
    //                             $slotEndingTime = date('H:i:s', strtotime('+' . $interval . ' minutes', strtotime($slotStartTime)));
    //                         }
    //                         $afterBreakCount++;

    //                         $timeSlots[] = [
    //                             'product_id' => $request->product_id,
    //                             'week_day' => $dayOfWeek,
    //                             'product_availability_id' => $product_available->id,
    //                             'vendor_id' => Auth::user()->id,
    //                             'time_sloat' => $slotStartTime,
    //                             'time_sloat_end' => $slotEndingTime,
    //                         ];
    //                     }
    //                 }

    //                 if (!empty($timeSlots)) {
    //                     ProductAvailableSlots::insert($timeSlots);
    //                 }

    //                 return ResponseBuilder::success('Time slots created successfully', $this->success,$timeSlots);
    //             }
    //         }
    //     } catch (\Exception $e) {
    //         // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
    //         return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
    //     }
    // }

    public function createSlots(Request $request)
    {
        try {
            $user = auth()->guard('api')->user();

            $product_available = ProductAvailability::where('vendor_id', $user->id)
                ->where('product_id', $request->product_id)
                ->first();

            if (!isset($product_available)) {
                return ResponseBuilder::error('Product not found', $this->notFound);
            }
            $product_available->update(['interval' => $request->interval, 'interval_type' => $request->interval_type, 'preparation_block_time' => $request->preparation_block_time, 'preparation_block_time_type' => $request->preparation_block_time_type, 'recovery_block_time' => $request->recovery_block_time, 'recovery_block_time_type' => $request->recovery_block_time_type]);

            $vacations = ProductVacationAvailability::where('product_id', $request->product_id)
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
                    ->where('product_id', $request->product_id)
                    ->where('week_day', $dayOfWeek)
                    ->where('status', 1)
                    ->first();

                if ($productWeekAvailability) {
                    // $timeSlots = [];
                    $interval = $request->interval;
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
                        if ((isset($startBreakTime)) || (isset($endBreakTime))) {
                            if ((strtotime($slotEndingTime) <= strtotime($startBreakTime)) && (strtotime($slotStartTime) < strtotime($startBreakTime)) && (strtotime($slotEndingTime) <= strtotime($endTime))) {
                                $timeSlots[] = [
                                    'product_id' => $request->product_id,
                                    'week_day' => $dayOfWeek,
                                    'product_availability_id' => $product_available->id,
                                    'vendor_id' => Auth::user()->id,
                                    'time_sloat' => $slotStartTime,
                                    'time_sloat_end' => $slotEndingTime,
                                ];

                            }
                            if ((strtotime($slotEndingTime) > strtotime($endBreakTime)) && (strtotime($slotStartTime) >= strtotime($endBreakTime)) && (strtotime($slotEndingTime) <= strtotime($endTime))) {
                                if ($afterBreakCount == 1) {
                                    $slotStartTime = $endBreakTime;
                                    $slotEndingTime = date('H:i:s', strtotime('+' . $interval . ' minutes', strtotime($slotStartTime)));
                                }
                                $afterBreakCount++;

                                $timeSlots[] = [
                                    'product_id' => $request->product_id,
                                    'week_day' => $dayOfWeek,
                                    'product_availability_id' => $product_available->id,
                                    'vendor_id' => Auth::user()->id,
                                    'time_sloat' => $slotStartTime,
                                    'time_sloat_end' => $slotEndingTime,
                                ];
                            }
                        } elseif (strtotime($slotEndingTime) <= strtotime($endTime)) {
                            $timeSlots[] = [
                                'product_id' => $request->product_id,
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

            return ResponseBuilder::success('Time slots created successfully', $this->success, $timeSlots);
        } catch (\Exception $e) {
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }

    public function productWeeklyAvailable(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();

            $product_available_id = ProductWeeklyAvailability::where('user_id', $user->id)->where('product_id', $request->product_id)->pluck('id')->toArray();

            $data = array();

            for ($i = 1; $i <= 7; $i++) {
                $data[] = [
                    'user_id' => $user->id,
                    'product_id' => $request->product_id,
                    'week_day' => $request->week_day[$i - 1],
                    'start_time' => ($request->start_time[$i - 1] > 0) ? $request->start_time[$i - 1] : '09:00',
                    'end_time' => ($request->end_time[$i - 1] > 0) ? $request->end_time[$i - 1] : '17:00',
                    'start_break_time' => ($request->start_break_time[$i - 1] > 0) ? $request->start_break_time[$i - 1] : '09:00',
                    'end_break_time' => ($request->end_break_time[$i - 1] > 0) ? $request->end_break_time[$i - 1] : '17:00',
                    'status' => ($request->status[$i - 1] > 0) ? $request->status[$i - 1] : 0,
                ]
                    + (['id' => count($product_available_id) > 0 ? $product_available_id[$i - 1] : NULL]);
            }
            ProductWeeklyAvailability::upsert($data, ['id', 'user_id', 'product_id', 'week_day'], ['start_time', 'end_time', 'start_break_time', 'end_break_time', 'status']);
            // return ResponseBuilder::success('testtttt', $this->success, $result);

            $product_timing = ProductWeeklyAvailability::getProductAvailabilityByUser($user->id, $request->product_id);
            // $product_timing = ProductWeeklyAvailability::getProductAvailabilityByUser($user->id, $request->product_id)->toArray();
            $this->response = new ProductWeeklyAvailabilityCollection($product_timing);

            return ResponseBuilder::success(trans('global.PRODUCT_AVAILABILTIY_SAVE'), $this->success, $this->response);

        } catch (\Exception $e) {
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }

    public function productWeeklyTiming(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();

            $storeTiming = ProductWeeklyAvailability::getProductAvailabilityByUser($user->id, $request->product_id);

            $this->response = new ProductWeeklyAvailabilityCollection($storeTiming);

            return ResponseBuilder::success(trans('global.PRODUCT_AVAILABILTIY'), $this->success, $this->response);

        } catch (\Exception $e) {
            // return ResponseBuilder::error($e->getMessage(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }

    public function productPerDaySlot(Request $request)
    {
        try {
            // $user = Auth::guard('api')->user();

            // Validate the request data
            $validator = Validator::make($request->all(), [
                'product_id' => 'required',
                'date' => 'required|date_format:Y-m-d', // Ensure date is provided and in the correct format
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            }

            $currentDate = \Carbon\Carbon::parse($request->date);
            $dayOfWeek = $currentDate->format('N');
            $productSlots = ProductAvailableSlots::where('product_id', $request->product_id)
                ->where('week_day', $dayOfWeek)
                ->get();

            if ($productSlots->isNotEmpty()) {
                $this->respones = new ProductSlotCollection($productSlots);
                return ResponseBuilder::successMessage('Available Slots', $this->success, $this->respones);
            } else {
                return ResponseBuilder::error('No slots available for the given day', $this->badRequest);
            }
        } catch (\Exception $e) {
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }


    // public function productPerDaySlot(Request $request){
    //     try{
    //         $user = Auth::guard('api')->user();

    //         $validator = Validator::make($request->all(), [
    //             'product_id' => 'required',
    //             // 'week_day' => 'required',
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
    //         } 
    //         $currentDate = $request->date;
    //         // dd($currentDate);
    //         $dayOfWeek = (int)$currentDate->format('N');

    //         $productSlots = ProductAvailableSlots::where('vendor_id',$user->id)
    //         ->where('product_id',$request->product_id)
    //         ->where('week_day',$dayOfWeek)
    //         ->get();

    //         if(!empty($productSlots)){
    //             $this->respones = new ProductSlotCollection($productSlots);
    //             return ResponseBuilder::successMessage('Available Slots', $this->success, $this->respones);
    //         }else{
    //             return ResponseBuilder::error('Invalid Product Id',$this->badRequest);
    //         }
    //         return ResponseBuilder::successMessage('Available Slots', $this->success, 'data');
    //     }catch(\Exception $e){
    //         // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
    //         return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
    //     }
    // }


    public function webinarCreateSlots(Request $request)
    {
        try {
            $user = auth()->guard('api')->user();

            $dateString = $request->date;
            $currentDate = Carbon::parse($dateString)->format('Y-m-d');
            $product_available = ProductAvailability::where('vendor_id', $user->id)
                ->where('product_id', $request->product_id)
                ->first();

            if (!empty($product_available)) {
                $date = ProductAvailability::where('product_id', $request->product_id)
                    ->whereDate('from_date', '<=', $currentDate)
                    ->whereDate('to_date', '>=', $currentDate)
                    ->get();

                $startTime = $request->input('start_time');
                $endTime = $request->input('end_time');

                $start = Carbon::parse($startTime);
                $end = Carbon::parse($endTime);

                $slot = $start->format('H:i') . ' - ' . $end->format('H:i');

                return ResponseBuilder::success('Time slots created successfully', $this->success, $slot);
            } else {
                return ResponseBuilder::error('Product not found', $this->notFound);
            }

        } catch (\Exception $e) {
            // return $e;
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }

    public function addMultipleProduct(Request $request)
    {
        try {
            $user = auth()->guard('api')->user();

            $validator = Validator::make($request->all(), [
                'csv_file' => 'required|file|mimes:csv,txt,excel,xlsx|max:5120',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            }

            if ($request->csv_file) {
                $file = $request->csv_file;
                $extension = $file->extension();
                $destinationPath = 'product/csv-file';
                $name = time() . '-' . $file->getClientOriginalName();
                $file->move($destinationPath, $name);

                VendorProductFiles::create([
                    'vendor_id' => $user->id,
                    'csv_file' => $name,
                ]);
            }

            return ResponseBuilder::success('File Uploaded Successfully', $this->success, $name);

        } catch (\Exception $e) {
            // return $e->getMessage();
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }

    public function getSampleCSVFile()
    {
        try {
            $user = auth()->guard('api')->user();

            $csv_file = url('csv/sample-csv.xlsx');

            return ResponseBuilder::success('Sample CSV', $this->success, ['csv_file' => $csv_file]);
        } catch (\Exception $e) {
            return ResponseBuilder::error('An error occurred while fetching the sample CSV file.', 500);
        }
    }

    public function vendorVerification(Request $request)
    {
        try {
            $user = auth()->guard('api')->user();

            $validator = Validator::make($request->all(), [
                'verification_type' => 'required',
                'verification_date' => 'required_if:verification_type,meeting',
                'verification_schedule' => 'required_if:verification_type,calling',
                'verification_mode_type' => 'required_if:verification_type,meeting,calling|in:email,phone',
                'verification_mode' => 'required_if:verification_type,meeting,calling',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            }

            $vendorVerfication = VendorProfile::where('user_id', $user->id)->update([
                'verification_type' => $request->verification_type,
                'verification_date' => $request->verification_date,
                'verification_schedule' => $request->verification_schedule,
                'verification_mode_type' => $request->verification_mode_type,
                'verification_mode' => $request->verification_mode,
            ]);

            return ResponseBuilder::successMessage('Verification Scheduled Successfully', $this->success);
        } catch (\Exception $e) {
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }



}