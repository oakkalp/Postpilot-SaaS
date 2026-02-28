<?php

namespace App\Notifications;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PostFailedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Post $post;
    public string $errorMessage;

    public function __construct(Post $post, string $errorMessage = '')
    {
        $this->post         = $post;
        $this->errorMessage = $errorMessage;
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
            ->subject("❌ Gönderi Yayınlanamadı — {$siteName}")
            ->greeting("Merhaba {$notifiable->name}!")
            ->line('Instagram gönderiniz yayınlanırken bir sorun oluştu.')
            ->line('**Hata:** ' . ($this->errorMessage ?: 'Bilinmeyen hata'))
            ->line(
                $this->post->caption
                    ? 'İçerik: "' . \Illuminate\Support\Str::limit($this->post->caption, 80) . '"'
                    : 'Gönderi ID: #' . $this->post->id
            )
            ->action('Gönderiyi Düzenle ve Tekrar Dene', $postUrl)
            ->line('Sorun devam ederse lütfen destek ekibiyle iletişime geçin.')
            ->line("Teşekkürler, {$siteName} ekibi");
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'    => 'post_failed',
            'post_id' => $this->post->id,
            'message' => 'Gönderi yayınlanamadı: ' . \Illuminate\Support\Str::limit($this->errorMessage, 100),
        ];
    }

    public function toArray($notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
