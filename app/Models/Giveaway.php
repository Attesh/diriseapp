<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Giveaway extends Model
{
    use HasFactory;
    use Sluggable;
    protected $table = "giveaways";

    protected $fillable = [
        'product_name',
        'category_id',
        'subcategory_id',
        'sub_subcategory_id',
        'delivery_size',
        'long_description',
        'serial_number',
        'product_number',
        'meta_title',
        'meta_description',
        'featured_image',
        'gallery_image',
        
    ];

    public function vendorCategory()
    {
        return $this->belongsTo(VenderCategory::class, 'category_id','id');
    }

    // public function cate()
    // {
    //     return $this->hasMany(Category::class, 'id','cat_id');
    // }

    // public function product_attr()
    // {
    //     return $this->hasMany(ProductAttribute::class, 'product_id');
    // }

    // public function coupn()
    // {
    //     return $this->belongsToMany(Coupon::class);
    // }

    // public function ticket()
    // {
    //     return $this->hasMany(SupportTickets::class);
    // }

    // public function user()
    // {
    //     return $this->hasOne(User::class,'id','vendor_id');
    // }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'pname'
            ]
        ];
    }

    // public static function getAllProductsByVendorId($storeId, $keyword = null) {
    //     $query = static::query();
    //     // $query->where('vendor_id', $storeId)->where('parent_id',false);
    //     $query->where('vendor_id', $storeId);
    //     if($keyword) {
    //         $query->where('pname', 'like', '%'.$keyword.'%');
    //     }
    //     return $query->orderBy('id', 'desc')->get();
    // }


    // public static function getActiveProductDetailsByID($id = null) {
    //     // return static::where('id', $id)->with(['Category.tax','tax'])->first();
    //     $data = static::where(function ($query_new) use ($id) {
    //                     $query_new->where('id', $id);
    //     })->first();
    //     return $data;
    // }
}