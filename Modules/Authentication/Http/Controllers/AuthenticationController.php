<?php

namespace Modules\Authentication\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthenticationController extends Controller
{
    /**
     * Show the admin login form.
     *
     * @return \Illuminate\View\View
     */
    public function login()
    {
        if(!empty(Auth::check()) && Auth::user()->is_admin == 1)
        {
            return redirect("/admin/dashboard");
        }

        return view('authentication::admin.auth.login');
    }

    /**
     * Handle admin login authentication.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function authAdminLogin(Request $request)
    {
        // Validate the request inputs
        $credentials = $request->only('email', 'password');

        $validator = Validator::make($credentials, [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $remember = $request->filled('remember');

        $credentials['is_admin'] = 1;
        $credentials['active'] = 1;

        // Attempt to authenticate
        if (Auth::attempt($credentials,$remember)) {
            // Authentication passed, redirect to admin dashboard
            return redirect('admin/dashboard');
        }

        // Authentication failed, redirect back with error
        return redirect()->back()
            ->withErrors(['email' => 'Invalid email or password'])
            ->withInput();
    }


    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout(); // Log out the user

        // Invalidate the session and regenerate the CSRF token for security
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to login page or homepage after logout
        return redirect('/admin');
    }
}
