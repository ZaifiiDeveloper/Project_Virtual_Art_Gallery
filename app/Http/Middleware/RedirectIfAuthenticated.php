<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {

                // ✅✅ FORCE LOGOUT when visiting root '/' so login page always shows
                if ($request->is('/')) {
                    Auth::logout(); // force logout
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return redirect('/'); // go back to login page
                }

                $user = Auth::guard($guard)->user();

                if ($user->role === 'admin') {
                    return redirect()->route('admin.dashboard');
                } elseif ($user->role === 'artist') {
                    return redirect()->route('artist.dashboard');
                } elseif ($user->role === 'user') {
                    return redirect()->route('user.dashboard');
                }
            }
        }

        return $next($request);
    }
}
