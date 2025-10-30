<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Cviebrock\EloquentSluggable\Sluggable;

class Event extends Model
{
    use HasFactory;
   
        protected $table = "events";

    protected $fillable = [
        'title',
        'description',
        'id',
        'date',
        'user_id',
    ];


    
}
