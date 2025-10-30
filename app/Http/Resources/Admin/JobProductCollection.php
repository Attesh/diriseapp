<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\ResourceCollection;

class JobProductCollection extends ResourceCollection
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
            $galleryImage = [];
            if (!empty($data->gallery_image)) {
                foreach (json_decode($data->gallery_image) as $key1 => $value) {
                    $value1 = $value;
                    $value1 = url('products/gallery/' . $value);
                    $galleryImage[] = $value1;
                }
            }
            return [
                'id'          => $data->id,
                'vendor_id'   => $data->vendor_id ?? '',
                'job_cat'   => $data->jobCategory->title ?? '',
                'pname'  => $data->pname ?? '',
                'slug'  => $data->slug ?? '',
                'product_type' => $data->product_type,
                'item_type' => $data->item_type,
                'featured_image' => !empty($data->featured_image) ? url('products/feature/' . $data->featured_image) : '',
                // 'featured_image' => !empty($data->featured_image) ? url(config('app.feature_image').'/'.$data->featured_image) : '',
                'gallery_image' => $galleryImage ?? '',
                'in_stock' => $data->in_stock ?? '',
                'p_price' => $data->p_price ?? '',
                'jobseeking_or_offering' => $data->jobseeking_or_offering ?? '',
                'job_type' => $data->job_type ?? '',
                'job_model' => $data->job_model ?? '',
                'describe_job_role' => $data->describe_job_role ?? '',
                'linkdin_url' => $data->linkdin_url ?? '',
                'experience' => $data->experience ?? '',
                'salary' => $data->salary ?? '',
                'about_yourself' => $data->about_yourself ?? '',
                'job_hours' => $data->job_hours,
                'job_country_id' => $data->country->name ?? '',
                'job_state_id' => $data->state->state_name ?? '',
                'job_city_id' => $data->city->city_name ?? '',
                'phone'      => ($data->user->phone_country_code.''.$data->user->phone) ?? '',
                'upload_cv' => !empty($data->upload_cv) ? url('job/cv/' . $data->upload_cv) : '',
                'account_status' => ($data->is_publish == 1) ? 'Verified' : 'Un-verified',
                'is_complete' => $data->is_complete,
                // 'feature_image_app' => !empty($data->image) ? url(config('app.feature_image').'/'.$data->image) : '',
                // 'feature_image_web' => !empty($data->image) ? url(config('app.gallery_image').'/'.$data->image) : '',
         
            ];
        });
    }
}
