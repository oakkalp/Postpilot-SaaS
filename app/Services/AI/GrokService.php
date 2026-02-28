<?php

namespace App\Services\AI;

use Exception;
use Illuminate\Support\Facades\Http;

class GrokService implements AiProviderInterface
{
    protected string $apiKey;
    protected string $baseUrl = 'https://api.x.ai/v1';

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function generateImage(string $prompt, array $options = []): string
    {
        // Grok currently (xAI) doesn't have a public image gen API like DALL-E/Midjourney
        // We will fallback to text and explain it's not supported for image
        throw new Exception("Grok (xAI) currently does not support direct image generation/editing.");
    }

    public function generateText(string $prompt, array $options = [], ?string $imagePath = null): string
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->timeout(30)
                ->post($this->baseUrl . '/chat/completions', [
                    'model' => 'grok-beta', // or 'grok-1'
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are a professional social media manager.'],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.7,
                ]);

            if ($response->failed()) {
                $body = $response->json();
                $msg = $body['error']['message'] ?? $body['error']['message'] ?? $response->body();
                throw new Exception("Grok API Error: " . (is_string($msg) ? $msg : json_encode($msg)));
            }

            $data = $response->json();
            $text = $data['choices'][0]['message']['content'] ?? null;
            if ($text === null || $text === '') {
                throw new Exception("Grok API boş yanıt döndü. Model veya istek formatını kontrol edin.");
            }
            return $text;
        } catch (Exception $e) {
            throw new Exception("Grok Request Failed: " . $e->getMessage());
        }
    }

    public function editImage(string $imagePath, string $prompt, array $options = []): string
    {
        throw new Exception("Grok (xAI) does not support image editing.");
    }
}
