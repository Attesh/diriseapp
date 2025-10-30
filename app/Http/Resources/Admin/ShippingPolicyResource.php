<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class ShippingPolicyResource extends JsonResource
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
            'id' => $this->id ?? '',
            'vendor_id' => $this->vendor_id ?? '',
            'title' => $this->title ?? '',
            'days' => $this->days ?? 0,
            'description' => $this->description ?? '',
            'shipping_type' => $this->shipping_type ?? '',
            // 'free_for' => $this->free_for,
            'above_shipping' => $this->above_shipping ?? '',
            'shipping_zone' => $this->shipping_zone ?? '',
            'range1_min' => $this->range1_min ?? '',
            'range1_max' => $this->range1_max ?? '',
            'range1_percent' => $this->range1_percent ?? '',
            'range2_min' => $this->range2_min ?? '',
            'range2_max' => $this->range2_max ?? '',
            'range2_percent' => $this->range2_percent ?? '',
            'price_limit' => $this->price_limit ?? '',
        ];
    }
}
