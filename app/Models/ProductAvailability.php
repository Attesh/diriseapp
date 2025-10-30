<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAvailability extends Model
{
    use HasFactory;
        protected $table = "product_availability";

    protected $fillable = [
        'id',
        'product_id',
        'vendor_id',
        'qty',
        'type',
        'from_date',
        'to_date',
        'interval',
        'interval_type',
        'preparation_block_time',
        'preparation_block_time_type',
        'recovery_block_time',
        'recovery_block_time_type'
    ];

    
}
