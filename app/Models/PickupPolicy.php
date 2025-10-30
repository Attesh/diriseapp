<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PickupPolicy extends Model
{
    
    use HasFactory;
        protected $table = "pickup_policy";

    protected $fillable = [
        'vendor_id',
        'title',
        'description',
        'pick_option',
        'vendor_will_pay',
        'handling_days',
        'is_default'
       
    ];



}



 