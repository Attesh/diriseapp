<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helper\ResponseBuilder;
use App\Helper\Helper;
use App\Http\Resources\Admin\BankAccountResource;
use App\Models\Bank;
use App\Models\BankAccount;
use Auth;

class BankApiController extends Controller
{
    /**
     * All Banks List.
     *
     * @return \Illuminate\Http\Response
     */
    public function banksList() {
        try {
            
            $data = Helper::getBanks();
         
            if(!isset($data)) {
                return ResponseBuilder::error(trans('global.NO_BANK'),$this->success);
            }
            $this->response->banks = $data;
            return ResponseBuilder::success(trans('global.BANKS_LIST'),$this->success,$this->response);

        } catch (\Exception $e) {
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }

    /**
     * Display a Account Details of User.
     *
     * @return \Illuminate\Http\Response
     */
    public function accountDetail() {
        try {
            $user = Auth::guard('api')->user();
            // $vendorBank = VendorProfile::where('user_id',$user->id)->select('id','bank_name','account_no','ifsc_code','account_holder_name')->first();
            $vendorBank = BankAccount::where('user_id',$user->id)->first();
            if(!empty($vendorBank))
            {
                $this->response = new BankAccountResource($vendorBank);
            } else {
                return ResponseBuilder::error(trans('global.NO_ACCOUNT'),$this->success, []);
            }
            return ResponseBuilder::success(trans('global.ACCOUNT_DETAIL'),$this->success,$this->response);

        } catch (\Exception $e) {
            // return $e;
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }

    /**
     * Add/Edit User Account Details
     *
     * @return \Illuminate\Http\Response
     */
    public function addAccountDetail(Request $request) {
        try {
            // Validation start
            $validSet = [
                'bank' => 'required | integer',
                'account_holder_name' => 'required',
                'account_no' => 'required | integer',
                'ifsc_code' => 'required',
            ]; 
          
            // Validation end
            $user = Auth::guard('api')->user();
            $data = BankAccount::getAccountDetailByUserId($user->id);
            // return $data;

            if($data) {

                $data->bank_id = $request->bank;
                $data->user_id = $user->id;
                $data->account_holder_name = $request->account_holder_name;
                $data->account_no = $request->account_no;
                $data->ifsc_code = strtoupper($request->ifsc_code);
                $data->update();

                $this->response = new BankAccountResource($data);
                return ResponseBuilder::success(trans('global.ACCOUNT_DETAIL'),$this->success,$this->response);
            }
            $bankAccount = BankAccount::create(
                [
                    'bank_id' => $request->bank,
                    'user_id' => $user->id,
                    'account_holder_name' => $request->account_holder_name,
                    'account_no' => $request->account_no,
                    'ifsc_code' => strtoupper($request->ifsc_code),
                ]);

            if(!$bankAccount) {
                return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
            }

            $this->response = new BankAccountResource($bankAccount);
            return ResponseBuilder::success(trans('global.ACCOUNT_DETAIL'),$this->success,$this->response);

        } catch (\Exception $e) {
            // return $e;
            return ResponseBuilder::error(trans('global.SOMETHING_WENT'),$this->badRequest);
        }
    }
}
