<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class AuthersCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
      return  $this->collection->map(function ($data){
            return [
                'id' => $data->id,
                'name' => $data->first_name ?? '',
                'profile_image' =>  ($data->profile_image) ? url('user-profile',$data->profile_image) : '',
                'items_count' => count($data->products),
           
            ];
        });
    }
}
