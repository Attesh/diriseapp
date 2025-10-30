<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ReturnPolicyCollection extends ResourceCollection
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
                'id'                    => $data->id,
                'user_id'               => $data->user_id,
                'title'                 => $data->title,
                'days'                  => $data->days,
                'policy_discreption'    => $data->policy_discreption,
                'return_shipping_fees'  => $data->return_shipping_fees ?? '',
                'no_return'             => boolval($data->no_return),
                'unit'                  => $data->unit ?? '',
                'is_default'            => boolval($data->is_default) ?? '',
            ];
        });
    }
}
