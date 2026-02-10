<?php

namespace App\Http\Controllers;

use App\Models\IdentityVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdentityVerificationController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        
        // Check if user already has a verification request
        $verification = $user->identityVerification;
        
        return view('identity-verification.show', compact('verification'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Check if user already has a verification request
        if ($user->identityVerification) {
            return back()->with('error', __('messages.verification_already_submitted'));
        }

        $validated = $request->validate([
            'id_front' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'id_back' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Create verification record
        $verification = $user->identityVerification()->create([
            'status' => 'pending',
        ]);

        // Upload ID images
        $verification->addMedia($validated['id_front'])->toMediaCollection('id_images');
        $verification->addMedia($validated['id_back'])->toMediaCollection('id_images');

        return redirect()->route('identity-verification.show')
            ->with('success', __('messages.verification_submitted_successfully'));
    }
}