<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WoocommerceOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'userid','store_id','woocommerce_id','order_number','order_key','status','currency',
        'date_created','date_modified','discount_total','shipping_total','cart_tax','total',
        'total_tax','prices_include_tax','payment_method','payment_method_title','date_paid',
        'date_completed','billing','shipping','line_items','tax_lines','shipping_lines','meta_data',
        'delivery_status', 'tracking_code', 'driver_id', 'last_lat', 'last_lng', 'last_location_at', 'dest_lat', 'dest_lng'
    ];

    protected $casts = [
        'prices_include_tax' => 'boolean',
        'date_created'       => 'datetime',
        'date_modified'      => 'datetime',
        'date_paid'          => 'datetime',
        'date_completed'     => 'datetime',
        'discount_total'     => 'decimal:2',
        'shipping_total'     => 'decimal:2',
        'cart_tax'           => 'decimal:2',
        'total'              => 'decimal:2',
        'total_tax'          => 'decimal:2',
        'billing'            => 'array',
        'shipping'           => 'array',
        'line_items'         => 'array',
        'tax_lines'          => 'array',
        'shipping_lines'     => 'array',
        'meta_data'          => 'array',
    ];

    public function store()
    {
        return $this->belongsTo(WoocommerceStore::class, 'store_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }
}
