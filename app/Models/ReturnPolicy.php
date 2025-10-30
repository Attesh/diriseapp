<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnPolicy extends Model
{
    
    use HasFactory;
        protected $table = "return_policy";

    protected $fillable = [
        'user_id',
        'title',
        'days',
        'policy_discreption',
        'return_shipping_fees',
        'unit',
        'is_default',
        'no_return',
    ];

    // public function vendortype()
    // {
    //     return $this->hasOne(VenderCategory::class,'id','vender_category_id');
    // }

    // public function category()
    // {
    //     return $this->belongsTo(VenderCategory::class,'vendor_category_id');
    // }

}



 