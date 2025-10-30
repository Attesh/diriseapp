<?php

namespace App\Http\Resources\Admin;

use App\Helper\Helper;
use App\Models\Product;
use App\Models\User;
use App\Models\Reviews;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ProductCollection extends ResourceCollection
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
            // if(isset($data->gallery_image) && !empty($data->gallery_image)){
            //     $gallryData = [];
            //     foreach (json_decode($data->gallery_image,true) as $key1 => $value) {
            //         $value = url('products/gallery/' . $value);
            //         $gallryData[] = $value;
            //     }
            // }
            // dd(json_decode($data->gallery_image));
            $gallryData = [];
            if(isset($data->gallery_image) && !empty($data->gallery_image)){
                foreach (json_decode($data->gallery_image,true) as $key1 => $value) {
                    $value = url('products/gallery/' . $value);
                    $gallryData[] = $value;
                }
            }

            $add_to_cart = Product::where('id', $data->id)->first();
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

            if(($add_to_cart->s_price > 0) || ($add_to_cart->p_price > 0)){
                $valPrice = $add_to_cart->p_price <= 0 ? 1 : $add_to_cart->p_price;
                $discount = ($add_to_cart->s_price * 100) / $valPrice;
                // $discount = ($val->p_price * 100) / $val->s_price;
                $discount = 100-$discount;
            }
            $product['discount_percentage'] = isset($discount) ? round($discount).'%' : '0%';

            $averageRating = 0;
            $ratings = Reviews::where('product_id', $data->id)->pluck('rating_number');
            $ratingCount = $ratings->count();
            
            if ($ratingCount > 0) {
                $totalRating = $ratings->sum();
                $averageRating = $totalRating / $ratingCount;
            }
            
         
            // $product['rating'] = round($averageRating);

            return [
                'id'          => $data->id,
                'vendor_id'   => $data->vendor_id,
                'cat_id'  => $data->cat_id,
                'cat_id_2'  => $data->cat_id_2,
                'cat_id_3'  => $data->cat_id_3,
                'slug'      => $data->slug,
                'brand_slug' => $data->brand_slug,
                'pname'  => $data->pname,
                'product_type' => $data->product_type,
                'item_type' => $data->item_type,
                'sku_id' => $data->sku_id,
                'p_price' => $data->p_price,
                's_price' => $data->s_price,
                'tax_apply' => $data->tax_apply,
                'tax_type' => $data->tax_type,
                'short_description' => $data->short_description,
                'long_description' => $data->long_description,
                'discount_type' => $data->discount_type,
                'discount' => $data->discount,
                'featured_image' => !empty($data->featured_image) ? url('products/feature/'.$data->featured_image) : '',
                'gallery_image' => $gallryData ?? [],
                'virtual_product_file' => !empty($data->virtual_product_file) ? url('products/video/'.$data->virtual_product_file) : '',
                'virtual_product_file_type' => $data->virtual_product_file_type,
                'booking_product_type' => $data->booking_product_type,
                'virtual_product_type'  => $data->virtual_product_type,
                'virtual_product_file_language' => $data->virtual_product_type,
                'in_stock' => $data->in_stock,
                'return_policy_desc' => $data->return_policy_desc,
                'new' => $data->new,
                'featured' => $data->featured,
                'best_saller' => $data->best_saller,
                'shipping_type' => $data->shipping_type,
                'shipping_charge' => $data->shipping_charge,
                'meta_title' => $data->meta_title,
                'meta_keyword' => $data->meta_keyword,
                'parent_id' => $data->parent_id,
                'commission' => $data->commission,
                'meta_description' => $data->meta_description,
                'service_start_time' => $data->service_start_time,
                'service_end_time' => $data->service_end_time,
                'top_hunderd' => $data->top_hunderd,
                'return_days' => $data->return_days,
                'arab_pname' => $data->arab_pname,
                'arab_short_description' => $data->arab_short_description,
                'arab_long_description' => $data->arab_long_description,
                'is_publish' => $data->is_publish,
                'in_offer' => $data->in_offer,
                'for_auction' => $data->for_auction,
                'stock_alert' => $data->stock_alert,
                'title_name' => $data->title_name,
                'virtual_product_file' => $data->virtual_product_file,
                'service_duration' => $data->service_duration,
                'add_to_cart'   => $data->add_to_cart,
                'discount_percentage'   => $data->discount_percentage,
                'feature_image_app' => !empty($data->feature_image_app) ? url('products/thumbnail/'.$data->feature_image_app) : '',
                'feature_image_web' => !empty($data->feature_image_web) ? url('products/thumbnail/'.$data->feature_image_web) : '',
                'rating'        => round($averageRating),
                'discount_price' => $data->getDiscountPriceAttribute($data->id),
                'discount_off' => $data->getDiscountOffAttribute($data->id),
              
            ];
        });
    }
}
