<?php

namespace App\Http\Controllers;

use App\DonationCategory;
use App\Models\DonationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class DonationRequestController extends Controller
{
    /**
     * Display a listing of the user's donation requests.
     */
    public function index()
    {
        $donationRequests = Auth::user()->donationRequests()
            ->with(['donations'])
            ->latest()
            ->paginate(10);

        return view('donation-requests.index', compact('donationRequests'));
    }

    /**
     * Show the form for creating a new donation request.
     */
    public function create()
    {
        return view('donation-requests.create');
    }

    /**
     * Store a newly created donation request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:' . implode(',', DonationCategory::toArray()),
            'target_amount' => 'required|numeric|min:1',
            'images' => 'required|array|min:1|max:5',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $donationRequest = Auth::user()->donationRequests()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'target_amount' => $validated['target_amount'],
            'status' => 'pending',
        ]);

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                if ($image && $image->isValid()) {
                    $donationRequest->addMedia($image)
                        ->toMediaCollection('images');
                }
            }
        }

        return redirect()->route('donation-requests.show', $donationRequest)
            ->with('success', __('messages.request_created_successfully'));
    }

    /**
     * Display the specified donation request.
     */
    public function show(DonationRequest $donationRequest)
    {
        $donationRequest->load(['user', 'donations.donor']);

        return view('donation-requests.show', compact('donationRequest'));
    }

    /**
     * Show the form for editing the specified donation request.
     */
    public function edit(DonationRequest $donationRequest)
    {
        Gate::authorize('update', $donationRequest);

        return view('donation-requests.edit', compact('donationRequest'));
    }

    /**
     * Update the specified donation request.
     */
    public function update(Request $request, DonationRequest $donationRequest)
    {
        Gate::authorize('update', $donationRequest);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:' . implode(',', DonationCategory::toArray()),
            'target_amount' => 'required|numeric|min:1',
            'status' => 'required|in:pending,active,completed,expired',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $donationRequest->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'target_amount' => $validated['target_amount'],
            'status' => $validated['status'],
        ]);

        // Handle new image uploads
        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $image) {
                if ($image && $image->isValid()) {
                    $donationRequest->addMedia($image)
                        ->toMediaCollection('images');
                }
            }
        }

        return redirect()->route('donation-requests.show', $donationRequest)
            ->with('success', __('messages.request_updated_successfully'));
    }

    /**
     * Remove the specified donation request.
     */
    public function destroy(DonationRequest $donationRequest)
    {
        Gate::authorize('delete', $donationRequest);

        $donationRequest->delete();

        return redirect()->route('donation-requests.index')
            ->with('success', __('messages.request_deleted_successfully'));
    }
}
