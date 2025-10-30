<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VenderSubcategory extends Model
{
    
    use HasFactory;
        protected $table = "vendor_subcategory";

    protected $fillable = [
        'vendor_id',
        'sub_category_id',
    ];

    

}



 