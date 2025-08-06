<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Notifications\NewParticipationPayment;
use App\Models\User;
use App\Models\Participation;
use Illuminate\Http\Request;

class ParticipationController extends Controller
{
    public function index()
    {
        $participations = Participation::all();
        return view('admin.participations.index', compact('participations'));
    }

    public function create()
    {
        return view('admin.participations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'exhibition_id' => 'required|exists:exhibitions,id',
            'amount' => 'required|numeric',
        ]);

        $payment = Participation::create([
            'user_id' => $request->user_id,
            'exhibition_id' => $request->exhibition_id,
            'amount' => $request->amount,
        ]);

        // 🔔 ✅ Notify admin
        $admin = User::where('role', 'admin')->first();
        $admin?->notify(new NewParticipationPayment($payment));
        // 🔔 ✅ End notification

        return redirect()->route('payments.index')->with('success', 'Payment recorded.');
    }


    public function edit(Participation $participation)
    {
        return view('admin.participations.edit', compact('participation'));
    }

    public function update(Request $request, Participation $participation)
    {
        $request->validate([
            'payment_amount' => 'required|numeric',
        ]);

        $participation->update($request->all());

        return redirect()->route('participations.index')->with('success', 'Participation updated.');
    }

    public function destroy(Participation $participation)
    {
        $participation->delete();
        return redirect()->route('participations.index')->with('success', 'Participation removed.');
    }
}
