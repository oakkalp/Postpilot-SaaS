<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * Pika Labs API (v2.0)
 * Docs: https://api.pika.art/
 */
class PikaService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://api.pika.art/v2';

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    /**
     * Metinden video üret.
     * @return string request ID (async)
     */
    public function generateVideoFromText(
        string $prompt,
        int    $duration    = 5,
        string $aspectRatio = '16:9',
        string $style       = 'cinematic'
    ): string {
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
            'Content-Type'  => 'application/json',
        ])
        ->timeout(30)
        ->post("{$this->baseUrl}/generate", [
            'prompt'       => $prompt,
            'duration'     => min($duration, 10),
            'aspectRatio'  => $aspectRatio,
            'style'        => $style,
        ]);

        if ($response->failed()) {
            $err = $response->json()['message'] ?? $response->body();
            throw new Exception("Pika text-to-video hatası: {$err}");
        }

        $requestId = $response->json()['requestId'] ?? $response->json()['id'] ?? null;
        if (!$requestId) {
            throw new Exception("Pika geçerli request ID döndürmedi.");
        }

        Log::info("Pika task başlatıldı: {$requestId}");
        return $requestId;
    }

    /**
     * Görsel + metinden video üret (img2video).
     */
    public function generateVideoFromImage(
        string $imageUrl,
        string $prompt,
        int    $duration    = 5,
        string $aspectRatio = '16:9'
    ): string {
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
            'Content-Type'  => 'application/json',
        ])
        ->timeout(30)
        ->post("{$this->baseUrl}/generate/image", [
            'image'       => $imageUrl,
            'prompt'      => $prompt,
            'duration'    => min($duration, 10),
            'aspectRatio' => $aspectRatio,
        ]);

        if ($response->failed()) {
            $err = $response->json()['message'] ?? $response->body();
            throw new Exception("Pika image-to-video hatası: {$err}");
        }

        $requestId = $response->json()['requestId'] ?? $response->json()['id'] ?? null;
        if (!$requestId) {
            throw new Exception("Pika geçerli request ID döndürmedi.");
        }

        Log::info("Pika img2video task başlatıldı: {$requestId}");
        return $requestId;
    }

    /**
     * Task durumunu sorgula.
     */
    public function getTaskStatus(string $requestId): array
    {
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
        ])
        ->timeout(15)
        ->get("{$this->baseUrl}/generations/{$requestId}");

        if ($response->failed()) {
            throw new Exception("Pika task sorgulanamadı: " . $response->body());
        }

        $data   = $response->json();
        // Pika status: queued | processing | completed | failed
        $status = $data['status'] ?? 'unknown';

        return [
            'status'   => strtoupper($status),  // QUEUED|PROCESSING|COMPLETED|FAILED
            'url'      => $data['video']['url'] ?? ($data['result']['url'] ?? null),
            'progress' => $data['progress'] ?? 0,
            'error'    => $data['error'] ?? null,
            'raw'      => $data,
        ];
    }
}
