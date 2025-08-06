<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Notifications\NewArtworkUploaded;
use App\Notifications\ArtworkStatusChangedNotification;
use App\Models\User;
use App\Models\Artwork;
use App\Models\Activity;
use App\Models\Category; // ✅ ADDED for category dropdown
use App\Models\Artist;   // ✅ ADDED for selecting artist
use Illuminate\Http\Request;

class ArtworkController extends Controller
{
    public function index()
    {
        // ✅ Load related artist and category
        $artworks = Artwork::with('artist', 'category')->latest()->get();
        return view('admin.artworks.index', compact('artworks'));
    }

    public function create()
    {
        // ✅ Send categories & artists to form
        $categories = Category::all();
        $artists = Artist::all();
        return view('admin.artworks.create', compact('categories', 'artists'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|min:3|max:100',
            'description' => 'required|string|min:10|max:1000',
            'image_path' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'category_id' => 'required|exists:categories,id',     // ✅ Ensures valid category
            'artist_id' => 'required|exists:artists,id',          // ✅ Ensures valid artist
            'price' => 'nullable|numeric|min:0',
        ]);

        // ✅ Fix: Store image using correct field name
        $imagePath = $request->file('image_path')->store('artworks', 'public');

        // ✅ Save all fields
        $artwork = Artwork::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => $imagePath, // ✅ Correct field name
            'category_id' => $request->category_id, // ✅ New
            'artist_id' => $request->artist_id,     // ✅ Required
            'price' => $request->price,
        ]);

        // ✅ Log activity
        Activity::create([
            'type' => 'artwork',
            'description' => 'Artwork created: ' . $artwork->title,
        ]);

        // 🔔 ✅ Trigger admin notification here
        $admin = User::where('role', 'admin')->first();
        $admin?->notify(new NewArtworkUploaded($artwork));

        return redirect()->route('admin.artworks.index')->with('success', 'Artwork added.');
    }

    public function show(Artwork $artwork)
    {
        return view('admin.artworks.show', compact('artwork'));
    }

    public function edit(Artwork $artwork)
    {
        $categories = Category::all(); // ✅ For dropdown
        $artists = Artist::all(); // ✅ For dropdown
        return view('admin.artworks.edit', compact('artwork', 'categories', 'artists'));
    }

    public function update(Request $request, Artwork $artwork)
    {
        $request->validate([
            'title' => 'required|string|min:3|max:100',
            'description' => 'required|string|min:10|max:1000',
            'category_id' => 'required|exists:categories,id',
            'artist_id' => 'required|exists:artists,id',
            'price' => 'nullable|numeric|min:0',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['title', 'description', 'category_id', 'artist_id', 'price']);

        // ✅ Handle optional image update
        if ($request->hasFile('image_path')) {
            $data['image_path'] = $request->file('image_path')->store('artworks', 'public');
        }

        $artwork->update($data);

        // ✅ Log update
        Activity::create([
            'type' => 'artwork',
            'description' => 'Artwork updated: ' . $artwork->title,
        ]);

        return redirect()->route('admin.artworks.index')->with('success', 'Artwork updated.');
    }

    public function destroy(Artwork $artwork)
    {
        // ✅ Log before delete
        Activity::create([
            'type' => 'artwork',
            'description' => 'Artwork deleted: ' . $artwork->title,
        ]);

        $artwork->delete();
        return redirect()->route('admin.artworks.index')->with('success', 'Artwork deleted.');
    }
}
