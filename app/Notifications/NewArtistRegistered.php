<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NewArtistRegistered extends Notification
{
    use Queueable;

    protected $artist;

    public function __construct($artist)
    {
        $this->artist = $artist;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'artist',
            'title' => 'Artist Registration Request',
            'message' => 'A new artist has submitted a registration request and is awaiting approval.',
            'artist_id' => $this->artist->id,
            'created_at' => now(),
            'url' => route('admin.artists.index', $this->artist->id),
        ];
    }
}
