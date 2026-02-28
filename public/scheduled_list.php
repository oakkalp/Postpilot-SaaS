<?php
/**
 * Temporary debug page: list all scheduled posts for all users.
 *
 * Usage:
 *   https://your-site/scheduled_list.php?token=PP_DEBUG_2026
 *
 * IMPORTANT: remove this file after use.
 */
$DEBUG_TOKEN = 'PP_DEBUG_2026';
if (!isset($_GET['token']) || $_GET['token'] !== $DEBUG_TOKEN) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

// Read DB credentials from .env (simple parser)
function envVal($key, $envPath) {
    if (!is_readable($envPath)) return null;
    $c = file_get_contents($envPath);
    if (preg_match('/^' . preg_quote($key, '/') . '=(.*)$/m', $c, $m)) {
        $v = trim($m[1]);
        if ((substr($v,0,1) === '"' && substr($v,-1) === '"') || (substr($v,0,1) === "'" && substr($v,-1) === "'")) {
            $v = substr($v,1,-1);
        }
        return $v;
    }
    return null;
}

$envPath = __DIR__ . '/../.env';
$dbHost = envVal('DB_HOST', $envPath) ?: '127.0.0.1';
$dbPort = envVal('DB_PORT', $envPath) ?: '3306';
$dbName = envVal('DB_DATABASE', $envPath) ?: '';
$dbUser = envVal('DB_USERNAME', $envPath) ?: '';
$dbPass = envVal('DB_PASSWORD', $envPath) ?: '';

if (empty($dbName) || empty($dbUser)) {
    http_response_code(500);
    echo 'Database config missing in .env';
    exit;
}

try {
    $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo 'PDO connect error: ' . htmlspecialchars($e->getMessage());
    exit;
}

$sql = "SELECT p.id AS post_id, p.user_id, u.name AS user_name, u.email AS user_email, p.status, p.scheduled_date, p.published_at, p.updated_at
        FROM posts p
        LEFT JOIN users u ON u.id = p.user_id
        WHERE p.scheduled_date IS NOT NULL
        ORDER BY p.scheduled_date ASC
        LIMIT 1000";
try {
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll();
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Query error: ' . htmlspecialchars($e->getMessage());
    exit;
}

function h($s) { return htmlspecialchars((string)$s); }

?><!doctype html>
<html>
<head>
  <meta charset="utf-8"/>
  <title>Scheduled posts list</title>
  <style>
    body{font-family:system-ui,Segoe UI,Roboto,Helvetica,Arial;margin:16px}
    table{border-collapse:collapse;width:100%}
    th,td{border:1px solid #ddd;padding:8px;font-size:13px}
    th{background:#f3f4f6}
    tr:hover{background:#fbfbfb}
    .muted{color:#666;font-size:12px}
  </style>
</head>
<body>
  <h2>Scheduled posts (up to 1000)</h2>
  <p class="muted">Server local timezone: <strong><?= h(date_default_timezone_get()) ?></strong></p>
  <table>
    <thead>
      <tr>
        <th>Post ID</th>
        <th>User</th>
        <th>Status</th>
        <th>Scheduled (UTC)</th>
        <th>Scheduled (Server local)</th>
        <th>Published at</th>
        <th>Updated at</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): 
        $utc = $r['scheduled_date'];
        $serverLocal = $utc ? (new DateTime($utc, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone(date_default_timezone_get()))->format('Y-m-d H:i:s') : '';
    ?>
      <tr>
        <td><?= h($r['post_id']) ?></td>
        <td><?= h($r['user_id']) ?> <?= h($r['user_name'] ?? '') ?> &lt;<?= h($r['user_email'] ?? '') ?>&gt;</td>
        <td><?= h($r['status']) ?></td>
        <td><?= h($utc) ?></td>
        <td><?= h($serverLocal) ?></td>
        <td><?= h($r['published_at']) ?></td>
        <td><?= h($r['updated_at']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

  <p class="muted">Remove this file after debugging.</p>
</body>
</html>

