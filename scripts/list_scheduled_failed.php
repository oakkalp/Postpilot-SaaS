<?php
/**
 * List scheduled (due) and failed posts.
 *
 * Usage (from project root):
 *   php scripts/list_scheduled_failed.php
 *
 * Outputs JSON with two arrays: due_posts and failed_posts
 *
 * IMPORTANT: This script only reads data.
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

try {
    $utcNow = Carbon::now('UTC')->toDateTimeString();

    // Due posts: scheduled and scheduled_date <= UTC now
    $due = DB::table('posts')
        ->where('status', 'scheduled')
        ->where('scheduled_date', '<=', $utcNow)
        ->orderBy('scheduled_date', 'asc')
        ->get(['id','user_id','status','scheduled_date','published_at','updated_at']);

    // Failed posts
    $failed = DB::table('posts')
        ->where('status', 'failed')
        ->orderBy('updated_at', 'desc')
        ->get(['id','user_id','status','scheduled_date','published_at','updated_at','ai_error']);

    $out = [
        'utc_now' => $utcNow,
        'due_count' => $due->count(),
        'failed_count' => $failed->count(),
        'due_posts' => $due,
        'failed_posts' => $failed,
    ];

    echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
} catch (Throwable $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . PHP_EOL);
    exit(1);
}

