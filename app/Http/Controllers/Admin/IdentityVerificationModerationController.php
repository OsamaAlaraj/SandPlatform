<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IdentityVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdentityVerificationModerationController extends Controller
{
    public function index()
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $pendingVerifications = IdentityVerification::with(['user', 'media'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        return view('admin.identity-verifications.index', compact('pendingVerifications'));
    }

    public function all()
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $allVerifications = IdentityVerification::with(['user', 'media', 'reviewer'])
            ->latest()
            ->paginate(20);

        return view('admin.identity-verifications.all', compact('allVerifications'));
    }

    public function approve(IdentityVerification $identityVerification)
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $identityVerification->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', __('messages.verification_approved_successfully'));
    }

    public function reject(Request $request, IdentityVerification $identityVerification)
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $identityVerification->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', __('messages.verification_rejected_successfully'));
    }

    public function updateStatus(Request $request, IdentityVerification $identityVerification)
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $updateData = [
            'status' => $validated['status'],
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ];

        if ($validated['status'] === 'rejected' && $validated['rejection_reason']) {
            $updateData['rejection_reason'] = $validated['rejection_reason'];
        } elseif ($validated['status'] === 'approved') {
            $updateData['rejection_reason'] = null;
        }

        $identityVerification->update($updateData);

        $message = match($validated['status']) {
            'approved' => __('messages.verification_approved_successfully'),
            'rejected' => __('messages.verification_rejected_successfully'),
            'pending' => __('messages.verification_status_updated'),
            default => __('messages.verification_status_updated')
        };

        return back()->with('success', $message);
    }
}