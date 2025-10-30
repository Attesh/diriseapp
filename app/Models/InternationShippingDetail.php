<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class InternationShippingDetail extends Model
{
    use HasFactory;
    // use Sluggable;

    protected $table = "intenational_shipping_details";

    protected $fillable = [
        'weight',
        'weight_unit',
        'material',
        'type_of_packages',
        'description',
        // 'box_dimension',
        'number_of_package',
        'box_height',
        'box_width',
        'box_length',
        'units',
        'product_id',
        'giveaway_id',
        
        
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function cate()
    {
        return $this->hasMany(Category::class, 'id','cat_id');
    }

    public function product_attr()
    {
        return $this->hasMany(ProductAttribute::class, 'product_id');
    }
    public function getproduct_id()
    {
        return $this->hasMany(Product::class , 'id' ,'product_id');
    }
  
}