<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;

class BlogsCollection extends ResourceCollection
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
                'content' => $data->content,
                'type' => $data->type,
                'blog_image' => !empty($data->blog_image) ? url('blog-image/'.$data->blog_image) : '',
                'blog_video' => !empty($data->blog_video) ? url('blog-video/'.$data->blog_video) : '',
            ];
        });
    }
}
