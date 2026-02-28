<?php

namespace App\Services\AI;

use Exception;
use Illuminate\Support\Facades\Http;

class GroqService implements AiProviderInterface
{
    protected string $apiKey;
    protected string $baseUrl = 'https://api.groq.com/openai/v1';

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function generateImage(string $prompt, array $options = []): string
    {
        throw new Exception("Groq metin üretimi içindir; görsel üretimi desteklenmez.");
    }

    public function generateText(string $prompt, array $options = [], ?string $imagePath = null): string
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->timeout(30)
                ->post($this->baseUrl . '/chat/completions', [
                    'model'       => 'llama-3.3-70b-versatile',
                    'messages'    => [
                        ['role' => 'system', 'content' => 'You are a professional social media manager.'],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'temperature' => 0.7,
                ]);

            if ($response->failed()) {
                $body = $response->json();
                $msg = $body['error']['message'] ?? $response->body();
                throw new Exception("Groq API Error: " . (is_string($msg) ? $msg : json_encode($msg)));
            }

            $data = $response->json();
            $text = $data['choices'][0]['message']['content'] ?? null;
            if ($text === null || $text === '') {
                throw new Exception("Groq API boş yanıt döndü.");
            }
            return $text;
        } catch (Exception $e) {
            throw new Exception("Groq Request Failed: " . $e->getMessage());
        }
    }

    public function editImage(string $imagePath, string $prompt, array $options = []): string
    {
        throw new Exception("Groq görsel düzenleme desteklemez.");
    }
}
