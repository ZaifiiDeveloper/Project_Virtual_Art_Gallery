<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Artwork;
use App\Models\Artist;
use App\Models\Exhibition;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Notifications\DatabaseNotification;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Trending artworks (e.g., top views or likes)
        $trendingArtworks = Artwork::orderBy('views', 'desc')->take(8)->get();

        // Recommended (placeholder logic – later refine with tags/preferences)
        $recommendedArtworks = Artwork::inRandomOrder()->take(8)->get();

        // User’s past orders (artworks they’ve bought)
        // $purchasedArtworks = Order::with('artwork')
        //     ->where('user_id', $user->id)
        //     ->latest()
        //     ->take(6)
        //     ->get();

        // Upcoming exhibitions
        // $upcomingExhibitions = Exhibition::where('status', 'upcoming')
        //     ->orderBy('start_date', 'asc')
        //     ->take(4)
        //     ->get();

        // Notifications (latest 5)
        // $notifications = DatabaseNotification::where('notifiable_id', $user->id)
        //     ->latest()
        //     ->take(5)
        //     ->get();

        $categories = Category::all();

        return view('user.userDashboard.index', compact(
            'categories',
            'trendingArtworks',
            'recommendedArtworks',
            // 'purchasedArtworks',
            // 'upcomingExhibitions',
            // 'notifications'
        ));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        // Search artworks (by title or tags), and artists (by name or art_style)
        $artworks = Artwork::where('title', 'LIKE', "%{$query}%")
            ->orWhere('tags', 'LIKE', "%{$query}%")
            ->with('artist') // Optional: to show artist info with artwork
            ->get();

        $artists = Artist::where('name', 'LIKE', "%{$query}%")
            ->orWhere('art_style', 'LIKE', "%{$query}%")
            ->get();

        return view('admin.userDashboard.search_results', compact('query', 'artworks', 'artists'));
    }
}
