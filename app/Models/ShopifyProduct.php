<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopifyProduct extends Model {
    protected $fillable = [
        'userid','store_id','shopify_product_id','title','handle','vendor','product_type','published',
        'tags','images','variants','seo','total_inventory','raw',
        'shopify_created_at','shopify_updated_at'
    ];
    protected $casts = [
        'images'=>'array','variants'=>'array','seo'=>'array','raw'=>'array','published'=>'boolean',
        'shopify_created_at'=>'datetime','shopify_updated_at'=>'datetime'
    ];
    public function store(){ return $this->belongsTo(ShopifyStore::class,'store_id'); }
}
