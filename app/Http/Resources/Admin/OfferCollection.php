<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;

class OfferCollection extends ResourceCollection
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
                'description'    => $data->description,
                // 'product_id'     => $data->pname->pname,
                'product_id'     => $data->product_id,
                'banner_img'     => !empty($data->banner_img) ? url('offer/' . $data->banner_img) : '',
            ];
        });
    }
}
