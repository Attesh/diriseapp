<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

use Cviebrock\EloquentSluggable\Sluggable;



class CareersForm extends Model

{

    use HasFactory;

    use Sluggable;

    protected $table = "careers_forms";



    protected $fillable = [

        'user_id',
        'title',
        'parent_id',
        'vendor_category',
        'discription',
        'commision',
        'status',
        'level',
        'slug',
        'category_image',
        'category_image_banner',
        'arab_title',
        'arab_description',
        'vendor_id',
    ];

    protected $guarded = [];

    

    public function sluggable(): array

    {

        return [

            'slug' => [

                'source' => 'title'

            ]

        ];

    }



    public function product()

    {

        return $this->hasMany(Product::class);

    }

    public function coupn()
    {
        return $this->belongsToMany(Coupon::class);

    }
    
    public function users()

    {

        return $this->belongsToMany(User::class);


    }

    public function subCategory()

    {

        return $this->hasOne(Category::class, 'id', 'parent_id');


    }
    

}

