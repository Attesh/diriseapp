<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

use Cviebrock\EloquentSluggable\Sluggable;



class JobCategory extends Model

{

    use HasFactory;


    protected $table = "job_categories";



    protected $fillable = [

        'name',
        'parent_id',
        'status',
    ];

    protected $guarded = [];

    

    // public function sluggable(): array

    // {

    //     return [

    //         'slug' => [

    //             'source' => 'title'

    //         ]

    //     ];

    // }



    public function product()

    {

        return $this->hasMany(Product::class);

    }

    // public function coupn()
    // {
    //     return $this->belongsToMany(Coupon::class);

    // }
    
    // public function users()

    // {

    //     return $this->belongsToMany(User::class);


    // }

    // public function subCategory()

    // {

    //     return $this->hasOne(Category::class, 'id', 'parent_id');


    // }
    

}

