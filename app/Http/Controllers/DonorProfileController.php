<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DonationRequest;

class DonorProfileController extends Controller
{
    /**
     * Display the donor profile page.
     */
    public function show()
    {
        $user = Auth::user();

        // Fetch posts (donation requests) created by the authenticated user
        $requests = DonationRequest::with(['media'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(9);

        return view('donor-profile', compact('user', 'requests'));
    }
}


