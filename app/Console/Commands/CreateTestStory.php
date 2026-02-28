<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class CreateTestStory extends Command
{
    protected $signature = 'post:create-test-story {--user= : User ID (yoksa ilk kullanıcı)}';
    protected $description = 'Test amaçlı tek bir taslak hikaye (story) oluşturur.';

    public function handle(): int
    {
        $userId = $this->option('user') ? (int) $this->option('user') : null;
        $user = $userId ? User::find($userId) : User::orderBy('id')->first();

        if (!$user) {
            $this->error('Kullanıcı bulunamadı. Önce bir kullanıcı oluşturun.');
            return 1;
        }

        $path = 'posts/test_story_' . uniqid() . '.gif';
        if (!Storage::disk('public')->exists('posts')) {
            Storage::disk('public')->makeDirectory('posts');
        }

        // Minimal 1x1 GIF (placeholder)
        $bin = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
        if ($bin === false || strlen($bin) < 10) {
            $this->error('Placeholder görsel oluşturulamadı.');
            return 1;
        }
        Storage::disk('public')->put($path, $bin);

        $post = Post::create([
            'user_id'            => $user->id,
            'original_image'     => $path,
            'ai_generated_image' => $path,
            'caption'            => 'Test hikaye – ' . now()->format('d.m.Y H:i'),
            'hashtags'           => '#test #hikaye',
            'type'               => 'story',
            'status'             => 'draft',
            'ai_task_id'         => null,
            'ai_task_status'     => null,
            'ai_error'           => null,
            'ai_used_fallback'   => false,
        ]);

        $this->info("Test hikaye oluşturuldu. Post ID: {$post->id}, Kullanıcı: {$user->name} (#{$user->id}).");
        $this->line("Önizleme: " . url('/posts/preview?ids=' . $post->id));
        return 0;
    }
}
