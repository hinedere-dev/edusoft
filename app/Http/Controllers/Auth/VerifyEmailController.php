<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        // Check if the ID in the URL matches the authenticated user's ID
        if (! hash_equals((string) $request->route('id'), (string) $request->user()->getKey())) {
            abort(403, 'This verification link is for a different account (User ID: ' . $request->route('id') . '). You are currently logged in as ' . $request->user()->email . '. Please log in with the correct account.');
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
