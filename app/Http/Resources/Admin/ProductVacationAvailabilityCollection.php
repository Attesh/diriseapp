<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;
use Carbon\Carbon;
use App\Helper\Helper;
class ProductVacationAvailabilityCollection extends ResourceCollection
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
                'id'             => $data->id ?? '',
                'product_id'       => $data->product_id ?? '',
                'product_availability_id'      => $data->product_availability_id ?? '',
                'vendor_id'        => $data->vendor_id ?? '',
                'vacation_type'=> $data->vacation_type ?? '',
                'vacation_from_date'  => $data->vacation_from_date ?? '',
                'vacation_to_date'          => $data->vacation_to_date ?? '',
            ];
        });
    }
}
