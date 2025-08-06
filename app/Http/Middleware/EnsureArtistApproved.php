<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureArtistApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($user && $user->role === 'artist') {
            if (!$user->artist || $user->artist->status !== 'approved') {
                return redirect()->route('artist.waiting')->with('warning', 'Your account is not approved yet.');
            }
        }

        return $next($request);
    }
}
