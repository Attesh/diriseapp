<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuestUserData extends Model
{
    use HasFactory;
    protected $table = "guest_user_data";

    protected $fillable = [
        'device_id',
        'address_id',
        'data',
        'id',
        'type',
        'product_id',
        'vendor_id',
        'price',
        'variation',
        'quantity',
        'start_date',
        'sloat',
        'sloat_end_time',
        'city',
        'state',
        'zip_code',
        'country',
        'country_id'
    ];

     
}
