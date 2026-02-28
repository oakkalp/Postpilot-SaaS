<?php

namespace App\Http\Controllers;

use App\Models\PostAnalytic;
use App\Models\Post;
use App\Services\Instagram\InstagramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AnalyticsController extends Controller
{
    protected InstagramService $instagram;

    public function __construct(InstagramService $instagram)
    {
        $this->middleware('auth');
        $this->instagram = $instagram;
    }

    public function index()
    {
        $user = Auth::user();

        // Toplam istatistikler
        $totals = PostAnalytic::where('user_id', $user->id)
            ->selectRaw('
                SUM(impressions)   as total_impressions,
                SUM(reach)         as total_reach,
                SUM(likes_count)   as total_likes,
                SUM(comments_count) as total_comments,
                SUM(saves_count)   as total_saves,
                SUM(video_views)   as total_video_views,
                AVG(engagement_rate) as avg_engagement
            ')
            ->first();

        // En iyi 5 post (engagement'e göre)
        $topPosts = PostAnalytic::where('user_id', $user->id)
            ->with('post')
            ->orderByDesc('engagement_rate')
            ->take(5)
            ->get();

        // Son 30 günlük günlük erişim trendi
        $dailyReach = PostAnalytic::where('user_id', $user->id)
            ->whereHas('post', fn($q) => $q->where('created_at', '>=', now()->subDays(29)))
            ->with('post:id,created_at')
            ->get()
            ->groupBy(fn($a) => $a->post->created_at->format('Y-m-d'))
            ->map(fn($g) => $g->sum('reach'));

        $reachLabels = [];
        $reachData   = [];
        for ($i = 29; $i >= 0; $i--) {
            $date          = now()->subDays($i)->format('Y-m-d');
            $reachLabels[] = now()->subDays($i)->format('d.m');
            $reachData[]   = (int) ($dailyReach[$date] ?? 0);
        }

        // Son analytics'e sahip postlar
        $recentAnalytics = PostAnalytic::where('user_id', $user->id)
            ->with('post')
            ->orderByDesc('fetched_at')
            ->take(20)
            ->get();

        // Hesap insights
        $accountInsights = [];
        if ($user->instagram_account_id && $user->instagram_access_token) {
            try {
                $accountInsights = $this->instagram->getAccountInsights(
                    $user->instagram_account_id,
                    $user->instagram_access_token,
                    30
                );
            } catch (\Exception $e) {
                Log::warning('Account insights alınamadı: ' . $e->getMessage());
            }
        }

        return view('analytics.index', compact(
            'totals',
            'topPosts',
            'reachLabels',
            'reachData',
            'recentAnalytics',
            'accountInsights'
        ));
    }

    /**
     * Tek post'un analytics'ini manuel olarak güncelle (AJAX).
     */
    public function refreshPost(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json(['error' => 'Yetkisiz'], 403);
        }

        $user = Auth::user();
        if (!$user->instagram_access_token) {
            return response()->json(['error' => 'Instagram bağlı değil.'], 400);
        }

        try {
            $analytic = PostAnalytic::firstOrNew(['post_id' => $post->id]);
            $mediaId  = $analytic->instagram_media_id;

            if (!$mediaId) {
                return response()->json(['error' => 'Media ID bulunamadı. Önce analytics:fetch komutunu çalıştırın.'], 400);
            }

            $basic    = $this->instagram->getMediaBasicStats($mediaId, $user->instagram_access_token);
            $insights = $this->instagram->getMediaInsights($mediaId, $basic['media_type'] ?? 'IMAGE', $user->instagram_access_token);

            $likes    = $basic['like_count'] ?? 0;
            $comments = $basic['comments_count'] ?? 0;
            $reach    = $insights['reach'] ?? 0;
            $engRate  = $reach > 0 ? round((($likes + $comments) / $reach) * 100, 2) : 0;

            $analytic->fill([
                'user_id'         => $user->id,
                'impressions'     => $insights['impressions'] ?? 0,
                'reach'           => $reach,
                'likes_count'     => $likes,
                'comments_count'  => $comments,
                'saves_count'     => $insights['saved'] ?? 0,
                'shares_count'    => $insights['shares'] ?? 0,
                'video_views'     => $insights['video_views'] ?? 0,
                'engagement_rate' => $engRate,
                'fetched_at'      => now(),
            ]);
            $analytic->save();

            return response()->json(['success' => true, 'data' => $analytic]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
