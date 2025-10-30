<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAvailableSlots extends Model
{
    use HasFactory;
        protected $table = "product_available_slots";

    protected $fillable = [
        'id',
        'product_id',
        'week_day',
        'date',
        'product_availability_id',
        'vendor_id',
        'time_sloat',
        'time_sloat_end',
        'start_break_time',
        'end_break_time',
        'is_booked',
    ];
}
