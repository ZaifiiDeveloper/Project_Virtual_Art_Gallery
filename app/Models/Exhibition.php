<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Exhibition extends Model
{
    use HasFactory; // ✅ REQUIRED for factory() to work

    protected $fillable = ['title', 'description', 'start_date', 'end_date'];

    public function artworks()
    {
        return $this->belongsToMany(Artwork::class, 'artwork_exhibition');
    }

    public function participations()
    {
        return $this->hasMany(Participation::class);
    }

    public function getLiveStatusAttribute()
    {
        $now = Carbon::now();

        if ($this->start_date > $now) {
            return 'upcoming';
        } elseif ($this->start_date <= $now && $this->end_date >= $now) {
            return 'ongoing';
        } else {
            return 'ended';
        }
    }
}
