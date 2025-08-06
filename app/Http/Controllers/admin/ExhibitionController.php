<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Exhibition;
use App\Models\User;
use App\Models\Artist;
use App\Notifications\NewExhibitionNotification;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    public function index()
    {
        $exhibitions = Exhibition::all();
        return view('admin.exhibitions.index', compact('exhibitions'));
    }

    public function create()
    {
        return view('admin.exhibitions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Create the exhibition
        $exhibition = Exhibition::create($request->all());

        // 🔔 Notify all artists and users about the new (upcoming) exhibition
        $title = 'New Exhibition Created';
        $message = "A new exhibition '{$exhibition->title}' is scheduled to start on " .
            \Carbon\Carbon::parse($exhibition->start_date)->format('d M Y, h:i A');

        $artists = Artist::all();
        $users = User::all();

        foreach ($artists as $artist) {
            $artist->notify(new NewExhibitionNotification($title, $message, $exhibition->id));
        }

        foreach ($users as $user) {
            $user->notify(new NewExhibitionNotification($title, $message, $exhibition->id));
        }

        return redirect()->route('admin.exhibitions.index')->with('success', 'Exhibition added.');
    }



    public function edit(Exhibition $exhibition)
    {
        return view('admin.exhibitions.edit', compact('exhibition'));
    }

    public function update(Request $request, Exhibition $exhibition)
    {
        $request->validate([
            'title' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $exhibition->update($request->all());

        return redirect()->route('admin.exhibitions.index')->with('success', 'Exhibition updated.');
    }

    public function destroy(Exhibition $exhibition)
    {
        $exhibition->delete();
        return redirect()->route('admin.exhibitions.index')->with('success', 'Exhibition deleted.');
    }
}
