<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;

class UserCategoryCollection extends ResourceCollection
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
                'store_name' => $data->name,
                'email' => $data->email,
                'store_phone' => $data->store_phone,
                'description' => $data->description,
                'store_logo' => !empty($data->image) ? url(config('app.store_logo').'/'.$data->image) : '',
                'store_image' => !empty($data->image) ? url(config('app.store_image').'/'.$data->image) : '',
            ];
        });
    }
}
