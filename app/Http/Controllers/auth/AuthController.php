<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Notifications\NewArtistRegistered;
use App\Notifications\NewUserRegistered;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Artist;
use Illuminate\Support\Facades\Auth;
use App\Mail\ArtistOtpMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    // Show login page
    public function login_view()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Only proceed if this is an intentional login attempt
        if ($request->input('action') !== 'login') {
            return redirect()->route('login');
        }

        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

            // Handle login based on role
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard')->with('success', 'Logged in as Admin!');

                case 'artist':
                    // Check if artist is approved
                    if ($user->artist && $user->artist->status === 'approved') {
                        return redirect()->route('artist.dashboard')->with('success', 'Logged in as Artist!');
                    } elseif ($user->artist->status === 'pending') {
                        return redirect()->route('artist.waiting');
                    } else { // status === 'rejected'
                        return redirect()->route('artist.rejected');
                    }

                case 'user':
                    return redirect()->route('user.dashboard')->with('success', 'Logged in as User!');

                default:
                    Auth::logout();
                    return redirect()->route('login')->with('failure', 'Unauthorized role.');
            }
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->withInput();
    }


    // Handle logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Successfully logged out!');
    }

    // Force logout & redirect for registration buttons
    public function forceLogoutAndRedirect($role)
    {
        Auth::logout();

        return match ($role) {
            'user'   => redirect()->route('register.user'),
            'artist' => redirect()->route('register.artist'),
            default  => redirect()->route('login'),
        };
    }

    // Show user registration form
    public function registerUserForm()
    {
        return view('auth.register_user');
    }

    // Handle user registration
    public function registerUser(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.regex' => 'Name may only contain letters and spaces.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        $admin = User::where('role', 'admin')->first();
        $admin?->notify(new NewUserRegistered($user));

        Auth::login($user);

        return redirect()->route('user.dashboard')->with('success', 'Registered & logged in as User!');
    }

    // Show artist registration form
    public function registerArtistForm()
    {
        return view('auth.register_artist');
    }

    // Handle artist registration
    public function registerArtist(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'username' => 'required|string|max:255|unique:artists',
            'email' => 'required|email|unique:users,email|unique:artists,email',
            'phone_number' => ['required', 'regex:/^\+\d{10,15}$/'],
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bio' => 'required|string',
            'art_style' => 'required|string|max:255',
            'sample_artworks' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.regex' => 'Name may only contain letters and spaces.',
            'phone_number.regex' => 'Please enter a valid phone number with country code.',
        ]);

        // ✅ Store uploaded files temporarily in 'temp' folder
        $profilePicturePath = $request->file('profile_picture')->store('temp/profile_pictures', 'public');
        $sampleArtworkPath = $request->file('sample_artworks')->store('temp/artists/samples', 'public');

        // ✅ Generate OTP
        $otp = rand(100000, 999999);

        // ✅ Store registration data in session
        session([
            'pending_artist' => [
                'name'            => $request->name,
                'username'        => $request->username,
                'email'           => $request->email,
                'phone_number'    => $request->phone_number,
                'bio'             => $request->bio,
                'art_style'       => $request->art_style,
                'password'        => bcrypt($request->password),
                'profile_picture' => $profilePicturePath,
                'sample_artworks' => $sampleArtworkPath,
                'otp_code'        => $otp,
                'otp_expires_at'  => now()->addMinutes(5),
                'is_verified'     => false,
            ],
            'pending_artist_otp' => $otp,
        ]);

        // ✅ Send OTP email using temporary object
        Mail::to($request->email)->send(new ArtistOtpMail((object)[
            'name' => $request->name,
            'otp_code' => $otp,
        ]));

        // ✅ Redirect to session-based OTP form
        return redirect()->route('artist.auth.verify_otp_session');
    }
}
