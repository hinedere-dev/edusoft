<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class LicenseApiController extends Controller
{
    /**
     * Register a new user from the desktop application (first launch).
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'school_name' => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|string|min:8|confirmed',
            'device_name' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name'               => $request->name,
            'school_name'        => $request->school_name,
            'email'              => $request->email,
            'password'           => $request->password,
            'email_verified_at'  => now(),
            'license_notified'   => true,
            'is_active'          => true,
        ]);

        $token = $user->createToken($request->device_name ?? 'desktop-app')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => $this->getUserData($user),
        ], 201);
    }

    /**
     * Authenticate user and return a Sanctum token.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'nullable|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account has been suspended. Please contact support.'],
            ]);
        }

        $deviceName = $request->device_name ?? 'desktop-app';
        $token = $user->createToken($deviceName)->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->getUserData($user),
        ]);
    }

    /**
     * Get the authenticated user's license info.
     */
    public function user(Request $request)
    {
        return response()->json($this->getUserData($request->user()));
    }

    /**
     * Request a license extension (Trial to Active).
     */
    public function requestExtension(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'school_address' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:255',
        ]);

        $user = $request->user();

        $user->update([
            'school_name' => $request->school_name,
            'school_address' => $request->school_address,
            'phone' => $request->phone,
            'license_status' => 'pending_extension',
        ]);

        return response()->json([
            'message' => 'Extension request submitted successfully.',
            'user' => $this->getUserData($user),
        ]);
    }

    /**
     * Mark the license activation notification as shown.
     */
    public function markNotified(Request $request)
    {
        $request->user()->update(['license_notified' => true]);
        return response()->json(['success' => true]);
    }

    /**
     * Format user data for consistent API response.
     */
    protected function getUserData(User $user)
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'school_name' => $user->school_name,
            'school_address' => $user->school_address,
            'phone' => $user->phone,
            'license_status' => $user->license_status,
            'effective_status' => $user->effective_license_status,
            'license_expires_at' => $user->license_expires_at ? $user->license_expires_at->toDateTimeString() : null,
            'license_notified' => $user->license_notified,
            'remaining_days' => $user->remaining_days,
            'is_active' => $user->isLicenseActive(),
        ];
    }
}