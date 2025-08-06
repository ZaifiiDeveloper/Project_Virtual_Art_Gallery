<?php

namespace App\Notifications;

use App\Models\Artwork;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ArtworkStatusChangedNotification extends Notification
{
    use Queueable;

    protected $artwork;
    protected $status;

    /**
     * Create a new notification instance.
     */
    public function __construct(Artwork $artwork, string $status)
    {
        $this->artwork = $artwork;
        $this->status = $status;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database']; // 👈 Store in notifications table
    }

    /**
     * (Optional) Email representation.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('Your artwork status has been updated to: ' . ucfirst($this->status))
            ->action('View Artwork', url('/artist/artworks/' . $this->artwork->id . '/show'))
            ->line('Thank you for being part of our gallery!');
    }

    /**
     * Store data in database (for topbar notification bell).
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Artwork ' . ucfirst($this->status),
            'message' => 'Your artwork "' . $this->artwork->title . '" has been ' . $this->status . ' by the admin.',
            'artwork_id' => $this->artwork->id,
            'status' => $this->status,
        ];
    }
}
