<?php
/**
 * Temporary debug endpoint to fetch post row using direct PDO.
 * Usage (temporary, protected by token):
 *  https://your-site/debug_post.php?id=24&token=PP_DEBUG_2026
 *
 * Remove this file after debugging.
 */
$DEBUG_TOKEN = 'PP_DEBUG_2026';
if (!isset($_GET['token']) || $_GET['token'] !== $DEBUG_TOKEN) {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing or invalid id']);
    exit;
}

function envFromDotEnv($key, $envPath) {
    if (!is_readable($envPath)) return null;
    $content = file_get_contents($envPath);
    $regex = '/^' . preg_quote($key, '/') . '=(.*)$/m';
    if (preg_match($regex, $content, $m)) {
        $val = $m[1];
        $val = trim($val);
        // remove surrounding quotes if any
        if ((substr($val,0,1) === '"' && substr($val,-1) === '"') || (substr($val,0,1) === "'" && substr($val,-1) === "'")) {
            $val = substr($val,1,-1);
        }
        return $val;
    }
    return null;
}

$envPath = __DIR__ . '/../.env';
$dbHost = envFromDotEnv('DB_HOST', $envPath) ?: '127.0.0.1';
$dbPort = envFromDotEnv('DB_PORT', $envPath) ?: '3306';
$dbName = envFromDotEnv('DB_DATABASE', $envPath) ?: '';
$dbUser = envFromDotEnv('DB_USERNAME', $envPath) ?: '';
$dbPass = envFromDotEnv('DB_PASSWORD', $envPath) ?: '';

header('Content-Type: application/json; charset=utf-8');

if (empty($dbName) || empty($dbUser)) {
    http_response_code(500);
    echo json_encode(['error' => 'Database configuration not found in .env.']);
    exit;
}

$dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'PDO connection failed: ' . $e->getMessage()]);
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, status, scheduled_date, updated_at FROM posts WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        http_response_code(404);
        echo json_encode(['error' => 'Post not found']);
        exit;
    }
    echo json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

exit;

