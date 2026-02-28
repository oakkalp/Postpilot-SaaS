<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AiProvider;

class AiProvidersSeeder extends Seeder
{
    public function run()
    {
        $providers = [
            // Major LLMs & Image Gen
            ['name' => 'OpenAI (GPT-4 / DALL-E 3)', 'priority' => 1, 'status' => true, 'category' => 'visual'],
            ['name' => 'Google Gemini (AI Studio)', 'priority' => 2, 'status' => true, 'category' => 'visual'],
            ['name' => 'Anthropic (Claude 3)', 'priority' => 3, 'status' => true, 'category' => 'visual'],
            ['name' => 'Mistral AI', 'priority' => 4, 'status' => true, 'category' => 'visual'],
            ['name' => 'xAI (Grok)', 'priority' => 5, 'status' => true, 'category' => 'system'],

            // Image Generation Specialists
            ['name' => 'Midjourney', 'priority' => 6, 'status' => true, 'category' => 'visual'],
            ['name' => 'Stability AI (Stable Diffusion 3)', 'priority' => 7, 'status' => true, 'category' => 'visual'],
            ['name' => 'Leonardo.ai', 'priority' => 8, 'status' => true, 'category' => 'visual'],
            ['name' => 'Adobe Firefly', 'priority' => 9, 'status' => false, 'category' => 'visual'], 

            // Aggregators / Platforms
            ['name' => 'Replicate', 'priority' => 10, 'status' => true, 'category' => 'visual'],
            ['name' => 'Hugging Face', 'priority' => 11, 'status' => true, 'category' => 'visual'],
            ['name' => 'Together AI', 'priority' => 12, 'status' => true, 'category' => 'visual'],
            ['name' => 'Perplexity AI', 'priority' => 13, 'status' => true, 'category' => 'visual'],
        ];

        foreach ($providers as $provider) {
            AiProvider::updateOrCreate(
                ['name' => $provider['name']],
                [
                    'priority' => $provider['priority'],
                    'status' => $provider['status'],
                    'category' => $provider['category'],
                    'api_key' => null
                ]
            );
        }
    }
}
