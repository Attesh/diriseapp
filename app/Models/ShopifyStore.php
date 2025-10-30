<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopifyStore extends Model {
    protected $fillable = [
        'user_id','shop','api_key','api_secret','access_token','api_version',
        'enabled','scopes','last_orders_sync_at'
    ];
    protected $casts = ['scopes'=>'array','enabled'=>'boolean','last_orders_sync_at'=>'datetime'];
    public function products(){ return $this->hasMany(ShopifyProduct::class,'store_id'); }
    public function orders(){ return $this->hasMany(ShopifyOrder::class,'store_id'); }
}
