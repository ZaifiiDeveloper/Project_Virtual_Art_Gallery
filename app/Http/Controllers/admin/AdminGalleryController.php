<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class AdminGalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with('artist')->latest()->paginate(10);
        return view('admin.galleries.index', compact('galleries'));
    }

    public function show($id)
    {
        $gallery = Gallery::with(['artist', 'artworks'])->findOrFail($id);
        return view('admin.galleries.show', compact('gallery'));
    }
}
