<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WantToSell extends Model
{
    use HasFactory;
       protected $table = "want_to_sell";

    protected $fillable = [
        'title',
        'content'
    ];
}
