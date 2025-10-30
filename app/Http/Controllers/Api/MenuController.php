<?php
namespace App\Http\Controllers\api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\User;
use App\Models\UserOtp;
use App\Models\VendorProfile;
use Validator;
use App\Helper\Helper;

class MenuController extends Controller
{
    public function index(Request $request)

    {

        $menu = Menu::orderBy('position','ASC')->where([['parent',0],['position','!=',null]])->get();

        if(count($menu) > 0){

                foreach($menu as $key => $val){
                    $top_sub_menu = Menu::where([['parent',$val->id],['is_popular',1]])->get();
                    $more_sub_menu = Menu::where([['parent',$val->id],['is_popular',0]])->get();
                     //$menu[$key]['title'] = $val->arab_title;
                        if(count($top_sub_menu) > 0){
                            $menu[$key]['top_sub_menu'] = $top_sub_menu;
                        }
                        if(count($more_sub_menu) > 0){
                            $menu[$key]['more_sub_menu'] = $more_sub_menu;
                        }
                        if(!empty($val->image)){
                            $val->image = url('home-menu/'.$val->image);
                        }

                }

            return response()->json(['status' => true, 'message' => "Menu", 'data' => $menu], 200);

        }

        else{


            return response()->json(['status' => false, 'message' => "Menu not found", 'data' => []], 200);

        }

    }

    
    
    public function verifyforgot_otp(Request $request)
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
            }else{
                if(auth('api')->check() ){
                    $user = auth('api')->user();
                    // $vrfy_otp = '';
                    $vendor = VendorProfile::where('user_id', $user->id)->first();
                    // return $vendor;
                    if(!empty($vendor)){
                        $u_otp = UserOtp::where('email', $vendor->business_email)->first();
                        $vrfy_otp = $u_otp->otp;
                        $users = VendorProfile::where('user_id',$user->id)->first();
                        // $user = User::where('id',$user->id)->first();
                    }
                }
            }
          
            if ($request->otp == $vrfy_otp) {
                $user->is_mobile_verified = 1;
                if($user->roles->contains('id',3)){
                    $user->is_vendor = 1;
                }
                $user->save();
                $u_otp->delete();

                $arr1 = array('{user}');
                $arr2 = array($user->first_name);
                $msg = str_replace($arr1, $arr2, trans('notifications.VERIFICATION'));
    
                Helper::fireBasePushNotification($user->id, 'DIRISE VERIFICATION',$msg);

                if($user->roles->contains('id',4)){
                    $bearor = $user->createToken('API Token');
                    $token = $bearor->accessToken;
                    $vendorAccessURL = url('login-vendor-with-token?token=').$bearor->token->id;
                    
                    return response()->json(['status' => true, 'message' => "Your account logged in successfully", 'token' => $token, 'user' => $user ,'vendorAccessURL' =>$vendorAccessURL ], 200);
                }else{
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

    

}



