<?php

namespace Modules\Authentication\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{

    /**
     * Handle user registration.
     *
     * This method validates the incoming request data, creates a new user,
     * sends a verification email, and wraps the operation in a database transaction
     * to ensure data consistency.
     *
     * Passwords must meet strong security requirements:
     * - Minimum 8 characters
     * - Must include letters, mixed case, numbers, and symbols
     * - Must not be compromised in known data breaches
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
           'password' => [
                'required',
                'string',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),
            ],
        ]);

        try
        {
            \DB::beginTransaction();

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'active' => true
            ]);

            // Send verification email
            event(new Registered($user));

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Registered successfully! Please check your email for verification.'
            ]);
        }
        catch (\Exception $e)
        {
            \Log::error($e);
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, please try again later.'
            ],Response::HTTP_INTERNAL_SERVER_ERROR);
        }

    }

    /**
     * Handle user login.
     *
     * This method validates the incoming request, checks if the user exists,
     * verifies email confirmation, and attempts authentication.
     * It also regenerates the session on successful login to prevent session fixation attacks.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|email|max:255',
            'password' => 'required|string',
        ]);

        try {
            $user = \App\Models\User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid email or password.',
                ], Response::HTTP_UNAUTHORIZED);
            }

            if (!$user->hasVerifiedEmail()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please verify your email before logging in.',
                ], Response::HTTP_FORBIDDEN);
            }

            if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
                $request->session()->regenerate();

                return response()->json([
                    'success'  => true,
                    'message'  => 'Logged in successfully!',
                    'redirect' => route('client')
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], Response::HTTP_UNAUTHORIZED);

        } catch (\Exception $e) {
            \Log::error($e);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, please try again later.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Log the user out of the application.
     *
     * This method logs out the authenticated user, invalidates the session,
     * regenerates the CSRF token, and redirects the user to the client homepage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        try {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('client');
        } catch (\Exception $e) {
            \Log::error($e);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, please try again later.'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
