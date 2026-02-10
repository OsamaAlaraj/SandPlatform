<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\DonationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    /**
     * Show the donation form for a specific request.
     */
    public function showDonationForm(DonationRequest $donationRequest)
    {
        return view('donation', compact('donationRequest'));
    }

    /**
     * Show the donation effect page.
     */
    public function showDonationEffect()
    {
        // Get statistics
        $completedRequests = DonationRequest::where('status', 'completed')->count();
        $totalDonors = \App\Models\User::whereHas('donations')->count();
        $totalBeneficiaries = DonationRequest::where('status', 'completed')->sum('current_amount');
        
        // Get completed donation requests for success stories
        $completedDonationRequests = DonationRequest::where('status', 'completed')
            ->with(['user', 'media'])
            ->latest()
            ->take(6)
            ->get();

        return view('donation-effect', compact('completedRequests', 'totalDonors', 'totalBeneficiaries', 'completedDonationRequests'));
    }

    /**
     * Store a newly created donation.
     */
    public function store(Request $request, DonationRequest $donationRequest)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'message' => 'nullable|string|max:1000',
            'anonymous' => 'nullable|boolean',
            'payment_method' => 'nullable|string|in:paypal,card',
        ]);

        // Prevent users from donating to their own requests
        if ($donationRequest->user_id === Auth::id()) {
            return back()->withErrors(['amount' => __('messages.cannot_donate_to_own_request')]);
        }

        // Prevent donations to completed requests
        if ($donationRequest->status !== 'active') {
            return back()->withErrors(['amount' => __('messages.request_not_active')]);
        }

        DB::transaction(function () use ($validated, $donationRequest) {
            // Create the donation
            $donation = Donation::create([
                'donation_request_id' => $donationRequest->id,
                'donor_id' => Auth::id(),
                'amount' => $validated['amount'],
                'message' => $validated['message'] ?? null,
            ]);

            // Update the current amount
            $donationRequest->increment('current_amount', $validated['amount']);

            // Check if the request is now completed
            if ($donationRequest->fresh()->current_amount >= $donationRequest->target_amount) {
                $donationRequest->update(['status' => 'completed']);
            }
        });

        return redirect()->route('donation.effect')->with('success', __('messages.donation_successful'));
    }

    /**
     * Display the user's donations.
     */
    public function myDonations()
    {
        $donations = Auth::user()->donations()
            ->with(['donationRequest.user'])
            ->latest()
            ->paginate(10);

        return view('donations.my', compact('donations'));
    }
}
