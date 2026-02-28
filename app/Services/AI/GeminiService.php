<?php

namespace App\Services\AI;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class GeminiService implements AiProviderInterface
{
    protected $apiKey;

    // Text için çalışan modeller (öncelik sırasına göre)
    protected array $textModels = [
        'gemini-2.5-flash',
        'gemini-2.0-flash',
        'gemini-2.0-flash-lite',
        'gemini-flash-latest',
    ];

    // Görsel üretimi: AI Studio (Nano Banana) önce — gemini-2.5-flash-image, sonra exp/imagen
    protected array $imageModels = [
        ['model' => 'gemini-2.5-flash-image',                'type' => 'gemini_img'],
        ['model' => 'gemini-2.0-flash-exp-image-generation', 'type' => 'gemini_img'],
        ['model' => 'gemini-3-pro-image-preview',            'type' => 'gemini_img'],
        ['model' => 'imagen-4.0-fast-generate-001',          'type' => 'imagen'],
        ['model' => 'imagen-4.0-generate-001',               'type' => 'imagen'],
    ];

    public function __construct($apiKey)
    {
        $this->apiKey = $apiKey;
    }

    /**
     * Görsel üretimi — mevcut modellerle dener, ilk çalışanı kullanır.
     */
    public function generateImage(string $prompt, array $options = []): string
    {
        return $this->tryImageGen($prompt);
    }

    /**
     * Görsel düzenleme — gerçek img2img:
     * Gemini'ye hem orijinal görsel hem de düzenleme talimatı gönderilir.
     * Model görseli direkt düzenler (text-to-image DEĞİL).
     * Başarısız olursa text-to-image'a düşer.
     */
    public function editImage(string $imagePath, string $prompt, array $options = []): string
    {
        // Görsel varsa önce gerçek img2img — AI Studio Nano (2.5-flash-image) önce
        if ($imagePath && file_exists($imagePath)) {
            $img2imgModels = ['gemini-2.5-flash-image', 'gemini-2.0-flash-exp-image-generation', 'gemini-3-pro-image-preview'];
            foreach ($img2imgModels as $model) {
                try {
                    $url = $this->geminiImg2Img($model, $imagePath, $prompt);
                    Log::info("Gemini img2img success — model: {$model}");
                    return $url;
                } catch (\Throwable $e) {
                    Log::warning("Gemini img2img failed ({$model}): " . $e->getMessage());
                }
            }
        }

        // img2img başarısız → text-to-image fallback
        Log::info('Gemini img2img failed, falling back to text-to-image');
        return $this->tryImageGen($prompt);
    }

    /**
     * Gerçek img2img: orijinal görsel + prompt → Gemini düzenlenmiş görsel döner.
     */
    /**
     * Img2img — Google dokümanıyla birebir: https://ai.google.dev/gemini-api/docs/image-generation?hl=tr#rest
     * REST örneğinde generationConfig YOK; sadece contents (text + inline_data). Önce onu dene.
     */
    protected function geminiImg2Img(string $model, string $imagePath, string $prompt): string
    {
        $mimeType  = mime_content_type($imagePath) ?: 'image/jpeg';
        $imageData = base64_encode(file_get_contents($imagePath));

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";
        $headers  = [
            'Content-Type'   => 'application/json',
            'x-goog-api-key' => $this->apiKey,
        ];

        // Dokümandaki REST: sadece contents, generationConfig yok
        $body = [
            'contents' => [[
                'parts' => [
                    ['text' => $prompt],
                    ['inline_data' => ['mime_type' => $mimeType, 'data' => $imageData]],
                ],
            ]],
        ];

        $configsToTry = [
            [], // 1) Önce dokümandaki gibi configsiz
            ['generationConfig' => ['responseModalities' => ['TEXT', 'IMAGE']]],
        ];

        $lastEx = null;
        foreach ($configsToTry as $extra) {
            $requestBody = $body;
            if (!empty($extra)) {
                $requestBody = array_merge($body, $extra);
            }
            $response = Http::timeout(90)->withHeaders($headers)->post($endpoint, $requestBody);

            if ($response->failed()) {
                $errBody = $response->body();
                $errMsg  = $response->json()['error']['message'] ?? $errBody;
                $lastEx  = new Exception("HTTP {$response->status()}: " . (is_string($errMsg) ? substr($errMsg, 0, 400) : json_encode($errMsg)));
                Log::error("Gemini img2img fail", [
                    'model' => $model,
                    'status' => $response->status(),
                    'body_preview' => substr($errBody, 0, 600),
                ]);
                continue;
            }

            $parts = $response->json()['candidates'][0]['content']['parts'] ?? [];
            foreach ($parts as $part) {
                $inline = $part['inline_data'] ?? $part['inlineData'] ?? null;
                if ($inline && isset($inline['data'])) {
                    $mime = $inline['mime_type'] ?? $inline['mimeType'] ?? 'image/png';
                    if (str_starts_with($mime, 'image/')) {
                        return $this->saveBase64Image($inline['data'], $mime);
                    }
                }
            }

            $lastEx = new Exception("Yanıtta görsel yok — parts: " . count($parts));
            Log::error("Gemini img2img no image in response", ['model' => $model, 'parts_count' => count($parts)]);
        }

        $finalEx = $lastEx ?? new Exception("Gemini img2img başarısız.");
        Log::error("Gemini img2img tüm denemeler başarısız", ['model' => $model, 'message' => $finalEx->getMessage()]);
        throw $finalEx;
    }

    /**
     * Görsel üretmeyi tüm modellerle dener.
     */
    protected function tryImageGen(string $prompt): string
    {
        $lastError = 'Hiçbir model denenmedi';

        foreach ($this->imageModels as $entry) {
            $model = $entry['model'];
            $type  = $entry['type'];
            try {
                if ($type === 'gemini_img') {
                    $url = $this->geminiImgGen($model, $prompt);
                } else {
                    $url = $this->imagenGen($model, $prompt);
                }
                Log::info("Gemini image gen success with model: {$model}");
                return $url;
            } catch (\Throwable $e) {
                $lastError = "[{$model}] " . $e->getMessage();
                Log::warning("Gemini image model {$model} failed: " . $e->getMessage());
            }
        }

        throw new Exception("Gemini görsel üretimi başarısız — son hata: " . $lastError);
    }

    /**
     * Text-to-image — Google REST örneği: sadece contents, generationConfig yok.
     * https://ai.google.dev/gemini-api/docs/image-generation?hl=tr#rest
     */
    protected function geminiImgGen(string $model, string $prompt): string
    {
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";
        $headers  = [
            'Content-Type'   => 'application/json',
            'x-goog-api-key' => $this->apiKey,
        ];

        $configsToTry = [
            [], // 1) Dokümandaki gibi: sadece contents
            ['generationConfig' => ['responseModalities' => ['TEXT', 'IMAGE']]],
            ['generationConfig' => ['responseModalities' => ['IMAGE']]],
        ];

        $lastEx = null;
        foreach ($configsToTry as $extra) {
            $body = ['contents' => [['parts' => [['text' => $prompt]]]]];
            if (!empty($extra)) {
                $body = array_merge($body, $extra);
            }
            $response = Http::timeout(90)->withHeaders($headers)->post($endpoint, $body);

            if ($response->failed()) {
                $err = $response->json()['error']['message'] ?? $response->body();
                $lastEx = new Exception("HTTP {$response->status()}: " . (is_string($err) ? substr($err, 0, 400) : json_encode($err)));
                Log::error("Gemini imgGen fail", ['model' => $model, 'status' => $response->status(), 'body_preview' => substr((string)$response->body(), 0, 400)]);
                continue;
            }

            $parts = $response->json()['candidates'][0]['content']['parts'] ?? [];
            foreach ($parts as $part) {
                $inline = $part['inline_data'] ?? $part['inlineData'] ?? null;
                if ($inline && isset($inline['data'])) {
                    $mime = $inline['mime_type'] ?? $inline['mimeType'] ?? 'image/png';
                    if (str_starts_with($mime, 'image/')) {
                        return $this->saveBase64Image($inline['data'], $mime);
                    }
                }
            }
            $lastEx = new Exception("Yanıtta görsel yok (parts: " . count($parts) . ")");
        }

        $finalEx = $lastEx ?? new Exception("Gemini görsel üretimi başarısız.");
        Log::error("Gemini imgGen tüm denemeler başarısız", ['model' => $model, 'message' => $finalEx->getMessage()]);
        throw $finalEx;
    }

    /**
     * Imagen 4 modelleri için generateImages endpoint.
     */
    protected function imagenGen(string $model, string $prompt): string
    {
        // Imagen 4 için generateImages endpoint
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateImages?key={$this->apiKey}";

        $response = Http::timeout(60)->post($endpoint, [
            'prompt'           => $prompt,
            'number_of_images' => 1,
            'aspect_ratio'     => '1:1',
        ]);

        // generateImages başarısızsa predict dene
        if ($response->status() === 404 || $response->status() === 405) {
            $endpoint2 = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:predict?key={$this->apiKey}";
            $response  = Http::timeout(60)->post($endpoint2, [
                'instances'  => [['prompt' => $prompt]],
                'parameters' => ['sampleCount' => 1, 'aspectRatio' => '1:1'],
            ]);
        }

        if ($response->failed()) {
            throw new Exception("HTTP {$response->status()}: " . ($response->json()['error']['message'] ?? substr($response->body(), 0, 200)));
        }

        $data = $response->json();

        // generateImages yanıt formatı
        if (!empty($data['generatedImages'][0]['image']['imageBytes'])) {
            return $this->saveBase64Image($data['generatedImages'][0]['image']['imageBytes'], 'image/png');
        }

        // predict yanıt formatı
        if (!empty($data['predictions'][0]['bytesBase64Encoded'])) {
            return $this->saveBase64Image($data['predictions'][0]['bytesBase64Encoded'], 'image/png');
        }

        throw new Exception("Yanıtta görsel veri yok — yanıt: " . substr(json_encode($data), 0, 300));
    }

    /**
     * base64 veriyi storage'a kaydeder, public URL döner.
     */
    protected function saveBase64Image(string $base64Data, string $mimeType): string
    {
        $ext      = str_contains($mimeType, 'png') ? 'png' : 'jpg';
        $filename = 'posts/gemini_' . uniqid() . '.' . $ext;
        Storage::disk('public')->put($filename, base64_decode($base64Data));
        return url('storage/' . $filename);
    }

    /**
     * Mevcut görseli Vision ile analiz et → gelişmiş prompt oluştur.
     */
    protected function describeForEdit(string $imagePath, string $editPrompt): string
    {
        $mimeType  = mime_content_type($imagePath) ?: 'image/jpeg';
        $imageData = base64_encode(file_get_contents($imagePath));

        foreach ($this->textModels as $model) {
            try {
                $response = Http::timeout(20)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$this->apiKey}",
                    ['contents' => [[
                        'parts' => [
                            ['text' => "Describe this image in detail in English as an image generation prompt. Then incorporate this edit request: {$editPrompt}. Keep it as a single descriptive prompt under 200 words."],
                            ['inline_data' => ['mime_type' => $mimeType, 'data' => $imageData]],
                        ]
                    ]]]
                );

                if ($response->ok()) {
                    $text = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? '';
                    if ($text) return $text;
                }
            } catch (\Throwable $e) {
                Log::debug("Vision model {$model} failed: " . $e->getMessage());
            }
        }

        return $editPrompt;
    }

    /**
     * Metin üretimi — Vision destekli. Birden fazla modeli dener.
     */
    public function generateText(string $prompt, array $options = [], ?string $imagePath = null): string
    {
        $parts = [['text' => $prompt]];

        if ($imagePath && file_exists($imagePath)) {
            $mimeType  = mime_content_type($imagePath);
            $imageData = base64_encode(file_get_contents($imagePath));
            $parts[]   = ['inline_data' => ['mime_type' => $mimeType, 'data' => $imageData]];
        }

        foreach ($this->textModels as $model) {
            try {
                $response = Http::timeout(30)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$this->apiKey}",
                    ['contents' => [['parts' => $parts]]]
                );

                if ($response->ok()) {
                    $text = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? '';
                    if ($text) {
                        Log::info("Gemini text OK with model: {$model}");
                        return $text;
                    }
                }

                if ($response->status() === 429) {
                    // Rate limit — bir sonraki key denenir (AiGenerationService failover)
                    throw new Exception("Gemini rate limit (429) - model: {$model}");
                }
            } catch (Exception $e) {
                throw $e; // 429'u yukarı taşı
            } catch (\Throwable $e) {
                Log::debug("Gemini text model {$model} failed: " . $e->getMessage());
            }
        }

        throw new Exception("Gemini metin üretimi başarısız — tüm modeller denendi.");
    }
}
