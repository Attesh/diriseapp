<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorProductFiles extends Model
{
    use HasFactory;
        protected $table = "vendor_product_files";

    protected $fillable = [
        'id',
        'vendor_id',
        'csv_file'
    ];

    public function user()
    {
        return $this->hasOne(User::class,'id','vendor_id');
    }
}