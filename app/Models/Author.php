<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;
    protected $table = "author";
    protected $fillable = [
       
        'name',
        'user_id',
        'role_id',
        'email',
        'phone',
        'description',
        'profile_image',
        'category_image'

    ];

      

}
