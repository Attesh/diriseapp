<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductSponsorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id'              => $this->id ?? '',
            'vendor_id'       => $this->vendor_id ?? '',
            'sponsor_type'    => $this->sponsor_type ?? '',
            'sponsor_name'    => $this->sponsor_name ?? '',
            'sponsor_logo'    => !empty($this->sponsor_logo) ?  url('product-sponsor',$this->sponsor_logo) : '',
        ];
    }
}
