<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\NewBiddingOffer;
use App\Models\Bidding;
use Illuminate\Http\Request;

class BiddingController extends Controller
{
    public function index()
    {
        $bids = Bidding::all();
        return view('admin.bidding.index', compact('bids'));
    }

    public function create()
    {
        return view('admin.bidding.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'artwork_id' => 'required|exists:artworks,id',
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric',
        ]);

        $bid = Bidding::create($request->all());

        // 🔔 ✅ Trigger admin notification here
        $admin = User::where('role', 'admin')->first();
        $admin?->notify(new NewBiddingOffer($bid));
        // 🔔 ✅ End notification block

        return redirect()->route('bidding.index')->with('success', 'Bid placed.');
    }


    public function edit(Bidding $bidding)
    {
        return view('admin.bidding.edit', compact('bidding'));
    }

    public function update(Request $request, Bidding $bidding)
    {
        $request->validate([
            'amount' => 'required|numeric',
        ]);

        $bidding->update($request->all());

        return redirect()->route('bidding.index')->with('success', 'Bid updated.');
    }

    public function destroy(Bidding $bidding)
    {
        $bidding->delete();
        return redirect()->route('bidding.index')->with('success', 'Bid removed.');
    }
}
