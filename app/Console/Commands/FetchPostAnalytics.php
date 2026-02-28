<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\PostAnalytic;
use App\Models\User;
use App\Services\Instagram\InstagramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class FetchPostAnalytics extends Command
{
    protected $signature   = 'analytics:fetch {--user= : Belirli kullanıcı ID}';
    protected $description = 'Yayınlanan gönderilerin Instagram insights verilerini güncelle';

    protected InstagramService $instagram;

    public function __construct(InstagramService $instagram)
    {
        parent::__construct();
        $this->instagram = $instagram;
    }

    public function handle(): int
    {
        $query = User::whereNotNull('instagram_access_token')
                     ->whereNotNull('instagram_account_id');

        if ($userId = $this->option('user')) {
            $query->where('id', $userId);
        }

        $users = $query->get();
        $this->info("Analytics çekilecek kullanıcı sayısı: {$users->count()}");

        foreach ($users as $user) {
            $this->fetchForUser($user);
        }

        $this->info('✅ Analytics güncelleme tamamlandı.');
        return 0;
    }

    private function fetchForUser(User $user): void
    {
        $this->info("Kullanıcı #{$user->id} ({$user->name}) işleniyor...");

        try {
            // Son 50 yayınlanan post'u al
            $posts = $user->posts()
                ->where('status', 'posted')
                ->whereNotNull('published_at')
                ->latest('published_at')
                ->take(50)
                ->get();

            foreach ($posts as $post) {
                $this->fetchPostAnalytics($post, $user);
                // Rate limit için kısa bekleme
                usleep(300000); // 300ms
            }
        } catch (\Exception $e) {
            $this->error("Kullanıcı #{$user->id} hatası: " . $e->getMessage());
            Log::error("FetchPostAnalytics user#{$user->id}: " . $e->getMessage());
        }
    }

    private function fetchPostAnalytics(Post $post, User $user): void
    {
        try {
            // Instagram media ID'si — post'ta saklanıyor mu kontrol et
            $analytic = PostAnalytic::firstOrNew(['post_id' => $post->id]);

            // Zaten 6 saatten az önce güncellendi ise atla
            if ($analytic->fetched_at && $analytic->fetched_at->diffInHours(now()) < 6) {
                return;
            }

            $mediaId = $analytic->instagram_media_id;

            // Eğer media ID yoksa, caption eşleştirme ile bul
            if (!$mediaId) {
                $mediaId = $this->findMediaId($post, $user);
                if (!$mediaId) return;
            }

            // Temel istatistikler
            $basic = $this->instagram->getMediaBasicStats($mediaId, $user->instagram_access_token);
            if (empty($basic)) return;

            // Insights
            $mediaType = $basic['media_type'] ?? 'IMAGE';
            $insights  = $this->instagram->getMediaInsights($mediaId, $mediaType, $user->instagram_access_token);

            $likes    = $basic['like_count'] ?? 0;
            $comments = $basic['comments_count'] ?? 0;
            $reach    = $insights['reach'] ?? 0;
            $engRate  = $reach > 0 ? round((($likes + $comments) / $reach) * 100, 2) : 0;

            $analytic->fill([
                'user_id'            => $user->id,
                'instagram_media_id' => $mediaId,
                'impressions'        => $insights['impressions'] ?? 0,
                'reach'              => $reach,
                'likes_count'        => $likes,
                'comments_count'     => $comments,
                'saves_count'        => $insights['saved'] ?? 0,
                'shares_count'       => $insights['shares'] ?? 0,
                'video_views'        => $insights['video_views'] ?? 0,
                'video_plays'        => $insights['plays'] ?? 0,
                'engagement_rate'    => $engRate,
                'fetched_at'         => now(),
            ]);
            $analytic->save();

            $this->line("  Post #{$post->id}: {$likes} like, {$comments} yorum, {$reach} erişim");

        } catch (\Exception $e) {
            $this->warn("  Post #{$post->id} analytics hatası: " . $e->getMessage());
            Log::warning("FetchPostAnalytics post#{$post->id}: " . $e->getMessage());
        }
    }

    private function findMediaId(Post $post, User $user): ?string
    {
        try {
            $mediaList = $this->instagram->getMediaList(
                $user->instagram_account_id,
                $user->instagram_access_token,
                25
            );

            // Yayınlanma tarihi ile eşleştir (±1 saat tolerans)
            if ($post->published_at) {
                foreach ($mediaList as $media) {
                    $mediaTime = \Carbon\Carbon::parse($media['timestamp']);
                    if ($post->published_at->diffInMinutes($mediaTime) <= 60) {
                        return $media['id'];
                    }
                }
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
