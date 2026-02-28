<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DebugController extends Controller
{
    /**
     * Try to obtain the VPS/OS timezone or offset string.
     * Returns either a timezone name (e.g. "Europe/Istanbul") or an offset like "+03:00".
     */
    private function getRawSystemTz()
    {
        // Prefer calling PowerShell on Windows to get the OS time with offset (e.g. 2026-02-25T03:21:10+03:00)
        try {
            if (stripos(PHP_OS, 'WIN') === 0) {
                $out = trim(shell_exec('powershell -NoProfile -Command "Get-Date -Format o" 2>&1'));
                if ($out) {
                    try {
                        $dt = new \DateTime($out);
                        return $dt->format('P'); // returns "+03:00"
                    } catch (\Throwable $e) {
                        // fallthrough
                    }
                }
            }
        } catch (\Throwable $e) {
            // ignore and fallback
        }

        // fallback to PHP configured timezone name
        return date_default_timezone_get();
    }

    public function scheduledList(Request $request)
    {
        $token = $request->query('token');
        if ($token !== 'PP_DEBUG_2026') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $rows = DB::table('posts')
            ->leftJoin('users', 'users.id', '=', 'posts.user_id')
            ->whereNotNull('posts.scheduled_date')
            ->orderBy('posts.scheduled_date', 'asc')
            ->limit(200)
            ->get([
                'posts.id as post_id',
                'posts.user_id',
                'users.name as user_name',
                'users.email as user_email',
                'posts.status',
                'posts.scheduled_date',
                'posts.published_at',
                'posts.updated_at'
            ]);

        $serverTz = $this->getRawSystemTz();
        $data = $rows->map(function($r) use ($serverTz) {
            $utc = $r->scheduled_date;
            $serverLocal = $utc ? Carbon::parse($utc, 'UTC')->setTimezone($serverTz)->format('Y-m-d H:i:s') : null;
            return [
                'post_id' => $r->post_id,
                'user_id' => $r->user_id,
                'user_name' => $r->user_name,
                'user_email' => $r->user_email,
                'status' => $r->status,
                'scheduled_date_utc' => $utc,
                'scheduled_date_server' => $serverLocal,
                'published_at' => $r->published_at,
                'updated_at' => $r->updated_at,
            ];
        });

        return response()->json([
            'server_timezone' => $serverTz,
            'count' => $data->count(),
            'posts' => $data,
        ]);
    }

    public function postDetail(Request $request, $id)
    {
        $token = $request->query('token');
        if ($token !== 'PP_DEBUG_2026') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $r = \DB::table('posts')->leftJoin('users','users.id','=','posts.user_id')
            ->where('posts.id', (int)$id)
            ->select('posts.*','users.name as user_name','users.email as user_email')
            ->first();
        if (!$r) return response()->json(['error' => 'Not found'], 404);

        $imgUrl = null;
        if (!empty($r->ai_generated_image)) $imgUrl = asset('storage/' . $r->ai_generated_image);
        elseif (!empty($r->original_image)) $imgUrl = asset('storage/' . $r->original_image);

        $serverTz = $this->getRawSystemTz();
        return response()->json([
            'post_id' => $r->id,
            'user_id' => $r->user_id,
            'user_name' => $r->user_name,
            'user_email' => $r->user_email,
            'status' => $r->status,
            'caption' => $r->caption,
            'hashtags' => $r->hashtags,
            'scheduled_date_utc' => $r->scheduled_date,
            'scheduled_date_server' => $r->scheduled_date ? (new \DateTime($r->scheduled_date, new \DateTimeZone('UTC')))->setTimezone(new \DateTimeZone($serverTz))->format('Y-m-d H:i:s') : null,
            'imageUrl' => $imgUrl,
        ]);
    }

    /**
     * Admin HTML view of scheduled posts (requires auth + admin role).
     */
    public function scheduledListHtml(Request $request)
    {
        // Route for this method is protected by 'auth' and 'role:admin,super_admin' middleware in routes/web.php.
        if (!auth()->check()) {
            abort(403);
        }

        $rows = \DB::table('posts')
            ->leftJoin('users', 'users.id', '=', 'posts.user_id')
            ->whereNotNull('posts.scheduled_date')
            ->orderBy('posts.scheduled_date', 'asc')
            ->limit(200)
            ->get([
                'posts.id as post_id',
                'posts.user_id',
                'users.name as user_name',
                'users.email as user_email',
                'posts.status',
                'posts.scheduled_date',
                'posts.published_at',
                'posts.updated_at'
            ]);

        $serverTz = $this->getRawSystemTz();
        $data = $rows->map(function($r) use ($serverTz) {
            $utc = $r->scheduled_date;
            $serverLocal = $utc ? \Carbon\Carbon::parse($utc, 'UTC')->setTimezone($serverTz)->format('Y-m-d H:i:s') : null;
            return (object)[
                'post_id' => $r->post_id,
                'user_id' => $r->user_id,
                'user_name' => $r->user_name,
                'user_email' => $r->user_email,
                'status' => $r->status,
                'scheduled_date_utc' => $utc,
                'scheduled_date_server' => $serverLocal,
                'published_at' => $r->published_at,
                'updated_at' => $r->updated_at,
            ];
        });

        return view('admin.scheduled_list', ['server_timezone' => $serverTz, 'posts' => $data]);
    }

    public function updatePostAdmin(Request $request, $id)
    {
        // Route protected by admin middleware in routes; still verify
        if (!auth()->check() || !(auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $payload = json_decode($request->getContent(), true) ?? $request->all();
        $caption = $payload['caption'] ?? null;
        $hashtags = $payload['hashtags'] ?? null;
        $scheduled = $payload['scheduled_date'] ?? null;

        $post = \App\Models\Post::find($id);
        if (!$post) return response()->json(['error' => 'Not found'], 404);

        if (!is_null($caption)) $post->caption = $caption;
        if (!is_null($hashtags)) $post->hashtags = $hashtags;
        if (!is_null($scheduled) && $scheduled !== '') {
            try {
                $serverTz = date_default_timezone_get();
                $sd = \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $scheduled, $serverTz);
                $post->scheduled_date = $sd->copy()->setTimezone('UTC')->toDateTimeString();
                $post->status = 'scheduled';
            } catch (\Throwable $e) {
                // ignore parse error
            }
        }
        $post->save();

        return response()->json(['success' => true, 'message' => 'Updated (admin).']);
    }

    /**
     * Admin-only: run migrations (PHP CLI yoksa tarayıcıdan tetiklemek için).
     * GET ?run=1 ile çağrılırsa migration çalıştırıp JSON döner; yoksa sayfa (buton) gösterir.
     */
    public function runMigration(Request $request)
    {
        if ($request->query('run')) {
            \Artisan::call('migrate', ['--force' => true]);
            $output = \Artisan::output();
            return response()->json(['success' => true, 'output' => $output]);
        }
        return view('admin.migrate');
    }
}

