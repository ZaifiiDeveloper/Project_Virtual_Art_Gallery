<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ArtistOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $artist;

    public function __construct($artist)
    {
        $this->artist = $artist;
    }

    public function build()
    {
        return $this->subject('Your Artist Registration OTP Code')
            ->view('artist.auth.email_otp')
            ->with(['otp' => $this->artist->otp_code]);
    }
}
