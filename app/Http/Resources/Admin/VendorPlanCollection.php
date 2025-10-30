<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;
use Auth;
use App\Helper\Helper;
class VendorPlanCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return $this->collection->map(function($data) {
            $datas = '';
            if($data->business_type == 'personal'){
                $datas = $data->amount - ($data->amount * 30)/100;
            }

            if($data->business_type == 'company'){
                $datas = $data->amount - ($data->amount *50)/100;
            }
            return [
                'id'     => $data->id,
                'title' => $data->title,
                'business_type' => $data->business_type,
                'amount' => $data->amount,
                'discount_plan_amount' => $datas,
                'currency' => $data->currency,
                'validity' => $data->validity,
                'label'    => $data->validity == '15' ? 'Trial' : (Helper::yearfm(number_format($data->validity/30,0))),
                // 'label' => $data->validity == '15' ? 'Trial' : $this->calculateValidityLabel($data->validity),
            ];
        });
    }
    // Add a new method to your class
    // protected function calculateValidityLabel($validity)
    // {
    //     $validityMonths = number_format($validity / 30, 0);
    //     $validityYears = number_format($validity / 365, 0);

    //     if ($validityMonths < 12) {
    //         return Helper::yearfm($validityMonths);
    //     } else {
    //         return Helper::yearfm($validityYears) . ' ' . Helper::yearfm($validityMonths % 12);
    //     }
    // }
}
