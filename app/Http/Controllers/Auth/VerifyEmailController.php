<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        // 1. Manually check signature because we stopped using EmailVerificationRequest
        if (! $request->hasValidSignature()) {
            abort(403, 'The verification link is invalid or has expired.');
        }

        // 2. Check if the ID in the URL matches the authenticated user's ID
        if (! hash_equals((string) $request->route('id'), (string) $request->user()->getKey())) {
            abort(403, 'This verification link is for a different account. You are currently logged in as ' . $request->user()->email . '. Please log in with the correct account to verify this email.');
        }

        if ($request->user()->hasVerifiedEmail()) {
            $target = $request->user()->role == 1 ? route('dashboard') : route('home');
            return redirect()->to($target . '?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        $target = $request->user()->role == 1 ? route('dashboard') : route('home');
        return redirect()->to($target . '?verified=1');
    }
}
