<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Blogs extends Model
{
    use HasFactory;
        protected $table = "blogs";

    protected $fillable = [
        'title',
        'content',
        'type',
        'blog_image',
        'blog_video',
    ];


    public static function blogDetails($id){
        return static::where('id',$id)->first();
    }
}
