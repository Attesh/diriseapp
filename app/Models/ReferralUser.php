<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralUser extends Model
{
    use HasFactory;
        protected $table = "referral_user";

    protected $fillable = [
        'id',
        'referral_to',
        'referral_by'
    ];

       
    public function user()
    {
        return $this->belongsTo(User::class,'id','referral_to');
    }
}