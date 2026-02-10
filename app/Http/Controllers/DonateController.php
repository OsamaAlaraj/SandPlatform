<?php

namespace App\Http\Controllers;

use App\DonationCategory;
use App\Models\DonationRequest;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;

class DonateController extends Controller
{
    /**
     * Display the donation page with all requests.
     */
    public function index(Request $request)
    {
        // Validate filter parameters
        $request->validate([
            'filter.category' => 'nullable|in:' . implode(',', DonationCategory::toArray()),
            'filter.title' => 'nullable|string',
            'filter.description' => 'nullable|string',
            'sort' => 'nullable|string',
        ]);

                $donationRequests = QueryBuilder::for(DonationRequest::class)
                    ->with(['user', 'donations', 'media'])
                    ->where('status', 'active')
            ->allowedFilters([
                AllowedFilter::exact('category'),
                AllowedFilter::partial('title'),
                AllowedFilter::partial('description'),
            ])
            ->allowedSorts([
                'created_at',
                'target_amount',
                'current_amount',
                'title',
            ])
            ->defaultSort('-created_at')
            ->paginate(12);

        $categories = DonationCategory::toArray();

        return view('donate', compact('donationRequests', 'categories'));
    }
}
