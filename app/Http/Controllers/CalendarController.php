<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;

class CalendarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('calendar.index');
    }

    /**
     * Takvim için JSON olaylar (FullCalendar format).
     */
    public function events(Request $request)
    {
        $start = $request->query('start');
        $end   = $request->query('end');

        $posts = Post::where('user_id', Auth::id())
            ->whereNotNull('scheduled_date')
            ->when($start, fn($q) => $q->where('scheduled_date', '>=', $start))
            ->when($end,   fn($q) => $q->where('scheduled_date', '<=', $end))
            ->get();

        $events = $posts->map(function ($post) {
            $colors = [
                'draft'     => ['bg' => '#64748b', 'border' => '#475569'],
                'scheduled' => ['bg' => '#f59e0b', 'border' => '#d97706'],
                'approved'  => ['bg' => '#6366f1', 'border' => '#4f46e5'],
                'published' => ['bg' => '#10b981', 'border' => '#059669'],
                'failed'    => ['bg' => '#ef4444', 'border' => '#dc2626'],
            ];

            $color = $colors[$post->status] ?? $colors['draft'];

            $typeIcon = match($post->post_sub_type ?? $post->type) {
                'carousel' => '🎠',
                'reel'     => '🎬',
                'story'    => '📖',
                default    => '📸',
            };

            $imgUrl = null;
            if ($post->ai_generated_image) {
                $imgUrl = asset('storage/' . $post->ai_generated_image);
            } elseif ($post->original_image) {
                $imgUrl = asset('storage/' . $post->original_image);
            }

            return [
                'id'              => $post->id,
                'title'           => $typeIcon . ' ' . ($post->caption ? \Str::limit($post->caption, 40) : 'Post #' . $post->id),
                'start'           => $post->scheduled_date->toIso8601String(),
                'backgroundColor' => $color['bg'],
                'borderColor'     => $color['border'],
                'textColor'       => '#ffffff',
                'extendedProps'   => [
                    'status'     => $post->status,
                    'type'       => $post->post_sub_type ?? $post->type,
                    'caption'    => $post->caption,
                    'hashtags'   => $post->hashtags,
                    'imageUrl'   => $imgUrl,
                    'postId'     => $post->id,
                    'editUrl'    => route('posts.index'),
                ],
            ];
        });

        return response()->json($events);
    }

    /**
     * Sürükle-bırak ile tarihi güncelle.
     */
    public function reschedule(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json(['error' => 'Yetkisiz'], 403);
        }

        $request->validate(['scheduled_date' => 'required|date']);

        $post->update([
            'scheduled_date' => $request->scheduled_date,
            'status'         => 'scheduled',
        ]);

        return response()->json(['success' => true, 'message' => 'Zamanlama güncellendi.']);
    }
}
