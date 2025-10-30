<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;

use Carbon\Carbon;
use Auth;
use App\Helper\Helper;
use Validator;
use Illuminate\Http\Request;
use App\Models\UserPlanInventory;
use App\Models\VenderPlan;
use App\Models\User;
use DateTime;
class PaymentController extends Controller
{
    public function makePayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'plan_id' => 'required',
            'callback_url' => 'required',
        ]);
        $user = Auth::guard('api')->user();
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 200);
        }
        // $venderPlan = VenderPlan::where('id',$request->plan_id)->first();
        // if(!$venderPlan){
        //     return response()->json(['status' => false,'message' => 'Select valid plan'], 200);
        // }      
        try {

            /**Uncomment the code when use card for payment**/

            if (empty($user->email)) {
                return response()->json(['status' => false, 'message' => 'Payment failed. Please update your email address'], 200);
            }
            /**Test code for direct payment success */
            $carbonNow = Carbon::now();
            // $venderPlan = VenderPlan::where('id',$request->plan_id)->first();
            // if($venderPlan){
            $getUser = User::where('id', $user->id)->first();
            $getUser->active_plan_id = $request->plan_id ?? '1';
            $getUser->plan_start_date = Carbon::now();
            if (!empty($getUser->plan_expire_date) && $getUser->plan_expire_date > Carbon::now()) {
                $activePlanDate = $getUser->plan_expire_date;
                $date = Carbon::createFromFormat('Y-m-d H:i:s', $activePlanDate);
                $date = $date->addDays('365');
                // $date = $date->addDays($venderPlan->validity);
                $getUser->plan_expire_date = $date;

            } else {
                $getUser->plan_expire_date = $carbonNow->add('365', 'days');
                // $getUser->plan_expire_date = $carbonNow->add($venderPlan->validity,'days');
            }
            $getUser->active_plan_id = $request->plan_id ?? '1';
            $getUser->save();


            // }
            return response()->json(['status' => true, 'message' => 'success', 'URL' => ''], 200);

            return response()->json(['status' => true, 'message' => 'success', 'URL' => $makePayment['transaction']['url'] ?? ''], 200);

        } catch (\Exception $th) {
            return response()->json(['status' => false, "message" => "Sorry, we couldn't achieve your request at the moment. Please try again later",], 400);
        }



    }
    // public function makePayment(Request $request){
    //     $validator = Validator::make($request->all(), [
    //         'plan_id' => 'required',
    //         'callback_url' => 'required',
    //     ]);
    //     $user = Auth::guard('api')->user();
    //     if ($validator->fails()) {
    //         return response()->json(['status' => false,'message' =>$validator->errors()->first()], 200);
    //     }
    //     $venderPlan = VenderPlan::where('id',$request->plan_id)->first();
    //     if(!$venderPlan){
    //         return response()->json(['status' => false,'message' => 'Select valid plan'], 200);
    //     }      
    //     try {

    //     /**Uncomment the code when use card for payment**/

    //     //   $create = Helper::tapPaymentCreateToken($request->card_number,$request->exp_month,$request->exp_year,$request->cvc,'Omi');
    //     //   if(!isset($create['id']) || empty($create['id'])){
    //     //     return response()->json(['status' => false,'message' => "Payment failed. Please check card details"], 200);
    //     //   }
    //     //   $token = $create['id'];

    //       if(empty($user->email)){
    //         return response()->json(['status' => false,'message' => 'Payment failed. Please update your email address'], 200);
    //       }
    //       /**Test code for direct payment success */
    //       $carbonNow =  Carbon::now();
    //       $venderPlan = VenderPlan::where('id',$request->plan_id)->first();
    //       if($venderPlan){
    //           $getUser = User::where('id',$user->id)->first();
    //           $getUser->active_plan_id = $request->plan_id;
    //           $getUser->plan_start_date = Carbon::now();
    //           if(!empty($getUser->plan_expire_date) && $getUser->plan_expire_date > Carbon::now()){
    //               $activePlanDate = $getUser->plan_expire_date;
    //               $date = Carbon::createFromFormat('Y-m-d H:i:s', $activePlanDate);
    //               $date = $date->addDays($venderPlan->validity);
    //               $getUser->plan_expire_date = $date;

    //           }else{
    //               $getUser->plan_expire_date = $carbonNow->add($venderPlan->validity,'days');
    //           }
    //           $getUser->active_plan_id = $request->plan_id;
    //           $getUser->save();


    //         }
    //        return response()->json(['status' => true,'message' => 'success' , 'URL' =>  ''], 200);

    //           /**Test code for direct payment success end */


    //       /**Important code for payment */


    //     //   $amount = $venderPlan->amount;
    //     //   $customerName = !empty($user->first_name) ? $user->first_name : (!empty($user->last_name) ? $user->last_name : $user->name ?? 'Dirise User');
    //     //   $customerEmail = $user->email;
    //     //   $customerPhone = '7340252552';
    //     //   $makePayment = Helper::createPayment($amount,$customerName,$customerEmail,$customerPhone,$token ?? '');

    //     //  if(!isset($makePayment['transaction']['url']) || empty($makePayment['transaction']['url'])){
    //     //     return response()->json(['status' => false,'message' => 'Payment failed. Please try again'], 200);
    //     //  }
    //     //  UserPlanInventory::create([
    //     //     'user_id' => $user->id,
    //     //     'tap_payment_id' => $makePayment['id'],
    //     //     'response' => json_encode($makePayment['transaction'],true),
    //     //     'amount' => $amount,
    //     //     'plan_id' => $venderPlan->id,
    //     //     'callback_url' => $request->callback_url,
    //     //  ]);
    //      return response()->json(['status' => true,'message' => 'success' , 'URL' => $makePayment['transaction']['url'] ?? ''], 200);

    //     } catch (\Exception $th) {

    //         return response()->json(['status' => false, "message" => "Sorry, we couldn't achieve your request at the moment. Please try again later", ], 400);
    //         // return response()->json([
    //         //     "message" => $th->getMessage(),
    //         // ], 400);
    //     }



    // }

    public function tapPayment(Request $request)
    {

        if ($request->paymentId && $request->Id) {
            $keyId = $request->paymentId;
            $KeyType = $request->Id;

            $postFields = [
                'Key' => $keyId,
                'KeyType' => 'PaymentId'
            ];
            $apiKey = env("FATOORAH_API_KEY", "");
            $apiURL = env("FATOORAH_API_URL", "");
            $json = Helper::MyFatoorahCheckPayment($postFields);

            $userPlanInventory = UserPlanInventory::where('InvoiceId', $json->Data->InvoiceId)->first();
            if ($userPlanInventory) {
                $data['callback_url'] = $userPlanInventory->callback_url;
            } else {
                $data['callback_url'] = '#';
            }
            if ($json->IsSuccess && $json->Data->InvoiceStatus == 'Paid') {
                $data['id'] = $json->Data->InvoiceTransactions[0]->PaymentId ?? '';
                $data['amount'] = number_format($json->Data->InvoiceTransactions[0]->PaidCurrencyValue, 2) ?? '';
                $data['currency'] = $json->Data->InvoiceTransactions[0]->Currency ?? '';

                if ($json->Data->InvoiceStatus == 'Paid') {

                    if (isset($userPlanInventory) && !empty($userPlanInventory) && $userPlanInventory->status == 'pending') {
                        $carbonNow = Carbon::now();
                        $venderPlan = VenderPlan::where('id', $userPlanInventory->plan_id)->first();
                        if ($venderPlan) {
                            $getUser = User::where('id', $userPlanInventory->user_id)->first();
                            $getUser->active_plan_id = $userPlanInventory->plan_id;
                            $getUser->plan_start_date = Carbon::now();
                            if (!empty($getUser->plan_expire_date) && $getUser->plan_expire_date > Carbon::now()) {
                                $activePlanDate = $getUser->plan_expire_date;
                                $date = Carbon::createFromFormat('Y-m-d H:i:s', $activePlanDate);
                                $date = $date->addDays($venderPlan->validity);
                                $getUser->plan_expire_date = $date;

                            } else {
                                $getUser->plan_expire_date = $carbonNow->add($venderPlan->validity, 'days');
                            }
                            $getUser->active_plan_id = $userPlanInventory->plan_id;
                            $getUser->save();

                            $userPlanInventory->status = 'success';
                            $userPlanInventory->save();
                        }
                    }

                    return view('payment-success', $data);
                }
            } elseif (!empty($json)) {
                $data['id'] = $json->Data->InvoiceTransactions[0]->PaymentId ?? '';
                $data['amount'] = number_format($json->Data->InvoiceTransactions[0]->PaidCurrencyValue, 2) ?? '';
                $data['currency'] = $json->Data->InvoiceTransactions[0]->Currency ?? '';
                return view('payment-failed', $data);
            } else {
                return "Something went wrong";
            }
        }

        return "Something went wrong";


        /**Code for Tap Payment Gateway check trans staus and redirect to screen */

        // $makePayment = Helper::checkPaymentStatus($request->tap_id);
        // $userPlanInventory = UserPlanInventory::where('tap_payment_id',$makePayment['id'])->first();
        // if($userPlanInventory){
        //     $data['callback_url'] = $userPlanInventory->callback_url;
        // }else{
        //     $data['callback_url'] = '#';
        // }
        // $data['id'] = $makePayment['id'];
        // $data['amount'] = $makePayment['amount'];
        // $data['currency'] = $makePayment['currency'];


        // if($makePayment['status']=='FAILED'){
        //     return view('payment-failed',$data);
        // }
        // if($makePayment['status']=='CAPTURED'){

        //     if(isset($userPlanInventory) && !empty($userPlanInventory) && $userPlanInventory->status == 'pending'){
        //         $carbonNow =  Carbon::now();
        //         $venderPlan = VenderPlan::where('id',$userPlanInventory->plan_id)->first();
        //         if($venderPlan){
        //             $getUser = User::where('id',$userPlanInventory->user_id)->first();
        //             $getUser->active_plan_id = $userPlanInventory->plan_id;
        //             $getUser->plan_start_date = Carbon::now();
        //             if(!empty($getUser->plan_expire_date) && $getUser->plan_expire_date > Carbon::now()){
        //                 $activePlanDate = $getUser->plan_expire_date;
        //                 $date = Carbon::createFromFormat('Y-m-d H:i:s', $activePlanDate);
        //                 $date = $date->addDays($venderPlan->validity);
        //                 $getUser->plan_expire_date = $date;

        //             }else{
        //                 $getUser->plan_expire_date = $carbonNow->add($venderPlan->validity,'days');
        //             }
        //             $getUser->active_plan_id = $userPlanInventory->plan_id;
        //             $getUser->save();

        //             $userPlanInventory->status = 'success';
        //             $userPlanInventory->save();
        //     }
        //     }

        //     return view('payment-success',$data);
        // }


    }
    public function checkPaymentStatus($tapTranID)
    {
        return Helper::checkPaymentStatus($tapTranID);
    }
    public function tapPaymentFailed()
    {
        $data = [];
        return view('payment-failed', $data);
    }

}
