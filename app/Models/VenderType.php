<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VenderType extends Model
{
    
    use HasFactory;
        protected $table = "vendor_type";

    protected $fillable = [
        'title',
        'vendor_category_id',
    ];

    public function vendortype()
    {
        return $this->hasOne(VenderCategory::class,'id','vender_category_id');
    }

    public function category()
    {
        return $this->belongsTo(VenderCategory::class,'vendor_category_id');
    }

}



 