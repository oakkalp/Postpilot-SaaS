<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Exception;

class OpenAiService implements AiProviderInterface
{
    protected $apiKey;

    public function __construct($apiKey)
    {
        $this->apiKey = $apiKey;
    }

    /**
     * DALL-E 3 ile görsel üretimi.
     */
    public function generateImage(string $prompt, array $options = []): string
    {
        try {
            $size   = $options['size']    ?? '1024x1024';
            $quality = $options['quality'] ?? 'standard';

            $response = Http::withToken($this->apiKey)
                ->timeout(60)
                ->post('https://api.openai.com/v1/images/generations', [
                    'model'   => 'dall-e-3',
                    'prompt'  => $prompt,
                    'n'       => 1,
                    'size'    => $size,
                    'quality' => $quality,
                ]);

            if ($response->failed()) {
                $err = $response->json()['error']['message'] ?? $response->body();
                throw new Exception("OpenAI DALL-E 3 Hatası: {$err}");
            }

            $url = $response->json()['data'][0]['url'] ?? null;
            if (!$url) {
                throw new Exception("DALL-E 3 geçerli bir görsel URL'i döndürmedi.");
            }

            return $url;
        } catch (Exception $e) {
            throw new Exception("OpenAI görsel üretimi başarısız: " . $e->getMessage());
        }
    }

    /**
     * DALL-E 2 ile görsel düzenleme (img2img).
     * Not: DALL-E 2 edits API PNG + maske gerektirir; maske yoksa variations kullanılır.
     */
    public function editImage(string $imagePath, string $prompt, array $options = []): string
    {
        try {
            if (!file_exists($imagePath)) {
                throw new Exception("Düzenlenecek görsel bulunamadı: {$imagePath}");
            }

            // Variations endpoint: orjinal görseli referans alarak yeni görsel üretir
            $response = Http::withToken($this->apiKey)
                ->timeout(60)
                ->attach('image', file_get_contents($imagePath), basename($imagePath))
                ->post('https://api.openai.com/v1/images/variations', [
                    'n'    => 1,
                    'size' => '1024x1024',
                ]);

            if ($response->failed()) {
                $err = $response->json()['error']['message'] ?? $response->body();
                throw new Exception("OpenAI Image Variations Hatası: {$err}");
            }

            $url = $response->json()['data'][0]['url'] ?? null;
            if (!$url) {
                throw new Exception("DALL-E variations geçerli URL döndürmedi.");
            }

            return $url;
        } catch (Exception $e) {
            throw new Exception("OpenAI görsel düzenleme başarısız: " . $e->getMessage());
        }
    }

    /**
     * GPT-4o metin/caption üretimi — Vision (görsel analiz) destekli.
     */
    public function generateText(string $prompt, array $options = [], ?string $imagePath = null): string
    {
        try {
            $messages = [
                ['role' => 'system', 'content' => 'You are a professional social media manager.']
            ];

            $userContent = [['type' => 'text', 'text' => $prompt]];

            if ($imagePath && file_exists($imagePath)) {
                $mimeType  = mime_content_type($imagePath);
                $imageData = base64_encode(file_get_contents($imagePath));
                $userContent[] = [
                    'type'      => 'image_url',
                    'image_url' => ['url' => "data:{$mimeType};base64,{$imageData}"]
                ];
            }

            $messages[] = ['role' => 'user', 'content' => $userContent];

            $response = Http::withToken($this->apiKey)
                ->timeout(30)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model'       => 'gpt-4o-mini',
                    'messages'    => $messages,
                    'temperature' => 0.7,
                ]);

            if ($response->failed()) {
                $err = $response->json()['error']['message'] ?? $response->body();
                throw new Exception("OpenAI API Hatası: {$err}");
            }

            $text = $response->json()['choices'][0]['message']['content'] ?? '';
            if (empty($text)) {
                throw new Exception("OpenAI boş yanıt döndürdü.");
            }

            return $text;
        } catch (Exception $e) {
            throw new Exception("OpenAI isteği başarısız: " . $e->getMessage());
        }
    }
}
