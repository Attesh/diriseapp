<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderedProducts extends Model
{
    use HasFactory;
    protected $table = "ordered_products";
    protected $fillable = [
        'id',
        'order_id',
        'product_id',
        'product_name',
        'category',
        'product_type',
        'virtual_product_type',
        'sku_id',
        'quantity',
        'product_price',
        'discount',
        'total_price',
        'tax',
        'status',
        'vendor_id',
        'user_id',
        'status_note',
        'start_date',
        'end_date',
        'sloat_time',
        'sloat_end_time',
        'variation',
        'weight',
        'weight_unit',
        'return_order_reason'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function orderItem()
    {
        return $this->hasMany(OrderedProducts::class, 'order_id');
    }
}
