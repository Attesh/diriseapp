<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseTransaction extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'vendor_id',
        'variant',
        'source',
        'transaction_type',
        'quantity',
        'old_stock',
        'new_stock',
        'description',
        'note',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
}
