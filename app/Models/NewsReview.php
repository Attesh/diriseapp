<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsReview extends Model
{
    use HasFactory;
    protected $table = "news_reviews";

    protected $fillable = [
        'user_id',
        'news_id',
        'review',
        // 'file',
        // 'file_type',
    ];

   public function user()
    {
        return $this->belongsTo(User::class);
    }
}
