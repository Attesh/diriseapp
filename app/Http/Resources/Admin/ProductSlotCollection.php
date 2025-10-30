<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ProductSlotCollection extends ResourceCollection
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
                'id'                      => $data->id,
                'product_id'              => $data->product_id,
                'week_day'                => $data->week_day,
                'product_availability_id' => $data->product_availability_id,
                'vendor_id'               => $data->vendor_id,
                'time_sloat'              => $data->time_sloat,
                'time_sloat_end'          => $data->time_sloat_end,
                'is_booked'               => boolval($data->is_booked),
            ];
        });
    }
}
