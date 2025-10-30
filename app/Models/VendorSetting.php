<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorSetting extends Model
{
    use HasFactory;
       protected $table="vendorsettings";

    protected $fillable=['id','name','value','vendor_id','commision'];

    public $timestamps=true;

    public function vendor() {
        return $this->hasOne(Product::class, 'id', 'vendor_id');
    }

    public function vendor_availability() {
        return $this->hasMany(VendorAvailability::class, 'user_id');
    }

}
