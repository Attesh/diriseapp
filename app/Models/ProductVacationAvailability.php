<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVacationAvailability extends Model
{
    use HasFactory;
        protected $table = "product_vacation_avaialibility";

    protected $fillable = [
        'id',
        'product_id',
        'product_availability_id',
        'vendor_id',
        'vacation_type',
        'vacation_from_date',
        'vacation_to_date'
    ];

    
}
