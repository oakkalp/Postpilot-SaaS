<?php
// One-click AI providers installer for PostPilot
// Usage: https://postpilot.cagapps.app/add-ai-providers.php?token=PP_SETUP_2026

define('SETUP_TOKEN', 'PP_SETUP_2026');
if (!isset($_GET['token']) || $_GET['token'] !== SETUP_TOKEN) {
    http_response_code(403);
    echo "403 - Unauthorized\n";
    exit;
}

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$providersToAdd = [
    ['name' => 'OpenAI Images', 'slug' => 'openai-images', 'priority' => 10],
    ['name' => 'Leonardo AI',    'slug' => 'leonardo',      'priority' => 20],
    ['name' => 'Replicate',      'slug' => 'replicate',     'priority' => 30],
    ['name' => 'Pixazo',         'slug' => 'pixazo',        'priority' => 40],
];

$out = [];
try {
    foreach ($providersToAdd as $p) {
        $exists = DB::table('ai_providers')->where('slug', $p['slug'])->first();
        if ($exists) {
            $out[] = "⚠️ {$p['name']} already exists (id={$exists->id}).";
            continue;
        }
        $now = date('Y-m-d H:i:s');
        $id = DB::table('ai_providers')->insertGetId([
            'name' => $p['name'],
            'slug' => $p['slug'],
            'status' => 1,
            'priority' => $p['priority'],
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $out[] = "✅ {$p['name']} added (id={$id}).";

        // Add to all subscriptions' allowed_ai_providers arrays
        $subs = DB::table('subscriptions')->get();
        foreach ($subs as $s) {
            $allowed = json_decode($s->allowed_ai_providers ?? '[]', true) ?: [];
            if (!in_array((string)$id, $allowed) && !in_array($id, $allowed)) {
                $allowed[] = (string)$id;
                DB::table('subscriptions')->where('id', $s->id)->update([
                    'allowed_ai_providers' => json_encode(array_values($allowed))
                ]);
                $out[] = "   ↳ Package [{$s->id}] {$s->name}: {$p['name']} added.";
            }
        }
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo "<pre>ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "</pre>";
    exit;
}

echo "<!doctype html><html><head><meta charset='utf-8'><title>AI Providers Installer</title></head><body style='font-family:system-ui,Segoe UI,Arial;padding:20px;background:#0f172a;color:#e2e8f0;'>";
echo "<h2 style='color:#60a5fa'>AI Providers Installer</h2>";
echo "<pre style='background:#071029;padding:12px;border-radius:8px;'>";
echo implode("\n", $out);
echo "\n</pre>";
echo "<p style='margin-top:12px;color:#93c5fd'>Done. Please clear cache / OPcache and verify in Admin → Görsel AI Servisleri.</p>";
echo "<p>When finished, delete this file: <code>add-ai-providers.php</code></p>";
echo "</body></html>";

