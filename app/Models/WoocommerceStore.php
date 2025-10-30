<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WoocommerceStore extends Model
{
    use HasFactory;

    protected $fillable = [
        'userid',
        'store_url',
        'consumer_key',
        'consumer_secret',
        'enabled',
        'last_products_sync_at',
        'last_orders_sync_at',
    ];

    protected $hidden = ['consumer_key', 'consumer_secret'];

    protected $casts = [
        'enabled' => 'boolean',
        'last_products_sync_at' => 'datetime',
        'last_orders_sync_at'   => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }

    public function products()
    {
        return $this->hasMany(WoocommerceProduct::class, 'store_id');
    }

    public function orders()
    {
        return $this->hasMany(WoocommerceOrder::class, 'store_id');
    }
}
