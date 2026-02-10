<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIdentityVerification
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Skip check for admin users
        if ($user && $user->is_admin) {
            return $next($request);
        }

        // Check if user is authenticated and identity is not verified
        if ($user && !$user->isIdentityVerified()) {
            // Allow access to identity verification pages
            if ($request->routeIs('identity-verification.*')) {
                return $next($request);
            }

            // Redirect to identity verification for other routes
            return redirect()->route('identity-verification.show')
                ->with('warning', __('messages.identity_verification_required'));
        }

        return $next($request);
    }
}