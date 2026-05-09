<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ApiAuthController extends Controller
{
    /**
     * POST /api/auth/login
     * Issue a Sanctum token for the mobile driver app.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'Invalid credentials.',
            ]);
        }

        if (!$user->is_active) {
            return response()->json(['error' => 'Account is inactive.'], 403);
        }

        // Revoke existing tokens for this device
        $user->tokens()->where('name', 'driver-app')->delete();

        $token = $user->createToken('driver-app', ['driver'])->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'     => $user->id,
                'name'   => $user->name,
                'email'  => $user->email,
                'role'   => $user->role,
                'driver' => $user->driver ? [
                    'id'    => $user->driver->id,
                    'plate' => $user->driver->vehicle_plate,
                    'model' => $user->driver->vehicle_model,
                ] : null,
            ],
        ]);
    }

    /**
     * POST /api/auth/logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['status' => 'logged_out']);
    }

    /**
     * GET /api/auth/me
     */
    public function me(Request $request)
    {
        $user = $request->user()->load('driver');
        return response()->json($user);
    }
}
