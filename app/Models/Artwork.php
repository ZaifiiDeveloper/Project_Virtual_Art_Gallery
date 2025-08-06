<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artwork extends Model
{
    use HasFactory;

    protected $fillable = [
        'artist_id',
        'category_id',
        'title',
        'description',
        'image_path',
        'price',
        'status'
    ];

    public function artist()
    {
        return $this->belongsTo(Artist::class, 'artist_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function galleries()
    {
        return $this->belongsToMany(Gallery::class);
    }

    public function bids()
    {
        return $this->hasMany(Bidding::class);
    }

    public function exhibitions()
    {
        return $this->belongsToMany(Exhibition::class, 'artwork_exhibition');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
