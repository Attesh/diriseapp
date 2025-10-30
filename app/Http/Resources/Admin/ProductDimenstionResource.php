<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductDimenstionResource extends JsonResource
{
    public function toArray($request)
    {
        // if(!empty($this->weight_unit))
        $weightUnit = !empty($this->weight_unit) ? ucfirst(implode('/',[$this->weight_unit,$this->units])) : '';
    
        return [
            'id' => $this->id ?? '',
            'product_id' => $this->product_id ?? '',
            'weight' => $this->weight ?? '',
            // 'weight_unit' => $weightUnit ?? '',
            'weight_unit' => $this->weight_unit ?? '',
            'material' => $this->material ?? '',
            'type_of_packages' => $this->type_of_packages ?? '',
            'number_of_package' => $this->number_of_package ?? '',
            'description' => $this->description ?? '',
            'box_dimension' => $this->box_dimension ?? '',
            'box_height' => $this->box_height ?? 0,
            'box_width' => $this->box_width ?? 0,
            'box_length' => $this->box_length ?? 0,
            'units' => $weightUnit ?? '',
            // 'units' => $this->units ?? '',
        ];
    }
}
