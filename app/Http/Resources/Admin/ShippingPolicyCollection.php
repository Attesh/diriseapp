<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ShippingPolicyCollection extends ResourceCollection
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
            return [
                'id' => $data->id,
                'vendor_id' => $data->vendor_id,
                'title' => $data->title,
                'days' => $data->days,
                'description' => $data->description,
                'shipping_type' => $data->shipping_type,
                // 'free_for' => $data->free_for,
                'above_shipping' => $data->above_shipping,
                'shipping_zone' => $data->shipping_zone,
                'range1_min' => $data->range1_min,
                'range1_max' => $data->range1_max,
                'range1_percent' => $data->range1_percent,
                'range2_min' => $data->range2_min,
                'range2_max' => $data->range2_max,
                'range2_percent' => $data->range2_percent,
                'price_limit' => $data->price_limit,
            ];
        });
    }
}
