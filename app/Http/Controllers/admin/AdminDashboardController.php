<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Bidding;
use App\Models\Participation;
use App\Models\Activity;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $activities = Activity::where('created_at', '>=', now()->subDay()) // Only last 24 hours
            ->latest()
            ->take(5)
            ->get();

        return view('admin.adminDashboard.index', [
            'totalUsers' => User::where('role', 'user')->count(),
            'totalArtists' => User::where('role', 'artist')->count(),
            'totalArtworks' => Artwork::count(),
            'totalExhibitions' => Exhibition::count(),
            'totalBids' => Bidding::count(),
            'totalParticipations' => Participation::count(),
            'activities' => $activities // ✅ filtered and limited
        ]);
    }
}
