<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DhubDeliveryStatus extends Model
{
    use HasFactory;
    
    protected $table = "dhub_delivery_status";
    protected $fillable = [
        'data',
    ];
}
