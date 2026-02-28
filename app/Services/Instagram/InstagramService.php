<?php

namespace App\Services\Instagram;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class InstagramService
{
    protected $appId;
    protected $appSecret;
    protected $redirectUri;
    protected $baseUrl = 'https://graph.facebook.com/v18.0';

    public function __construct()
    {
        $settings = \App\Models\Setting::all()->pluck('value', 'key');
        $this->appId       = $settings['instagram_client_id']     ?? config('services.instagram.client_id');
        $this->appSecret   = $settings['instagram_client_secret'] ?? config('services.instagram.client_secret');
        $this->redirectUri = $settings['instagram_redirect']      ?? config('services.instagram.redirect');
    }

    // ──────────────────────────────────────────────
    // AUTH
    // ──────────────────────────────────────────────

    public function getLoginUrl(): string
    {
        $scopes = [
            'instagram_basic',
            'instagram_content_publish',
            'pages_show_list',
            'pages_read_engagement',
            'instagram_manage_insights',
        ];

        return "https://www.facebook.com/v18.0/dialog/oauth?" . http_build_query([
            'client_id'     => $this->appId,
            'redirect_uri'  => $this->redirectUri,
            'scope'         => implode(',', $scopes),
            'response_type' => 'code',
            'state'         => csrf_token(),
        ]);
    }

    public function getAccessToken(string $code): array
    {
        $response = Http::get("{$this->baseUrl}/oauth/access_token", [
            'client_id'     => $this->appId,
            'redirect_uri'  => $this->redirectUri,
            'client_secret' => $this->appSecret,
            'code'          => $code,
        ]);

        if ($response->failed()) {
            throw new Exception('Token alınamadı: ' . $response->body());
        }

        return $response->json();
    }

    public function getUserPages(string $accessToken): array
    {
        $response = Http::get("{$this->baseUrl}/me/accounts", [
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            throw new Exception('Sayfalar alınamadı: ' . $response->body());
        }

        return $response->json()['data'] ?? [];
    }

    public function getInstagramAccountId(string $pageId, string $accessToken): ?string
    {
        $response = Http::get("{$this->baseUrl}/{$pageId}", [
            'fields'       => 'instagram_business_account',
            'access_token' => $accessToken,
        ]);

        return $response->json()['instagram_business_account']['id'] ?? null;
    }

    public function refreshToken(string $accessToken): array
    {
        $response = Http::get("https://graph.instagram.com/refresh_access_token", [
            'grant_type'    => 'ig_exchange_token',
            'client_secret' => $this->appSecret,
            'access_token'  => $accessToken,
        ]);

        if ($response->failed()) {
            throw new Exception('Token yenilenemedi: ' . $response->body());
        }

        return $response->json();
    }

    // ──────────────────────────────────────────────
    // PUBLISH — Tek Fotoğraf Post
    // ──────────────────────────────────────────────

    /**
     * Tek görsel Instagram feed gönderisi yayınla.
     */
    public function publishPost(
        string $igAccountId,
        string $imageUrl,
        string $caption,
        string $accessToken
    ): array {
        // 1. Media container oluştur
        $container = $this->createImageContainer($igAccountId, $imageUrl, $caption, $accessToken);
        $containerId = $container['id'];

        // 2. Publish et
        return $this->publishContainer($igAccountId, $containerId, $accessToken);
    }

    // ──────────────────────────────────────────────
    // PUBLISH — Story
    // ──────────────────────────────────────────────

    /**
     * Instagram Story yayınla (fotoğraf veya video).
     */
    public function publishStory(
        string $igAccountId,
        string $mediaUrl,
        string $accessToken,
        bool $isVideo = false
    ): array {
        $params = [
            'access_token' => $accessToken,
            'media_type'   => 'STORIES',
        ];

        if ($isVideo) {
            $params['video_url'] = $mediaUrl;
        } else {
            $params['image_url'] = $mediaUrl;
        }

        $response = Http::post("{$this->baseUrl}/{$igAccountId}/media", $params);

        if ($response->failed()) {
            throw new Exception('Story container oluşturulamadı: ' . $response->body());
        }

        $containerId = $response->json()['id'];

        // Video ise işleme bekle
        if ($isVideo) {
            $this->waitForVideoReady($igAccountId, $containerId, $accessToken);
        }

        return $this->publishContainer($igAccountId, $containerId, $accessToken);
    }

    // ──────────────────────────────────────────────
    // PUBLISH — Carousel (Çoklu Görsel)
    // ──────────────────────────────────────────────

    /**
     * Instagram Carousel (çoklu görsel) yayınla.
     * Meta API: her görsel için ayrı container oluşturulur, sonra hepsi birleştirilir.
     *
     * @param  string[] $imageUrls  Maksimum 10 görsel URL
     */
    public function publishCarousel(
        string $igAccountId,
        array  $imageUrls,
        string $caption,
        string $accessToken
    ): array {
        if (count($imageUrls) < 2) {
            throw new Exception('Carousel için en az 2 görsel gerekli.');
        }

        if (count($imageUrls) > 10) {
            $imageUrls = array_slice($imageUrls, 0, 10);
        }

        // 1. Her görsel için alt container oluştur
        $childIds = [];
        foreach ($imageUrls as $url) {
            $response = Http::post("{$this->baseUrl}/{$igAccountId}/media", [
                'image_url'      => $url,
                'is_carousel_item' => true,
                'access_token'   => $accessToken,
            ]);

            if ($response->failed()) {
                throw new Exception('Carousel item container oluşturulamadı: ' . $response->body());
            }

            $childIds[] = $response->json()['id'];
        }

        // 2. Carousel container oluştur
        $response = Http::post("{$this->baseUrl}/{$igAccountId}/media", [
            'media_type'  => 'CAROUSEL',
            'children'    => implode(',', $childIds),
            'caption'     => $caption,
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            throw new Exception('Carousel ana container oluşturulamadı: ' . $response->body());
        }

        $containerId = $response->json()['id'];

        // 3. Publish et
        return $this->publishContainer($igAccountId, $containerId, $accessToken);
    }

    // ──────────────────────────────────────────────
    // PUBLISH — Reels (Video)
    // ──────────────────────────────────────────────

    /**
     * Instagram Reels yayınla.
     * Video URL'si herkese açık erişilebilir olmalı.
     */
    public function publishReel(
        string $igAccountId,
        string $videoUrl,
        string $caption,
        string $accessToken,
        ?string $coverImageUrl = null
    ): array {
        $params = [
            'media_type'   => 'REELS',
            'video_url'    => $videoUrl,
            'caption'      => $caption,
            'share_to_feed' => true,
            'access_token' => $accessToken,
        ];

        if ($coverImageUrl) {
            $params['cover_url'] = $coverImageUrl;
        }

        // 1. Container oluştur
        $response = Http::post("{$this->baseUrl}/{$igAccountId}/media", $params);

        if ($response->failed()) {
            throw new Exception('Reels container oluşturulamadı: ' . $response->body());
        }

        $containerId = $response->json()['id'];

        // 2. Video işlemesi bitene kadar bekle (Reels için zorunlu)
        $this->waitForVideoReady($igAccountId, $containerId, $accessToken);

        // 3. Publish et
        return $this->publishContainer($igAccountId, $containerId, $accessToken);
    }

    // ──────────────────────────────────────────────
    // YARDIMCI METODLAR
    // ──────────────────────────────────────────────

    /**
     * Tek görsel container oluştur.
     */
    private function createImageContainer(
        string $igAccountId,
        string $imageUrl,
        string $caption,
        string $accessToken
    ): array {
        $response = Http::post("{$this->baseUrl}/{$igAccountId}/media", [
            'image_url'    => $imageUrl,
            'caption'      => $caption,
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            throw new Exception('Media container oluşturulamadı: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Oluşturulan container'ı Instagram'da yayınla.
     */
    private function publishContainer(
        string $igAccountId,
        string $containerId,
        string $accessToken
    ): array {
        $response = Http::post("{$this->baseUrl}/{$igAccountId}/media_publish", [
            'creation_id'  => $containerId,
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            throw new Exception('Yayınlama başarısız: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Video container'ının işlenmesini bekle (polling).
     * Reels ve video story için gerekli.
     */
    private function waitForVideoReady(
        string $igAccountId,
        string $containerId,
        string $accessToken,
        int $maxAttempts = 15,
        int $sleepSeconds = 5
    ): void {
        for ($i = 0; $i < $maxAttempts; $i++) {
            sleep($sleepSeconds);

            $response = Http::get("{$this->baseUrl}/{$containerId}", [
                'fields'       => 'status_code,status',
                'access_token' => $accessToken,
            ]);

            if ($response->failed()) {
                continue;
            }

            $status = $response->json()['status_code'] ?? '';

            if ($status === 'FINISHED') {
                return;
            }

            if ($status === 'ERROR') {
                throw new Exception('Video işleme hatası: ' . json_encode($response->json()));
            }

            Log::info("Waiting for video container {$containerId}: {$status} ({$i}/{$maxAttempts})");
        }

        throw new Exception("Video işleme zaman aşımına uğradı ({$maxAttempts} deneme).");
    }

    /**
     * Post durumunu kontrol et (insights için).
     */
    public function getMediaStatus(string $containerId, string $accessToken): array
    {
        $response = Http::get("{$this->baseUrl}/{$containerId}", [
            'fields'       => 'status_code,status',
            'access_token' => $accessToken,
        ]);

        return $response->json();
    }

    // ──────────────────────────────────────────────
    // INSIGHTS (Analytics)
    // ──────────────────────────────────────────────

    /**
     * Kullanıcının yayınlanan tüm gönderilerinin media ID'lerini al.
     */
    public function getMediaList(string $igAccountId, string $accessToken, int $limit = 50): array
    {
        $response = Http::timeout(20)->get("{$this->baseUrl}/{$igAccountId}/media", [
            'fields'       => 'id,media_type,timestamp,permalink,thumbnail_url,media_url',
            'limit'        => $limit,
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            throw new Exception('Media listesi alınamadı: ' . $response->body());
        }

        return $response->json()['data'] ?? [];
    }

    /**
     * Belirli bir media'nın insights verilerini çek.
     * @return array ['impressions' => N, 'reach' => N, 'likes' => N, ...]
     */
    public function getMediaInsights(string $mediaId, string $mediaType, string $accessToken): array
    {
        // Her media tipine göre farklı metrikler
        $metrics = match(strtoupper($mediaType)) {
            'VIDEO', 'REELS' => 'impressions,reach,likes,comments,saved,shares,video_views,plays',
            'CAROUSEL_ALBUM'  => 'impressions,reach,likes,comments,saved,shares,carousel_album_impressions,carousel_album_reach',
            default           => 'impressions,reach,likes,comments,saved,shares',
        };

        $response = Http::timeout(20)->get("{$this->baseUrl}/{$mediaId}/insights", [
            'metric'       => $metrics,
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            Log::warning("Insights alınamadı [{$mediaId}]: " . $response->body());
            return [];
        }

        $raw = $response->json()['data'] ?? [];
        $result = [];
        foreach ($raw as $item) {
            $result[$item['name']] = $item['values'][0]['value'] ?? $item['value'] ?? 0;
        }
        return $result;
    }

    /**
     * Kullanıcı hesabının genel istatistiklerini çek (profil ziyareti, follower sayısı vb.)
     */
    public function getAccountInsights(string $igAccountId, string $accessToken, int $days = 30): array
    {
        $since = now()->subDays($days)->timestamp;
        $until = now()->timestamp;

        $response = Http::timeout(20)->get("{$this->baseUrl}/{$igAccountId}/insights", [
            'metric'       => 'impressions,reach,profile_views,follower_count',
            'period'       => 'day',
            'since'        => $since,
            'until'        => $until,
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            Log::warning("Account insights alınamadı [{$igAccountId}]: " . $response->body());
            return [];
        }

        $raw = $response->json()['data'] ?? [];
        $result = [];
        foreach ($raw as $metric) {
            $total = 0;
            foreach ($metric['values'] ?? [] as $v) {
                $total += $v['value'] ?? 0;
            }
            $result[$metric['name']] = $total;
        }
        return $result;
    }

    /**
     * Tek bir post'un temel istatistiklerini al (likes + comments).
     */
    public function getMediaBasicStats(string $mediaId, string $accessToken): array
    {
        $response = Http::timeout(15)->get("{$this->baseUrl}/{$mediaId}", [
            'fields'       => 'id,like_count,comments_count,timestamp,media_type',
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) return [];
        return $response->json();
    }

    // ──────────────────────────────────────────────
    // FOLLOWERS (Takipçi Takibi)
    // ──────────────────────────────────────────────

    /**
     * Hesabın son takipçi listesini çek (ID + kullanıcı adı).
     * Not: Instagram Graph API follower listesini doğrudan vermez;
     * bunun yerine hesabın followers_count'unu ve yeni bağlananları
     * detect etmek için "recent followers" webhook'u ya da
     * yeni gelen mesajları (inbox) kullanılır.
     *
     * Bu implementasyonda: IG Business Discovery veya
     * Webhook (real-time) ile yeni follower'ları yakalar.
     * Webhook yoksa: son X gönderi'yi beğenenleri/yorumlayanları
     * "yeni aktif takipçi" olarak kabul edebiliriz (fallback).
     */
    public function getFollowerCount(string $igAccountId, string $accessToken): int
    {
        $response = Http::timeout(15)->get("{$this->baseUrl}/{$igAccountId}", [
            'fields'       => 'followers_count',
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            Log::warning("Follower count alınamadı [{$igAccountId}]: " . $response->body());
            return 0;
        }

        return $response->json()['followers_count'] ?? 0;
    }

    /**
     * Hesabın followers_count ve profile bilgilerini al.
     */
    public function getAccountProfile(string $igAccountId, string $accessToken): array
    {
        $response = Http::timeout(15)->get("{$this->baseUrl}/{$igAccountId}", [
            'fields'       => 'id,name,username,followers_count,follows_count,media_count,profile_picture_url,biography,website',
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            return [];
        }

        return $response->json();
    }

    /**
     * Son gönderideki beğeni/yorum yapanları çek (fallback — yeni aktif takipçi tespiti için).
     * Bu kişilere DM atacağız.
     */
    public function getRecentEngagers(string $igAccountId, string $accessToken, int $maxPosts = 3): array
    {
        try {
            $mediaList = $this->getMediaList($igAccountId, $accessToken, $maxPosts);
            $engagers  = [];

            foreach ($mediaList as $media) {
                // Yorum yapanları çek
                $commentsResp = Http::timeout(15)->get("{$this->baseUrl}/{$media['id']}/comments", [
                    'fields'       => 'id,username,from',
                    'access_token' => $accessToken,
                ]);

                if ($commentsResp->ok()) {
                    foreach ($commentsResp->json()['data'] ?? [] as $comment) {
                        $userId = $comment['from']['id'] ?? null;
                        if ($userId) {
                            $engagers[$userId] = [
                                'ig_id'    => $userId,
                                'username' => $comment['from']['username'] ?? $comment['username'] ?? '',
                                'name'     => $comment['from']['name'] ?? '',
                            ];
                        }
                    }
                }
            }

            return array_values($engagers);
        } catch (\Throwable $e) {
            Log::warning('getRecentEngagers hatası: ' . $e->getMessage());
            return [];
        }
    }

    // ──────────────────────────────────────────────
    // DIRECT MESSAGES (DM)
    // ──────────────────────────────────────────────

    /**
     * Instagram Messenger API ile DM gönder.
     * Gerekli izin: instagram_manage_messages
     * Desteklenen hesap tipi: Business / Creator
     *
     * @param  string $igAccountId  Gönderen hesap ID
     * @param  string $recipientId  Alıcı Instagram kullanıcı ID (IGSID)
     * @param  string $message      Mesaj metni
     * @param  string $pageAccessToken  Sayfa access token'ı (Page token, User token değil)
     */
    public function sendDirectMessage(
        string $igAccountId,
        string $recipientId,
        string $message,
        string $pageAccessToken
    ): array {
        // Instagram Messaging API endpoint (Messenger Platform v18+)
        $response = Http::timeout(20)->post("https://graph.facebook.com/v18.0/{$igAccountId}/messages", [
            'recipient'    => ['id' => $recipientId],
            'message'      => ['text' => $message],
            'messaging_type' => 'MESSAGE_TAG',
            'tag'          => 'CONFIRMED_EVENT_UPDATE', // iş amaçlı mesaj için
            'access_token' => $pageAccessToken,
        ]);

        if ($response->failed()) {
            $error = $response->json()['error'] ?? ['message' => $response->body()];
            throw new Exception('DM gönderilemedi: ' . ($error['message'] ?? $response->body()));
        }

        return $response->json();
    }

    /**
     * Hesabın gelen DM/conversation listesini çek (yeni takipçi bulma amaçlı).
     * Gerekli izin: instagram_manage_messages
     */
    public function getConversations(string $igAccountId, string $pageAccessToken): array
    {
        $response = Http::timeout(20)->get("https://graph.facebook.com/v18.0/{$igAccountId}/conversations", [
            'platform'     => 'instagram',
            'fields'       => 'id,participants,updated_time,messages{from,message,created_time}',
            'access_token' => $pageAccessToken,
        ]);

        if ($response->failed()) {
            Log::warning("Conversations alınamadı [{$igAccountId}]: " . $response->body());
            return [];
        }

        return $response->json()['data'] ?? [];
    }

    /**
     * Yeni takipçileri "Recent Followers" webhook event'i üzerinden takip eder.
     * Webhook yokken fallback: hesabın follower sayısını karşılaştır.
     * Bu metod, yapay yeni takipçi listesi döndürür (delta check için).
     *
     * @param  array  $previousFollowerIds  Son bilinen takipçi ID listesi
     * @param  array  $currentFollowerIds   Şu anki takipçi ID listesi
     * @return array  Yeni gelen takipçilerin ID'leri
     */
    public function detectNewFollowers(array $previousFollowerIds, array $currentFollowerIds): array
    {
        $previousSet = array_flip($previousFollowerIds);
        $newFollowers = [];

        foreach ($currentFollowerIds as $id) {
            if (!isset($previousSet[$id])) {
                $newFollowers[] = $id;
            }
        }

        return $newFollowers;
    }
}
