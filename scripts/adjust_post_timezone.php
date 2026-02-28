<?php
/**
 * Adjust scheduled_date for a single post to UTC.
 *
 * Usage (from project root):
 *   php scripts/adjust_post_timezone.php --id=24
 *
 * Optional flags:
 *   --tz=Europe/Istanbul    Source timezone (defaults to APP_TIMEZONE from .env or Europe/Istanbul)
 *   --use-convert           Try CONVERT_TZ(...) SQL first (requires MySQL time zone tables)
 *
 * IMPORTANT: take DB backup before running.
 */

$opts = getopt('', ['id:', 'tz::', 'use-convert']);
if (empty($opts['id'])) {
    fwrite(STDERR, "Error: --id is required\n");
    exit(1);
}
$id = (int)$opts['id'];
$envPath = __DIR__ . '/../.env';

function envFromDotEnv($key, $envPath) {
    if (!is_readable($envPath)) return null;
    $content = file_get_contents($envPath);
    $regex = '/^' . preg_quote($key, '/') . '=(.*)$/m';
    if (preg_match($regex, $content, $m)) {
        $val = trim($m[1]);
        if ((substr($val,0,1) === '"' && substr($val,-1) === '"') || (substr($val,0,1) === "'" && substr($val,-1) === "'")) {
            $val = substr($val,1,-1);
        }
        return $val;
    }
    return null;
}

$dbHost = envFromDotEnv('DB_HOST', $envPath) ?: '127.0.0.1';
$dbPort = envFromDotEnv('DB_PORT', $envPath) ?: '3306';
$dbName = envFromDotEnv('DB_DATABASE', $envPath) ?: '';
$dbUser = envFromDotEnv('DB_USERNAME', $envPath) ?: '';
$dbPass = envFromDotEnv('DB_PASSWORD', $envPath) ?: '';
$appTz  = $opts['tz'] ?? envFromDotEnv('APP_TIMEZONE', $envPath) ?? 'Europe/Istanbul';
$useConvert = isset($opts['use-convert']);

if (empty($dbName) || empty($dbUser)) {
    fwrite(STDERR, "Database credentials not found in .env\n");
    exit(1);
}

$dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
} catch (Throwable $e) {
    fwrite(STDERR, "PDO connection failed: " . $e->getMessage() . PHP_EOL);
    exit(1);
}

// Try CONVERT_TZ if requested
if ($useConvert) {
    try {
        $sql = "UPDATE posts SET scheduled_date = CONVERT_TZ(scheduled_date, ?, '+00:00') WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$appTz, $id]);
        fwrite(STDOUT, "CONVERT_TZ executed, rows affected: " . $stmt->rowCount() . PHP_EOL);
        exit(0);
    } catch (Throwable $e) {
        fwrite(STDERR, "CONVERT_TZ failed: " . $e->getMessage() . PHP_EOL);
        fwrite(STDERR, "Falling back to offset-based adjustment.\n");
    }
}

// Calculate offset between source tz and UTC at current time (handles DST)
try {
    $dt = new DateTime('now', new DateTimeZone($appTz));
    $offsetSeconds = $dt->getOffset(); // seconds east of UTC
    $hours = intdiv($offsetSeconds, 3600);
    $minutes = ($offsetSeconds % 3600) / 60;
    $sign = ($offsetSeconds >= 0) ? '+' : '-';
    // We'll subtract the offset to convert local -> UTC
    $absHours = abs($hours);
    $absMinutes = abs((int)$minutes);
} catch (Throwable $e) {
    fwrite(STDERR, "Timezone parse failed: " . $e->getMessage() . PHP_EOL);
    exit(1);
}

// If minutes is zero, use HOUR; else use INTERVAL 'HH:MM' HOUR_MINUTE
if ($absMinutes === 0) {
    $sql = "UPDATE posts SET scheduled_date = DATE_SUB(scheduled_date, INTERVAL {$absHours} HOUR) WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    fwrite(STDOUT, "DATE_SUB by {$absHours} HOUR executed, rows affected: " . $stmt->rowCount() . PHP_EOL);
} else {
    $h = str_pad($absHours, 2, '0', STR_PAD_LEFT);
    $m = str_pad($absMinutes, 2, '0', STR_PAD_LEFT);
    $sql = "UPDATE posts SET scheduled_date = DATE_SUB(scheduled_date, INTERVAL '{$h}:{$m}' HOUR_MINUTE) WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    fwrite(STDOUT, "DATE_SUB by {$h}:{$m} HOUR_MINUTE executed, rows affected: " . $stmt->rowCount() . PHP_EOL);
}

fwrite(STDOUT, "Done. Please run: php artisan posts:publish && tail -n 200 storage/logs/laravel.log\n");

