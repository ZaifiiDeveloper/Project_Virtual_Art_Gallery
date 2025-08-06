<?php

namespace App\Http\Controllers\Artist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Exhibition;
use App\Models\Participation;

class StripePaymentController extends Controller
{
    public function checkout(Request $request, $id)
    {
        $exhibition = Exhibition::findOrFail($id);
        $packageType = $request->input('package_type');
        $artworkLimit = $request->input('artwork_limit', 5);
        $extraArtworks = max(0, $artworkLimit - 5);

        $baseAmount = 500; // $5 base
        $extraCost = $extraArtworks * 100; // $1 per extra artwork
        $totalAmount = $baseAmount + $extraCost;

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Exhibition Participation',
                    ],
                    'unit_amount' => $totalAmount,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('artist.exhibitions.payment.success', $exhibition->id),
            'cancel_url' => route('artist.exhibitions.payment.cancel', $exhibition->id),
        ]);

        return redirect($session->url);
    }

    public function success($id)
    {
        $exhibition = Exhibition::findOrFail($id);

        // ✅ Mark artist as participated and paid (or update existing record)
        Participation::updateOrCreate(
            ['artist_id' => Auth::id(), 'exhibition_id' => $id],
            ['status' => 'paid']
        );

        // 🔔 Trigger admin notification here if needed

        return redirect()->route('artist.exhibitions.index')->with('success', 'Payment successful! You are now registered.');
    }

    public function cancel($id)
    {
        return redirect()->route('artist.exhibitions.index')->with('error', 'Payment was cancelled.');
    }
}
