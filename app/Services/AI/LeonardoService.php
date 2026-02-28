<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * Leonardo AI — REST API v1
 * Docs: https://docs.leonardo.ai/reference
 * Endpoints used:
 *   POST /v1/generations          → generate image by prompt
 *   GET  /v1/generations/{id}     → poll generation result
 *   POST /v1/generations/image2image → img2img
 */
class LeonardoService implements AiProviderInterface
{
    protected string $apiKey;
    protected string $base = 'https://cloud.leonardo.ai/api/rest/v1';

    /** Son init image yükleme hatası (editImage hata mesajında kullanılır) */
    protected ?string $lastUploadError = null;

    // Default model IDs (can be overridden via $options['model_id'])
    // See: https://docs.leonardo.ai/reference/creategeneration — API default + platform models
    protected string $defaultModelId = 'b24e16ff-06e3-43eb-8d33-4416c2d75876'; // API doc default
    protected array $fallbackModelIds = [
        'b24e16ff-06e3-43eb-8d33-4416c2d75876', // API default
        '7b592283-e8a7-4c5a-9ba6-d18c31f258b9', // Phoenix
        '6bef9f1b-29cb-40c7-b9df-32b51c1f67d3', // Leonardo Diffusion XL
        'b63f7119-31dc-4540-969b-2a9df997e173', // AlbedoBase XL
    ];
    protected string $img2imgModelId = 'b24e16ff-06e3-43eb-8d33-4416c2d75876';

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function generateImage(string $prompt, array $options = []): string
    {
        $modelsToTry = isset($options['model_id'])
            ? [$options['model_id']]
            : $this->fallbackModelIds;

        $width  = $options['width']  ?? 1024;
        $height = $options['height'] ?? 1024;

        $lastError = null;
        foreach ($modelsToTry as $modelId) {
            try {
                Log::info("Leonardo generateImage: model={$modelId}, prompt=" . substr($prompt, 0, 80));

                $resp = Http::withToken($this->apiKey)
                    ->timeout(60)
                    ->post("{$this->base}/generations", [
                        'modelId'        => $modelId,
                        'prompt'         => $prompt,
                        'width'          => $width,
                        'height'         => $height,
                        'num_images'     => 1,
                        'guidance_scale' => $options['guidance'] ?? 7,
                        'public'         => false,
                    ]);

                if ($resp->failed()) {
                    $body = $resp->json();
                    $err  = $body['error'] ?? $body['message'] ?? $body['detail'] ?? $body['errors'][0]['message'] ?? $resp->body();
                    if (is_array($err)) {
                        $err = json_encode($err);
                    }
                    throw new Exception("HTTP {$resp->status()}: " . (strlen((string)$err) > 200 ? substr((string)$err, 0, 200) : $err));
                }

                $job   = $resp->json()['sdGenerationJob'] ?? $resp->json();
                $generationId = $job['generationId'] ?? $resp->json()['generationId'] ?? null;
                if (!$generationId) {
                    throw new Exception("generationId alınamadı. Yanıt: " . substr($resp->body(), 0, 200));
                }

                Log::info("Leonardo generationId: {$generationId} (model: {$modelId})");
                return $this->pollResult($generationId);

            } catch (Exception $e) {
                $lastError = $e->getMessage();
                Log::warning("Leonardo model {$modelId} başarısız: {$lastError}");
                continue;
            }
        }

        throw new Exception("Leonardo tüm modeller başarısız. Son hata: {$lastError}");
    }

    /**
     * Image2Image: Leonardo artık ayrı /image2image endpoint kullanmıyor.
     * Aynı POST /generations ile init_image_id ve init_strength gönderiliyor.
     * @see https://docs.leonardo.ai/docs/generate-images-using-image-to-image-guidance
     */
    public function editImage(string $imagePath, string $prompt, array $options = []): string
    {
        $pathToUse = $imagePath;
        if ((empty($pathToUse) || !file_exists($pathToUse)) && !empty($options['image_url'])) {
            $pathToUse = $options['image_url'];
        }
        $initImageId = $this->uploadInitImage($pathToUse);

        // İlk deneme başarısızsa (sunucu yolu yanlış/erişilemiyorsa) image_url ile indirip tekrar dene
        if (!$initImageId && !empty($options['image_url']) && $pathToUse !== $options['image_url']) {
            Log::info("Leonardo: ilk yükleme başarısız, image_url ile yeniden deniyor: " . substr($options['image_url'], 0, 60));
            $pathToUse = $options['image_url'];
            $initImageId = $this->uploadInitImage($pathToUse);
        }

        if (!$initImageId) {
            $reason = $this->lastUploadError ?? 'Presigned URL veya S3 yükleme başarısız.';
            throw new Exception("Görsel Leonardo'ya yüklenemedi. {$reason}");
        }

        $modelId  = $options['model_id'] ?? $this->img2imgModelId;
        // init_strength 0.55: Orijinal görseli daha güçlü korur (köpeğin korunması için). 0.40 çok düşük kalıyor ve konuyu değiştirebiliyor.
        $strength = (float)($options['strength'] ?? 0.55);
        $width    = $options['width']  ?? 1024;
        $height   = $options['height'] ?? 768; // Yatay görseller için daha uygun
        $guidance = (float)($options['guidance'] ?? 14); // Daha yüksek guidance, prompta (arka plan değişikliğine) daha sıkı uyum

        // Konuyu ve kompozisyonu kesin olarak koruması için çok daha sert talimat
        $promptForApi = 'STRICT INSTRUCTION: DO NOT CHANGE the main subject from the reference image. Keep the same animal/person/object. Change ONLY the background and environment to match this description: ' . trim($prompt);

        Log::info("Leonardo img2img: initImageId={$initImageId}, strength={$strength}, guidance={$guidance}, prompt=" . substr($promptForApi, 0, 100));

        // POST /generations (image2image ayrı endpoint değil; init_image_id ile aynı endpoint)
        $resp = Http::withToken($this->apiKey)
            ->timeout(60)
            ->post("{$this->base}/generations", [
                'modelId'        => $modelId,
                'prompt'         => $promptForApi,
                'init_image_id'  => $initImageId,
                'init_strength'  => $strength,
                'width'          => $width,
                'height'         => $height,
                'num_images'     => 1,
                'guidance_scale' => $guidance,
                'alchemy'        => true,
                'public'         => false,
            ]);

        if ($resp->failed()) {
            $body = $resp->json();
            $err  = $body['error'] ?? $body['message'] ?? $body['detail'] ?? (isset($body['errors'][0]['message']) ? $body['errors'][0]['message'] : $resp->body());
            if (is_array($err)) {
                $err = json_encode($err);
            }
            throw new Exception("Leonardo img2img (HTTP {$resp->status()}): " . (strlen((string)$err) > 200 ? substr((string)$err, 0, 200) : $err));
        }

        $job   = $resp->json()['sdGenerationJob'] ?? $resp->json();
        $generationId = $job['generationId'] ?? $resp->json()['generationId'] ?? null;
        if (!$generationId) {
            throw new Exception("Leonardo img2img: generationId alınamadı. Yanıt: " . substr($resp->body(), 0, 300));
        }

        Log::info("Leonardo img2img generationId: {$generationId}");
        return $this->pollResult($generationId);
    }

    public function generateText(string $prompt, array $options = [], ?string $imagePath = null): string
    {
        throw new Exception("Leonardo metin üretimi desteklemiyor.");
    }

    // ──────────── Private Helpers ────────────

    /**
     * Poll generation result until finished or timeout.
     */
    protected function pollResult(string $generationId, int $maxAttempts = 15): string
    {
        for ($i = 0; $i < $maxAttempts; $i++) {
            sleep(2);

            $res = Http::withToken($this->apiKey)
                ->timeout(30)
                ->get("{$this->base}/generations/{$generationId}");

            if ($res->failed()) {
                Log::warning("Leonardo poll failed attempt {$i}: HTTP {$res->status()}");
                continue;
            }

            $status = $res->json()['generations_by_pk']['status'] ?? 'PENDING';
            Log::info("Leonardo poll #{$i}: status={$status}");

            if ($status === 'COMPLETE') {
                $images = $res->json()['generations_by_pk']['generated_images'] ?? [];
                $url    = $images[0]['url'] ?? null;
                if ($url) {
                    return $url;
                }
                throw new Exception("Leonardo COMPLETE ama görsel URL yok. Yanıt: " . substr($res->body(), 0, 300));
            }

            if ($status === 'FAILED') {
                throw new Exception("Leonardo generation FAILED. ID: {$generationId}");
            }
        }

        throw new Exception("Leonardo generation zaman aşımına uğradı (ID: {$generationId}).");
    }

    /**
     * Upload a local file path to Leonardo as an init image via presigned S3 URL.
     * Returns the init_image_id or null on failure.
     * Uses cURL directly for reliable multipart/form-data S3 upload.
     */
    protected function uploadInitImage(string $imagePath): ?string
    {
        try {
            // 1. Resolve local path (support both absolute path and public URL)
            if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
                $tmpFile = tempnam(sys_get_temp_dir(), 'leonardo_') . '.jpg';
                $content = @file_get_contents($imagePath);
                if (!$content) {
                    $resp = Http::timeout(30)->get($imagePath);
                    $content = $resp->successful() ? $resp->body() : null;
                }
                if (!$content) {
                    $this->lastUploadError = "URL'den görsel indirilemedi (sunucu erişemiyor veya URL geçersiz).";
                    Log::warning("Leonardo uploadInitImage: " . $this->lastUploadError . " {$imagePath}");
                    return null;
                }
                file_put_contents($tmpFile, $content);
                $localPath = $tmpFile;
            } else {
                $localPath = $imagePath;
                $tmpFile   = null;
            }

            if (!file_exists($localPath) || filesize($localPath) === 0) {
                $this->lastUploadError = "Dosya bulunamadı veya boş. Sunucu yolu kontrol edin.";
                Log::warning("Leonardo uploadInitImage: {$this->lastUploadError} {$localPath}");
                return null;
            }

            // Determine extension
            $ext     = strtolower(pathinfo($localPath, PATHINFO_EXTENSION)) ?: 'jpg';
            $ext     = in_array($ext, ['jpg','jpeg','png','webp']) ? $ext : 'jpg';
            $ext     = ($ext === 'jpeg') ? 'jpg' : $ext;
            $mimeMap = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
            $mime    = $mimeMap[$ext] ?? 'image/jpeg';

            Log::info("Leonardo uploadInitImage: path={$localPath}, ext={$ext}, size=" . filesize($localPath));

            // 2. Request a presigned S3 URL from Leonardo
            $initResp = Http::withToken($this->apiKey)
                ->timeout(30)
                ->post("{$this->base}/init-image", ['extension' => $ext]);

            if ($initResp->failed()) {
                $this->lastUploadError = "Leonardo presign hatası (HTTP {$initResp->status()}). API anahtarınızı ve kredinizi kontrol edin.";
                Log::warning("Leonardo init-image presign failed (HTTP {$initResp->status()}): " . $initResp->body());
                return null;
            }

            $payload   = $initResp->json()['uploadInitImage'] ?? null;
            $uploadUrl = $payload['url']    ?? null;
            $imageId   = $payload['id']     ?? null;
            $rawFields = $payload['fields'] ?? '{}';

            Log::info("Leonardo presign: id={$imageId}, url=" . substr($uploadUrl ?? '', 0, 60));

            if (!$uploadUrl || !$imageId) {
                $this->lastUploadError = "Presign yanıtında URL veya ID yok.";
                Log::warning("Leonardo init-image: " . $this->lastUploadError . " Yanıt: " . substr($initResp->body(), 0, 200));
                return null;
            }

            // Decode fields JSON string
            $fieldsArr = is_string($rawFields) ? (json_decode($rawFields, true) ?? []) : (array)$rawFields;

            // 3. Upload to S3 using cURL (more reliable than Guzzle for S3 multipart)
            $ch = curl_init($uploadUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 60);

            // Build multipart: all fields first, then the file
            $postFields = [];
            foreach ($fieldsArr as $key => $val) {
                $postFields[$key] = $val;
            }
            $postFields['file'] = new \CURLFile($localPath, $mime, "image.{$ext}");

            curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
            // S3 doesn't want Authorization header
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Expect:']);

            $curlBody     = curl_exec($ch);
            $curlStatus   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError    = curl_error($ch);
            curl_close($ch);

            // Cleanup temp file if we created one
            if ($tmpFile && file_exists($tmpFile)) {
                @unlink($tmpFile);
            }

            if ($curlError) {
                $this->lastUploadError = "S3 yükleme hatası: {$curlError}";
                Log::warning("Leonardo S3 cURL error: {$curlError}");
                return null;
            }
            if ($curlStatus >= 400) {
                $this->lastUploadError = "S3 yükleme reddedildi (HTTP {$curlStatus}).";
                Log::warning("Leonardo S3 upload failed: HTTP {$curlStatus}. Body: " . substr((string)$curlBody, 0, 200));
                return null;
            }

            Log::info("Leonardo init image uploaded successfully: id={$imageId}, S3 status={$curlStatus}");
            return $imageId;

        } catch (\Throwable $e) {
            $this->lastUploadError = $e->getMessage();
            Log::warning("Leonardo uploadInitImage exception: " . $e->getMessage());
            return null;
        }
    }
}
