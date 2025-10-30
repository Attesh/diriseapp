<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingPolicy extends Model
{
    
    use HasFactory;
        protected $table = "shipping_policy";

    protected $fillable = [
        'vendor_id',
        'title',
        'days',
        'description',
        'shipping_type',
        'price_limit',
        'above_shipping',
        'shipping_zone',
        'range1_min',
        'range1_max',
        'range1_percent',
        'range2_min',
        'range2_max',
        'range2_percent',
        'is_default'
        // 'free_for',
    ];

    // public function vendortype()
    // {
    //     return $this->hasOne(VenderCategory::class,'id','vender_category_id');
    // }

    // public function category()
    // {
    //     return $this->belongsTo(VenderCategory::class,'vendor_category_id');
    // }

    // public function standardPolicy()
    // {
    //     return $this->where('vendor_id',1)->where('is_default',1)->first();
    // }
}



 