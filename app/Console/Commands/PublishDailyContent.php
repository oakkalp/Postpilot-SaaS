<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\User;
use App\Models\UserDailyContentTheme;
use App\Services\AI\AiGenerationService;
use App\Services\Instagram\InstagramService;
use App\Services\Instagram\InstagramPrivateService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PublishDailyContent extends Command
{
    protected $signature = 'daily-content:publish {--date= : Override date (Y-m-d)} {--dry-run} {--user-id=} {--ignore-time : Skip time check (for manual test)} {--ignore-posted : Allow posting again same day (for "Run now" test)}';
    protected $description = 'Publish daily content theme posts (one per user per day at set time)';

    public function __construct(
        protected AiGenerationService $aiService,
        protected InstagramService $instagramService,
        protected InstagramPrivateService $instagramPrivateService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $date = $this->option('date') ? Carbon::parse($this->option('date')) : Carbon::today();
        $dryRun = $this->option('dry-run');
        $userId = $this->option('user-id');
        $ignoreTime = $this->option('ignore-time');
        $ignorePosted = $this->option('ignore-posted');

        $this->info("📅 Tarih: {$date->format('d.m.Y')}");
        if ($dryRun) $this->warn('🔍 DRY-RUN');

        $query = UserDailyContentTheme::where('is_active', true)
            ->whereNotNull('topic_prompt')
            ->where('topic_prompt', '!=', '');
        if ($userId) {
            $query->where('user_id', $userId);
        }
        $themes = $query->with('user')->get();

        $users = $themes->map(fn ($t) => $t->user)->filter(function (User $user) {
            return $user->instagram_account_id && (
                $user->instagram_access_token ||
                (($user->instagram_login_method === 'private') && $user->instagram_private_session)
            );
        })->unique('id');

        $this->info("👥 " . $users->count() . " kullanıcı (günlük içerik aktif)");

        $published = 0;
        foreach ($users as $user) {
            $theme = $themes->firstWhere('user_id', $user->id);
            if (!$theme) continue;

            $postTime = Carbon::parse($theme->post_time);
            $now = Carbon::now();
            if (!$dryRun && !$ignoreTime && $now->lt($postTime)) {
                $this->line("  ⏰ [{$user->name}] Henüz saat gelmedi ({$theme->post_time}, sunucu: {$now->format('H:i')})");
                continue;
            }

            if (!$ignorePosted && $theme->last_posted_at && $theme->last_posted_at->isSameDay($date)) {
                $this->line("  ✅ [{$user->name}] Bugün zaten paylaşıldı");
                continue;
            }

            $this->line("  🎨 [{$user->name}] Günlük içerik üretiliyor: " . Str::limit($theme->topic_prompt, 40));

            if ($dryRun) {
                $published++;
                continue;
            }

            try {
                $this->generateAndPublish($user, $theme);
                $theme->update(['last_posted_at' => $date]);
                $published++;
                $this->info("  ✅ [{$user->name}] Paylaşıldı!");
            } catch (\Throwable $e) {
                $this->error("  ❌ [{$user->name}] " . $e->getMessage());
                Log::error("DailyContent publish error [{$user->id}]: " . $e->getMessage());
            }
        }

        $this->info("📊 Sonuç: {$published} paylaşıldı");
        return Command::SUCCESS;
    }

    protected function generateAndPublish(User $user, UserDailyContentTheme $theme): void
    {
        $postType = $theme->post_type;
        $filename = 'posts/daily_' . $user->id . '_' . now()->format('Ymd') . '.jpg';

        $refPath = $theme->reference_image_path
            ? Storage::disk('public')->path($theme->reference_image_path)
            : null;

        $imageUrl = null;
        if ($refPath && is_file($refPath)) {
            $refPrompt = $this->buildReferenceImagePrompt($theme->topic_prompt);
            try {
                $imageUrl = $this->aiService->generate('edit_image', $refPrompt, ['image_path' => $refPath], $user);
            } catch (\Throwable $e) {
                Log::warning("DailyContent edit_image failed, falling back to generate_image: " . $e->getMessage());
            }
        }
        if ($imageUrl === null) {
            $prompt = $theme->topic_prompt . ' Benzersiz, yaratıcı, takipçilerin ilgisini çekecek Instagram içeriği. Yüksek kalite, profesyonel, 4K.';
            $imageUrl = $this->aiService->generate('generate_image', $prompt, [], $user);
        }

        if (str_starts_with($imageUrl, 'midapi_task::')) {
            throw new \Exception('Async görsel (MidAPI) şu an günlük içerikte desteklenmiyor. Leonardo veya Gemini kullanın.');
        }

        $imageContent = @file_get_contents($imageUrl);
        if (!$imageContent) {
            throw new \Exception('Görsel indirilemedi.');
        }
        Storage::disk('public')->put($filename, $imageContent);

        $aiContent = $this->aiService->generateCaption($theme->topic_prompt, $user);
        $caption = $aiContent['caption'];
        $hashtags = $aiContent['hashtags'];
        $captionFull = trim($caption . "\n\n" . $hashtags);

        $post = Post::create([
            'user_id'             => $user->id,
            'original_image'      => $filename,
            'ai_generated_image'  => $filename,
            'caption'             => $caption,
            'hashtags'            => $hashtags,
            'status'              => 'posted',
            'type'                => $postType,
        ]);

        $hasPrivate = ($user->instagram_login_method === 'private') && $user->instagram_private_session && $user->instagram_account_id;
        if ($hasPrivate) {
            $session = json_decode(Crypt::decryptString($user->instagram_private_session), true);
            $imageData = Storage::disk('public')->get($filename);
            if ($postType === 'story') {
                $this->instagramPrivateService->uploadStoryPhoto($session, $imageData);
            } else {
                $this->instagramPrivateService->uploadPhoto($session, $imageData, $captionFull);
            }
            $post->update(['status' => 'published', 'published_at' => now()]);
            return;
        }

        $this->instagramService->publishPost(
            $user->instagram_account_id,
            asset('storage/' . $filename),
            $captionFull,
            $user->instagram_access_token,
            $postType
        );
    }

    /**
     * Referans görseldeki özneyi (köpek, kişi, nesne) inceleyip aynı özneyi farklı senaryoda üretmesi için prompt.
     * Arka plan değiştirmek değil; aynı özne, yeni sahne (koşarken, yatarken, farklı açı, farklı ortam).
     */
    protected function buildReferenceImagePrompt(string $topicPrompt): string
    {
        $scenarios = [
            'running or moving dynamically in an open space, action shot',
            'lying down or resting in a cozy environment',
            'playing or in a playful moment, different angle',
            'close-up portrait style, shallow depth of field',
            'in nature or outdoors, different lighting and season',
            'in a new location (park, beach, garden, street), wide shot',
            'from a low or unusual angle, creative perspective',
            'in a warm golden hour or sunset scene',
            'candid moment, natural and spontaneous',
            'in a minimalist or studio-style setting, clean background',
        ];
        $scenario = $scenarios[array_rand($scenarios)];

        return "TASK: Use this image ONLY as a REFERENCE to identify the SUBJECT (dog, person, pet, object). "
            . "Then generate a COMPLETELY NEW photograph: the SAME subject (clearly recognizable) but REIMAGINED in this scenario: {$scenario}. "
            . "CRITICAL: The subject must be in a NEW POSE, NEW BODY POSITION, NEW CAMERA ANGLE, and NEW ENVIRONMENT — as if you took a brand new photo of this subject in that situation. "
            . "FORBIDDEN: Do NOT keep the exact same pose/crop and only replace the background. "
            . "REQUIRED: The subject must be actively in the scenario (e.g. if running, show the subject running; if lying down, actually lying down). "
            . "Professional, creative, Instagram-worthy, high quality, 4K. Context/theme: {$topicPrompt}";
    }
}
