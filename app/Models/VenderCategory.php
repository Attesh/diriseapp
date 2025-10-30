<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VenderCategory extends Model
{
    
    use HasFactory;
        protected $table = "vender_category";

    protected $fillable = [
        'name',
        'arab_name',
        'parent_id',
        'status',
        'description',
        'profile_image',
        'banner_profile',
        'of_the_month',
        'position',
    ];


    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    // public function starUsers()
    // {
    //     return $this->belongsToMany(User::class, 'id', 'of_the_month');
    // }

    public function starUsers(){
        return $this->hasOne(User::class, 'id', 'of_the_month');
    }

    
}



 