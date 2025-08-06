<?php

namespace App\Http\Controllers\artist;

use App\Http\Controllers\Controller;
use App\Models\Exhibition;
use App\Models\Participation;
use App\Models\User;
use App\Models\Artwork;
use App\Notifications\ArtistParticipationNotification;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Checkout\Session as StripeSession;
use Illuminate\Http\Request;

class ArtistExhibitionController extends Controller
{
    public function index()
    {
        $exhibitions = Exhibition::all()
            ->filter(function ($exhibition) {
                return $exhibition->live_status !== 'ended'; // 🔥 Hide ended
            })
            ->sortBy('start_date');

        return view('artist.exhibitions.index', compact('exhibitions'));
    }

    public function showPaymentForm($id)
    {
        $exhibition = Exhibition::findOrFail($id);
        return view('artist.exhibitions.payment', compact('exhibition'));
    }

    public function processPayment(Request $request, $id)
    {
        $request->validate([
            'package_type' => 'required|in:default,extended',
            'artwork_limit' => 'required_if:package_type,extended|integer|min:6|max:15',
        ]);

        $exhibition = Exhibition::findOrFail($id);
        $packageType = $request->package_type;
        $artworkLimit = $packageType === 'extended' ? $request->artwork_limit : 5;

        // Calculate amount in dollars
        $price = $packageType === 'extended'
            ? 5 + (($artworkLimit - 5) * 1)
            : 5;

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Exhibition Participation - ' . ucfirst($packageType) . ' Package',
                    ],
                    'unit_amount' => $price * 100, // in cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => env('APP_URL') . '/payment/success?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => env('APP_URL') . '/payment/cancel',
        ]);

        return redirect($session->url);
    }

    public function paymentSuccess(Request $request)
    {
        dd("Reached Success Function", $request->query());

        // $sessionId = $request->get('session_id');
        // $exhibitionId = $request->get('exhibition_id');
        // $packageType = $request->get('package_type');
        // $artworkLimit = $request->get('artwork_limit');

        // Stripe::setApiKey(env('STRIPE_SECRET'));

        // $session = StripeSession::retrieve($sessionId);

        // if (!$session || $session->payment_status !== 'paid') {
        //     return redirect()->route('artist.dashboard')->with('error', 'Payment verification failed.');
        // }

        // $participation = Participation::create([
        //     'artist_id' => auth()->id(),
        //     'exhibition_id' => $exhibitionId,
        //     'package_type' => $packageType,
        //     'artwork_limit' => $artworkLimit,
        //     'is_paid' => true,
        //     'paid_at' => now(),
        // ]);

        // // Notify Admins
        // $admins = User::role('admin')->get();
        // foreach ($admins as $admin) {
        //     $admin->notify(new ArtistParticipationNotification($participation));
        // }

        // return redirect()->route('artist.exhibitions.uploadArtworks', $participation->id)
        //     ->with('success', 'Payment successful! You can now upload your artworks.');
    }

    public function paymentCancel()
    {
        return redirect()->route('artist.dashboard')->with('error', 'Payment was cancelled.');
    }

    public function uploadArtworksForm($id)
    {
        $participation = Participation::with('exhibition')->findOrFail($id);

        if ($participation->artist_id != auth()->id()) {
            abort(403);
        }

        return view('artist.exhibitions.uploadArtworks', compact('participation'));
    }

    public function uploadArtworks(Request $request, $id)
    {
        $participation = Participation::findOrFail($id);
        $limit = $participation->artwork_limit;

        $request->validate([
            'artworks.*' => 'required|image|max:2048',
        ]);

        if ($participation->artist_id != auth()->id()) {
            abort(403);
        }

        $currentCount = Artwork::where('participation_id', $id)->count();
        if ($currentCount + count($request->file('artworks')) > $limit) {
            return back()->withErrors(['You can upload up to ' . $limit . ' artworks.']);
        }

        foreach ($request->file('artworks') as $file) {
            $path = $file->store('artworks');

            Artwork::create([
                'artist_id' => auth()->id(),
                'participation_id' => $id,
                'title' => 'Untitled',
                'image_path' => $path,
            ]);
        }

        return back()->with('success', 'Artworks uploaded successfully!');
    }
}
