<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\WithdrawalCollection;
use Illuminate\Support\Facades\Mail;
use App\Http\Resources\Admin\UserResource;
use Illuminate\Http\Request;
use App\Helper\ResponseBuilder;
use App\Models\Withdrow;
use Auth;
use App\Mail\NewSignUp;
use App\Mail\Mailtemp;
use App\Models\Mails;
use App\Models\Setting;
// use App\Models\BankAccount;
// use App\Models\OrderedProducts;
use App\Models\OrderedProducts;
use App\Models\VendorEarnings;
use App\Models\Tax;

class WithdrawalApiController extends Controller
{
    /**
     * Withdrawal Request Function.
     *
     * @return \Illuminate\Http\Response
     */
    public function list(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();

            $data = Withdrow::getDataByUserId($user->id);

            $this->response->earnedBalance = (string)$user->earned_balance ?? '';
            $this->response->withdrawalList = new WithdrawalCollection($data);
            return ResponseBuilder::success(trans('global.WITHDRAWAL_LIST'), $this->success, $this->response);
        } catch (\Exception $e) {
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }

    /**
     * Withdrawal Request Function.
     *
     * @return \Illuminate\Http\Response
     */
    public function withdrawalRequest(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            // return $user; 
            // Validation start
            $validSet = [
                'amount' => 'required | integer',
            ]; 

            $vendor =  VendorEarnings::where('vendor_id',Auth::user()->id)->where('payment_status','success')->sum('amount');
            $vendorWithdrawl = Withdrow::where('vendor_id',Auth::user()->id)->where('status',true)->sum('amount');
            $netBalance = $vendor - $vendorWithdrawl;
            if((float)$netBalance < $request->amount) {
                return ResponseBuilder::error(trans('global.INSUFFICIENT_BALANCE'), $this->success);
            }

             Withdrow::create([
                'vendor_id' => $user->id,
                'amount' => $request->amount,
                'status' => '0',
            ]);
            
            $settingData = Setting::getAllSettingData();
        
            // $img = url('/'.config('app.logo').'/'.$settingData['logo_1']);
            $mail_data = Mails::where('msg_category', 'withdraw request')->first();
            if(isset($mail_data)) {

                $arr1 = array( '{userMobile}','{amount}');
                $arr2 = array( $user->phone,$request->amount);

                $msg = $mail_data->message;
                $msg = str_replace($arr1, $arr2, $msg);
                $config = [
                    'from_email' => isset($mail_data->from_email) ? $mail_data->from_email : env('MAIL_FROM_ADDRESS'),
                    'name' => isset($mail_data->name) ? $mail_data->name : env('MAIL_FROM_NAME'),
                    'subject' => $mail_data->subject ?? 'withdrawal request', 
                    'message' => $msg,
                ];
  
                if(isset($settingData['email']) && !empty($settingData['email'])){
                    Mail::to($settingData['email'])->send(new Mailtemp($config));
                }
            }

            return ResponseBuilder::success(trans('global.WITHDRAWAL_REQUEST_SUCCESS'), $this->success, $this->response);
        } catch (\Exception $e) {
            return $e;
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }

    public static function taxtype()
    {
        $tax = Tax::all();
       
        if (!empty($tax)) {

            return response()->json(['status' => true, 'message' => "success", 'Tax' => $tax], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess"], 200);
        }
    }

    public function vendorEarning()
    {
        try {
            $user = Auth::guard('api')->user();
            $user_id = $user->id;
            $data = OrderedProducts::where('vendor_id', $user_id)->where('status','delivered')->sum('total_price');
            $data = number_format($data,3);
            if (!empty($data)) {
                return response()->json(['status' => true, 'message' => "success", 'vendor_earnings' => $data], 200);
            } else {
                return response()->json(['status' => false, 'message' => "unsuccess"], 404);
            }
        } catch (\Exception $e) {
            // return $e;
            // Log::error('Error in vendorEarning: ' . $e->getMessage());
            return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);

            return response()->json(['status' => false, 'message' => "Something went wrong. Please try again later."], 500);
        }
    }
    // public function vendorEarning()
    // {
    //     try {
    //         $user = Auth::guard('api')->user();
    //         $user_id = $user->id;
    //         $data = VendorEarnings::where('vendor_id', $user_id)->where('payment_status','success')->sum('amount');
    //         $data = number_format($data,3);
    //         if (!empty($data)) {
    //             return response()->json(['status' => true, 'message' => "success", 'vendor_earnings' => $data], 200);
    //         } else {
    //             return response()->json(['status' => false, 'message' => "unsuccess"], 404);
    //         }
    //     } catch (\Exception $e) {
    //         // return $e;
    //         // Log::error('Error in vendorEarning: ' . $e->getMessage());
    //         return response()->json(['status' => false, 'message' => "Something went wrong. Please try again later."], 500);
    //     }
    // }

}
