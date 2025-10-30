<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ProductRemarkCollection extends ResourceCollection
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
            if($data->user_id == 1){
                $postedBy = 'Admin';
            }else{
                $postedBy = 'You';
            }
            return [
                'id'         => $data->id,
                'user_id'    => $data->user_id,
                'product_id' => $data->product_id,
                'remark'     =>  $data->remark,
                'date'       => $data->created_at->format('Y/M/d'),
                'posted_by'  => $postedBy
            ];
        });
    }
}
