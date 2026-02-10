<?php

namespace App\Policies;

use App\Models\DonationRequest;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DonationRequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Anyone can view donation requests
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, DonationRequest $donationRequest): bool
    {
        return true; // Anyone can view individual donation requests
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true; // Authenticated users can create donation requests
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, DonationRequest $donationRequest): bool
    {
        return $user->id === $donationRequest->user_id; // Only the owner can update
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DonationRequest $donationRequest): bool
    {
        return $user->id === $donationRequest->user_id; // Only the owner can delete
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, DonationRequest $donationRequest): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, DonationRequest $donationRequest): bool
    {
        return false;
    }
}
