<?php
// Usage: php scripts/reschedule_now.php 24
$id = isset($argv[1]) ? (int)$argv[1] : 0;
if (!$id) {
    fwrite(STDERR, "Usage: php scripts/reschedule_now.php <post_id>\n");
    exit(1);
}
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $utcNow = gmdate('Y-m-d H:i:s');
    Illuminate\Support\Facades\DB::table('posts')->where('id', $id)->update([
        'scheduled_date' => $utcNow,
        'status' => 'scheduled',
        'updated_at' => date('Y-m-d H:i:s'),
    ]);
    echo "Post {$id} rescheduled to UTC {$utcNow}\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . PHP_EOL);
    exit(2);
}

