<?php

namespace App\Http\Controllers\artist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Auth::user()->artist->galleries()->withCount('artworks')->latest()->get();
        return view('artist.galleries.index', compact('galleries'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('artist.galleries.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        $path = null;
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('galleries', 'public');
        }

        $gallery = Auth::user()->artist->galleries()->create([
            'title' => $request->title,
            'description' => $request->description,
            'cover_image' => $path,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('artist.galleries.index')->with('success', 'Gallery created successfully.');
    }

    public function edit(Gallery $gallery)
    {
        $this->authorize('update', $gallery);
        $categories = Category::all();
        return view('artist.galleries.edit', compact('gallery', 'categories'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $this->authorize('update', $gallery);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($gallery->cover_image) {
                Storage::disk('public')->delete($gallery->cover_image);
            }
            $gallery->cover_image = $request->file('cover_image')->store('galleries', 'public');
        }

        $gallery->update([
            'title' => $request->title,
            'description' => $request->description,
            // 'cover_image' => $path,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('artist.galleries.index')->with('success', 'Gallery updated successfully.');
    }

    public function destroy(Gallery $gallery)
    {
        $this->authorize('delete', $gallery);

        if ($gallery->cover_image) {
            Storage::disk('public')->delete($gallery->cover_image);
        }

        $gallery->artworks()->detach();
        $gallery->delete();

        return redirect()->route('artist.galleries.index')->with('success', 'Gallery deleted successfully.');
    }

    public function show(Gallery $gallery)
    {
        $this->authorize('view', $gallery);
        $gallery->load('artworks');
        return view('artist.galleries.show', compact('gallery'));
    }
}
