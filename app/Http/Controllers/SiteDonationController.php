<?php

namespace App\Http\Controllers;

use App\Models\SiteDonation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteDonationController extends Controller
{
    /**
     * Show the site donation form.
     */
    public function show()
    {
        return view('donate-site');
    }

    /**
     * Store a site donation.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'message' => ['nullable', 'string', 'max:1000'],
            'anonymous' => ['nullable', 'boolean'],
            'payment_method' => ['required', 'in:paypal,card'],
        ]);

        $siteDonation = new SiteDonation();
        $siteDonation->donor_id = Auth::id();
        $siteDonation->amount = $validated['amount'];
        $siteDonation->message = $request->input('message');
        $siteDonation->payment_method = $validated['payment_method'];
        $siteDonation->is_anonymous = (bool) $request->boolean('anonymous');
        $siteDonation->save();

        return redirect()->route('donation.effect')->with('status', __('messages.thanks_for_donation'));
    }
}


