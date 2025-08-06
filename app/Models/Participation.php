<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participation extends Model
{
    use HasFactory;

    protected $fillable = ['artist_id', 'exhibition_id', 'package_type', 'artwork_limit', 'is_paid', 'paid_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exhibition()
    {
        return $this->belongsTo(Exhibition::class);
    }

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }
}
