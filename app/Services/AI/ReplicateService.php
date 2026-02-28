<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Exception;

class ReplicateService implements AiProviderInterface
{
    protected string $token;

    public function __construct(string $token)
    {
        $this->token = $token;
    }

    public function generateImage(string $prompt, array $options = []): string
    {
        try {
            $model = $options['model'] ?? 'stability-ai/stable-diffusion';
            $response = Http::withToken($this->token)
                ->timeout(90)
                ->post('https://api.replicate.com/v1/predictions', [
                    'version' => $model,
                    'input' => ['prompt' => $prompt],
                ]);

            if ($response->failed()) {
                $err = $response->json()['detail'] ?? $response->body();
                throw new Exception("Replicate hata: {$err}");
            }

            $json = $response->json();
            // If synchronous, check output
            if (!empty($json['output']) && is_array($json['output'])) {
                $url = $json['output'][0];
                return $url;
            }

            // Otherwise, poll the prediction status URL if provided
            $predictionUrl = $json['urls']['get'] ?? null;
            if ($predictionUrl) {
                // Poll a few times
                for ($i = 0; $i < 8; $i++) {
                    sleep(1);
                    $res = Http::withToken($this->token)->get($predictionUrl);
                    if ($res->successful()) {
                        $rj = $res->json();
                        if (!empty($rj['output'])) {
                            return is_array($rj['output']) ? $rj['output'][0] : $rj['output'];
                        }
                    }
                }
            }

            throw new Exception("Replicate beklenen sonucu döndürmedi.");
        } catch (Exception $e) {
            throw new Exception("Replicate görsel üretimi başarısız: " . $e->getMessage());
        }
    }

    public function editImage(string $imagePath, string $prompt, array $options = []): string
    {
        // Replicate supports various models that can do img2img; use generateImage for fallback
        return $this->generateImage($prompt, array_merge($options, ['image' => $imagePath]));
    }

    public function generateText(string $prompt, array $options = [], ?string $imagePath = null): string
    {
        throw new Exception("Replicate metin üretimi bu entegrasyonla desteklenmiyor.");
    }
}

