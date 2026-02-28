<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = auth()->user();

        // Yeni kullanıcı → onboarding'e yönlendir
        if (!$user->onboarding_completed_at && $user->posts()->count() === 0) {
            return redirect()->route('onboarding.index');
        }

        // Manual Monthly Usage Reset Check (SaaS logic)
        $now = now();
        if (!$user->last_usage_reset_at || $user->last_usage_reset_at->diffInDays($now) >= 30) {
            $user->update([
                'ai_usage_generations' => 0,
                'ai_usage_edits' => 0,
                'last_usage_reset_at' => $now
            ]);
        }

        $upcomingSpecialDays = \App\Models\SpecialDay::where('is_active', true)
            ->get()
            ->filter(function($day) {
                for($i=0; $i<=7; $i++) {
                    if($day->occursOn(now()->addDays($i), auth()->user()->city, auth()->user()->district)) {
                        return true;
                    }
                }
                return false;
            })->take(3);

        // Analytics: son 30 günlük günlük post sayıları
        $analyticsData = $this->getAnalyticsData($user);

        return view('home', compact('upcomingSpecialDays', 'analyticsData'));
    }

    private function getAnalyticsData($user): array
    {
        $posts = $user->posts()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total,
                SUM(CASE WHEN status = "posted" THEN 1 ELSE 0 END) as published,
                SUM(CASE WHEN status = "scheduled" THEN 1 ELSE 0 END) as scheduled,
                SUM(CASE WHEN type = "reel" THEN 1 ELSE 0 END) as reels,
                SUM(CASE WHEN post_sub_type = "carousel" THEN 1 ELSE 0 END) as carousels')
            ->where('created_at', '>=', now()->subDays(29))
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $labels   = [];
        $totals   = [];
        $published = [];
        $scheduled = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $row  = $posts->get($date);
            $labels[]    = now()->subDays($i)->format('d.m');
            $totals[]    = $row ? (int)$row->total     : 0;
            $published[] = $row ? (int)$row->published : 0;
            $scheduled[] = $row ? (int)$row->scheduled : 0;
        }

        // Post tiplerine göre dağılım (doughnut için)
        $typeBreakdown = $user->posts()
            ->selectRaw('type, COUNT(*) as cnt')
            ->groupBy('type')
            ->pluck('cnt', 'type')
            ->toArray();

        // Bu ay yayınlanan
        $publishedThisMonth = $user->posts()
            ->where('status', 'posted')
            ->whereMonth('created_at', now()->month)
            ->count();

        // Ortalama günlük gönderi (son 30 gün)
        $totalLast30 = array_sum($totals);
        $avgPerDay   = $totalLast30 > 0 ? round($totalLast30 / 30, 1) : 0;

        return compact('labels', 'totals', 'published', 'scheduled', 'typeBreakdown', 'publishedThisMonth', 'avgPerDay');
    }
}
