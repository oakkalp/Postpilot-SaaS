<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Subscription;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create Subscriptions
        $freeSub = Subscription::create([
            'name' => 'Free',
            'post_limit' => 5,
            'story_limit' => 2,
            'ai_generation_limit' => 10,
            'ai_edit_limit' => 5,
            'price' => 0.00,
            'duration_days' => 30
        ]);

        $proSub = Subscription::create([
            'name' => 'Monthly Pro',
            'post_limit' => 100,
            'story_limit' => 50,
            'ai_generation_limit' => 500,
            'ai_edit_limit' => 100,
            'price' => 299.00,
            'duration_days' => 30
        ]);

        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@site.com',
            'password' => Hash::make('198585'),
            'role' => 'admin',
            'status' => true,
            'subscription_id' => $proSub->id // Admin gets pro by default for testing
        ]);
        
        // Create initial AI providers
        \App\Models\AiProvider::create([
            'name' => 'OpenAI',
            'api_key' => 'sk-placeholder-key',
            'priority' => 1,
            'status' => true
        ]);
    }
}
