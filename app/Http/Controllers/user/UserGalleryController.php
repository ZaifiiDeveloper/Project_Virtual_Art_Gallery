<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Artwork;
use Illuminate\Http\Request;

class UserGalleryController extends Controller
{
    // Show all galleries with their artworks
    public function index()
    {
        // Eager load artworks with each gallery
        $galleries = Gallery::with(['artist', 'artworks' => function ($query) {
            $query->latest(); // optional: sort artworks by latest
        }])->latest()->get();

        return view('user.galleries.index', compact('galleries'));
    }

    // Show a single gallery with its artworks
    public function show($id)
    {
        $gallery = Gallery::with('artworks')->findOrFail($id);
        return view('user.galleries.show', compact('gallery'));
    }

    public function showDetail($id)
    {
        $artwork = Artwork::with('artist', 'galleries')->findOrFail($id);

        // Get the first gallery this artwork belongs to
        $gallery = $artwork->galleries->first();

        // If gallery exists, get other artworks from that gallery (excluding current)
        $otherArtworks = collect();
        if ($gallery) {
            $otherArtworks = $gallery->artworks()
                ->where('artworks.id', '!=', $artwork->id)
                ->latest()
                ->take(6)
                ->get();
        }

        return view('user.galleries.showDetail', compact('artwork', 'otherArtworks'));
    }
}
