<?php

use App\Http\Controllers\DonateController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonorProfileController;
use App\Http\Controllers\DonationRequestController;
use App\Http\Controllers\SiteDonationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IdentityVerificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DonationRequestModerationController;
use App\Http\Controllers\Admin\IdentityVerificationModerationController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Public routes with localization
Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localize']], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Donation page
    Route::get('/donate', [DonateController::class, 'index'])->name('donate');

    // Site donation page
    Route::get('/site-donate', [SiteDonationController::class, 'show'])->name('site-donate');

    // Individual donation page
    Route::get('/donation-requests/{donationRequest}/donate', [DonationController::class, 'showDonationForm'])
        ->name('donation.form');

    // Donation effect page
    Route::get('/donation-effect', [DonationController::class, 'showDonationEffect'])
        ->name('donation.effect');

    // Contact form
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

    // Authentication routes (login, register, etc.)
    require __DIR__.'/auth.php';
});

// Authenticated routes with localization
Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localize', 'web', 'auth:sanctum', 'verified']], function () {
    // User profile
    Route::get('/user/profile', [ProfileController::class, 'show'])->name('profile.show');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Donation Request routes
    Route::resource('donation-requests', DonationRequestController::class)->middleware('identity.verified');

    // Delete image from donation request
    Route::delete('/donation-requests/media/{media}', [DonationRequestController::class, 'destroyImage'])
        ->name('donation-requests.destroy-image');

    // Donation routes
    Route::post('/donation-requests/{donationRequest}/donations', [DonationController::class, 'store'])
        ->name('donations.store');
    // Site donations store
    Route::post('/site-donations', [SiteDonationController::class, 'store'])->name('site-donations.store');
    Route::get('/my-donations', [DonationController::class, 'myDonations'])
        ->name('donations.my');

    // Donor profile
    Route::get('/donor/profile', [DonorProfileController::class, 'show'])->name('donor.profile');

    // Identity verification
    Route::get('/identity-verification', [IdentityVerificationController::class, 'show'])->name('identity-verification.show');
    Route::post('/identity-verification', [IdentityVerificationController::class, 'store'])->name('identity-verification.store');

    // Admin moderation routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DonationRequestModerationController::class, 'dashboard'])->name('dashboard');
        Route::get('/donation-requests', [DonationRequestModerationController::class, 'index'])->name('donation-requests.index');
        Route::get('/donation-requests/all', [DonationRequestModerationController::class, 'all'])->name('donation-requests.all');
        Route::get('/donation-requests/{donationRequest}/edit', [DonationRequestModerationController::class, 'edit'])->name('donation-requests.edit');
        Route::put('/donation-requests/{donationRequest}', [DonationRequestModerationController::class, 'update'])->name('donation-requests.update');
        Route::delete('/donation-requests/{donationRequest}', [DonationRequestModerationController::class, 'destroy'])->name('donation-requests.destroy');
        Route::post('/donation-requests/{donationRequest}/approve', [DonationRequestModerationController::class, 'approve'])->name('donation-requests.approve');
        Route::post('/donation-requests/{donationRequest}/reject', [DonationRequestModerationController::class, 'reject'])->name('donation-requests.reject');

        // Identity verification moderation
        Route::get('/identity-verifications', [IdentityVerificationModerationController::class, 'index'])->name('identity-verifications.index');
        Route::get('/identity-verifications/all', [IdentityVerificationModerationController::class, 'all'])->name('identity-verifications.all');
        Route::post('/identity-verifications/{identityVerification}/approve', [IdentityVerificationModerationController::class, 'approve'])->name('identity-verifications.approve');
        Route::post('/identity-verifications/{identityVerification}/reject', [IdentityVerificationModerationController::class, 'reject'])->name('identity-verifications.reject');
        Route::put('/identity-verifications/{identityVerification}/status', [IdentityVerificationModerationController::class, 'updateStatus'])->name('identity-verifications.update-status');

        // Admin contacts
        Route::get('/contacts', [\App\Http\Controllers\Admin\ContactMessageAdminController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{contactMessage}', [\App\Http\Controllers\Admin\ContactMessageAdminController::class, 'show'])->name('contacts.show');
        Route::post('/contacts/{contactMessage}/reply', [\App\Http\Controllers\Admin\ContactMessageAdminController::class, 'reply'])->name('contacts.reply');
    });
});
