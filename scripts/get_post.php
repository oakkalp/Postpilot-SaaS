<?php
// Usage: php scripts/get_post.php 24
$id = $argv[1] ?? null;
if (!$id) {
    fwrite(STDERR, "Usage: php scripts/get_post.php <id>\n");
    exit(1);
}

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $row = Illuminate\Support\Facades\DB::table('posts')
        ->where('id', (int)$id)
        ->select('id','status','scheduled_date','published_at')
        ->first();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($row, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) . PHP_EOL;
} catch (Throwable $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    exit(2);
}

