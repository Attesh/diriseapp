<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id ?? '',
            'user_id' => $this->user_id ?? '',
            'is_login' => $this->is_login ?? '',
            'giveaway_id' => $this->giveaway_id ?? '',
            'first_name' => $this->first_name ?? '', // Allow null values
            'last_name' => $this->last_name ?? '', // Allow null values
            'email' => $this->email ?? '',
            'company_name' => $this->company_name ?? '',
            'phone' => $this->phone ?? '', // Allow null values
            'address_type' => $this->address_type ?? '',
            'type' => $this->type ?? 0,
            'is_default' => $this->is_default ?? '',
            'address' => $this->address ?? '',
            'address2' => $this->address2 ?? '',
            'city' => $this->city ?? '',
            'country' => $this->country ?? '',
            'state' => $this->state ?? '',
            'town' => $this->town ?? '',
            'country_id' => $this->country_id ?? '',
            'state_id' => $this->state_id ?? '',
            'city_id' => $this->city_id ?? '',
            'title' => $this->title ?? '',
            'zip_code' => $this->zip_code ?? '',
            'instruction' => $this->instruction ?? '',
            'landmark' => $this->landmark ?? '',
        ];
    }
}
