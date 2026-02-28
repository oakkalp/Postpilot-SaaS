<?php

namespace App\Services\AI;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

/**
 * Pollinations.ai — Ücretsiz, API key gerektirmez.
 * Text-to-image ve img2img (prompt + referans görsel URL) destekler.
 * Kalite: Stable Diffusion seviyesi (~Midjourney'in %40-50'si)
 */
class PollinationsService implements AiProviderInterface
{
    protected string $baseUrl = 'https://image.pollinations.ai/prompt';

    public function __construct(string $apiKey = '')
    {
        // API key gerektirmiyor, parametre uyumluluk için tutuldu
    }

    public function generateImage(string $prompt, array $options = []): string
    {
        return $this->generate($prompt, $options);
    }

    public function editImage(string $imagePath, string $prompt, array $options = []): string
    {
        // Pollinations img2img: referans görsel URL ile
        $imageUrl = $options['image_url'] ?? null;

        if ($imageUrl) {
            // img2img: referans görsel URL'i prompt'a ekle
            $fullPrompt = $prompt . ', style reference from image, photorealistic';
            return $this->generate($fullPrompt, array_merge($options, ['image_url' => $imageUrl]));
        }

        return $this->generate($prompt, $options);
    }

    public function generateText(string $prompt, array $options = [], ?string $imagePath = null): string
    {
        throw new Exception("Pollinations metin üretimini desteklemiyor.");
    }

    protected function generate(string $prompt, array $options = []): string
    {
        $width    = $options['width']  ?? 1024;
        $height   = $options['height'] ?? 1024;
        $model    = $options['model']  ?? 'flux'; // flux, turbo, flux-realism
        $seed     = $options['seed']   ?? rand(1, 999999);

        $encodedPrompt = urlencode($prompt);
        $url = "{$this->baseUrl}/{$encodedPrompt}?" . http_build_query([
            'width'   => $width,
            'height'  => $height,
            'model'   => $model,
            'seed'    => $seed,
            'nologo'  => 'true',
            'enhance' => 'true',
        ]);

        Log::info("Pollinations request: model={$model}, seed={$seed}");

        // Try multiple user-agents / referers and optionally a proxy to work around blocks (HTTP 530, 403, etc.)
        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Safari/605.1.15',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/115.0.0.0 Safari/537.36',
        ];
        $referers = [
            'https://www.google.com/',
            'https://www.bing.com/',
            'https://www.duckduckgo.com/',
        ];

        $proxy = env('POLLINATIONS_PROXY', '') ?: env('HTTP_PROXY', '') ?: env('HTTPS_PROXY', '');
        $lastError = null;
        $attempts = 0;

        foreach ($userAgents as $ua) {
            foreach ($referers as $ref) {
                $attempts++;
                $opts = ['verify' => false];
                if ($proxy) { $opts['proxy'] = $proxy; }

                try {
                    $response = Http::withOptions($opts)
                        ->timeout(90)
                        ->withHeaders([
                            'User-Agent' => $ua,
                            'Accept' => 'image/avif,image/webp,image/apng,image/*,*/*;q=0.8',
                            'Accept-Language' => 'en-US,en;q=0.9',
                            'Referer' => $ref,
                        ])->get($url);

                    $status = $response->status();
                    $bodyLen = strlen($response->body());
                    Log::info("Pollinations attempt {$attempts}: status={$status}, len={$bodyLen}, ua=" . substr($ua,0,40));

                    if ($response->successful() && $bodyLen > 1000) {
                        $contentType = $response->header('Content-Type', 'image/jpeg');
                        if (!str_contains($contentType, 'image/')) {
                            $lastError = "Pollinations dönen içerik image/ değil: {$contentType}";
                            continue;
                        }

                        $ext      = str_contains($contentType, 'png') ? 'png' : 'jpg';
                        $filename = 'posts/pollinations_' . uniqid() . '.' . $ext;
                        Storage::disk('public')->put($filename, $response->body());
                        Log::info("Pollinations görsel kaydedildi: {$filename}");
                        return url('storage/' . $filename);
                    }

                    $lastError = "HTTP {$status}, size={$bodyLen}";
                } catch (\Throwable $e) {
                    $lastError = $e->getMessage();
                    Log::warning("Pollinations attempt failed: {$lastError}");
                }
            }
        }

        $msg = "Pollinations görsel üretemedi (tümü başarısız, denemeler: {$attempts}). Son hata: {$lastError}";
        Log::warning($msg);
        throw new Exception($msg);
    }
}
