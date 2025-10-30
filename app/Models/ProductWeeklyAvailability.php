<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductWeeklyAvailability extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'date',
        'start_time',
        'end_time',
        'start_break_time',
        'end_break_time',
        'status',
    ];

    public static function getProductAvailabilityByUser($user_id,$product_id) {
        return static::where('user_id', $user_id)->where('product_id',$product_id)->get();
    }

    // public static function getStoreOpenAndCloseTimeByUserAndDate($user_id, $date) {
    //     return static::select('start_time','end_time','status')->where('user_id', $user_id)->where('storeopen', $date)->first();
    // }
    // public static function getStoreOpenAndCloseTimeByUserAndWeekDay($user_id, $weekday) {
    //     return static::select('start_time','end_time','status')->where('user_id', $user_id)->where('week_day', $weekday)->first();
    // }
}
