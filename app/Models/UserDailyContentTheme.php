<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDailyContentTheme extends Model
{
    protected $fillable = [
        'user_id',
        'topic_prompt',
        'reference_image_path',
        'post_time',
        'post_type',
        'is_active',
        'last_posted_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_posted_at' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
