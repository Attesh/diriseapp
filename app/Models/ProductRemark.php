<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductRemark extends Model
{
    use HasFactory;
        protected $table = "product_remarks";

    protected $fillable = [
        'id',
        'product_id',
        'user_id',
        'remark'
    ];

    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
