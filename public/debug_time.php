<?php
// Temporary debug endpoint to show server vs PHP/Carbon times.
// Usage: https://postpilot.cagapps.app/debug_time.php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/../vendor/autoload.php';
date_default_timezone_set(@date_default_timezone_get());
use Carbon\Carbon;

$out = [
    'php_date_func' => date('c'),
    'php_timestamp' => time(),
    'php_timezone'  => date_default_timezone_get(),
];

try {
    $cnow = Carbon::now();
    $out['carbon_now_iso'] = $cnow->toIso8601String();
    $out['carbon_timestamp'] = $cnow->timestamp;
    $out['carbon_offset_seconds'] = $cnow->getOffset();
    // If Laravel config available, show app.timezone
    if (file_exists(__DIR__ . '/../bootstrap/app.php')) {
        $app = require_once __DIR__ . '/../bootstrap/app.php';
        $app->make('config'); // ensure facades ok
        $appTz = $app->make('config')->get('app.timezone');
        $out['laravel_app_timezone_config'] = $appTz;
    }
} catch (Throwable $e) {
    $out['error'] = (string) $e->getMessage();
}

echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
exit;

