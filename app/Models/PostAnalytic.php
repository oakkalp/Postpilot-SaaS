<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostAnalytic extends Model
{
    use HasFactory;

    protected $table = 'post_analytics';

    protected $fillable = [
        'post_id',
        'user_id',
        'instagram_media_id',
        'impressions',
        'reach',
        'likes_count',
        'comments_count',
        'saves_count',
        'shares_count',
        'video_views',
        'video_plays',
        'avg_watch_time',
        'story_exits',
        'story_replies',
        'story_taps_back',
        'story_taps_forward',
        'engagement_rate',
        'fetched_at',
    ];

    protected $casts = [
        'fetched_at' => 'datetime',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
