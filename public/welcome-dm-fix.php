<?php
// One-time admin helper to inspect and optionally fix Welcome DM package flags.
// SECURITY: requires ?token= to perform write actions. Remove this file after use.

$SECRET = 'RUN_ONCE_POSTPILOT_FIX_2026';

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;

$request = Request::capture();

header('Content-Type: application/json; charset=utf-8');

$out = ['ok' => true, 'time' => date('c')];

// List subscriptions and a sample of users (id,email,subscription_id,welcome_dm_override)
$out['subscriptions'] = Subscription::orderBy('id')->get(['id','name','has_welcome_dm'])->toArray();
$out['users_sample'] = User::orderBy('id')->limit(50)->get(['id','email','subscription_id','welcome_dm_override'])->toArray();

$action = $request->query('action', null);
$token  = $request->query('token', null);

if ($action === 'enable_all') {
    if ($token !== $SECRET) {
        http_response_code(403);
        echo json_encode(['error' => 'invalid token']);
        exit;
    }
    Subscription::query()->update(['has_welcome_dm' => true]);
    $out['updated'] = 'all_subscriptions_enabled';
    $out['subscriptions_after'] = Subscription::orderBy('id')->get(['id','name','has_welcome_dm'])->toArray();
}

if ($action === 'set_override' && $token === $SECRET) {
    $email = $request->query('email');
    $val   = $request->query('value', '1');
    if (!$email) {
        http_response_code(400);
        echo json_encode(['error' => 'email required']);
        exit;
    }
    $user = User::where('email', $email)->first();
    if (!$user) {
        http_response_code(404);
        echo json_encode(['error' => 'user not found']);
        exit;
    }
    $user->welcome_dm_override = $val === '1' ? true : ($val === '0' ? false : null);
    $user->save();
    $out['updated_user'] = $user->only(['id','email','subscription_id','welcome_dm_override']);
}

// Print instructions
$out['instructions'] = [
    'view' => 'Open this file without action to inspect subscriptions and sample users.',
    'enable_all' => 'Enable for all subscriptions: ?action=enable_all&token=' . $SECRET,
    'set_override' => 'Set user override: ?action=set_override&email=you@example.com&value=1&token=' . $SECRET,
    'cleanup' => 'Remove this file after use to avoid exposure: delete public/welcome-dm-fix.php'
];

echo json_encode($out, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);

