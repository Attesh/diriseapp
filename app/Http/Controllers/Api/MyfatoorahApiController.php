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
class MyfatoorahApiController extends Controller

{
    /**
     * make payment through myFatoorah payment gateway api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function makePayment(Request $request){
        $validator = Validator::make($request->all(), [
            // 'plan_id' => 'required',
            'callback_url' => 'required',
            'failure_url' => 'required',
            'payment_method' => 'required',
        ]);
        $user = Auth::guard('api')->user();
        if ($validator->fails()) {
            return response()->json(['status' => false,'message' =>$validator->errors()->first()], 200);
        }
        $venderPlan = VenderPlan::where('validity',365)->first();
        // $venderPlan = VenderPlan::where('id',$request->plan_id)->first();
        // dd($venderPlan);

        if(!$venderPlan){
            return response()->json(['status' => false,'message' => 'Select valid plan'], 200);
        }      
        try {
        
            if($user->active_plan_id != null && ($user->vendor_type == 'advertisement' || $user->vendor_type == 'personal')){
                if($venderPlan->business_type == 'personal' ){
                    $amount = 1;
                    // $amount = $venderPlan->amount - ($venderPlan->amount * $venderPlan->discount)/100;
                }elseif($venderPlan->business_type == 'company'){
                    $amount = 1;
                    // $amount = $venderPlan->amount - ($venderPlan->amount * $venderPlan->discount)/100;
                }else{
                    $amount = 1;
                    // $amount = $venderPlan->amount;
                }
            }else{
                $amount = 1;
                // $amount = $venderPlan->amount;
            }

          $customerName = !empty($user->first_name) ? $user->first_name : (!empty($user->last_name) ? $user->last_name : $user->name ?? 'Dirise User');
          $customerEmail = $user->email;
          $customerPhone = '7340252552';
          
          $ipPostFields = [
            'InvoiceAmount' => $amount,
            'CurrencyIso' => 'KWD',
          ];
          $paymentMethodId = $request->payment_method;
          //Call endpoint
          $paymentMethods = Helper::initiatePaymentFatoorah($ipPostFields);

          $postFields = [
            //Fill required data
            'CustomerName' => $user->first_name,
            'paymentMethodId' => $paymentMethodId,
            'InvoiceValue'    => $amount,
            'CallBackUrl'     => url('api/tap-payment'),
            'ErrorUrl'        => url('api/tap-payment'),  
            'UserDefinedField'=> "CK-12345",
            // 'RecurringModel'  => [
            //     'RecurringType' => "Custom",
            //     'IntervalDays'  => $venderPlan->validity,
            //     'Iteration'     => 0
            // ],
            // 'UserDefinedField'=> "", 
          ];
        
        $data = Helper::executePaymentFatoorah($postFields);
       
        $invoiceId   = $data->InvoiceId;
        $paymentLink = $data->PaymentURL;
        $recurringId = $data->RecurringId;
        // $RecurringType  = $data->RecurringType;
         if(!isset($data) || empty($data->PaymentURL)){
            return response()->json(['status' => false,'message' => 'Payment failed. Please try again'], 200);
         }
         UserPlanInventory::create([
            'user_id' => $user->id,
            'response' => $paymentLink,
            'InvoiceId' => $data->InvoiceId,
            'amount' => $amount,
            'plan_id' => $venderPlan->id,
            'callback_url' => $request->callback_url,
            'failure_url' => $request->failure_url,
            // 'RecurringType' => "Custom",
            // 'IntervalDays' => $venderPlan->validity,
            // 'Iteration' => 0,
            // // 'RetryCount' => 2,
            // 'RecurringId' => $recurringId ?? ''
         ]);
         return response()->json(['status' => true,'message' => 'success' , 'URL' => $paymentLink ?? ''], 200);
        //  return response()->json(['status' => true,'message' => 'success' , 'URL' => $paymentLink ?? '','RecurringId' => $recurringId ?? ''], 200);

        } catch (\Exception $e) {
            // return $e;
            return response()->json(['status' => false, "message" => "Sorry, we couldn't achieve your request at the moment. Please try again later", ], 400);
        }


         
    }

    /**
     * get all payment methods api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function paymetMethod(){
        $response = Helper::FatoohpaymetMethod();
        $data = json_decode($response,true);
    
        return response()->json(['status' => true,'message' => 'success' , 'data' => $data['Data']['PaymentMethods'] ?? []], 200);
    }

    /**
     * tap payment api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function tapPayment(Request $request){
     
        $makePayment = Helper::checkPaymentStatus($request->tap_id);
        $userPlanInventory = UserPlanInventory::where('tap_payment_id',$makePayment['id'])->first();
        
        $data['id'] = $makePayment['id'];
        $data['amount'] = $makePayment['amount'];
        $data['currency'] = $makePayment['currency'];
        if($userPlanInventory){
            $data['callback_url'] = $makePayment['status']=='CAPTURED' ? $userPlanInventory->callback_url : $userPlanInventory->failure_url;
        }else{
            $data['callback_url'] = '#';
        }

        if($makePayment['status']=='FAILED'){
            return view('payment-failed',$data);
        }
        if($makePayment['status']=='CAPTURED'){
           
            if(isset($userPlanInventory) && !empty($userPlanInventory) && $userPlanInventory->status == 'pending'){
                $carbonNow =  Carbon::now();
                $venderPlan = VenderPlan::where('id',$userPlanInventory->plan_id)->first();
                if($venderPlan){
                    $getUser = User::where('id',$userPlanInventory->user_id)->first();
                    $getUser->active_plan_id = $userPlanInventory->plan_id;
                    $getUser->plan_start_date = Carbon::now();
                    if(!empty($getUser->plan_expire_date) && $getUser->plan_expire_date > Carbon::now()){
                        $activePlanDate = $getUser->plan_expire_date;
                        $date = Carbon::createFromFormat('Y-m-d H:i:s', $activePlanDate);
                        $date = $date->addDays($venderPlan->validity);
                        $getUser->plan_expire_date = $date;
                     
                    }else{
                        $getUser->plan_expire_date = $carbonNow->add($venderPlan->validity,'days');
                    }
                    $getUser->active_plan_id = $userPlanInventory->plan_id;
                    $getUser->save();
                    
                    $userPlanInventory->status = 'success';
                    $userPlanInventory->save();
            }
            }
            
            return view('payment-success',$data);
        }
   

    }

    /**
     * check payment status api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function checkPaymentStatus($tapTranID){
        return  Helper::checkPaymentStatus($tapTranID);
    }

    /**
     * upload supplier documents api.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function testUploadDoc() {
        $apiURL = 'https://apitest.myfatoorah.com';
        $apiKey = '2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM'; //Test token value to be placed here: https://myfatoorah.readme.io/docs/test-token

        $file     = 'https://dirise.eoxyslive.com/images/Admin-Profile.png'; //file url
        $contents = file_get_contents($file); //read file using upload form or any way you like

        $fileName  = basename($file);
        $mediaType = 'png';
        $buffer    = base64_encode($contents);

        //optional set expire date
        $ExpireDate = new \DateTime('now', new \DateTimeZone('Asia/Kuwait'));
        $ExpireDate->modify("+365 day");

        $postFields = [
            //Fill required data
            'FileUpload'   => [
                'FileName'  => $fileName,
                'MediaType' => $mediaType,
                'Buffer'    => $buffer
            ],
            'FileType'     => 5, //check FileType values in documentationFileType
            'SupplierCode' => 4,
                //Fill optional data
                //'ExpireDate'   => $ExpireDate->format('Y-m-d\TH:i:s')
        ];

        //Call endpoint
        $link = $this->uploadSupplierDocument($apiURL, $apiKey, $postFields);

        //Display the result
        // echo "Click on <a href='$link' target='_blank'>$link</a> to see the uploaded file.";
        echo "Click on <a href='$link'></a> to see the uploaded file.";
        die;
    }

    function uploadSupplierDocument($apiURL, $apiKey, $postFields) {
        $json = Helper::callAPI("$apiURL/v2/UploadSupplierDocument", $apiKey, $postFields, 'PUT');
        return $json->Message;
    }

}
