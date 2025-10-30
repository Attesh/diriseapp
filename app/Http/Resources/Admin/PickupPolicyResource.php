<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class PickupPolicyResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->id ?? '',
            'vendor_id'      => $this->vendor_id ?? '',
            'title'          => $this->title ?? '',
            'description'    => $this->description ?? '',
            'pick_option'    => $this->pick_option ?? '',
            'vendor_will_pay' => $this->vendor_will_pay ?? 0,
            'handling_days'  => $this->handling_days ?? '',
        ];
    }
}
