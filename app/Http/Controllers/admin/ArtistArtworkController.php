<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Notifications\ArtworkSubmittedNotification;
use App\Models\User;
use App\Models\Artwork;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class ArtistArtworkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $artistId = auth()->user()->artist->id;
        $artworks = Artwork::where('artist_id', $artistId)->latest()->get();
        return view('artist.artworks.index', compact('artworks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('artist.artworks.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|max:2048',
            'price' => 'required|numeric|min:0',
        ]);

        $imagePath = $request->file('image')->store('artworks', 'public');

        $artwork = Artwork::create([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'artist_id' => Auth::user()->artist->id,
            'description' => $request->description,
            'image_path' => $imagePath,
            'price' => $request->price,
        ]);

        // Notify all admins
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new ArtworkSubmittedNotification($artwork));
        }

        return redirect()->route('artist.artworks.index')->with('success', 'Artwork Uploaded.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Artwork $artwork)
    {
        // Optional: Check ownership to prevent unauthorized access
        // if ($artwork->artist_id !== Auth::user()->artist->id) {
        //     abort(403); // Forbidden
        // }
        $this->authorize('view', $artwork);
        return view('artist.artworks.show', compact('artwork'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Artwork $artwork)
    {
        $this->authorize('update', $artwork); // Optional: if using policies
        $categories = Category::all();
        return view('artist.artworks.edit', compact('artwork', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Artwork $artwork)
    {
        $this->authorize('update', $artwork);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'price' => 'required|numeric|min:0',
        ]);

        $data = $request->only('title', 'description', 'category_id', 'price');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('artworks', 'public');
        }

        $artwork->update($data);

        return redirect()->route('artist.artworks.index')->with('success', 'Artwork updated.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Artwork $artwork)
    {
        $this->authorize('delete', $artwork);
        $artwork->delete();

        return redirect()->route('artist.artworks.index')->with('success', 'Artwork deleted.');
    }
}
