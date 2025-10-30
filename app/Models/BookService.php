<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookService extends Model
{
    use HasFactory;
    protected $table = "booked_service";
    protected $fillable = [
        'id',
        'user_id',
        'vendor_id',
        'product_id',
        'title',
        'service_date',
        'service_time',
        'price',
        'status',
        'address',
        'address_id',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
