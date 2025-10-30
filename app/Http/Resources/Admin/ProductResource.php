<?php

namespace App\Http\Resources\Admin;

use App\Helper\Helper;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Product;
use App\Models\User;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $add_to_cart = Product::where('id', $this->id)->first();
        $addCart = User::where('id', $add_to_cart->vendor_id)->first();
        if(!empty($addCart))
        {
            if ($addCart->vendor_type == 'advertisement') {
                $product['add_to_cart'] = false;
            } elseif($addCart->vendor_publish_status == 'approved' && $addCart->vendor_type != 'advertisement') {
                $product['add_to_cart'] = true;
            }else{
                $product['add_to_cart'] = false;
            }
        }

        // if($this->tax_apply == 'include'){
        //     $tax = 'Including tax';
        // }else{
        //     $tax = 'Without tax';
        // }

        return [
            'id'          => $this->id,
            'vendor_id'   => $this->vendor_id,
            'cat_id'  => $this->cat_id,
            'cat_id_2'  => $this->cat_id_2,
            'cat_id_3'  => $this->cat_id_3,
            'slug'      => $this->slug,
            'brand_slug' => $this->brand_slug,
            'pname'  => $this->pname,
            'product_type' => $this->product_type,
            'virtual_product_type' => $this->virtual_product_type,
            'sku_id' => $this->sku_id,
            'p_price' => $this->p_price,
            's_price' => $this->s_price,
            'tax_apply' => $this->tax_apply,
            'tax_type' => $this->tax_type,
            'short_description' => $this->short_description,
            'long_description' => $this->long_description,
            'discount_type' => $this->discount_type,
            'discount' => $this->discount,
            'featured_image' => !empty($this->image) ? url(config('app.feature_image').'/'.$this->image) : '',
            'gallery_image' => !empty($this->image) ? url(config('app.gallery_image').'/'.$this->image) : '',
            'in_stock' => $this->in_stock,
            'return_policy_desc' => $this->return_policy_desc,
            'new' => $this->new,
            'featured' => $this->featured,
            'best_saller' => $this->best_saller,
            'shipping_type' => $this->shipping_type,
            'shipping_charge' => $this->shipping_charge,
            'meta_title' => $this->meta_title,
            'meta_keyword' => $this->meta_keyword,
            'parent_id' => $this->parent_id,
            'commission' => $this->commission,
            'meta_description' => $this->meta_description,
            'service_start_time' => $this->service_start_time,
            'service_end_time' => $this->service_end_time,
            'top_hunderd' => $this->top_hunderd,
            'return_days' => $this->return_days,
            'arab_pname' => $this->arab_pname,
            'arab_short_description' => $this->arab_short_description,
            'arab_long_description' => $this->arab_long_description,
            'is_publish' => $this->is_publish,
            'in_offer' => $this->in_offer,
            'for_auction' => $this->for_auction,
            'stock_alert' => $this->stock_alert,
            'title_name' => $this->title_name,
            'virtual_product_file' => $this->virtual_product_file,
            'service_duration' => $this->service_duration,
            'add_to_cart'   =>   $this->add_to_cart,
        ];
    }
}
