<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class ReturnPolicyResource extends JsonResource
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
            'id'                    => $this->id,
            'user_id'               => $this->user_id,
            'title'                 => $this->title,
            'days'                  => $this->days,
            'policy_discreption'    => $this->policy_discreption,
            'return_shipping_fees'  => $this->return_shipping_fees ?? '',
            'no_return'             => boolval($this->no_return),
            'unit'                  => $this->unit ?? '',
            'is_default'            => boolval($this->is_default) ?? '',
        ];
    }
}
