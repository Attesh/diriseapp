<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorPromotion extends Model
{
    
    use HasFactory;
        protected $table = "vendor_promotion";

    protected $fillable = [
        'category_id',
        'promotion_level',
        'vendor_id',
        'promotion_type',
        'product_store_id',
        'banner',
    ];

  

    public function category()
    {
        return $this->hasOne(VenderCategory::class,'id','category_id');
    }
    public function vendor()
    {
        return $this->hasOne(User::class,'id','vendor_id');
    }

}



 