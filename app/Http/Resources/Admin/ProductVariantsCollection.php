<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ProductVariantsCollection extends ResourceCollection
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
           
            $dataImage = json_decode ($data->variant_images, true);
          
            return [
                'id'        => $data->id,
                'parent_id' => $data->parent_id,
                'p_id' => $data->p_id,
                // 'variant_id' => $data->variant_id,
                'variant_value' => json_decode ($data->variant_value),
                // 'variant_value' => $data->variant_value,
                'variant_sku' => $data->variant_sku,
                'variant_price' => $data->variant_price,
                'variant_stock' => $data->variant_stock, 
                'variant_images' => !empty($data->variant_images) ? url('products/gallery/'.$dataImage[0]) : '',
            ];
        });
    }
}
