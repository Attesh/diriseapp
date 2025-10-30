<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WantToSellMeta extends Model
{
    use HasFactory;
    protected $table = "want_to_sell_meta";

    protected $fillable = [
        'key',
        'value',
        'page_id'
    ];
}
