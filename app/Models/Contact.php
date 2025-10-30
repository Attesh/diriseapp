<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletingTrait;

class Contact extends Model
{
    use HasFactory;

    protected $table ="contacts";
    protected $fillable=['name','email','phone','company','message'];

}
