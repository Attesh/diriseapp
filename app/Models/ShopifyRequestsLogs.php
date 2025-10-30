<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopifyRequestsLogs extends Model
{
    use HasFactory;
    protected $fillable = ['user', 'request_type', 'response'];
}
