<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSponsor extends Model
{
    use HasFactory;
        protected $table = "product_sponsors";

    protected $fillable = [
        'id',
        'product_id',
        'vendor_id',
        'sponsor_type',
        'sponsor_name',
        'sponsor_logo'
    ];

    
}
