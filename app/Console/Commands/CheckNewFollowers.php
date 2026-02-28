<?php

namespace App\Console\Commands;

use App\Models\DmLog;
use App\Models\User;
use App\Models\WelcomeDmSetting;
use App\Services\Instagram\InstagramService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckNewFollowers extends Command
{
    protected $signature   = 'dm:check-new-followers {--user= : Sadece bu kullanıcı ID için çalıştır}';
    protected $description = 'Yeni Instagram takipçilerini tespit ederek otomatik karşılama DM\'i gönderir.';

    public function handle(InstagramService $instagram): int
    {
        $query = User::whereHas('welcomeDmSetting', fn($q) => $q->where('is_active', true))
            ->whereNotNull('instagram_account_id')
            ->whereNotNull('instagram_access_token');

        if ($userId = $this->option('user')) {
            $query->where('id', $userId);
        }

        $users = $query->with('welcomeDmSetting')->get();

        if ($users->isEmpty()) {
            $this->info('Aktif DM ayarı olan kullanıcı bulunamadı.');
            return self::SUCCESS;
        }

        $this->info("DM kontrolü başlatıldı. {$users->count()} kullanıcı işlenecek.");

        foreach ($users as $user) {
            try {
                $this->processUser($user, $instagram);
            } catch (\Throwable $e) {
                Log::error("CheckNewFollowers - kullanıcı #{$user->id} hatası: " . $e->getMessage());
                $this->error("Kullanıcı #{$user->id} hatası: " . $e->getMessage());
            }
        }

        $this->info('DM kontrolü tamamlandı.');
        return self::SUCCESS;
    }

    private function processUser(User $user, InstagramService $instagram): void
    {
        /** @var WelcomeDmSetting $setting */
        $setting = $user->welcomeDmSetting;

        // Günlük sayacı sıfırla (yeni gün ise)
        $setting->resetDailyCountIfNeeded();

        // Paket kontrolü
        if (!$this->userCanUseDm($user)) {
            $this->line("  Kullanıcı #{$user->id} paketi DM özelliğine izin vermiyor, atlanıyor.");
            return;
        }

        // Günlük limit kontrolü
        if ($setting->isDailyLimitReached()) {
            $this->line("  Kullanıcı #{$user->id} günlük DM limitine ulaştı ({$setting->daily_limit}), atlanıyor.");
            return;
        }

        $igAccountId  = $user->instagram_account_id;
        $accessToken  = $user->instagram_access_token;

        // Son 15 dakikada kontrol edildiyse atla (rate limiting)
        if ($setting->followers_last_checked_at &&
            $setting->followers_last_checked_at->diffInMinutes(now()) < 15) {
            return;
        }

        // Mevcut follower sayısını al (değişim tespiti için)
        $profile = $instagram->getAccountProfile($igAccountId, $accessToken);
        $currentFollowerCount = $profile['followers_count'] ?? 0;

        // Son kontrol zamanını güncelle
        $knownIds     = $setting->known_follower_ids ?? [];
        $lastChecked  = $setting->followers_last_checked_at;

        // ------------------------------------------------------------------
        // Yeni takipçi tespiti stratejisi:
        // Instagram API follower listesini vermediği için "recent engagers"
        // yöntemini + follower count delta'sını birleşik kullanıyoruz.
        //
        // Daha güçlü yöntem: IG Webhook'u "follow" event'i için kayıt.
        // Bu komut webhook yokken fallback olarak çalışır.
        // ------------------------------------------------------------------

        $newCandidates = [];

        if ($lastChecked && $lastChecked->gt(Carbon::now()->subHours(24))) {
            // Son 24 saatteki post'lara yeni yorum/beğeni yapanları al
            $engagers = $instagram->getRecentEngagers($igAccountId, $accessToken, 5);

            foreach ($engagers as $engager) {
                $igId = $engager['ig_id'];

                // Daha önce DM gönderildi mi?
                $alreadySent = DmLog::where('user_id', $user->id)
                    ->where('recipient_ig_id', $igId)
                    ->where('status', 'sent')
                    ->exists();

                if (!$alreadySent && !in_array($igId, $knownIds)) {
                    $newCandidates[] = $engager;
                }
            }
        }

        // Zaman damgasını güncelle
        $setting->followers_last_checked_at = now();

        // Yeni aday yoksa sadece kaydet ve çık
        if (empty($newCandidates)) {
            $setting->save();
            $this->line("  Kullanıcı #{$user->id}: Yeni takipçi/aday bulunamadı.");
            return;
        }

        $sentCount = 0;

        foreach ($newCandidates as $candidate) {
            if ($setting->isDailyLimitReached()) {
                $this->line("  Kullanıcı #{$user->id}: Günlük limit doldu, durduruluyor.");
                break;
            }

            $success = $this->sendWelcomeDm($user, $setting, $candidate, $instagram);

            if ($success) {
                $sentCount++;
                // DM'ler arası bekleme (anti-spam)
                if ($setting->delay_seconds > 0 && count($newCandidates) > 1) {
                    sleep(min($setting->delay_seconds, 60));
                }
            }

            // Gönderileni known listesine ekle
            $knownIds[] = $candidate['ig_id'];
        }

        // Known ID listesini max 1000 kayıt ile sınırla
        if (count($knownIds) > 1000) {
            $knownIds = array_slice($knownIds, -1000);
        }

        $setting->known_follower_ids = $knownIds;
        $setting->save();

        $this->info("  Kullanıcı #{$user->id}: {$sentCount} DM gönderildi.");
    }

    private function sendWelcomeDm(
        User $user,
        WelcomeDmSetting $setting,
        array $recipient,
        InstagramService $instagram
    ): bool {
        $message = $setting->renderMessage([
            'isim'          => $recipient['name']     ?? $recipient['username'] ?? '',
            'kullanıcı_adı' => $recipient['username'] ?? '',
            'hesap_adı'     => $user->instagram_username ?? $user->name ?? '',
            'tarih'         => Carbon::now()->format('d.m.Y'),
        ]);

        $log = DmLog::create([
            'user_id'            => $user->id,
            'recipient_ig_id'    => $recipient['ig_id'],
            'recipient_username' => $recipient['username'] ?? null,
            'recipient_name'     => $recipient['name']     ?? null,
            'recipient_avatar'   => $recipient['avatar']   ?? null,
            'message'            => $message,
            'status'             => 'pending',
        ]);

        try {
            $result = $instagram->sendDirectMessage(
                $user->instagram_account_id,
                $recipient['ig_id'],
                $message,
                $user->instagram_access_token
            );

            $log->update([
                'status'       => 'sent',
                'ig_message_id' => $result['message_id'] ?? null,
                'sent_at'      => now(),
            ]);

            $setting->increment('total_sent');
            $setting->increment('today_sent_count');

            Log::info("Welcome DM gönderildi: kullanıcı#{$user->id} → @{$recipient['username']}");
            return true;

        } catch (\Throwable $e) {
            $log->update([
                'status'        => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            $setting->increment('total_failed');

            Log::warning("Welcome DM gönderilemedi: kullanıcı#{$user->id} → {$recipient['ig_id']}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Kullanıcı Karşılama DM özelliğini kullanabilir mi?
     * User model'deki canUseWelcomeDm() metoduna delege edilir:
     * admin override > paket has_welcome_dm
     */
    private function userCanUseDm(User $user): bool
    {
        return $user->canUseWelcomeDm();
    }
}
