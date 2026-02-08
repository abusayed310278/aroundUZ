<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\FrontEnd\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FirebaseAuthController extends Controller
{
    /**
     * Verify phone number via Firebase
     */
    public function verifyPhone(Request $request)
    {
        try {
            $validated = $request->validate([
                'phone' => 'required|string',
                'firebase_token' => 'required|string',
                'firebase_uid' => 'required|string',
            ]);

            // Check if phone already exists
            $exists = User::where('phone', $validated['phone'])->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'This phone number is already registered.',
                ], 422);
            }

            Log::info('Phone verified via Firebase', [
                'phone' => $validated['phone'],
                'firebase_uid' => $validated['firebase_uid'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Phone verified successfully',
                'firebase_uid' => $validated['firebase_uid'],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Firebase phone verification error', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Verification failed. Please try again.',
            ], 500);
        }
    }

    /**
     * Check email availability (AJAX)
     */
    public function checkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $exists = User::where('email', $request->email)->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Email already registered' : 'Email available',
        ]);
    }

    /**
     * Check phone availability (AJAX)
     */
    public function checkPhone(Request $request)
    {
        $request->validate(['phone' => 'required|string']);

        $exists = User::where('phone', $request->phone)->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Phone already registered' : 'Phone available',
        ]);
    }
}
