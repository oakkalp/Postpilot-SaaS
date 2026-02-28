<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSpecialDaySetting extends Model
{
    protected $fillable = [
        'user_id', 'special_day_id', 'is_active',
        'post_type', 'custom_prompt', 'publish_time',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function specialDay()
    {
        return $this->belongsTo(SpecialDay::class);
    }
}
