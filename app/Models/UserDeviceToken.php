<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDeviceToken extends Model
{
    use HasFactory;
        protected $table = "user_device_token";

    protected $fillable = [
        'id',
        'device_id',
        'user_id'
    ];

    public static function getUserById($id) {
        // return static::where('user_id', $id)->orderBy('created_at','desc')->first();
        return static::where('user_id',$user_id)->pluck('device_id')->toArray();
    }
}