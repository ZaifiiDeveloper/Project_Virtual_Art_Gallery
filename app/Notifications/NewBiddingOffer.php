<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NewBiddingOffer extends Notification
{
    use Queueable;

    protected $bid;

    public function __construct($bid)
    {
        $this->bid = $bid;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'New Bidding Offer',
            'message' => 'A new bid of $' . $this->bid->amount . ' was placed on ' . $this->bid->artwork->title,
            'url' => route('admin.bids.show', $this->bid->id),
        ];
    }
}

