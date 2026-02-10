<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonationRequest;
use Illuminate\Http\Request;

class DonationRequestModerationController extends Controller
{
    public function index()
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $pendingRequests = DonationRequest::with(['user'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        return view('admin.donation-requests.index', compact('pendingRequests'));
    }

    public function dashboard()
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        // Get statistics
        $stats = [
            'total_posts' => \App\Models\DonationRequest::count(),
            'pending_posts' => \App\Models\DonationRequest::where('status', 'pending')->count(),
            'active_posts' => \App\Models\DonationRequest::where('status', 'active')->count(),
            'completed_posts' => \App\Models\DonationRequest::where('status', 'completed')->count(),
            'total_users' => \App\Models\User::count(),
            'verified_users' => \App\Models\User::whereHas('identityVerification', function($query) {
                $query->where('status', 'approved');
            })->count(),
            'pending_verifications' => \App\Models\IdentityVerification::where('status', 'pending')->count(),
            'total_donations' => \App\Models\Donation::count(),
            'total_donation_amount' => \App\Models\Donation::sum('amount'),
            'total_contact_messages' => \App\Models\ContactMessage::count(),
            'new_contact_messages' => \App\Models\ContactMessage::where('status', 'new')->count(),
        ];

        // Get recent activity
        $recentPosts = \App\Models\DonationRequest::with('user')
            ->latest()
            ->take(5)
            ->get();

        $recentVerifications = \App\Models\IdentityVerification::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPosts', 'recentVerifications'));
    }

    public function all()
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $allRequests = DonationRequest::with(['user', 'media'])
            ->latest()
            ->paginate(20);

        return view('admin.donation-requests.all', compact('allRequests'));
    }

    public function approve(DonationRequest $donationRequest)
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        if ($donationRequest->status === 'pending') {
            $donationRequest->update(['status' => 'active']);
        }

        return back()->with('success', __('messages.request_approved_successfully'));
    }

    public function reject(DonationRequest $donationRequest)
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        if ($donationRequest->status === 'pending') {
            $donationRequest->update(['status' => 'expired']);
        }

        return back()->with('success', __('messages.request_rejected_successfully'));
    }

    public function edit(DonationRequest $donationRequest)
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        return view('admin.donation-requests.edit', compact('donationRequest'));
    }

    public function update(Request $request, DonationRequest $donationRequest)
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:food,emergency,housing,education,treatment',
            'target_amount' => 'required|numeric|min:1',
            'status' => 'required|in:pending,active,completed,expired',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'delete_images' => 'array',
            'delete_images.*' => 'integer|exists:media,id',
        ]);

        $donationRequest->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'target_amount' => $validated['target_amount'],
            'status' => $validated['status'],
        ]);

        // Handle image deletions
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $mediaId) {
                $media = $donationRequest->getMedia('images')->where('id', $mediaId)->first();
                if ($media) {
                    $media->delete();
                }
            }
        }

        // Handle new image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                if ($image && $image->isValid()) {
                    $donationRequest->addMedia($image)->toMediaCollection('images');
                }
            }
        }

        return redirect()->route('admin.donation-requests.all')
            ->with('success', __('messages.request_updated_successfully'));
    }

    public function destroy(DonationRequest $donationRequest)
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $donationRequest->delete();

        return back()->with('success', __('messages.request_deleted_successfully'));
    }
}


