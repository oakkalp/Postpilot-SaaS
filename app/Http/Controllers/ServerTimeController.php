<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class ServerTimeController extends Controller
{
    /**
     * Return current server time in app timezone.
     */
    public function now(Request $request)
    {
        // Try to get authoritative system time (prefer OS command on Windows).
        $now = null;
        try {
            if (PHP_OS_FAMILY === 'Windows') {
                // Use PowerShell to get the OS local time in ISO 8601 with offset.
                $cmd = 'powershell -NoProfile -Command "Get-Date -Format o"';
                $out = @shell_exec($cmd);
                if ($out) {
                    $out = trim($out);
                    try {
                        $now = Carbon::parse($out);
                    } catch (\Throwable $e) {
                        $now = null;
                    }
                }
            } else {
                // On Unix, try date with %:z for offset if available
                $cmd = 'date -Iseconds';
                $out = @shell_exec($cmd);
                if ($out) {
                    $out = trim($out);
                    try {
                        $now = Carbon::parse($out);
                    } catch (\Throwable $e) {
                        $now = null;
                    }
                }
            }
        } catch (\Throwable $e) {
            $now = null;
        }

        // Fallback to Carbon::now() if system command failed
        if (!$now) {
            $now = Carbon::now();
        }

        // Ensure we return the app timezone as reference but the timestamp is system-based
        $appTz = config('app.timezone') ?: date_default_timezone_get();
        $display = $now->copy()->timezone($appTz);

        return response()->json([
            'iso' => $display->toIso8601String(),
            'timestamp' => $now->timestamp,
            'offset' => $display->getOffset(), // seconds relative to UTC for display tz
            'timezone' => $appTz,
            'formatted' => $display->format('d M Y H:i:s'),
            'raw_system' => $now->toIso8601String(),
            'raw_system_offset' => $now->getOffset(), // seconds
            'raw_system_timestamp' => $now->timestamp,
        ]);
    }
}

