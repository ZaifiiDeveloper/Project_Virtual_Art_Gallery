<?php

namespace App\Notifications;

use App\Models\Participation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ArtistParticipationNotification extends Notification
{
    use Queueable;

    public $participation;

    public function __construct(Participation $participation)
    {
        $this->participation = $participation;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line($this->participation->artist->name . ' has participated in ' . $this->participation->exhibition->title)
            ->action('View Exhibition', route('admin.exhibitions.show', $this->participation->exhibition_id))
            ->line('Thank you for using our application!');
    }

    public function toDatabase($notifiable): array
    {
        return [
            'message' => "{$this->participation->artist->name} has participated in {$this->participation->exhibition->title}.",
            'url' => route('admin.exhibitions.show', $this->participation->exhibition_id),
        ];
    }
}
