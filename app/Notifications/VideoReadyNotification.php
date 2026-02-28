<?php

namespace App\Notifications;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VideoReadyNotification extends Notification implements ShouldQueue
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

        return (new MailMessage)
            ->subject("🎬 AI Videonuz Hazır — {$siteName}")
            ->greeting("Merhaba {$notifiable->name}!")
            ->line('Oluşturduğunuz AI video hazır!')
            ->line('Videonuzu önizleyebilir, düzenleyebilir ve Instagram\'a yayınlayabilirsiniz.')
            ->action('Videoyu İzle', $postUrl)
            ->line("Teşekkürler, {$siteName} ekibi");
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'    => 'video_ready',
            'post_id' => $this->post->id,
            'message' => 'AI videonuz hazır: #' . $this->post->id,
        ];
    }

    public function toArray($notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
