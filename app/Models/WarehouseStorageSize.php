<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseStorageSize extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'perc', 'length', 'width', 'height', 'carton_perc', 'carton_length', 'carton_width', 'carton_height', 'description', 'note'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}
