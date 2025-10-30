<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCareerForm extends Model
{
    
    use HasFactory;
        protected $table = "user_career_form";

    protected $fillable = [
        'job_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'message',
        'resume'
    ];

    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

    // public function category()
    // {
    //     return $this->belongsTo(VenderCategory::class,'vendor_category_id');
    // }

}



 