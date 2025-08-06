<?php

namespace App\Notifications;

use App\Models\Artwork;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue; // optional if you queue notifications
use Illuminate\Notifications\Messages\MailMessage;

class ArtworkSubmittedNotification extends Notification
{
    use Queueable;

    protected $artwork;

    /**
     * Create a new notification instance.
     */
    public function __construct(Artwork $artwork)
    {
        $this->artwork = $artwork;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database']; // 👈 Important: store in database, not just email
    }

    /**
     * (Optional) Email representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('A new artwork has been submitted.')
            ->action('View Artwork', url('/admin/artworks/' . $this->artwork->id . '/show'))
            ->line('Please review and take action.');
    }

    /**
     * Store data in database (used by notification bell).
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'New Artwork Submitted',
            'message' => 'Artwork "' . $this->artwork->title . '" has been submitted by artist: ' . ($this->artwork->artist->name ?? 'N/A'),
            'artwork_id' => $this->artwork->id,
            'artist_id' => $this->artwork->artist_id,
        ];
    }
}
