<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Artwork;
use App\Models\Gallery;
use App\Models\Exhibition;
use App\Models\Bidding;
use App\Models\Order;
// use App\Models\ActivityLog;

class ArtistDashboardController extends Controller
{
    public function index()
    {
        $artistId = Auth::user()->artist->id;

        // Total artworks by artist
        $totalArtworks = Artwork::where('artist_id', $artistId)->count();

        // Total galleries created by artist
        $totalGalleries = Gallery::where('artist_id', $artistId)->count();

        // Total exhibitions the artist is participating in (adjust if you have a pivot)
        // $totalExhibitions = Exhibition::whereHas('participants', function ($query) use ($artistId) {
        //     $query->where('artist_id', $artistId);
        // })->count();

        // Total bids received on artist's artworks
        $totalBids = Bidding::whereHas('artwork', function ($query) use ($artistId) {
            $query->where('artist_id', $artistId);
        })->count();

        // Total earnings from artwork sales (adjust table name/field as per your schema)
        $totalEarnings = Order::where('artist_id', $artistId)->sum('amount');

        // Upcoming exhibitions
        $upcomingExhibitions = Exhibition::where('start_date', '>', now())->count();

        // Recent activities related to artist
        // $activities = Activity::where('artist_id', $artistId)
        //                          ->latest()
        //                          ->take(10)
        //                          ->get();

        return response()
            ->view('admin.artistDashboard.index', compact(
                'totalArtworks',
                'totalGalleries',
                'totalBids',
                'totalEarnings',
                'upcomingExhibitions',
            ))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
