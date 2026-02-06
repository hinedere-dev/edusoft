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
        $users = User::where('role', '!=', 1) // Assuming role 1 is admin
            ->orderBy('license_status', 'asc') // Group pending at top
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.license-requests.index', compact('users'));
    }

    /**
     * Extend a user's license for 1 year.
     */
    public function extend(Request $request, User $user)
    {
        $user->update([
            'license_status' => 'active',
            'license_expires_at' => now()->addYear(),
            'license_activated_at' => now(),
            'license_notified' => false,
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

    /**
     * Toggle user active/suspended status.
     */
    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'Activated' : 'Suspended';
        
        return redirect()->back()->with('success', "User account has been {$status}.");
    }

    /**
     * Permanent delete a user account.
     */
    public function destroy(User $user)
    {
        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.licenses.index')
            ->with('success', "User account for {$userName} has been permanently deleted.");
    }
}