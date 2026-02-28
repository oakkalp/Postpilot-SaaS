<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Exception;

class PixazoService implements AiProviderInterface
{
    protected string $apiKey;

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function generateImage(string $prompt, array $options = []): string
    {
        try {
            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
            ])->timeout(60)->post('https://api.pixazo.com/v1/generate', [
                'prompt' => $prompt,
                'width' => $options['width'] ?? 1024,
                'height' => $options['height'] ?? 1024,
            ]);

            if ($response->failed()) {
                $err = $response->json()['error']['message'] ?? $response->body();
                throw new Exception("Pixazo hata: {$err}");
            }

            $json = $response->json();
            $url = $json['output'][0] ?? $json['data'][0]['url'] ?? null;
            if (!$url) {
                throw new Exception("Pixazo geçerli bir görsel URL'si döndürmedi.");
            }

            return $url;
        } catch (Exception $e) {
            throw new Exception("Pixazo görsel üretimi başarısız: " . $e->getMessage());
        }
    }

    public function editImage(string $imagePath, string $prompt, array $options = []): string
    {
        // Pixazo may not support edit; fallback to generate
        return $this->generateImage($prompt, $options);
    }

    public function generateText(string $prompt, array $options = [], ?string $imagePath = null): string
    {
        throw new Exception("Pixazo metin üretimi desteklenmiyor.");
    }
}

