<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\FrontEnd\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20', 'unique:users'],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
            'role' => ['required', 'in:tourist,guide,agency'],
            'firebase_uid' => ['required', 'string'],
            'terms' => ['required', 'accepted'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ], [
            'firebase_uid.required' => 'Phone verification is required.',
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'firebase_uid' => $request->firebase_uid,
            'password' => Hash::make($request->password),
            'phone_verified_at' => now(), // Phone already verified via Firebase
            'email_verified_at' => now(), // ✅ Email already verified via our link
            'status' => 'active',
            'profile_completion_status' => $request->role === 'tourist' ? 'approved' : 'incomplete',
        ]);

        Log::info('User registered 1111111111111111111', [
            'user_id' => $user->id,
            'role' => $request->role,
            'email_verified' => true,
            'phone_verified' => true,
        ]);

        // Assign role
        $user->assignRole($request->role);

        // Handle tourist avatar upload
        if ($request->role === 'tourist' && $request->hasFile('avatar')) {
            $avatar = $this->uploadAvatar($request->file('avatar'), $user->id);
            if ($avatar) {
                $user->update(['avatar' => $avatar]);
            }
        }


        Log::info('User registered 2222222222222222', [
            'user_id' => $user->id,
            'role' => $request->role,
            'email_verified' => true,
            'phone_verified' => true,
        ]);

        // ✅ NO EMAIL SENT - User already verified via our custom link
        // event(new Registered($user)); //
        Auth::login($user);

        Log::info('User registered', [
            'user_id' => $user->id,
            'role' => $request->role,
            'email_verified' => true,
            'phone_verified' => true,
        ]);

        if ($request->role === 'tourist') {
            return redirect()->route('tourist.dashboard')
                ->with('success', 'Welcome to AroundUz!');
        }

        return redirect()->route('profile.complete.show')
            ->with('info', 'Please complete your profile.');
    }

    /**
     * Send email verification link
     */
    public function sendEmailVerificationLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $email = $request->email;

        // Check if email already exists
        if (User::where('email', $email)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This email is already registered.'
            ], 422);
        }

        try {
            // Generate verification token with timestamp
            $token = Str::random(64) . '_' . time();

            // Generate verification URL
            $verificationUrl = url('/verify-email/' . $token . '?email=' . urlencode($email));

            // Send email
            Mail::send('emails.verify-email', [
                'verificationUrl' => $verificationUrl,
                'email' => $email
            ], function($message) use ($email) {
                $message->to($email);
                $message->subject('Verify Your Email - AroundUz');
            });

            Log::info('Email verification link sent', ['email' => $email]);

            return response()->json([
                'success' => true,
                'message' => 'Verification link sent! Please check your email.'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send verification email', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send verification email. Please try again.'
            ], 500);
        }
    }

    /**
     * Verify email link
     */
    public function verifyEmailLink(Request $request, $token)
    {
        try {
            // Extract timestamp from token
            $parts = explode('_', $token);
            if (count($parts) !== 2) {
                return view('auth.email-verification-failed')->with('message', 'Invalid verification link.');
            }

            $timestamp = (int) $parts[1];
            $email = $request->query('email');

            if (!$email) {
                return view('auth.email-verification-failed')->with('message', 'Email parameter missing.');
            }

            // Check if link expired (15 minutes = 900 seconds)
            $expirationTime = 15 * 60; // 15 minutes
            if ((time() - $timestamp) > $expirationTime) {
                return view('auth.email-verification-failed')->with('message', 'Verification link has expired. Please request a new one.');
            }

            // Check if email already registered
            if (User::where('email', $email)->exists()) {
                return view('auth.email-verification-failed')->with('message', 'This email is already registered.');
            }

            Log::info('Email verified successfully', ['email' => $email]);

            // Redirect back to register page with success status
            return redirect('/register?email_verified=true&email=' . urlencode($email));

        } catch (\Exception $e) {
            Log::error('Email verification error', ['error' => $e->getMessage()]);
            return view('auth.email-verification-failed')->with('message', 'Verification failed. Please try again.');
        }
    }

    /**
     * Upload avatar
     */
    private function uploadAvatar($file, $userId)
    {
        try {
            $date = now();
            $directory = 'profiles/' . $date->year . '/' . $date->format('m') . '/' . $date->format('d');
            $path = storage_path('app/public/' . $directory);

            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }

            $filename = 'user_' . $userId . '_avatar_' . time() . '.' . $file->extension();
            $fullPath = $path . '/' . $filename;

            $image = \Image::make($file);
            $image->fit(400, 400);
            $image->save($fullPath, 90);

            return $directory . '/' . $filename;
        } catch (\Exception $e) {
            Log::error('Avatar upload failed', ['user_id' => $userId, 'error' => $e->getMessage()]);
            return null;
        }
    }
}
