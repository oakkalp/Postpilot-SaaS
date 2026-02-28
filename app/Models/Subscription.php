<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'plan_type',
        'post_limit',
        'story_limit',
        'reel_limit',
        'carousel_limit',
        'ai_generation_limit',
        'ai_edit_limit',
        'price',
        'price_yearly',
        'price_lifetime',
        'description',
        'billing_cycle',
        'duration_days',
        'allowed_ai_providers',
        'is_active',
        'features',
        'sort_order',
        'monthly_post_limit',
        'has_welcome_dm',
    ];

    protected $casts = [
        'allowed_ai_providers' => 'array',
        'features'             => 'array',
        'is_active'            => 'boolean',
        'has_welcome_dm'       => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function isFree(): bool
    {
        return $this->plan_type === 'free' || $this->price == 0;
    }

    public function allowsOwnApiKey(): bool
    {
        return in_array($this->plan_type, ['own_key', 'premium']);
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price == 0) return 'Ücretsiz';
        return '₺' . number_format($this->price, 0, '.', '.') . ($this->billing_cycle === 'yearly' ? '/yıl' : '/ay');
    }

    public static function getDefaultFreeLimit(): int
    {
        return (int) (\App\Models\Setting::where('key', 'free_monthly_post_limit')->value('value') ?? 3);
    }
}
