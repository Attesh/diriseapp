<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class LegalDocument extends Model
{
    use HasFactory;
    // use Sluggable;

    protected $table = "legal_documents";

    protected $fillable = [
       
        'title',
        'description',
        'file',
        
        
    ];

   
}