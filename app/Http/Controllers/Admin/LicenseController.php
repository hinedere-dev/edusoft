<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    /**
     * Display a listing of pending license extension requests.
     */
    public function index()
    {
        $pendingRequests = User::where('license_status', 'pending_extension')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.license-requests.index', compact('pendingRequests'));
    }

    /**
     * Extend a user's license for 1 year.
     */
    public function extend(Request $request, User $user)
    {
        $user->update([
            'license_status' => 'active',
            'license_expires_at' => now()->addYear(),
        ]);

        return redirect()->route('admin.licenses.index')
            ->with('success', "License for {$user->name} ({$user->school_name}) extended for 1 year.");
    }

    /**
     * Reject or cancel an extension request.
     */
    public function reject(Request $request, User $user)
    {
        // Revert to trial or set to something else? 
        // For now, let's just set it back to trial but keep the expiry date.
        $user->update([
            'license_status' => 'trial',
        ]);

        return redirect()->route('admin.licenses.index')
            ->with('info', "Extension request for {$user->name} was rejected.");
    }
}