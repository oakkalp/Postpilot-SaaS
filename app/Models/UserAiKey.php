<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAiKey extends Model
{
    protected $fillable = ['user_id', 'provider_name', 'api_key', 'is_active', 'label'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getMaskedKeyAttribute(): string
    {
        if (strlen($this->api_key) <= 8) return str_repeat('•', strlen($this->api_key));
        return substr($this->api_key, 0, 6) . str_repeat('•', max(0, strlen($this->api_key) - 10)) . substr($this->api_key, -4);
    }
}
