<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VenderPlan extends Model
{
    
    use HasFactory;
        protected $table = "vendor_plan";

    protected $fillable = [
        'title',
        'business_type',
        'amount',
        'currency',
        'validity'
    ];

    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

    // public function category()
    // {
    //     return $this->belongsTo(VenderCategory::class,'vendor_category_id');
    // }

}



 