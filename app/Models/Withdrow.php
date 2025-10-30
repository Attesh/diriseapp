<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrow extends Model
{
    use HasFactory;
        protected $table = "withdrow_request";

    protected $fillable = [
        'id',
        'vendor_id',
        'amount',
        'status',
        'method'
    ];

    public function vendor()
    {
        return $this->belongsTo(User::class);
    }

    public static function getDataByUserId($user_id) {
        return static::where('vendor_id', $user_id)->orderBy('id', 'desc')->get();
    }

    public function vendorproduct()
    {
        return $this->belongsTo(Product::class);
    }
}
