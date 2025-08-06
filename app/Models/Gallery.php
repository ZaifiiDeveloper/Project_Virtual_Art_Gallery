<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = ['artist_id', 'category_id', 'title', 'description', 'cover_image'];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function artworks()
    {
        return $this->belongsToMany(Artwork::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
