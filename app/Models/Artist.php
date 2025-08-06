<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Artist extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'user_id',
        'name',
        'username',
        'email',
        'phone_number',
        'bio',
        'profile_picture',
        'art_style',
        'sample_artworks',
        'otp_code',          // ✅ Add this
        'otp_expires_at',    // ✅ And this (if you're using)
        'is_verified',       // ✅ And this too if applicable
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function artworks()
    {
        return $this->hasMany(Artwork::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    public function exhibitions()
    {
        return $this->belongsToMany(Exhibition::class, 'participations')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function participations()
    {
        return $this->hasMany(Participation::class);
    }
}
