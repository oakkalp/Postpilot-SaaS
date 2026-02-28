<?php
/**
 * Adjust scheduled_date for all scheduled posts to UTC.
 *
 * Usage:
 *   php scripts/adjust_all_scheduled_timezone.php
 *
 * Options:
 *   --tz=Europe/Istanbul    Source timezone (defaults to APP_TIMEZONE from .env or Europe/Istanbul)
 *   --use-convert           Try CONVERT_TZ(...) SQL first (requires MySQL time zone tables)
 *
 * IMPORTANT: take DB backup before running.
 */

$opts = getopt('', ['tz::', 'use-convert']);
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

if ($useConvert) {
    try {
        $sql = "UPDATE posts SET scheduled_date = CONVERT_TZ(scheduled_date, ?, '+00:00') WHERE status = 'scheduled'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$appTz]);
        fwrite(STDOUT, "CONVERT_TZ executed, rows affected: " . $stmt->rowCount() . PHP_EOL);
        exit(0);
    } catch (Throwable $e) {
        fwrite(STDERR, "CONVERT_TZ failed: " . $e->getMessage() . PHP_EOL);
        fwrite(STDERR, "Falling back to offset-based adjustment.\n");
    }
}

try {
    $dt = new DateTime('now', new DateTimeZone($appTz));
    $offsetSeconds = $dt->getOffset();
    $hours = intdiv($offsetSeconds, 3600);
    $minutes = ($offsetSeconds % 3600) / 60;
    $absHours = abs($hours);
    $absMinutes = abs((int)$minutes);
} catch (Throwable $e) {
    fwrite(STDERR, "Timezone parse failed: " . $e->getMessage() . PHP_EOL);
    exit(1);
}

if ($absMinutes === 0) {
    $sql = "UPDATE posts SET scheduled_date = DATE_SUB(scheduled_date, INTERVAL {$absHours} HOUR) WHERE status = 'scheduled'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    fwrite(STDOUT, "DATE_SUB by {$absHours} HOUR executed, rows affected: " . $stmt->rowCount() . PHP_EOL);
} else {
    $h = str_pad($absHours, 2, '0', STR_PAD_LEFT);
    $m = str_pad($absMinutes, 2, '0', STR_PAD_LEFT);
    $sql = "UPDATE posts SET scheduled_date = DATE_SUB(scheduled_date, INTERVAL '{$h}:{$m}' HOUR_MINUTE) WHERE status = 'scheduled'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    fwrite(STDOUT, "DATE_SUB by {$h}:{$m} HOUR_MINUTE executed, rows affected: " . $stmt->rowCount() . PHP_EOL);
}

fwrite(STDOUT, "Done. Please run: php artisan posts:publish && tail -n 200 storage/logs/laravel.log\n");

