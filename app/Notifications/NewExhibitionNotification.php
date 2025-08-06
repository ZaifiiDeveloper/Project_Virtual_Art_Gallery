<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NewExhibitionNotification extends Notification
{
    use Queueable;

    protected $title;
    protected $message;
    protected $exhibitionId;

    /**
     * Create a new notification instance.
     */
    public function __construct($title, $message, $exhibitionId)
    {
        $this->title = $title;
        $this->message = $message;
        $this->exhibitionId = $exhibitionId;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => $this->title,
            'body' => $this->message,
            'exhibition_id' => $this->exhibitionId,
        ];
    }

    public function toDatabase($notifiable)
    {
        return $this->toArray($notifiable);
    }
}
