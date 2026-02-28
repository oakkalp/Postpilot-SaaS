<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use App\Models\Post;
use App\Notifications\PostPublishedNotification;
use App\Notifications\PostFailedNotification;
use App\Services\Instagram\InstagramService;
use App\Services\Instagram\InstagramPrivateService;

class PublishScheduledPosts extends Command
{
    protected $signature   = 'posts:publish';
    protected $description = 'Zamanlanmış gönderileri Instagram\'a yayınla (post, story, carousel, reel)';

    protected InstagramService $instagram;
    protected InstagramPrivateService $instagramPrivate;

    public function __construct(InstagramService $instagram, InstagramPrivateService $instagramPrivate)
    {
        parent::__construct();
        $this->instagram = $instagram;
        $this->instagramPrivate = $instagramPrivate;
    }

    /**
     * Get VPS/OS timezone or offset for comparing server-local scheduled_date values.
     */
    private function getRawSystemTz(): string
    {
        try {
            if (stripos(PHP_OS, 'WIN') === 0) {
                $out = trim(shell_exec('powershell -NoProfile -Command "Get-Date -Format o" 2>&1'));
                if ($out) {
                    try {
                        $dt = new \DateTime($out);
                        $tz = $dt->getTimezone()->getName();
                        return $tz ?: $dt->format('P');
                    } catch (\Throwable $e) {
                        //
                    }
                }
            }
        } catch (\Throwable $e) {
            //
        }
        return date_default_timezone_get();
    }

    public function handle(): int
    {
        // scheduled_date veritabanında app timezone (config app.timezone, genelde UTC) ile saklanmalı; karşılaştırma aynı timezone ile yapılır
        $now = now();
        Log::info("PublishScheduledPosts started. now=" . $now->toIso8601String() . " timezone=" . config('app.timezone'));

        // Zamanı geçmiş tüm zamanlanmış gönderileri al (sırayla işlemek için tarihe göre sırala)
        $posts = Post::where('status', 'scheduled')
                     ->where('scheduled_date', '<=', $now)
                     ->with('user')
                     ->orderBy('scheduled_date', 'asc')
                     ->get();

        $this->info("Yayınlanacak {$posts->count()} gönderi bulundu. (şu an: {$now->toIso8601String()})");

        foreach ($posts as $post) {
            Log::info("Attempting to publish post#{$post->id} scheduled_date=" . ($post->scheduled_date?->toIso8601String() ?? $post->getRawOriginal('scheduled_date')) . " now=" . $now->toIso8601String());
            try {
                $user = $post->user;

                $hasApiConnection = $user->instagram_access_token && $user->instagram_account_id;
                $hasPrivateConnection = ($user->instagram_login_method === 'private') && $user->instagram_private_session && $user->instagram_account_id;

                if (!$hasApiConnection && !$hasPrivateConnection) {
                    $this->warn("Kullanıcı #{$user->id} Instagram'a bağlı değil. Post #{$post->id} atlandı.");
                    $post->update(['status' => 'failed']);
                    continue;
                }

                // Publish using appropriate method
                $this->publishPost($post, $user, $hasPrivateConnection);

                $post->update(['status' => 'posted', 'published_at' => now()]);
                $subType = $post->post_sub_type ?: $post->type;
                $this->info("Post #{$post->id} ({$subType}) başarıyla yayınlandı.");

                // E-posta bildirimi gönder
                try {
                    $user->notify(new PostPublishedNotification($post));
                } catch (\Exception $ne) {
                    Log::warning("Bildirim gönderilemedi post#{$post->id}: " . $ne->getMessage());
                }

            } catch (\Exception $e) {
                $this->error("Post #{$post->id} yayınlanamadı: " . $e->getMessage());
                Log::error("PublishScheduledPosts post#{$post->id}: " . $e->getMessage());
                $post->update(['status' => 'failed']);

                // Hata bildirimi gönder
                try {
                    $user->notify(new PostFailedNotification($post, $e->getMessage()));
                } catch (\Exception $ne) {
                    Log::warning("Hata bildirimi gönderilemedi post#{$post->id}: " . $ne->getMessage());
                }
            }
        }

        return 0;
    }

    private function publishPost(Post $post, $user, bool $usePrivate = false): void
    {
        $caption = trim(($post->caption ?? '') . "\n\n" . ($post->hashtags ?? ''));
        $subType = $post->post_sub_type ?? 'single';

        if ($usePrivate) {
            // Private API path: decrypt session and use instagramPrivate service
            try {
                $session = json_decode(Crypt::decryptString($user->instagram_private_session), true);
            } catch (\Throwable $e) {
                Log::warning("PublishScheduledPosts: unable to decrypt instagram_private_session for user#{$user->id}: " . $e->getMessage());
                throw $e;
            }

            // Carousel via private API is not implemented here — fallback to log and throw
            if ($subType === 'carousel' && !empty($post->carousel_images)) {
                Log::warning("PublishScheduledPosts: carousel publish via private API not supported for post#{$post->id}");
                throw new \Exception('Carousel publish not supported via private API');
            }

            if ($post->type === 'reel' && !empty($post->video_path)) {
                // Private API reel publishing not supported here
                Log::warning("PublishScheduledPosts: reel publish via private API not implemented for post#{$post->id}");
                throw new \Exception('Reel publish not supported via private API');
            }

            if ($post->type === 'story') {
                $isVideo  = !empty($post->video_path);
                $imageData = $isVideo ? Storage::disk('public')->get($post->video_path) : Storage::disk('public')->get($post->ai_generated_image ?: $post->original_image);
                $this->instagramPrivate->uploadStoryPhoto($session, $imageData);
                return;
            }

            // Default: photo post
            $imagePath = $post->ai_generated_image ?: $post->original_image;
            if (!$imagePath || !Storage::disk('public')->exists($imagePath)) {
                throw new \Exception("Görsel dosyası bulunamadı: {$imagePath}");
            }
            $imageData = Storage::disk('public')->get($imagePath);
            $this->instagramPrivate->uploadPhoto($session, $imageData, $caption);
            return;
        }

        // Meta Graph API path (existing behavior)
        $igId  = $user->instagram_account_id;
        $token = $user->instagram_access_token;

        // Carousel
        if ($subType === 'carousel' && !empty($post->carousel_images)) {
            $imageUrls = collect($post->carousel_images)
                ->map(fn($img) => asset('storage/' . $img))
                ->toArray();
            $this->instagram->publishCarousel($igId, $imageUrls, $caption, $token);
            return;
        }

        // Reel
        if ($post->type === 'reel' && !empty($post->video_path)) {
            $videoUrl = asset('storage/' . $post->video_path);
            $coverUrl = $post->ai_generated_image
                ? asset('storage/' . $post->ai_generated_image)
                : null;
            $this->instagram->publishReel($igId, $videoUrl, $caption, $token, $coverUrl);
            return;
        }

        // Story
        if ($post->type === 'story') {
            $isVideo  = !empty($post->video_path);
            $mediaUrl = $isVideo
                ? asset('storage/' . $post->video_path)
                : asset('storage/' . ($post->ai_generated_image ?: $post->original_image));
            $this->instagram->publishStory($igId, $mediaUrl, $token, $isVideo);
            return;
        }

        // Single photo
        $mediaUrl = asset('storage/' . ($post->ai_generated_image ?: $post->original_image));
        $this->instagram->publishPost($igId, $mediaUrl, $caption, $token);
    }
}
