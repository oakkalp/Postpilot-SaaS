<?php

namespace App\Notifications;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PostPublishedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Post $post;

    public function __construct(Post $post)
    {
        $this->post = $post;
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $siteName = config('app.name', 'PostPilot');
        $postUrl  = url('/posts/' . $this->post->id);

        $imgSrc = $this->post->ai_generated_image
            ? (filter_var($this->post->ai_generated_image, FILTER_VALIDATE_URL)
                ? $this->post->ai_generated_image
                : asset('storage/' . $this->post->ai_generated_image))
            : null;

        $typeLabel = match($this->post->post_sub_type ?: $this->post->type) {
            'carousel' => 'Carousel',
            'reel'     => 'Reels',
            'story'    => 'Story',
            default    => 'Post',
        };

        return (new MailMessage)
            ->subject("✅ {$typeLabel} Instagram'a Yayınlandı — {$siteName}")
            ->greeting("Merhaba {$notifiable->name}!")
            ->line("Instagram {$typeLabel}'unuz başarıyla yayınlandı.")
            ->line(
                $this->post->caption
                    ? '"' . \Illuminate\Support\Str::limit($this->post->caption, 100) . '"'
                    : 'Görseliniz yayındadır.'
            )
            ->action('Gönderiyi Görüntüle', $postUrl)
            ->line("Teşekkürler, {$siteName} ekibi");
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'    => 'post_published',
            'post_id' => $this->post->id,
            'message' => 'Instagram\'da yayınlandı: ' . \Illuminate\Support\Str::limit($this->post->caption ?? 'Gönderi', 60),
        ];
    }

    public function toArray($notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
