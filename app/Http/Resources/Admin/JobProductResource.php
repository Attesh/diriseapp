<?php

namespace App\Http\Resources\Admin;

use App\Helper\Helper;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;

class JobProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $galleryImage = [];
        if (!empty($this->gallery_image)) {
            foreach (json_decode($this->gallery_image) as $key1 => $value) {
                $value1 = $value;
                $value1 = url('products/gallery/' . $value);
                $galleryImage[] = $value1;
            }
        }

        $categories = Category::whereIn('id', explode(',', $this->job_cat))
        ->select('id', 'title')
        ->get();

        $categoriesArray = $categories->map(function ($category) {
            return [
                'id' => $category->id,
                'title' => $category->title
            ];
        })->toArray();

        // $giveawayProduct->cat_id = $categoriesArray;

        return [
            'id'          => $this->id,
            'vendor_id'   => $this->vendor_id ?? '',
            'store_name'  => !empty($this->user->store_name) ? $this->user->store_name : ($this->user->first_name.' '.$this->user->last_name),
            'store_email'  => !empty($this->vendorProfile->business_email) ? $this->vendorProfile->business_email : ($this->user->email),
            'store_phone'  => !empty($this->user->phone) ? ($this->user->phone_country_code.''.$this->user->phone) : '',
            'store_linked_in' => $this->vendorSetting->value ?? '',
            'stoer_address'  => new AddressResource($this->userAddress),
            'job_cat'   => $categoriesArray ?? '',
            'pname'  => $this->pname ?? '',
            'slug'  => $this->slug ?? '',
            'product_type' => $this->product_type,
            'item_type' => $this->item_type,
            'featured_image' => !empty($this->featured_image) ? url('products/feature/' . $this->featured_image) : '',
            // 'featured_image' => !empty($this->featured_image) ? url(config('app.feature_image').'/'.$this->featured_image) : '',
            'gallery_image' => $galleryImage ?? '',
            'in_stock' => $this->in_stock ?? '',
            'p_price' => $this->p_price ?? '',
            'jobseeking_or_offering' => $this->jobseeking_or_offering ?? '',
            'job_type' => $this->job_type ?? '',
            'job_model' => $this->job_model ?? '',
            'describe_job_role' => $this->describe_job_role ?? '',
            'linkdin_url' => $this->linkdin_url ?? '',
            'experience' => $this->experience ?? '',
            'salary' => $this->salary ?? '',
            'about_yourself' => $this->about_yourself ?? '',
            'job_hours' => $this->job_hours,
            'job_country_id' => $this->country->name ?? '',
            'job_state_id' => $this->state->state_name ?? '',
            'job_city_id' => $this->city->city_name ?? '',
            'phone'  => ($this->user->phone_country_code.''.$this->user->phone) ?? '',
            'upload_cv' => !empty($this->upload_cv) ? url('job/cv/' . $this->upload_cv) : '',
            'account_status' => ($this->is_publish == 1) ? 'Verified' : 'Un-verified',
            'is_complete' => $this->is_complete,
            // 'feature_image_app' => !empty($data->image) ? url(config('app.feature_image').'/'.$data->image) : '',
            // 'feature_image_web' => !empty($data->image) ? url(config('app.gallery_image').'/'.$data->image) : '',
        ];
    }
}
