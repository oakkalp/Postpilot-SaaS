<?php

namespace App\Services\AI;

use Exception;

/**
 * MidAPI - Midjourney API Service
 * Docs: https://docs.midapi.ai/mj-api/generate-mj-image
 *
 * ASYNC FLOW (to avoid PHP timeout):
 * 1. submitImageTask()  → POST /api/v1/mj/generate → returns taskId immediately
 * 2. fetchTaskResult()  → GET  /api/v1/mj/task/{taskId} → called separately (AJAX polling)
 *
 * SYNC FLOW (for text, not supported):
 * - generateText() throws Exception → system uses another provider
 */
class MidApiService implements AiProviderInterface
{
    protected string $apiKey;
    protected string $baseUrl = 'https://api.midapi.ai/api/v1';

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    /**
     * Generate image from text — submits task and returns taskId (not the image URL).
     * The caller must poll fetchTaskResult() separately.
     * Returns a special "midapi_task::{taskId}" string so the controller knows to poll.
     */
    public function generateImage(string $prompt, array $options = []): string
    {
        $taskId = $this->submitTask([
            'taskType'    => 'mj_txt2img',
            'prompt'      => $prompt,
            'speed'       => $options['speed'] ?? 'fast',
            'aspectRatio' => $options['aspect_ratio'] ?? '1:1',
            'version'     => $options['version'] ?? '7',
        ]);

        return 'midapi_task::' . $taskId;
    }

    /**
     * Edit image (img2img) — submits task and returns "midapi_task::{taskId}".
     * If no public image URL is available (localhost), falls back to txt2img.
     */
    public function editImage(string $imagePath, string $prompt, array $options = []): string
    {
        $imageUrl = $options['image_url'] ?? null;

        // On Localhost, Midjourney cannot see http://localhost/... 
        // We must upload to a temporary public host to make img2img work.
        if (!$this->isPublicUrl($imageUrl) && file_exists($imagePath)) {
            try {
                $publicUrl = $this->uploadToPublicProxy($imagePath);
                if ($publicUrl) {
                    $imageUrl = $publicUrl;
                }
            } catch (Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Public proxy upload failed: " . $e->getMessage());
            }
        }

        if ($imageUrl && $this->isPublicUrl($imageUrl)) {
            $taskId = $this->submitTask([
                'taskType'    => 'mj_img2img',
                'prompt'      => $prompt,
                'fileUrls'    => [$imageUrl],
                'speed'       => $options['speed'] ?? 'fast',
                'aspectRatio' => $options['aspect_ratio'] ?? '1:1',
                'version'     => $options['version'] ?? '7',
            ]);
        } else {
            // Fallback to text to image if we still don't have a public URL
            $taskId = $this->submitTask([
                'taskType'    => 'mj_txt2img',
                'prompt'      => $prompt,
                'speed'       => $options['speed'] ?? 'fast',
                'aspectRatio' => $options['aspect_ratio'] ?? '1:1',
                'version'     => $options['version'] ?? '7',
            ]);
        }

        return 'midapi_task::' . $taskId;
    }

    protected function isPublicUrl(?string $url): bool
    {
        if (!$url) return false;
        return !str_contains($url, 'localhost') && !str_contains($url, '127.0.0.1') && (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'));
    }

    protected function uploadToPublicProxy(string $filePath): ?string
    {
        // Try tmpfiles.org (More reliable for large files or certain regions)
        try {
            $ch = curl_init('https://tmpfiles.org/api/v1/upload');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, [
                'file' => new \CURLFile($filePath)
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            $response = curl_exec($ch);
            $data = json_decode($response, true);
            curl_close($ch);

            if (!empty($data['data']['url'])) {
                $url = $data['data']['url'];
                // tmpfiles returns a view link, we need the raw link. 
                // View: tmpfiles.org/XXXXXX, Raw: tmpfiles.org/dl/XXXXXX
                return str_replace('tmpfiles.org/', 'tmpfiles.org/dl/', $url);
            }
        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error("Proxy (tmpfiles) failed: " . $e->getMessage());
        }

        // Fallback to file.io (Extremely fast and 1-time download)
        try {
            $ch = curl_init('https://file.io');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, [
                'file' => new \CURLFile($filePath)
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            $response = curl_exec($ch);
            $data = json_decode($response, true);
            curl_close($ch);

            if (!empty($data['link'])) {
                \Illuminate\Support\Facades\Log::info("Proxy (file.io) success: " . $data['link']);
                return $data['link'];
            }
        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error("Proxy (file.io) failed: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Text generation is not supported by Midjourney.
     */
    public function generateText(string $prompt, array $options = [], ?string $imagePath = null): string
    {
        throw new Exception("MidAPI (Midjourney) does not support text generation.");
    }

    /**
     * Submit a task to MidAPI — fast, returns taskId immediately (no polling).
     */
    public function submitTask(array $payload): string
    {
        $ch = curl_init($this->baseUrl . '/mj/generate');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->apiKey,
                'Content-Type: application/json',
                'Accept: application/json',
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 15, // Only 15s for submission
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response  = curl_exec($ch);
        $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            throw new Exception("MidAPI cURL error: $curlError");
        }

        $data = json_decode($response, true);

        if ($httpCode !== 200 || empty($data['data']['taskId'])) {
            $msg = $data['msg'] ?? $response;
            throw new Exception("MidAPI task submission failed (HTTP $httpCode): $msg");
        }

        return $data['data']['taskId'];
    }

    /**
     * Check task status — called from AJAX endpoint, no sleep/polling loop.
     * Returns ['status' => 'pending|processing|success|failed', 'imageUrl' => '...']
     */
    public static function fetchTaskResult(string $apiKey, string $taskId): array
    {
        $baseUrl = 'https://api.midapi.ai/api/v1';
        $url = $baseUrl . '/mj/record-info?taskId=' . $taskId;
        
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $apiKey,
                'Accept: application/json',
            ],
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response  = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($curlError) {
            return ['status' => 'processing', 'error' => $curlError];
        }

        if ($httpCode === 429) {
             return ['status' => 'processing', 'error' => 'Rate limited'];
        }

        if ($httpCode === 404) {
            // 404 → task artık geçersiz. Debug log yerine info seviyesinde sadece bir kez logla.
            \Illuminate\Support\Facades\Log::info("MidAPI task #{$taskId} 404 döndürdü — geçersiz task.");
            return ['status' => 'failed', 'error' => 'Task not found (404)'];
        }

        $data = json_decode($response, true);
        // Sadece debug modda verbose log
        if (config('app.debug')) {
            \Illuminate\Support\Facades\Log::debug("MidAPI Status Check for taskId {$taskId}: " . substr($response, 0, 200));
        }

        if (($data['code'] ?? null) !== 200) {
            return ['status' => 'pending', 'error' => $data['msg'] ?? 'API error'];
        }

        $taskData = $data['data'] ?? [];
        $successFlag = $taskData['successFlag'] ?? 0;

        // successFlag: 0 (Generating), 1 (Success), 2 (Failed), 3 (Generation Failed)
        if ($successFlag == 1) {
            $imageUrl = null;
            if (!empty($taskData['resultInfoJson']['resultUrls'])) {
                $imageUrl = $taskData['resultInfoJson']['resultUrls'][0]['resultUrl'] ?? null;
            }

            return [
                'status'   => 'success',
                'imageUrl' => $imageUrl,
            ];
        }

        if ($successFlag == 2 || $successFlag == 3) {
            return [
                'status' => 'failed',
                'error'  => $taskData['errorMessage'] ?? 'Task failed (flag ' . $successFlag . ')',
            ];
        }

        // successFlag 0 or others are processing
        return ['status' => 'processing'];
    }
}
