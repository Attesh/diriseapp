<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsLike extends Model
{
    use HasFactory;
    protected $table = "news_likes";

    protected $fillable = [
        'user_id',
        'post_id',
    ];

   public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function getDataByUserAndStoreId($userId, $store_id) {
        return static::where('user_id', $userId)->where('post_id', $store_id)->first();
    }

    public static function getIdByUserId($userId) {
        return static::where('user_id', $userId)->pluck('post_id');
    }

    public static function getIdByUser($userId) {
        return static::where('user_id', $userId)->paginate();
    }
}
