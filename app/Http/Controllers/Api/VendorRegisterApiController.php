<?php

namespace App\Http\Controllers\Api;

use App\Notifications\PasswordResetRequest;
use App\Helper\Helper;
// use App\Helper\ResponseBuilder;
use App\Helper\ResponseBuilder;
use App\Notifications\PasswordResetSuccess;
use App\PasswordReset as AppPasswordReset;
use App\Http\Resources\Admin\ProductCollection;
use App\Http\Resources\Admin\VendorPlanCollection;
use App\Http\Resources\Admin\ReturnPolicyResource;
use App\Http\Resources\Admin\ProductWeeklyAvailabilityCollection;
use App\Http\Resources\Admin\ProductVacationAvailabilityCollection;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Storage;
use App\Models\UserWalletTransection;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Notifications\UserRegister;
use App\Models\UserDeviceToken;
use DrewM\MailChimp\MailChimp;
use App\Models\VendorSetting;
use App\Models\ProductVacationAvailability;
use App\Models\PasswordReset;
use App\Models\ProductAttribute;
use App\Models\UserCategory;
use App\Models\SocialAccount;
use App\Models\GuestUserData;
use Illuminate\Http\Request;
use App\Models\GiftCardUser;
use App\Newsletter as Chimp;
use App\Models\GiftCardLog;
use App\Models\VendorProfile;
use App\Models\VenderCategory;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\ProductVariants;
use App\Models\InternationShippingDetail;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Wishlist;
use App\UserVerifyToken;
use Twilio\Rest\Client;
use App\Models\Address;
use App\Models\ReturnPolicy;
use App\Models\Reviews;
use App\Models\Product;
use App\Models\UserOtp;
use App\Mail\Mailtemp;
// use App\Mail\VenderCategory;
use App\Notifications;
use App\MailTemplate;
use App\Models\Mails;
use App\Models\VendorRegister;
use App\UserCompany;
use App\Models\User;
use App\Mail\Signup;
use App\Models\Cart;
use App\Models\VenderPlan;
use App\Models\ServiceTimeSloat;
use App\Models\ProductAvailability;
use App\Models\ProductWeeklyAvailability;
use App\PhoneTemp;
use Carbon\Carbon;
use Image as Img;
use App\Models\Setting;
use Newsletter;
use Validator;
use App\Role;
use Config;
use Str;
use DB;

class VendorRegisterApiController extends Controller
{

    /**
     * add review on a specific product api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function review(Request $request)
    {
        $userid = Auth::user()->token()->user_id;
        $User = User::where('id', '=', $userid)->first();

        $validator = Validator::make($request->all(), [
            'rating_number' => 'required',
            'comment' => 'required',
            'product_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        $product = Product::where('id', $request->product_id)->first();
        $feedback = Reviews::create([
            'rating_number'      => $request->rating_number,
            'comment'     => $request->comment,
            'name'     => $User->first_name,
            'email'     => $User->email,
            'product_id'     => $request->product_id,
            'vendor_id'     => $product->vendor_id,
        ]);
        return response()->json(['status' => true, 'message' => "success", "data" => $feedback], 200);
    }


    /**
     * get review list of a specific product api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function reviewlist(Request $request)
    {
        $reviews = Reviews::orderBY('id', 'asc')->where('product_id', '=', $request->product_id)->get();

        $validator = Validator::make($request->all(), [
            'product_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        if (count($reviews) > 0) {
            $reviews = Reviews::orderBY('id', 'asc')->where('product_id', '=', $request->product_id)->get();
            return response()->json(['status' => true, 'message' => "success", "data" => $reviews], 200);
        } else {
            return response()->json(['status' => false, 'message' => "no reviews"], 200);
        }
    }


    public function userdetails()
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }

        $user_id = $user->id;
        $data = User::where('id', '=', $user_id)->first();

        if (!empty($data)) {
            $data->profile_image = !empty($user->profile_image) ? url($user->profile_image) : "";
            return response()->json(['status' => true, 'message' => "success", 'user' => $data], 200);
        } else {

            return response()->json(['status' => false, 'message' => "unsuccess"], 200);
        }
    }


    public function edituserdetails(Request $request)
    {
        $userid = Auth::user()->token()->user_id;
        if (empty($userid)) {
            return response()->json(['status' => false, 'message' => "user not found"], 200);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            // 'last_name' => 'required',
            'email' => 'required',
            'phone' => 'required',

        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        if ($request->password) {
            $pass = Hash::make($request->password);
        }
        $usemail = User::where([["email", $request->email], ['id', '!=', $userid]])->first();
        $usphone = User::where([["phone", $request->phone], ['id', '!=', $userid]])->first();
        if (!empty($usemail)) {
            return response()->json(['status' => false, 'message' => "This email is registerd for another account"], 200);
        }

        if (!empty($usphone)) {
            return response()->json(['status' => false, 'message' => "This Number is registerd for another account"], 200);
        }

        $update = [
            'name' => $request->name,
            // 'first_name' => $request->first_name,
            // 'last_name' => $request->last_name,
            // 'email' => $request->email,
            'phone' => $request->phone,
            // 'address' => $request->address,
        ];

        if (isset($request->password)) {
            $update['password'] = $pass;
        }

        if (isset($request->address)) {
            $update['address'] = $request->address;
        }

        if (!empty($request->profile)) {
            $img = 'data:image/jpeg;base64,' . $request->profile;
            $path = 'user-profile/';
            $image = $this->createImage($img, $path);
            $update['profile_image'] = $image;
        }

        User::where('id', $userid)->update($update);
        return response()->json(['status' => true, 'message' => "profile updated successfully."], 200);
    }


    public function myaddress()
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }

        if (!isset($user)) {
            return response()->json(['status' => true, 'message' => "user not found", 'data' => []], 200);
        }

        $user_id = $user->id;
        // dd($user_id);
        $newarray = [];
        $billing = Address::where([['user_id', '=', $user_id], ['address_type', 'billing']])->get();
        $shipping = Address::where([['user_id', '=', $user_id], ['address_type', 'shipping']])->get();

        $newarray['billing'] = $billing;
        $newarray['shipping'] = $shipping;

        if (count($newarray) > 0) {

            return response()->json(['status' => true, 'message' => "success", 'address' => $newarray], 200);
        } else {

            return response()->json(['status' => false, 'message' => "unsuccess", 'address' => []], 200);
        }
    }


    public function editaddresses(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        if (!isset($user)) {
            return response()->json(['status' => true, 'message' => "user not found", 'data' => []], 200);
        }

        $validator = Validator::make($request->all(), [
            'first_name'                            => 'required',
            'last_name'                             => 'required',
            'phone'                                 => 'required',
            // 'alternate_phone'                       => 'required',
            'address_type'                          => 'required',
            'address'                               => 'required',
            // 'address2'                              => 'required',
            'city'                                  => 'required',
            'country'                               => 'required',
            'state'                                 => 'required',
            'zip_code'                              => 'required',
            'title'                              => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        $Address = Address::updateOrCreate(['id' => $request->id], [
            'user_id'           => $user->id,
            'first_name'        => $request->first_name,
            'last_name'         => $request->last_name,
            'phone'             => $request->phone,
            'alternate_phone'   => $request->alternate_phone,
            'address_type'      => $request->address_type,
            'address'           => $request->address,
            'address2'          => $request->address2,
            'city'              => $request->city,
            'country'           => $request->country,
            'state'             => $request->state,
            'zip_code'          => $request->zip_code,
            'landmark'          => $request->landmark,
            'email'             => $request->email,
            'company_name'      => $request->company_name,
            'type'              => $request->title,
        ]);

        $message = 'Address ' . (isset($request->id) ? 'updated' : 'added') . ' successfully.';

        return response()->json(['status' => true, 'message' => $message], 200);
    }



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



    public function login(Request $req)
    {
        // 
        $validator = Validator::make($req->all(), [
            'email' => 'required',
            'password' => 'required',
            //'fcm_token' => 'required',
        ]);

        if ($validator->fails()) {

            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }

        $user = User::where('email', '=', $req->email)->first();

        if (Auth::attempt(['email' => request('email'), 'password' => request('password')])) {
            $user = Auth::user();
            if ($user->is_mobile_verified == 1) {
                //save device token
                if (!empty($req->fcm_token)) {
                    $existtoken = UserDeviceToken::where('device_id', $req->fcm_token)->first();
                    if (empty($existtoken)) {
                        UserDeviceToken::create([
                            'user_id' => $user->id,
                            'device_id' => $req->fcm_token
                        ]);
                    }
                    //update user data in wishlish and cart
                    $this->addDataToCartAndWishlist($req->fcm_token, $user->id);
                }
                $token = auth()->user()->createToken('API Token')->accessToken;
                $user->profile_image = !empty($user->profile_image) ? url($user->profile_image) : "";
                $user->login_method = "manually";
                return response()->json(['status' => true, 'message' => "Your account logged in successfully", 'token' => $token, 'user' => $user], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'User mobile is not verfied', 'data' => null], 200);
            }
        } else {

            return response()->json(['status' => false, 'message' => 'These credentials do not match our records', 'data' => null], 200);
        }
    }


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
                        'user_id'             => $userId,
                        'product_id'          => $val->product_id,
                        'quantity'            => $val->quantity,
                        'variation'           => !empty($val->variation) ? $val->variation : null,
                        "price"               => $val->price,
                        "vendor_id"           => $Product->vendor_id
                    ]);
                    GuestUserData::where('id', $val->id)->delete();
                } else {
                    $q = (int)$val->quantity;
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


    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            //  'name' => 'required',
            'email' => 'required',
            'password' => 'required|min:8',
           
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
        $usphone = User::where("phone", $request->email)->first();

        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        $customer = $stripe->customers->create([
            'description' => 'My First Test Customer (created for API docs)',
            'email' => $request->email,
            'name' => $request->first_name . ' ' . $request->last_name
        ]);
        $customer_id = $customer->id;
        $pro_image = "Admin_Profile.png";
        if (!empty($usemail)) {
            $checkverify = $usemail->is_mobile_verified;
            if ($checkverify == '0') {

                $mail_data1 = Mails::where('msg_category', 'otp-send')->first();

                $otp = rand(1000, 9999);
                $configs = [
                    'from_email' => $mail_data1->from_email,
                    "reply_email" => $mail_data1->reply_email,
                    'subject' => $mail_data1->subject,
                    'name' => $mail_data1->name,
                    'message' => str_replace('{otp}', $otp, $mail_data1->message),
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
                // $this->sendOTP($request->phone);
                $usemail->first_name = $request->name;
                $usemail->name = $request->name;
                $usemail->email = $request->email;
                $usemail->name = $request->name;
                $usemail->phone = $request->phone;
                $usemail->dob = $request->dob;
                $usemail->customer_id = $customer_id;
                $usemail->profile_image = isset($request->profile_image) ? $request->profile_image : $pro_image;
                $usemail->save();
                return response()->json(['status' => true, 'message' => "please verify otp", 'otp' => $otp], 200);
            } else {
                return response()->json(['status' => false, 'message' => "Your account with this email already registerd.", 'otp' => ''], 200);
            }
        } else if ($usphone) {
            $checkverify = $usphone->is_mobile_verified;
            if ($checkverify == '0') {
                $mail_data1 = Mails::where('msg_category', 'otp-send')->first();

                $otp = rand(1000, 9999);
                $configs = [
                    'from_email' => $mail_data1->from_email,
                    "reply_email" => $mail_data1->reply_email,
                    'subject' => $mail_data1->subject,
                    'name' => $mail_data1->name,
                    'message' => str_replace('{otp}', $otp, $mail_data1->message),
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
                //dd($user_otp);
                // $this->sendOTP($request->phone);
                $usphone->first_name = $request->name;
                $usphone->name = $request->name;
                $usphone->email = $request->email;
                $usphone->name = $request->name;
                $usphone->phone = $request->phone;
                $usphone->dob = $request->dob;
                $usphone->customer_id = $customer_id;
                $usphone->profile_image = isset($request->profile_image) ? $request->profile_image : $pro_image;
                $usphone->save();
                return response()->json(['status' => true, 'message' => "please verify otp", 'otp' => $otp], 200);
            } else {
                return response()->json(['status' => false, 'message' => "Your account with this number already registerd.", 'otp' => ''], 200);
            }
        } else {


            $user = new User;
            $user->first_name = $request->name;
            $user->name = $request->name;
            $user->email = $request->email;
            if ($request->password) {
                $pass = Hash::make($request->password);
                $user->password = $pass;
            }
            $user->name = $request->name;
            $user->phone = $request->phone;
            $user->dob = $request->dob;
            $user->customer_id = $customer_id;
            $user->profile_image = isset($request->profile_image) ? $request->profile_image : $pro_image;
            $user->save();
            $success['token'] =  $user->createToken('API Token')->accessToken;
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

            $mail_data1 = Mails::where('msg_category', 'otp-send')->first();

            $otp = rand(1000, 9999);
            $configs = [
                'from_email' => $mail_data1->from_email,
                "reply_email" => $mail_data1->reply_email,
                'subject' => $mail_data1->subject,
                'name' => $mail_data1->name,
                'message' => str_replace('{otp}', $otp, $mail_data1->message),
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
            // $this->sendOTP($user->phone);

            return response()->json(['status' => true, 'message' => "Otp send on your registered email address", 'otp' => $otp], 200);
        }
    }

    public function verifyemail_otp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'  =>  'required',
            'otp' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())]);
        } else {
            $user = User::where('email', $request->email)->first();
            if (!empty($user)) {
                $u_otp = UserOtp::where('email', $request->email)->first();
                $vrfy_otp = $u_otp->otp;
                if ($request->otp == $vrfy_otp) {
                    $user->is_mobile_verified = 1;
                    $user->save();
                    $mail_data = Mails::where('msg_category', 'signup')->first();

                    $config = [
                        'from_email' => $mail_data->from_email,
                        "reply_email" => $mail_data->reply_email,
                        'subject' => $mail_data->subject,
                        'name' => $mail_data->name,
                        'message' => $mail_data->message,
                    ];

                    Mail::to($request->email)->send(new Mailtemp($config));
                    return response()->json(['status' => true, 'message' => 'Otp Verified successfully'], 200);
                } else {
                    return response()->json(['status' => false, 'message' => 'Please Enter valid Otp'], 200);
                }
            } else {
                return response()->json(['status' => false, 'message' => 'Failed to Register your account!'], 200);
            }
        }
    }

    

    public function sendOTP($phone)
    {

        try {

            $sid = env("TWILIO_SID");
            $token = env("TWILIO_TOKEN");
            $from = env("TWILIO_FROM");
            $service = env("TWILIO_SERVICE");

            $twilio = new Client($sid, $token);

            $verification = $twilio->verify->v2->services($service)
                ->verifications
                ->create(
                    $phone,
                    "sms",
                );
            return response()->json([
                'status' => true, 'message' => "OTP successfully send to user registered mobile number"
            ], 200);
        } catch (\Twilio\Exceptions\RestException $exception) {

            return response()->json([
                'status' => false, 'message' => "Enterd mobile number is invalid"
            ], 200);
        }
    }
    
    public function vendorlogin(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);
    
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 200);
        }
    
        if (Auth::attempt(['email' => $req->email, 'password' => $req->password])) {
            $user = Auth::user();
    
            if ($user->is_approved == 1) {
                $token = $user->createToken('API Token')->accessToken;
    
                return response()->json([
                    'status' => true,
                    'message' => 'Your account logged in successfully',
                    'token' => $token,
                    'user' => $user
                ], 200);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Your account is not approved'
                ], 200);
            }
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials',
            ], 200);
        }
    }

    public function vendorcategorylist()
    {
        $data = VenderCategory::where('status','active')->where('parent_id',0)->orderBY('position', 'asc')->get();
        if (empty($data)) {
            return response()->json(['status' => false, 'message' => "no category " ], 200);
        }
        else{
            $ndata=$data->map(function($data) {
                return [
                    'id'                        => $data->id,
                    'name'                      => $data->name,
                    'arab_name'                      => $data->arab_name,
                    'status'                    => $data->status,
                    'description'               => $data->description,
                    'profile_image'             => !empty($data->profile_image) ? url('vendor/image/'.$data->profile_image) : '',
                    'banner_profile'            => !empty($data->banner_profile) ? url('vendor/image/'.$data->banner_profile) : '',
                ];
            });
            $subcategories = [];

            // Loop through vendor categories to retrieve their subcategories
            foreach ($data as $category) {
                $subcategories[$category->id] = Category::where('parent_id','=',0)->where('vendor_category', $category->id)->get();
            }
    
            // Attach the subcategories to the respective vendor category in $ndata
            $ndata->transform(function ($item) use ($subcategories) {
                $item['subcategories'] = $subcategories[$item['id']];
                return $item;
            });

            return response()->json(['status' => true, 'message' => "Vendor Category List", 'data' => $ndata], 200);
        }
    }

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



    public function addWalletAmounty(Request $request)
    {

        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
            $user_id = $user->id;
        }

        if (!isset($user_id)) {
            return response()->json(['status' => false, 'message' => 'user not found'], 200);
        }
        $validator = Validator::make($request->all(), [
            'type' => 'required',
            'giftcardcode' => 'required|exists:user_giftcard,gift_card_code'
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
        $giftcaradamount = GiftCardUser::where('gift_card_code', $request->giftcardcode)->first();
        $alreadyused = GiftCardLog::where('gift_card_code', $request->giftcardcode)->first();
        if (!empty($alreadyused)) {
            return response()->json(['status' => false, 'message' => "card Already used"], 200);
        }
        if (!empty($giftcaradamount)) {
            $userwallet = User::where('id', $user_id)->first();
            if (empty($userwallet)) {
                return response()->json(['status' => false, 'message' => "user not found"], 200);
            }
            $updatewalletamount = $userwallet->user_wallet + $giftcaradamount->gift_card_amount;
            User::where('id', $user_id)->update([
                'user_wallet' => $updatewalletamount
            ]);
            GiftCardUser::where('id', $giftcaradamount->id)->update([
                'gift_card_amount' => 0
            ]);
            GiftCardLog::create([
                'user_id' => $user_id,
                'card_id' => $giftcaradamount->card_id,
                'gift_card_code' => $request->giftcardcode,
                'gift_card_amount' => $giftcaradamount->gift_card_amount,
                'note' => 'gift card redeem to user wallet',
            ]);
            UserWalletTransection::create([
                'user_id' => $user_id,
                'amount' => $giftcaradamount->gift_card_amount,
                'amount_type' => 'gift card transaction',
                'description' => 'Gift Card',
                'title' => 'Paid from',
                'status' => 'paid'
            ]);
            return response()->json(['status' => true, 'message' => "gift card amount added successfully"], 200);
        } else {
            return response()->json(['status' => false, 'message' => "gift card not found"], 200);
        }
    }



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
                ->with('user')->first();

            if ($account && isset($account->user->id)) {
                // 
                $user = User::where(["id" => $account->user->id])->first();
                $user->api_token = hash('sha256', $token);
                $user->device_id = $request->input('device_id') ? $request->input('device_id') : "";
                $user->device_token = $request->input('device_token') ? $request->input('device_token') : "";
                $user->save();
                $user->login_method = "social";
                $data = new \stdClass();
                $data->token = $user->createToken(env('APP_NAME'))->accessToken;
                
                if(isset($request->fcm_token)) {
                    $this->addDataToCartAndWishlist($request->fcm_token, $user->id);
                }
                return response()->json(['data' => $data, 'status' => true, 'message' => 'verify_success', 'details' => $user]);

            } else {
                // 
                $fname = $social_user->getName() ? $social_user->getName() : "Smileszy User";
                $lname = $social_user->getNickname() ? $social_user->getNickname() : "";
                $loginEmail = $social_user->getEmail() ? $social_user->getEmail() : $social_user->getId() . '@' . $request->provider . '.com';
                $loginName =  $fname . $lname;
                // create new user and social login if user with social id not found.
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
                    $user->new_social_user = 'yes';
                    $user->save();

                    $em = Str::random(8).$user->id;
                    $user->email = $social_user->getEmail() ? $social_user->getEmail() :  $em. '@smileszy.com';;
                    $user->save();
                }

                // Assign User Role
                $user->roles()->sync(4);

                $social_account = new SocialAccount;
                $social_account->provider = $request->provider;
                $social_account->provider_user_id = $social_user->getId();
                $social_account->user_id = $user->id;
                $social_account->save();
                $data = new \stdClass();
                $data->token = $user->createToken(env('APP_NAME'))->accessToken;

                if(isset($request->fcm_token)) {
                    $this->addDataToCartAndWishlist($request->fcm_token, $user->id);
                }
                $user->login_method = "social";
                return response()->json(['data' => $data, 'status' => true, 'message' => 'Your account logged in successfully', 'details' => $user]);
            }
        } catch (\Exception $th) {
            return response()->json([
                "message" => $th->getMessage(),
            ], 400);
        }
    }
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

    public function changepassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'           => 'required',
            'current_password'  => 'required',
            'change_password'   => 'required|min:6'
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

        $pass =   Hash::make($request->change_password);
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


    public function sendforgetotp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile_email'           => 'required'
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
                return response()->json(['status' => true, 'message' => "otp send succcessfully", 'otp' => $userotp], 200);
            } else {
                return response()->json(['status' => false, 'message' => "user not registered or email not verified", 'otp' => null], 200);
            }
        } else {
            return response()->json(['status' => false, 'message' => "The email has already been registred. currently in inactive mode.to active your account mail on  customerservices@office-share.io", 'user' => Null], 200);
        }
    }
    public function verifyforgetotp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp'                   => 'required',
            'user_id'                 => 'required'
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
    public function forgetpassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile_email'                 => 'required',
            'password'            => 'required'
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
            if ($user->active_status ==  'active') {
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
    public function myaccount(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'user_id' => 'required'
        ]);
        $user = User::where('id', '=', $request->user_id)->first();
        if (!empty($user)) {
            return response()->json(['status' => true, 'message' => "success", 'user' => $user], 200);
        } else {
            return response()->json(['status' => false, 'message' => "success", 'user' => Null], 200);
        }
    }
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
                'status'  => true,
                'message' => 'Your account logout successfully'

            ]);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'user not found'
            ]);
        }
    }


    public function  userforgot_bk(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->all(), 'token' => '']);
        } else {

            $email = $request->email;
            $userData  = User::where('email', $email)->get()->first();
            if (!empty($userData)) {
                $token = Str::random(100);
                $name = $userData->first_name;
                $userData->remember_token =  $token;
                $userData->save();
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
                        'message' => $message,
                    ];

                    Mail::to('gunjanmanghnani5@gmail.com')->send(new Mailtemp($config, $details, function ($message) use ($details) {
                        $message->to($details['email'])->subject('Reset Password')->from(env('MAIL_FROM_ADDRESS'));
                    }));
                }
                return response()->json(['token' => $token, 'status' => true, 'message' => 'Reset Password Link Send Your Email', 'url' => $url]);
            } else {
                return response()->json(['status' => false, 'message' => 'Invalid Email']);
            }
        }
    }
    public function userforgototp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        } else {

            $email = $request->email;
            $userData  = User::where('email', $email)->first();
            if (!empty($userData)) {

                try {

                    $mail_data1 = Mails::where('msg_category', 'forgot-password-otp')->first();

                    $otp = rand(1000, 9999);
                    $configs = [
                        'from_email' => $mail_data1->from_email,
                        "reply_email" => $mail_data1->reply_email,
                        'subject' => $mail_data1->subject,
                        'name' => $mail_data1->name,
                        'message' => str_replace('{otp}', $otp, $mail_data1->message),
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
                        'status' => true, 'message' => "OTP successfully send to user email address"
                    ], 200);
                } catch (\Twilio\Exceptions\RestException $exception) {

                    return response()->json([
                        'status' => false, 'message' => "enable to send otp"
                    ], 200);
                }
            } else {
                return response()->json(['status' => false, 'message' => 'Invalid User']);
            }
        }
    }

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
            // dd($verification_check->status);
            // exit;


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



    public function userresetpassword(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }else{
            return response()->json(['status' => false, 'message' => 'unauthorized']);   
        }

        $user_id = $user->id;
        $validator = Validator::make($request->all(), [
            'old_password'  =>  'required|min:6|max:20',
            'new_password'  =>  'required|min:6|max:20',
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



    public function userchangepassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password'  =>  'required|min:8|max:20',
            'email'  =>  'required|email',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()]);
        } else {
            $user = User::where('email', $request->email)->first();
            if (!empty($user)) {
                $user->password = Hash::make($request->password);
                $user->new_social_user = 'no';
                $user->save();
                return response()->json(['status' => true, 'message' => 'Your Password has been changed successfully']);
            } else {
                return response()->json(['status' => false, 'message' => 'User not found']);
            }
        }
    }

    public function createImage($img, $folderPath, $key = 0)
    {
        $image_parts = explode(";base64,", $img);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);
        $file = $folderPath . uniqid() . "_" . $key . 'user_image.' . $image_type;
        file_put_contents($file, $image_base64);
        return $file;
    }

    public function delete_user()
    {
        try{
            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
                $user_id = $user->id;
            }
            $user = User::where('id', $user_id)->first();
            if(!empty($user)){
                $user->delete();
                return response()->json(['status' => true, 'message' => 'User Deleted successfully']);
            }
            else{
                return response()->json(['status' => false, 'message' => 'No User Found']);
            }
        }catch(\Exceptions $e){
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
       

    }

    public function prodectcategorylist()
    {
       $prodect = Category::all();
       if (!empty($prodect)) {
            return response()->json(['status' => false, 'message' => "prodect data show.",'prodect' => $prodect], 200);
        }
        if (!empty($prodect)) {
            return response()->json(['status' => false, 'message' => "prodect data not show ." ], 200);
        }
    }
     
    
    public function addvendorprodect(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'prodect_image'         => 'required',
            'prodect_name'          => 'required',
            // 'prodect_sku'           => 'required',
            'prodect_price'         => 'required',
            'prodect_min_qty'       => 'required',
            'prodect_mix_qty'       => 'required',
            'prodect_description'   => 'required',
            'prodect_pdf_file'      => 'required',
            'prodect_voice'         => 'required',
            'image'                 => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }
        
        $user = new Product;
        $user->prodect_image = $request->prodect_image;
        $user->prodect_name = $request->prodect_name;
        // $user->prodect_sku = $request->prodect_sku;

        $prodect_sku = Helper::generateBarcodeNumber();

        $user->prodect_price = $request->prodect_price;
        $user->prodect_min_qty = $request->prodect_min_qty;
        $user->prodect_min_qty = $request->prodect_mix_qty;
        $user->prodect_description = $request->prodect_description;
        $user->prodect_pdf_file = $request->prodect_pdf_file;
        $user->image = $request->image;
        if($request->prodect_image){
            $file = $request->prodect_image;
            $destinationPath = 'prodect/image';
            $name1 = time().'-'.$file->getClientOriginalName();
            $file->move($destinationPath, $name1);
            $user->prodect_image=$name1;
            $user->save();
         }
         if($request->prodect_pdf_file){
            $file = $request->prodect_pdf_file;
            $destinationPath = 'prodect/image';
            $name = time().'-'.$file->getClientOriginalName();
            $file->move($destinationPath, $name);
            $user->prodect_pdf_file = $name ?? '';
            $user->save();
        }
        if($request->prodect_voice){
            $file = $request->prodect_voice;
             $destinationPath = 'prodect/image';
             $name1 = time().'-'.$file->getClientOriginalName();
             $file->move($destinationPath, $name1);
             $user->prodect_voice=$name1;
             $user->save();
        }
        if($request->image){
            $file = $request->image;
            $destinationPath = 'prodect/image';
            $name = time().'-'.$file->getClientOriginalName();
            $file->move($destinationPath, $name);
            $user->image = $name ?? '';
            $user->save();
        }
        $user->save();
        if (!empty($user)) {
            return response()->json(['status' => false, 'message' => "prodect data show.",'prodect' => $user], 200);
        }
        if (!empty($user)) {
            return response()->json(['status' => false, 'message' => "prodect data not show ." ], 200);
        }
     } 


     public function vendorverifyotpemail(Request $req)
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

                $user = VendorRegister::where('phone', $req->phone)->update([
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

            return response()->json([
                'status' => false,
                'message' => " Invalid OTP, Please enter valid OTP or Resend OTP"
            ], 200);
        }
    }

    public function vendorresendotp(Request $request)
    {
        // $this->sendOTP($request->phone);
        try {
            $validator = Validator::make($request->all(), [
                'email'  =>  'required|exists:vendor_profile,business_email',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())]);
            } else {

                $mail_data = Mails::where('msg_category', 'vendor resend otp')->first();

                $otp = rand(1000, 9999);
                $config = [
                    'from_email' => $mail_data->from_email,
                    "reply_email" => $mail_data->reply_email,
                    'subject' => $mail_data->subject,
                    'name' => $mail_data->name,
                    'message' => str_replace('{otp}', $otp, $mail_data->message),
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
                return response()->json(['status' => true, 'message' => "OTP successfully sent on mail", 'otp' => $otp], 200);
            }
        } catch (\Exceptions $exception) {

            return response()->json([
                'status' => false, 'message' => "Error to send Otp"
            ], 200);
        }
    }
      
    // public function vendorcategorylist(Request $request){
    //     try {
    //         // $pagination = isset($request->pagination) ? $request->pagination : 12;
    //         $data = VenderCategory::where('status', 1)->get();
    //         if(count($data) > 0) {
    //             $this->response = new VenderCategoryCollection($data);
    //             return response()->json(['status' => true, 'message' => "Vendor Category list",'data' => $data], 200);
    //         }
    //         return response()->json(['status' => false, 'message' => "no categories"]);
    //         // return response()-> error('global.no_categories');

    //     } catch (\Exception $e) {
    //         return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
    //         return response()->json(['status' => false, 'message' => "something went wrong"], 200);
    //     }
    // }   
    public function vendorProductList(Request $request)
    {
        try{
            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
                $user_id = $user->id;
            }else{
                $user_id = $request->device_id;
            }

            $currencycode = $request->currency_code;
            $vendor_id = $request->vendor_id; 

            if(!empty($user)){
                $userAddressDetail = Address::where('user_id',$user_id)->where('is_default',1)->first();
            }else{
                $userAddressDetail = GuestUserData::where('device_id',$user_id)->where('type','address')->first();
            }

            $pro = Product::where('vendor_id', $vendor_id)
                ->where('parent_id', '=', 0)
                ->where(function ($query) {
                    $query->where('in_stock', '>', 0)
                        ->orWhere('in_stock', '=', -1);
                })
                ->select('id','vendor_id','address_id','pname','giveaway_item_condition','cat_id','discount_percent','fixed_discount_price','product_type','item_type','p_price','short_description','long_description','featured_image','gallery_image','in_stock','stock_alert','delivery_size','serial_number','product_number','product_code','promotion_code','package_detail')
                ->where('is_publish', 1)
                ->where('is_complete', 1);


            // $pro = Product::where('is_trending', 1)->where('parent_id', '=', 0)->where('in_stock', '>', 0)->limit('7')->where([['is_publish', '=', 1]])->where('is_complete',1);
            // if (!empty($request->location)) {
            //     $pro->leftJoin('city_user', 'city_user.user_id', '=', 'products.vendor_id')->where('city_user.city_id', $request->location);
            // }
            // $product = $pro->get();
            $product = $pro->paginate($request->pagination ?? 10);

            $products = [];
            if (count($product) > 0) {
                // $products['url'] = 'sfcsd';

                if(!empty($userAddressDetail->country_id)){
                    // $this->productCommondata($product, $currencycode, $user_id, 'fedexRate',$countryId,$request->zip_code,$state,$currentAddress);
                    $this->productCommondata($product, $currencycode, $request->device_id, 'fedexRate',$userAddressDetail->country_id,$userAddressDetail->zip_code,$userAddressDetail->city,$userAddressDetail->country);

                    // $this->productCommondata($product, $currencycode, $request->device_id, 'fedexRate',$countryId,$request->zip_code,$state,$currentAddress);
                }else{
                    // $this->productCommondata($product, $currencycode, $user_id, 'fedexRate',$request->country_id,$request->zip_code,$request->state);
                    $this->productCommondata($product, $currencycode, $request->device_id, 'fedexRate',$request->country_id,$request->zip_code,$request->state);

                    // $this->productCommondata($product, $currencycode, $request->device_id, 'fedexRate',$request->country_id,$request->zip_code,$request->state);
                }

                return response()->json(['status' => true, 'message' => "success", 'vendor_products' => $product], 200);
            } else {
                return response()->json(['status' => false, 'message' => "unsuccess", 'vendor_products' => $product], 200);
            }
        }catch(\Exception $e){
            return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'), $this->badRequest);
        }
    }

    // public function vendorProductList(Request $request )
    // {
    //     try {
    //         $vendor_id = $request->vendor_id; 
    //         $data = Product::getAllProductsByVendorId($vendor_id, $request->keyword);
    //         if(empty($data)) {
    //             return ResponseBuilder::success(trans('No_products'), $this->success, []);
    //         }

    //         $this->response = new ProductCollection($data);
    //         return ResponseBuilder::success(trans('All_products list'), $this->success, $this->response);

    //     } catch (\Exception $e) {
    //         // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
    //         return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
    //     }
    // }

    public function vendorPlan(Request $request)
    {   
        $user = Auth::guard('api')->user();
        $user_id = $user->id;
      
        $data['advertisement'] = new VendorPlanCollection(VenderPlan::where('business_type','advertisement')->select('id','title','business_type','amount','currency','validity')->get());
        $data['personal'] =  new VendorPlanCollection(VenderPlan::where('business_type','personal')->select('id','title','business_type','amount','currency','validity')->get());
        $data['company'] = new VendorPlanCollection(VenderPlan::where('business_type','company')->select('id','title','business_type','amount','currency','validity')->get());
     
        $setting = Setting::getAllSettingData();
        $datas['company_discount'] = $setting['company_discount'];
        $datas['personal_discount'] = $setting['personal_discount'];

        return response()->json(['status' => true,'Plans' => $data,'Plan-discount' =>$datas], 200);
    }    

    public function socialMedia(Request $request){
        $user = Auth::guard('api')->user();
        // $user_id = $user->id;

        $vendorSocialMedia = array(
            'instagram' => $request->instagram,
            'youtube' =>$request->youtube,
            'twitter' =>$request->twitter,
            'linkedin' =>$request->linkedin,
            'facebook' =>$request->facebook,
            'pinterest' =>$request->pinterest,
            'snapchat' =>$request->snapchat,
            'tiktok' =>$request->tiktok,
            'threads' =>$request->threads,
        );
        $vendor_id = $user->id;
        foreach ($vendorSocialMedia as $key => $value) {
            $this->saveSocial($vendor_id, $key, $value);
        }
        return response()->json(['status' => true, 'message' => "Vendor social media added successfully."], 200);
    }

    // public function socialMedia(Request $request){
    //     $user = Auth::guard('api')->user();
    
    //     // Create a new VendorSetting model instance
    //     $vendorSocialMedia = new VendorSetting();
    //     $vendorSocialMedia->vendor_id = $user->id;
    //     $vendorSocialMedia->instagram = $request->instagram;
    //     $vendorSocialMedia->youtube = $request->youtube;
    //     $vendorSocialMedia->twitter = $request->twitter;
    //     $vendorSocialMedia->linkedin = $request->linkedin;
    //     $vendorSocialMedia->facebook = $request->facebook;
    //     $vendorSocialMedia->pinterest = $request->pinterest;
    //     $vendorSocialMedia->snapchat = $request->snapchat;
    //     $vendorSocialMedia->tiktok = $request->tiktok;
    //     $vendorSocialMedia->threads = $request->threads;
    
    //     // Save the vendorSocialMedia object
    //     $vendorSocialMedia->save();
    
    //     return response()->json(['status' => true, 'message' => "Vendor Social Media Added successfully."], 200);
    // }
    

    public function saveSocial($vendor_id, $key, $value = "")
    {

        $name = $key;

        $setting = VendorSetting::updateOrCreate([

            'vendor_id' => $vendor_id,

            'name' => $key,

        ], [

            'value' => $value

        ]);
    }

    public function returnPolicy(Request $request){
        try{

            $user = Auth::guard('api')->user();
            
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'days' => 'required',
                'policy_description' => 'required',
                'return_shipping_fees' => 'required',
            ]);
        
            $returnPolicy = ReturnPolicy::updateOrCreate(
                [
                    'id' => $request->id,
                ],[
                    'user_id'               => $user->id,
                    'title'                 => $request->title ?? '',
                    'days'                  => $request->days ?? '',
                    'policy_discreption'    => $request->policy_description ?? '',
                    'return_shipping_fees'  => $request->return_shipping_fees ?? '',
                    'no_return'             => ($request->no_return == 'false') ? 0 : 1,
                    'is_default'            => ($request->is_default == 'true') ? 1 : 0,
                    'unit'                  => $request->unit ?? '', 
                ]);

            $defaultReturnPolicy = ReturnPolicy::where('user_id',$user->id)->where('id', '!=', $returnPolicy->id)->update([
                'is_default' => 0
            ]);


            $message = ($request->id) ? 'Return policy updated' : 'Return policy added';
    
            return response()->json(['status' => true, 'message' => $message ." successfully"], 200);
        }catch(\Exception $e){
            // return $e;
            return response()->json(['status' => false, 'message' => "Something Went Wrong"],200);
        }  
    }

    public function removeReturnPolicy(Request $request){
        try{

            $user = Auth::guard('api')->user();
            
            $validator = Validator::make($request->all(), [
                'id' => 'required',
            ]);
        
            $returnPolicy = ReturnPolicy::where('user_id',$user->id)->where('id',$request->id)->first();
            if(!empty($returnPolicy)){
                $returnPolicy->delete();
                return response()->json(['status' => true, 'message' => "Return Policy Removed"], 200);
            }else{
                return response()->json(['status' => true, 'message' => "Invalid Return Policy Id"], 200);
            }

        }catch(\Exception $e){
            return response()->json(['status' => false, 'message' => "Something Went Wrong"],200);
        }  
    }
//Social media get Api
    // public function getSocialMedia(Request $request) {
    //     $this->response = []; 
    
    //     if (Auth::guard('api')->check()) {
    //         $user = Auth::guard('api')->user();
    //         $user_id = $user->id;
    
    //         $temp = VendorSetting::where('vendor_id',$user_id)->pluck('value','name');
    //         $this->response->instagram = $temp['instagram'] ?? '';
    //         $this->response->facebook = $temp['facebook'] ?? '';
    //         $this->response->youtube = $temp['youtube'] ?? '';
    //         $this->response->twitter = $temp['twitter'] ?? '';
    //         $this->response->pinterest = $temp['pinterest'] ?? '';
    //         $this->response->linkedin = $temp['linkedin'] ?? '';
    //         $this->response->snapchat = $temp['snapchat'] ?? '';
    //         $this->response->tiktok = $temp['tiktok'] ?? '';
    //         $this->response->threads = $temp['threads'] ?? '';
    //         // $data = VendorSetting::where('vendor_id', $user_id)->whereIn('name',['threads','tiktok','instagram','facebook','youtube','twitter','pinterest','linkedin','snapchat'])->get(['id','vendor_id','name','value']); 
    
    //         // if($data) {
    //         //     $this->response['instagram'] = $data->instagram ?? '';
    //         //     $this->response['facebook'] = $data->facebook ?? '';
    //         //     $this->response['youtube'] = $data->youtube ?? '';
    //         //     $this->response['twitter'] = $data->twitter ?? '';
    //         //     $this->response['pinterest'] = $data->pinterest ?? '';
    //         //     $this->response['linkedin'] = $data->linkedin ?? '';
    //         //     $this->response['snapchat'] = $data->snapchat ?? '';
    //         //     $this->response['tiktok'] = $data->tiktok ?? '';
    //         //     $this->response['threads'] = $data->threads ?? '';
    //         // }
    //     }
    
    //     if (!empty($temp)) {
    //         return response()->json(['status' => true, 'message' => "success", 'social_media' => $temp], 200);
    //     } else {
    //         return response()->json(['status' => false, 'message' => "unsuccess"], 200); 
    //     }
    // }
    public function getSocialMedia(Request $request) {
        $this->response = new \stdClass(); // Initialize $this->response as an object
    
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
            $user_id = $user->id;
    
            $temp = VendorSetting::where('vendor_id', $user_id)->pluck('value', 'name');
            $this->response->instagram  = $temp['instagram'] ?? '';
            $this->response->facebook   = $temp['facebook'] ?? '';
            $this->response->youtube    = $temp['youtube'] ?? '';
            $this->response->twitter    = $temp['twitter'] ?? '';
            $this->response->pinterest  = $temp['pinterest'] ?? '';
            $this->response->linkedin   = $temp['linkedin'] ?? '';
            $this->response->snapchat   = $temp['snapchat'] ?? '';
            $this->response->tiktok     = $temp['tiktok'] ?? '';
            $this->response->threads    = $temp['threads'] ?? '';
        }
    
        if (!empty($temp)) {
            return response()->json(['status' => true, 'message' => "success", 'social_media' => $this->response], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess"], 200); 
        }
    }

    public function singleReturnPolicy(Request $request){
        try{
            $user = Auth::guard('api')->user();

            $validator = Validator::make($request->all(), [
                'id' => 'required',
            ]);
    
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            } 

            $singleReturnPolicy = ReturnPolicy::where('id',$request->id)->first();
            // $singleReturnPolicy = ReturnPolicy::where('user_id',$user->id)->where('id',$request->id)->first();

            if(!empty($singleReturnPolicy)){
                $this->respones = new ReturnPolicyResource($singleReturnPolicy);
                return ResponseBuilder::successMessage('Single Return Policy Details', $this->success, $this->respones);
            }else{
                return ResponseBuilder::error('Invalid Return Policy Id',$this->badRequest);
            }
        }catch(\Exception $e){
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }
    
    public function productCommondata($product, $currencycode, $device_id = null, $keyValue = null, $country_id = null, $zipCode = null, $state = null, $userAddress = null) 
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
            if(($val->s_price > 0) || ($val->p_price > 0)){
                $valPrice = $val->p_price <= 0 ? 1 : $val->p_price;
                $discount = ($val->s_price * 100) / $valPrice;
                // $discount = ($val->p_price * 100) / $val->s_price;
                $discount = 100-$discount;
            }
            $product[$key]['discount_percentage'] = isset($discount) ? number_format($discount,2).'' : '0';
            // $product[$key]['discount_percentage'] = isset($discount) ? round($discount).'' : '0';
          
            $add_to_cart = Product::where('id', $val->id)->first();
            $addCart = User::where('id', $add_to_cart->vendor_id)->first();

            if(!empty($device_id)){
                $product[$key]['user_id'] = $device_id;
            }else{
                $product[$key]['user_id'] = NULL;
            }

            $usercat = UserCategory::where('user_id', $val->vendor_id)->first();
            $vendorCategory = VenderCategory::where('id',$usercat->user_vendor_category_id)->value('name');
            $product[$key]['cat_id'] = $vendorCategory;
              
            if((isset($addCart->vendor_type) && $addCart->vendor_type == 'advertisement') && ($add_to_cart->item_type != 'giveaway' && $add_to_cart->item_type != 'job'))
            {
                $product[$key]['showcase_product'] = true;
                $product[$key]['add_to_cart'] = false;
            }else{
                $product[$key]['add_to_cart'] = true;
                $product[$key]['showcase_product'] = false;
            }

            $product[$key]->is_showcase = $product[$key]->is_showcase == 1 ? true : false;

            //cart & wishlist
            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
                $user_id = $user->id;
            }
            if (isset($user_id)) {

                $Cart = Cart::where('user_id', $user_id)->where('product_id', $val->id)->first();
                if (!empty($Cart)) {
                    $product[$key]['in_cart'] = true;
                } else {
                    $product[$key]['in_cart'] = false;
                }
                $wishlist = Wishlist::where('user_id', $user_id)->where('product_id', $val->id)->first();
                if (!empty($wishlist)) {
                    $product[$key]['in_wishlist'] = true;
                } else {
                    $product[$key]['in_wishlist'] = false;
                }
            } elseif ($device_id != null) {
                $Cart =    GuestUserData::where('device_id', $device_id)->where('product_id', $val->id)->first();
                if (!empty($Cart)) {
                    $product[$key]['in_cart'] = true;
                } else {
                    $product[$key]['in_cart'] = false;
                }
                $wishlist = GuestUserData::where('device_id', $device_id)->where('product_id', $val->id)->first();
                if (!empty($wishlist)) {
                    $product[$key]['in_wishlist'] = true;
                } else {
                    $product[$key]['in_wishlist'] = false;
                }
            } else {
                $product[$key]['in_cart'] = false;
                $product[$key]['in_wishlist'] = false;
            }

            // $productRating = 0;
            $averageRating = 0;
            $ratings = Reviews::where('product_id', $val->id)->pluck('rating_number');
            $ratingCount = $ratings->count();
            
            if ($ratingCount > 0) {
                $totalRating = $ratings->sum();
                $averageRating = $totalRating / $ratingCount;
            }
            
            $product[$key]['rating'] = round($averageRating);
          
            // currency conversion
            // $p_price = $this->currencyConvert($currencycode, $val->p_price);
            // $s_price = $this->currencyConvert($currencycode, $val->s_price);
            // $val->p_price = number_format($p_price,3); //round($p_price);
            // $val->s_price = number_format($s_price,3); //round($s_price);
            // language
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
            
            if(count($productVariants)>= 1){
                foreach ($productVariants as $var_key => $var_val) {
                    $variatntdata = '';
                    foreach (json_decode($var_val->variant_value) as $k => $v) {
                        $attrval = AttributeValue::where('id', $v)->first();
                        $variatntdata .= $attrval->attr_value_name;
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
            // dd($val->item_type);

            if($val->item_type != 'service' || ($val->item_type != 'virtual_product' && $val->product_type != 'virtual_product') || $val->product_type != 'booking'){
            // if ($val->item_type != 'service' && $val->item_type != 'virtual_product' && $val->product_type != 'booking') {
                
                $productDimenstion = InternationShippingDetail::where('product_id',$val->id)->first();
                // return $productDimenstion;
                // $productDimenstion->weight = $productDimenstion->weight ?? 1;
                $totalWeight = $productDimenstion->weight ?? 1 * 1;
                $userCountry = Country::where('id', $country_id ?? '117')->first('sortname','country_zone');
                // $fedexRate = 0;
                // $fedexDate = '';
    
                // $productShippingPolicy = ShippingPolicy::where('id',$val->shipping_policy_desc)->first();
                // if(!empty($productShippingPolicy)){
                //     if($productShippingPolicy->shipping_zone == $userCountry->country_zone){
                //         // dd('helo');
                //         $product[$key]['shipping_date'] = 'Free Shipping';
                //     }
                // }
           
                $proVendor = User::where('id',$val->vendor_id)->first();
                $proVendorProfile = VendorProfile::where('user_id',$val->vendor_id)->first();
    
                $product[$key]['vendor_name'] = $proVendor->first_name.' '.$proVendor->last_name;
                $product[$key]['vendor_email'] = $proVendor->email ?? '';
                $proVendorAddress = Address::where('user_id',$val->vendor_id)->where('address_type','both')->first();
                if(!$proVendorAddress){
                    $proVendorAddress = Address::where('user_id',$val->vendor_id)->where('address_type','shipping')->first();
                }
                //Admin Comission
                $icarryAdminShipping = Setting::getValueByKey('icarry_commision');
                $fedexAdminShipping = Setting::getValueByKey('fedex_commision');


                $product_shipping_days = (isset($val->shippingPolicy) && isset($val->shippingPolicy->days)) ? $val->shippingPolicy->days : 0;
                $max_shipping_days = ($max_shipping_days < $product_shipping_days) ? $product_shipping_days : $max_shipping_days;
                $now = Carbon::now()->addDays($max_shipping_days)->format('Y-m-d');
    
                $user_country_id = $country_id ?? 117;
                $locationName = $val->vendor_id.' '.$proVendorProfile->store_name;

                // $user_country_id = isset($country_id) ? $country_id : (isset($userAddress->country_id) ? $userAddress->country_id : '');
                // dd($user_country_id);
                if(isset($user_country_id) && $user_country_id == 117 && isset($proVendorAddress->country_id) && $proVendorAddress->country_id == 117)
                {
                    $icarryRate = 0;
                    $shippingDate = '';
                    $icarry_rate = Helper::iCarryGetRateApi($locationName, $userAddress, $userCountry->sortname ?? 'KW', $state, $zipCode, $productDimenstion->weight ?? 1, $productDimenstion->box_length ?? 1.0, $productDimenstion->box_width ?? 1.0, $productDimenstion->box_height ?? 1.0, $totalWeight, $productDimenstion->units ?? 'CM');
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
                        $product[$key]['lowestDeliveryPrice'] = number_format($icarryRate + $icarryAdminShipping ,3);
                        $product[$key]['shipping_date'] = $shippingDate;
                    }
                
                }else{
                    if(empty($productDimenstion->weight)){
                        $product[$key]['shipping_date'] = 'No Internation Shipping Available';
                    }else{

                        $userZipCode = $zipCode ?? '99999';
                        $fedex_shipping_rate = Helper::fedexRate(1, 'kg', $productDimenstion->weight, $productDimenstion->discount_price, $keyValue, $userZipCode, $userCountry->sortname ?? 'KW', $proVendorAddress->zip_code ?? '99999', $proVendorAddress->countryID->sortname ?? 'KW', $max_shipping_days);
                        // dd($fedex_shipping_rate);
                        // $fedex_shipping_rate = Helper::fedexRate(1, 'kg', $internationSippingDetails->weight, $giveawayProduct->discount_price, $request->key,$userZipCode  ?? '99999', $userCountry->sortname, $vendorZipCode->zip_code ?? '99999', $vendorDetails->country->sortname ?? 'KW', $max_shipping_days);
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
                                        $product[$key]['shipping_date'] = $deliveryDate;
                                        // $fedexDate = $deliveryDate;
                                        // $fedexRate = $deliveryPrice;
                                        $product[$key]['lowestDeliveryPrice'] = number_format($deliveryPrice + $fedexAdminShipping ,3);
                                    }
                                }
                            }
                        }
                        else{
                            $product[$key]['shipping_date'] = 'No Internation Shipping Available';
                        }

                    }

                }
            }
        }
        
        return $product;
    }
    public function homepageCategorylist()
    {
        $data = VenderCategory::where('status','active')->where('parent_id',0)->orderBy('position' ,'asc')->limit('12')->get();
        if (empty($data)) {
            return response()->json(['status' => false, 'message' => "no category " ], 200);
        }
        else{
            $ndata=$data->map(function($data) {
                return [
                    'id'                        => $data->id,
                    'name'                      => $data->name,
                    'arab_name'                      => $data->arab_name,
                    'status'                    => $data->status,
                    'description'               => $data->description,
                    'profile_image'             => !empty($data->profile_image) ? url('vendor/image/'.$data->profile_image) : '',
                    'banner_profile'            => !empty($data->banner_profile) ? url('vendor/image/'.$data->banner_profile) : '',
                ];
            });        

            return response()->json(['status' => true, 'message' => "Vendor Category List", 'data' => $ndata], 200);
        }
    }

}