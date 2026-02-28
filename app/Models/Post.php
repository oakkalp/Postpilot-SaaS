<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'original_image',
        'ai_generated_image',
        'ai_generated_image_url',
        'carousel_images',
        'post_sub_type',
        'video_path',
        'video_task_id',
        'video_task_status',
        'video_duration',
        'caption',
        'hashtags',
        'scheduled_date',
        'type',
        'status',
        'ai_task_id',
        'ai_task_status',
        'ai_error',
        'ai_used_fallback',
        'special_day_slug',
        'published_at',
    ];

    protected $casts = [
        'scheduled_date'   => 'datetime',
        'published_at'     => 'datetime',
        'carousel_images'  => 'array',
        'ai_used_fallback' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isCarousel(): bool
    {
        return $this->post_sub_type === 'carousel' && !empty($this->carousel_images);
    }

    public function isVideo(): bool
    {
        return in_array($this->type, ['reel', 'story']) && !empty($this->video_path);
    }

    public function getMainImageUrl(): ?string
    {
        // Uzak URL varsa (sunucu CDN'e bağlanamadığında kaydedilir) tarayıcı bunu yükler
        if (!empty($this->ai_generated_image_url) && filter_var($this->ai_generated_image_url, FILTER_VALIDATE_URL)) {
            return $this->ai_generated_image_url;
        }
        $img = $this->ai_generated_image ?: $this->original_image;
        if (!$img) return null;
        return filter_var($img, FILTER_VALIDATE_URL) ? $img : asset('storage/' . $img);
    }
}
