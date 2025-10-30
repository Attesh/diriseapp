<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;
    protected $table = "news_blogs";

    protected $fillable = [
        'user_id',
        'title',
        'discription',
        'file',
        'file_type',
        'thumbnail'
    ];

   public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany(NewsLike::class, 'post_id');
    }

    public static function getDataByUserAndStoreId($userId, $store_id) {
        return static::where('user_id', $userId)->where('id', $store_id)->first();
    }
}
