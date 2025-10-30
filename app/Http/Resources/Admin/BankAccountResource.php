<?php

namespace App\Http\Resources\Admin;

use App\Helper\Helper;
use Illuminate\Http\Resources\Json\JsonResource;

class BankAccountResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $bankDetails = $this->getBankDetails($this->bank_name);

        return [
            'id' => $this->id,
            // 'bank' => $bankDetails->Text ?? null,
            'bank' => $this->bank_id,
            'account_holder_name' => (string) $this->account_holder_name,
            'account_no' => $this->account_no,
            'ifsc_code' => (string) $this->ifsc_code,
        ];
    }

    private function getBankDetails($bankId)
    {
        $bankList = Helper::getBanks();
        $bankDetails = collect($bankList)->Where('Value', $bankId)->first();
        // dd($bankList);
        return $bankDetails;
    }
}
