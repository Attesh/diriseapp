<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class LegelDocumentResource extends JsonResource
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
                'id'             => $this->id,
                'title'          => $this->title,
                'description'    => $this->description,
                'file'           => !empty($this->file) ? url('legal-document/' . $this->file) : '',
        ];
    }
}
