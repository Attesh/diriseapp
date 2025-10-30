<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PickupPolicyCollection extends ResourceCollection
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
                'id'             => $data->id,
                'vendor_id'      => $data->vendor_id,
                'title'          => $data->title,
                'description'    => $data->description,
                'pick_option'    => $data->pick_option,
                'vendor_will_pay' => $data->vendor_will_pay ?? 0,
                'handling_days'  => $data->handling_days,
            ];
        });
    }
}
