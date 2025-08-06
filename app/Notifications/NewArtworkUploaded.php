<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NewArtworkUploaded extends Notification
{
    use Queueable;

    protected $artwork;

    public function __construct($artwork)
    {
        $this->artwork = $artwork;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'New Artwork Uploaded',
            'message' => $this->artwork->title . ' was uploaded by ' . $this->artwork->artist->name,
            'url' => route('admin.artworks.show', $this->artwork->id),
        ];
    }
}

