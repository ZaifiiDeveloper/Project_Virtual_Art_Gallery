<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Activity;
use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    // Show all artists
    public function index()
    {
        $artists = User::where('role', 'artist')->paginate(10);
        return view('admin.artists.index', compact('artists'));
    }

    public function waiting()
    {
        return view('artist.waiting');
    }

    // Optional: Show details
    public function show(User $artist)
    {
        return view('admin.artists.show', compact('artist'));
    }

    // 🟩 Create artist
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:artists',
            'email' => 'required|email|unique:artists',
            'phone_number' => 'required|string|max:20',
            'art_style' => 'nullable|string|max:255',
            'sample_artworks' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bio' => 'nullable|string',
        ]);

        $sampleArtworkPath = null;
        if ($request->hasFile('sample_artworks')) {
            $sampleArtworkPath = $request->file('sample_artworks')->store('artists/samples', 'public');
        }

        $artist = Artist::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'art_style' => $request->art_style,
            'sample_artworks' => $sampleArtworkPath,
            'bio' => $request->bio,
            'is_approved' => false,
            'user_id' => auth()->id(), // or assign manually if admin creates
        ]);

        Activity::create([
            'type' => 'artist',
            'description' => 'Artist created: ' . $artist->name,
        ]);

        return redirect()->route('admin.artists.index')->with('success', 'Artist created successfully!');
    }
    // 🟨 Update artist
    public function update(Request $request, Artist $artist)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:artists,username,' . $artist->id,
            'email' => 'required|email|unique:artists,email,' . $artist->id,
            'phone_number' => 'required|string|max:20',
            'art_style' => 'nullable|string|max:255',
            'sample_artworks' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bio' => 'nullable|string',
        ]);

        $sampleArtworkPath = $artist->sample_artworks;
        if ($request->hasFile('sample_artworks')) {
            $sampleArtworkPath = $request->file('sample_artworks')->store('artists/samples', 'public');
        }

        $artist->update([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'art_style' => $request->art_style,
            'sample_artworks' => $sampleArtworkPath,
            'bio' => $request->bio,
        ]);

        Activity::create([
            'type' => 'artist',
            'description' => 'Artist updated: ' . $artist->name,
        ]);

        return redirect()->route('admin.artists.index')->with('success', 'Artist updated successfully!');
    }

    // Optional: Approve artist (example logic)
    public function approve(User $artist)
    {
        if ($artist->artist) {
            $artist->artist->update(['status' => 'approved']);

            Activity::create([
                'type' => 'artist',
                'description' => 'Artist approved: ' . $artist->name,
            ]);

            // (Optional) Notify artist
            // $artist->notify(new ArtistApproved());

            return back()->with('success', 'Artist approved successfully.');
        }

        return back()->with('error', 'Artist profile not found.');
    }

    public function reject(User $artist)
    {
        if ($artist->artist) {
            $artist->artist->update(['status' => 'rejected']);

            Activity::create([
                'type' => 'artist',
                'description' => 'Artist rejected: ' . $artist->name,
            ]);

            // (Optional) Notify artist
            // $artist->notify(new ArtistRejected());

            return back()->with('success', 'Artist rejected successfully.');
        }

        return back()->with('error', 'Artist profile not found.');
    }


    // Delete artist
    public function destroy(User $artist)
    {
        // ✅ Log before delete
        Activity::create([
            'type' => 'artist',
            'description' => 'Artist deleted: ' . $artist->name,
        ]);
        $artist->delete();
        return back()->with('success', 'Artist deleted');
    }
}
