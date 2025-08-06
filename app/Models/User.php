<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function artist()
    {
        return $this->hasOne(Artist::class);
    }

    // ✅ Artist's Artworks
    public function artworks()
    {
        return $this->hasMany(Artwork::class, 'artist_id');
    }

    // ✅ User's Bids
    public function bids()
    {
        return $this->hasMany(Bidding::class);
    }

    // ✅ User's Participations in Exhibitions
    public function participations()
    {
        return $this->hasMany(Participation::class);
    }

    // ✅ Exhibitions this user is participating in (via participations)
    public function exhibitions()
    {
        return $this->belongsToMany(Exhibition::class, 'participations');
    }
}
