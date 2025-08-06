<?php

namespace App\Http\Controllers\Artist;

use App\Models\Gallery;
use App\Models\Artwork;
use App\Models\Category;
use App\Models\Artist;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GalleryArtworkController extends Controller
{
    // Show form to add existing artwork
    public function create(Gallery $gallery)
    {
        $user = Auth::user();

        // Check if user is artist
        if ($user->role !== 'artist') {
            abort(403, 'Unauthorized'); // Optional
        }

        // Get the artist profile (assuming relation via user_id)
        $artist = Artist::where('user_id', $user->id)->first();

        // If no artist profile found
        if (!$artist) {
            abort(404, 'Artist profile not found.');
        }

        $artworks = Artwork::where('artist_id', $artist->id)
            ->whereDoesntHave('galleries', function ($q) use ($gallery) {
                $q->where('gallery_id', $gallery->id);
            })->get();

        return view('artist.gallery.artworks.add_existing', compact('gallery', 'artworks'));
    }

    // Attach existing artwork
    public function attach(Request $request, Gallery $gallery)
    {
        $request->validate(['artwork_id' => 'required|exists:artworks,id']);

        $artist = Artist::where('user_id', Auth::id())->first();
        if (!$artist) {
            return back()->with('error', 'Artist profile not found.');
        }

        // 🔒 Check if artwork belongs to the current artist
        $artwork = Artwork::where('id', $request->artwork_id)
            ->where('artist_id', $artist->id)
            ->first();

        if (!$artwork) {
            return back()->with('error', 'You can only add your own artworks.');
        }

        // ✅ NEW: Prevent duplicate artwork in the same gallery
        if ($gallery->artworks->contains($request->artwork_id)) {
            return back()->with('warning', 'This artwork is already added to the gallery.');
        }

        $gallery->artworks()->attach($request->artwork_id);

        return back()->with('success', 'Artwork added to gallery.');
    }

    // Show upload form
    public function uploadForm(Gallery $gallery)
    {
        $categories = Category::all(); // Import the model if needed
        return view('artist.gallery.artworks.upload_new', compact('gallery', 'categories'));
    }

    // Upload new and attach
    public function upload(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string|min:10|max:1000',
            'category_id' => 'required|exists:categories,id',
            'image_path' => 'required|image|max:2048',
        ]);

        $path = $request->file('image_path')->store('artworks', 'public');

        $artist = Artist::where('user_id', Auth::id())->first();

        if (!$artist) {
            return back()->with('error', 'Artist profile not found.');
        }

        $artwork = Artwork::create([
            'artist_id' => $artist->id,
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'image_path' => $path,
        ]);

        $gallery->artworks()->attach($artwork->id);

        return redirect()->route('artist.galleries.show', $gallery->id)
            ->with('success', 'New artwork uploaded to gallery.');
    }

    // Remove artwork from gallery
    public function detach(Gallery $gallery, Artwork $artwork)
    {
        $gallery->artworks()->detach($artwork->id);
        return back()->with('success', 'Artwork removed from gallery.');
    }
}
