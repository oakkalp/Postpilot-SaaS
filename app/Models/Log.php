<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'message',
        'context',
    ];

    protected $casts = [
        'context' => 'array',
    ];
    
    /**
     * Convenience static helpers so calling Log::warning(...) works
     * even when the class imported is App\Models\Log. These forward
     * to the Laravel logger and also persist a DB record.
     */
    public static function info(string $message, array $context = []): void
    {
        \Illuminate\Support\Facades\Log::info($message, $context);
        try {
            static::create(['type' => 'info', 'message' => $message, 'context' => $context]);
        } catch (\Throwable $e) {
            // swallow to avoid recursive logging failures
        }
    }

    public static function warning(string $message, array $context = []): void
    {
        \Illuminate\Support\Facades\Log::warning($message, $context);
        try {
            static::create(['type' => 'warning', 'message' => $message, 'context' => $context]);
        } catch (\Throwable $e) {
        }
    }

    public static function error(string $message, array $context = []): void
    {
        \Illuminate\Support\Facades\Log::error($message, $context);
        try {
            static::create(['type' => 'error', 'message' => $message, 'context' => $context]);
        } catch (\Throwable $e) {
        }
    }

    public static function debug(string $message, array $context = []): void
    {
        \Illuminate\Support\Facades\Log::debug($message, $context);
        try {
            static::create(['type' => 'debug', 'message' => $message, 'context' => $context]);
        } catch (\Throwable $e) {
        }
    }
}
