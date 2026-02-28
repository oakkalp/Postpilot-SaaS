<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'subscription_id',
        'instagram_access_token',
        'instagram_account_id',
        'instagram_login_method',
        'instagram_private_session',
        'instagram_username',
        'google_id',
        'apple_id',
        'logo_path',
        'city',
        'district',
        'business_name',
        'business_description',
        'business_type',
        'target_audience',
        'status',
        'ai_usage_generations',
        'ai_usage_edits',
        'last_usage_reset_at',
        'onboarding_completed_at',
        'instagram_username',
        'stripe_customer_id',
        'subscription_expires_at',
        'two_factor_secret',
        'two_factor_enabled',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'welcome_dm_override',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'instagram_access_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at'          => 'datetime',
        'status'                     => 'boolean',
        'last_usage_reset_at'        => 'datetime',
        'onboarding_completed_at'    => 'datetime',
        'two_factor_enabled'         => 'boolean',
        'two_factor_recovery_codes'  => 'array',
        'two_factor_confirmed_at'    => 'datetime',
        'subscription_expires_at'    => 'datetime',
    ];

    /**
     * Nullable boolean: null = pakete bırak, true = zorla aktif, false = zorla pasif.
     * Standard boolean cast converts null→false; we need null to stay null in DB.
     */
    public function getWelcomeDmOverrideAttribute($value): ?bool
    {
        if (is_null($value)) return null;
        return (bool) $value;
    }

    public function setWelcomeDmOverrideAttribute($value): void
    {
        $this->attributes['welcome_dm_override'] = is_null($value) ? null : ($value ? 1 : 0);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    /**
     * Model boot callbacks.
     *
     * Ensure that when a user's subscription is assigned/changed we default
     * welcome_dm_override to null (i.e. "pakete bırak") unless admin explicitly sets it.
     */
    protected static function booted()
    {
        static::creating(function ($user) {
            if (!array_key_exists('welcome_dm_override', $user->getAttributes())) {
                $user->welcome_dm_override = null;
            }
        });

        static::updating(function ($user) {
            // If subscription_id changed and admin didn't explicitly set override,
            // reset to null so package's feature flag applies.
            if ($user->isDirty('subscription_id')) {
                // Only reset when the update payload didn't include an explicit override
                if (!array_key_exists('welcome_dm_override', $user->getDirty())) {
                    $user->welcome_dm_override = null;
                }
            }
        });
    }

    public function welcomeDmSetting()
    {
        return $this->hasOne(\App\Models\WelcomeDmSetting::class);
    }

    public function dailyContentTheme()
    {
        return $this->hasOne(UserDailyContentTheme::class);
    }

    public function dmLogs()
    {
        return $this->hasMany(\App\Models\DmLog::class);
    }

    /**
     * Kullanıcı Karşılama DM özelliğini kullanabilir mi?
     * Öncelik sırası: admin > paket > varsayılan (hayır)
     *
     * welcome_dm_override = true  → admin zorla aktif (paketten bağımsız)
     * welcome_dm_override = false → admin zorla pasif
     * welcome_dm_override = null  → pakete bak
     */
    public function canUseWelcomeDm(): bool
    {
        if ($this->role === 'admin') return true;

        // Admin kullanıcı bazlı override varsa onu uygula
        if (!is_null($this->welcome_dm_override)) {
            return (bool) $this->welcome_dm_override;
        }

        // Pakete bak
        return $this->subscription?->has_welcome_dm ?? false;
    }

    /**
     * Check if user can generate text/caption
     */
    public function canGenerateText(): bool
    {
        if ($this->role === 'admin') return true;
        
        $limit = $this->subscription ? $this->subscription->ai_generation_limit : 10;
        return $this->ai_usage_generations < $limit;
    }

    /**
     * Check if user can edit/generate image
     */
    public function canEditImage(): bool
    {
        if ($this->role === 'admin') return true;

        $limit = $this->subscription ? $this->subscription->ai_edit_limit : 5;
        return $this->ai_usage_edits < $limit;
    }

    /**
     * Increment usage counters
     */
    public function incrementAiUsage(string $type)
    {
        if ($type === 'text') {
            $this->increment('ai_usage_generations');
        } else {
            $this->increment('ai_usage_edits');
        }
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function aiKeys()
    {
        return $this->hasMany(UserAiKey::class);
    }

    public function hasOwnApiKey(string $provider): bool
    {
        return $this->aiKeys()->where('provider_name', $provider)->where('is_active', true)->exists();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
