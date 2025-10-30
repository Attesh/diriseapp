<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceTimeSloat extends Model
{
    use HasFactory;
        protected $table = "service_time_sloat";

    protected $fillable = [
        'product_id',
        'sloat_date',
        'time_sloat',
        'time_sloat_end',
        'id',
        'qty',
        'product_availability_id'
    ];
}
