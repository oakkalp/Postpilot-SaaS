<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\User;
use App\Services\SpecialDayService;
use App\Services\AI\AiGenerationService;
use App\Services\Instagram\InstagramService;
use App\Services\Instagram\InstagramPrivateService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PublishSpecialDayPosts extends Command
{
    protected $signature   = 'special-days:publish {--date= : Override date (Y-m-d)} {--dry-run : Show what would be published without actually publishing} {--user-id= : Only run for this user ID (for testing)} {--ignore-time : Skip publish time check (for testing)}';
    protected $description = 'Publish special day stories/posts for all active users';

    public function __construct(
        protected SpecialDayService $specialDayService,
        protected AiGenerationService $aiService,
        protected InstagramService $instagramService,
        protected InstagramPrivateService $instagramPrivateService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $date       = $this->option('date') ? Carbon::parse($this->option('date')) : Carbon::today();
        $dryRun     = $this->option('dry-run');
        $userId     = $this->option('user-id');
        $ignoreTime = $this->option('ignore-time');

        $this->info("📅 Tarih: {$date->format('d.m.Y')}");
        if ($dryRun) $this->warn('🔍 DRY-RUN modu — gerçek paylaşım yapılmayacak');
        if ($userId) $this->warn("👤 Sadece user_id={$userId} işlenecek (test modu)");
        if ($ignoreTime) $this->warn('⏰ Yayın saati kontrolü atlanıyor (test modu)');

        // Get users with Instagram connected (API token or private session)
        $users = User::whereNotNull('instagram_account_id')
            ->where(function ($q) {
                $q->whereNotNull('instagram_access_token')
                    ->orWhere(function ($q2) {
                        $q2->where('instagram_login_method', 'private')
                            ->whereNotNull('instagram_private_session');
                    });
            });
        if ($userId) {
            $users = $users->where('id', $userId);
        }
        $users = $users->get();

        $this->info("👥 {$users->count()} kullanıcı bulundu");

        $published = 0;
        $skipped   = 0;

        foreach ($users as $user) {
            $todaysDays = $this->specialDayService->getTodaysSpecialDays($user, $date);

            if (empty($todaysDays)) {
                $this->line("  📅 [{$user->name}] Bu tarihte ({$date->format('d.m.Y')}) özel gün yok. Farklı bir tarih deneyin (örn. 14.02 Sevgililer, Cuma günü Hayırlı Cumalar).");
                continue;
            }

            foreach ($todaysDays as $day) {
                $setting = $this->specialDayService->getUserSetting($user, $day);

                if (!$setting['active']) {
                    $this->line("  ⏭️  [{$user->name}] {$day->name} — pasif, atlandı");
                    $skipped++;
                    continue;
                }

                // Check publish time (skip when --ignore-time for testing)
                if (!$ignoreTime) {
                    $publishTime = Carbon::parse($setting['publish_time']);
                    if (!$dryRun && Carbon::now()->lt($publishTime)) {
                        $this->line("  ⏰ [{$user->name}] {$day->name} — henüz saat gelmedi ({$setting['publish_time']})");
                        continue;
                    }
                }

                // Check if already published today
                $alreadyPublished = Post::where('user_id', $user->id)
                    ->where('special_day_slug', $day->slug)
                    ->whereDate('created_at', $date->toDateString())
                    ->exists();

                if ($alreadyPublished) {
                    $this->line("  ✅ [{$user->name}] {$day->name} — bugün zaten paylaşıldı");
                    continue;
                }

                $this->line("  🎨 [{$user->name}] {$day->name} için içerik üretiliyor...");

                if ($dryRun) {
                    $this->info("     Prompt: " . substr($setting['prompt'], 0, 80) . '...');
                    $published++;
                    continue;
                }

                try {
                    $this->generateAndPublish($user, $day, $setting);
                    $published++;
                    $this->info("  ✅ [{$user->name}] {$day->name} — paylaşıldı!");
                } catch (\Exception $e) {
                    $this->error("  ❌ [{$user->name}] {$day->name} — hata: " . $e->getMessage());
                    Log::error("SpecialDay publish error [{$user->id}][{$day->slug}]: " . $e->getMessage());
                }
            }
        }

        $this->newLine();
        $this->info("📊 Sonuç: {$published} paylaşıldı, {$skipped} atlandı");

        return Command::SUCCESS;
    }

    protected function generateAndPublish(User $user, $day, array $setting): void
    {
        $prompt   = $this->specialDayService->buildPrompt($day, $setting['custom_prompt'] ?? null);
        $postType = $setting['post_type'];

        // Generate image via AI
        $editedFilename = 'posts/special_' . $day->slug . '_' . $user->id . '_' . date('Ymd') . '.jpg';

        try {
            $imageUrl = $this->aiService->generate('generate_image', $prompt, [], $user);

            // Generate SEO Caption based on business info
            $aiContent = $this->aiService->generateCaption($day->name, $user);
            $caption = $aiContent['caption'];
            $hashtags = $aiContent['hashtags'];

            if (str_starts_with($imageUrl, 'midapi_task::')) {
                // For async providers, save as pending — polling will handle it
                $taskId = substr($imageUrl, strlen('midapi_task::'));
                $this->createPendingPost($user, $day, $setting, $editedFilename, $taskId, $caption, $hashtags);
                return;
            }

            $imageContent = @file_get_contents($imageUrl);
            if ($imageContent) {
                Storage::disk('public')->put($editedFilename, $imageContent);
            }
        } catch (\Exception $e) {
            // Fallback: create a placeholder post
            Log::warning("SpecialDay AI failed for [{$day->slug}]: " . $e->getMessage());
            $caption = $day->name . ' ' . date('Y');
            $hashtags = $setting['hashtags'];
            $placeholder = Storage::disk('public')->path($editedFilename);
            $this->createPlaceholderImage($placeholder, $day->name);
        }

        // Save post record
        $post = Post::create([
            'user_id'            => $user->id,
            'original_image'     => $editedFilename,
            'ai_generated_image' => $editedFilename,
            'caption'            => $caption,
            'hashtags'           => $hashtags,
            'status'             => 'posted',
            'type'               => $postType,
            'special_day_slug'   => $day->slug,
        ]);

        $captionFull = trim($post->caption . "\n\n" . $post->hashtags);
        $hasPrivate  = ($user->instagram_login_method === 'private') && $user->instagram_private_session && $user->instagram_account_id;

        if ($hasPrivate) {
            // Private (session cookie) — upload via private API
            try {
                $session = json_decode(Crypt::decryptString($user->instagram_private_session), true);
            } catch (\Throwable $e) {
                Log::warning("PublishSpecialDayPosts: decrypt failed user#{$user->id}: " . $e->getMessage());
                throw $e;
            }
            $imagePath = Storage::disk('public')->path($editedFilename);
            if (!is_file($imagePath)) {
                throw new \Exception("Görsel dosyası bulunamadı: {$editedFilename}");
            }
            $imageData = Storage::disk('public')->get($editedFilename);
            if ($postType === 'story') {
                $this->instagramPrivateService->uploadStoryPhoto($session, $imageData);
            } else {
                $this->instagramPrivateService->uploadPhoto($session, $imageData, $captionFull);
            }
            $post->update(['status' => 'published', 'published_at' => now()]);
            return;
        }

        // Meta Graph API
        $mediaUrl = asset('storage/' . $editedFilename);
        $this->instagramService->publishPost(
            $user->instagram_account_id,
            $mediaUrl,
            $captionFull,
            $user->instagram_access_token,
            $postType
        );
    }

    protected function createPendingPost(User $user, $day, array $setting, string $filename, string $taskId, string $caption, string $hashtags): void
    {
        Post::create([
            'user_id'            => $user->id,
            'original_image'     => $filename,
            'ai_generated_image' => $filename,
            'caption'            => $caption,
            'hashtags'           => $hashtags,
            'status'             => 'draft',
            'type'               => $setting['post_type'],
            'special_day_slug'   => $day->slug,
            'ai_task_id'         => $taskId,
            'ai_task_status'     => 'pending',
        ]);
    }

    protected function createPlaceholderImage(string $path, string $text): void
    {
        $dir = dirname($path);
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        if (extension_loaded('gd')) {
            $img = \imagecreatetruecolor(1080, 1920);
            $bg  = \imagecolorallocate($img, 220, 20, 60);
            \imagefill($img, 0, 0, $bg);
            $white = \imagecolorallocate($img, 255, 255, 255);
            \imagestring($img, 5, 50, 900, $text, $white);
            \imagejpeg($img, $path, 90);
            \imagedestroy($img);
        } else {
            // Minimal JPEG placeholder
            file_put_contents($path, base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0aHBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/wAARC'));
        }
    }
}
