<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artwork;

class UserArtworkController extends Controller
{
    public function index()
    {
        $artworks = Artwork::with('artist')
            ->latest()
            ->paginate(12);

        return view('user.artworks.index', compact('artworks'));
    }

    public function show($id)
    {
        $artwork = Artwork::with('artist')->findOrFail($id);

        // Fetch other artworks by the same artist (except this one)
        $otherArtworks = Artwork::where('artist_id', $artwork->artist_id)
            ->where('id', '!=', $artwork->id)
            ->latest()
            ->take(6)
            ->get();

        return view('user.artworks.show', compact('artwork', 'otherArtworks'));
    }
}
