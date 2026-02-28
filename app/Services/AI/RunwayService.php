<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * RunwayML Gen-3 Alpha Turbo API
 * Docs: https://docs.dev.runwayml.com/
 */
class RunwayService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://api.dev.runwayml.com/v1';

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    /**
     * Metinden video üret (text-to-video).
     * @return string  task ID (async)
     */
    public function generateVideoFromText(
        string $prompt,
        int    $duration     = 5,   // 5 veya 10 saniye
        string $aspectRatio  = '16:9',
        string $model        = 'gen3a_turbo'
    ): string {
        // duration sadece 5 veya 10 olabilir
        $duration = $duration <= 5 ? 5 : 10;

        $response = Http::withToken($this->apiKey)
            ->timeout(30)
            ->post("{$this->baseUrl}/image_to_video", [
                'model'        => $model,
                'promptText'   => $prompt,
                'duration'     => $duration,
                'ratio'        => $this->normalizeRatio($aspectRatio),
            ]);

        if ($response->failed()) {
            $err = $response->json()['error'] ?? $response->body();
            throw new Exception("RunwayML text-to-video hatası: {$err}");
        }

        $taskId = $response->json()['id'] ?? null;
        if (!$taskId) {
            throw new Exception("RunwayML geçerli task ID döndürmedi.");
        }

        Log::info("RunwayML task başlatıldı: {$taskId}");
        return $taskId;
    }

    /**
     * Görsel + metinden video üret (image-to-video).
     * @param  string $imageUrl  Herkese açık görsel URL
     * @return string  task ID (async)
     */
    public function generateVideoFromImage(
        string $imageUrl,
        string $prompt,
        int    $duration    = 5,
        string $aspectRatio = '16:9',
        string $model       = 'gen3a_turbo'
    ): string {
        $duration = $duration <= 5 ? 5 : 10;

        $response = Http::withToken($this->apiKey)
            ->timeout(30)
            ->post("{$this->baseUrl}/image_to_video", [
                'model'        => $model,
                'promptImage'  => $imageUrl,
                'promptText'   => $prompt,
                'duration'     => $duration,
                'ratio'        => $this->normalizeRatio($aspectRatio),
            ]);

        if ($response->failed()) {
            $err = $response->json()['error'] ?? $response->body();
            throw new Exception("RunwayML image-to-video hatası: {$err}");
        }

        $taskId = $response->json()['id'] ?? null;
        if (!$taskId) {
            throw new Exception("RunwayML geçerli task ID döndürmedi.");
        }

        Log::info("RunwayML img2video task başlatıldı: {$taskId}");
        return $taskId;
    }

    /**
     * Task durumunu sorgula.
     * @return array ['status' => 'PENDING|RUNNING|SUCCEEDED|FAILED', 'url' => '...']
     */
    public function getTaskStatus(string $taskId): array
    {
        $response = Http::withToken($this->apiKey)
            ->timeout(15)
            ->get("{$this->baseUrl}/tasks/{$taskId}");

        if ($response->failed()) {
            throw new Exception("RunwayML task sorgulanamadı: " . $response->body());
        }

        $data   = $response->json();
        $status = $data['status'] ?? 'UNKNOWN';

        return [
            'status'   => $status,
            'url'      => $data['output'][0] ?? null,
            'progress' => $data['progress'] ?? 0,
            'error'    => $data['failure'] ?? null,
            'raw'      => $data,
        ];
    }

    /**
     * Task iptal et.
     */
    public function cancelTask(string $taskId): void
    {
        Http::withToken($this->apiKey)
            ->delete("{$this->baseUrl}/tasks/{$taskId}");
    }

    private function normalizeRatio(string $ratio): string
    {
        $map = [
            '1:1'  => '1280:1280',
            '9:16' => '720:1280',
            '16:9' => '1280:720',
            '4:5'  => '864:1080',
        ];
        return $map[$ratio] ?? '1280:720';
    }
}
