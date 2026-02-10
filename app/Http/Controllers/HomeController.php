<?php

namespace App\Http\Controllers;

use App\Models\DonationRequest;

class HomeController extends Controller
{
    public function index()
    {
        $donationRequests = DonationRequest::with(['media', 'user'])
            ->where('status', 'active')
            ->latest()
            ->take(9)
            ->get();

        return view('home', compact('donationRequests'));
    }
}


