<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artist;
use App\Models\Artwork;

class UserArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::where('status', 'approved')->paginate(12);
        return view('user.artists.index', compact('artists'));
    }

    public function show($id)
    {
        $artist = Artist::with('artworks')->findOrFail($id);

        return view('user.artists.show', compact('artist'));
    }

    public function seeWork($id)
    {
        $artwork = Artwork::with('artist')->findOrFail($id);

        // Fetch other artworks by the same artist (except this one)
        $otherArtworks = Artwork::where('artist_id', $artwork->artist_id)
            ->where('id', '!=', $artwork->id)
            ->latest()
            ->take(6)
            ->get();

        return view('user.artists.seeWork', compact('artwork', 'otherArtworks'));
    }
}
