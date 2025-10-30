<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CountryLanguages extends Model
{
    use HasFactory;
    protected $table = "language_country";

    protected $fillable = [
        'name',
        'url',
        'icon',
    ];

    public function getIconAttribute($value)
    {
        return url($value);
    }
}
