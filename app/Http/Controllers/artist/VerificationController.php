<?php

namespace App\Http\Controllers\artist;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Mail\ArtistOtpMail;
use App\Notifications\NewArtistRegistered;

class VerificationController extends Controller
{
    // ─────────────────────────────────────────────────────────────
    // ✅ OLD — DB-Based OTP Flow
    // ─────────────────────────────────────────────────────────────

    // public function showOtpForm($id)
    // {
    //     $artist = Artist::findOrFail($id);
    //     return view('artist.auth.verify_otp', compact('artist'));
    // }

    // public function verifyOtp(Request $request, $id)
    // {
    //     $request->validate([
    //         'otp_code' => 'required|digits:6',
    //     ]);

    //     $artist = Artist::findOrFail($id);

    //     if ($artist->otp_code !== $request->otp_code) {
    //         return back()->withErrors(['otp_code' => 'Invalid OTP code.']);
    //     }

    //     if (now()->greaterThan($artist->otp_expires_at)) {
    //         return back()->withErrors(['otp_code' => 'OTP expired. Request a new one.']);
    //     }

    //     // ✅ Mark artist as verified
    //     $artist->update(['is_verified' => true]);

    //     // ✅ After verification, check status
    //     if ($artist->status === 'approved') {
    //         return redirect()->route('artist.dashboard')->with('success', 'Welcome to your dashboard!');
    //     } else {
    //         return redirect()->route('artist.waiting')->with('info', 'Your account is pending admin approval.');
    //     }
    // }

    // ─────────────────────────────────────────────────────────────
    // ✅ NEW — Session-Based OTP Flow
    // ─────────────────────────────────────────────────────────────

    public function showSessionOtpForm()
    {
        if (!session()->has('pending_artist')) {
            return redirect()->route('artist.register')->with('error', 'Session expired. Please register again.');
        }

        $artist = (object) session('pending_artist'); // use as object in Blade
        return view('artist.auth.verify_otp_session', compact('artist'));
    }

    public function verifySessionOtp(Request $request)
    {
        $request->validate(['otp_code' => 'required|digits:6']);

        $artistData = session('pending_artist');
        $otp = session('pending_artist_otp');

        if (!$artistData || $request->otp_code != $otp) {
            return back()->withErrors(['otp_code' => 'Invalid OTP']);
        }

        if (now()->greaterThan($artistData['otp_expires_at'])) {
            return back()->withErrors(['otp_code' => 'OTP expired. Please register again.']);
        }

        // ✅ Move files from temp folder to permanent location
        $finalProfilePath = str_replace('temp/', '', $artistData['profile_picture']);
        $finalSamplePath  = str_replace('temp/', '', $artistData['sample_artworks']);

        Storage::disk('public')->move($artistData['profile_picture'], $finalProfilePath);
        Storage::disk('public')->move($artistData['sample_artworks'], $finalSamplePath);

        // ✅ Create user
        $user = User::create([
            'name'     => $artistData['name'],
            'email'    => $artistData['email'],
            'password' => $artistData['password'],
            'role'     => 'artist',
        ]);

        // ✅ Create artist
        $artist = Artist::create([
            'user_id'         => $user->id,
            'name'            => $artistData['name'],
            'username'        => $artistData['username'],
            'email'           => $artistData['email'],
            'phone_number'    => $artistData['phone_number'],
            'bio'             => $artistData['bio'],
            'art_style'       => $artistData['art_style'],
            'profile_picture' => $finalProfilePath,
            'sample_artworks' => $finalSamplePath,
            'status'          => 'pending',
            'is_verified'     => true,
        ]);

        // ✅ Notify admin
        $admin = User::where('role', 'admin')->first();
        $admin?->notify(new NewArtistRegistered($artist));

        // ✅ Login artist
        Auth::login($user);

        // ✅ Clear session
        session()->forget(['pending_artist', 'pending_artist_otp']);

        return redirect()->route('artist.waiting')->with('success', 'Email verified. Awaiting admin approval.');
    }

    // ─────────────────────────────────────────────────────────────
    // ✅ Resend OTP (DB-based)
    // ─────────────────────────────────────────────────────────────

    public function resendOtp(Request $request)
    {
        // ✅ Check if pending_artist session exists
        if (!Session::has('pending_artist')) {
            return response()->json(['message' => 'Session expired. Please register again.'], 404);
        }

        // ✅ Get the data
        $pendingArtist = Session::get('pending_artist');

        // ✅ Generate a new OTP
        $otp = rand(100000, 999999);
        $pendingArtist['otp_code'] = $otp;
        $pendingArtist['otp_expires_at'] = now()->addMinutes(5);

        // ✅ Save back to session
        Session::put('pending_artist', $pendingArtist);
        Session::put('pending_artist_otp', $otp);

        // ✅ Send OTP Email
        try {
            Mail::to($pendingArtist['email'])->send(new ArtistOtpMail((object)[
                'name' => $pendingArtist['name'],
                'otp_code' => $otp,
            ]));
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to send OTP email.'], 500);
        }

        return response()->json(['message' => 'A new OTP has been sent to your email.']);
    }
}
