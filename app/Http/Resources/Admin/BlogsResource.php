<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class BlogsResource extends JsonResource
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
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'type' => $this->type,
            'blog_image' => !empty($this->blog_image) ? url('blog-image/'.$this->blog_image) : '',
            'blog_video' => !empty($this->blog_video) ? url('blog-video/'.$this->blog_video) : '',
        ];
    }
}
