<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Offer extends Model
{
    use HasFactory;
    // use Sluggable;

    protected $table = "offers";

    protected $fillable = [
       
        'banner_img',
        'product_id',
        'description',
        'status',
        
        
    ];

    public function pname()
    {
        return $this->hasOne(Product::class, 'id','product_id');
    }
}