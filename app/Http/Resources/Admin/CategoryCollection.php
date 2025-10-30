<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;

class CategoryCollection extends ResourceCollection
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
                'id' => $data->id,
                'title' => $data->title,
                'parent_id' => $data->parent_id,                
                'discription' => $data->discription,                
                'status' => $data->status,
                'slug' => $data->slug,
                // 'category_image',
                'arab_title' => $data->arab_title,
                'arab_description' => $data->arab_description,
                'category_image' => !empty($data->image) ? url(config('app.category_image').'/'.$data->image) : '',
            ];
        });
    }
}
