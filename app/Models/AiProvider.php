<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiProvider extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'api_key', // Keeping for backward compatibility or as a fallback
        'priority',
        'status',
        'rate_limit_status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function apiKeys()
    {
        return $this->hasMany(AiApiKey::class);
    }
}
