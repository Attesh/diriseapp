<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ProductSponsorCollection extends ResourceCollection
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
                'id'              => $data->id,
                'vendor_id'       => $data->vendor_id,
                'sponsor_type'    => $data->sponsor_type,
                'sponsor_name'    => $data->sponsor_name,
                'sponsor_logo'    => !empty($data->sponsor_logo) ?  url('product-sponsor',$data->sponsor_logo) : '',
              
            ];
        });
    }
}
