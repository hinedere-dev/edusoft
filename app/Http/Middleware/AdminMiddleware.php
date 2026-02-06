<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     * Logic: Only allow users with role = 1 (Admin)
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Check if user is even logged in
    if (!auth()->check()) {
        return $next($request); 
    }

    // 2. Get the user role and force it to be an integer to avoid type mismatch
    $userRole = (int) auth()->user()->role;

    // 3. Logic check: If role is 1, let them pass.
    if ($userRole === 1) {
        return $next($request);
    }

    // 4. If they are logged in but role is not 1, abort with 403
    abort(403, 'Access Denied: This area is restricted to administrators. Your current account (' . auth()->user()->email . ') does not have the required administrative role.');
    }
}
