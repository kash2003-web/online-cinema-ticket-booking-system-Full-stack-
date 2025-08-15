<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest; // Custom request class for login validation + authentication
use Illuminate\Http\RedirectResponse; // Used for type-hinting redirect responses
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Laravel authentication facade
use Illuminate\View\View; // Used for type-hinting views

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     * GET /login
     */
    public function create(): View
    {
        // Return the login page view
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     * POST /login
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Validate and attempt authentication using the LoginRequest's authenticate() method
        $request->authenticate();

        // Regenerate session to prevent session fixation attacks
        $request->session()->regenerate();

        // Redirect the authenticated user to intended page or 'dashboard'
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     * POST /logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Logout the currently authenticated user
        Auth::guard('web')->logout();

        // Invalidate the session (clear all session data)
        $request->session()->invalidate();

        // Regenerate CSRF token for security
        $request->session()->regenerateToken();

        // Redirect to homepage
        return redirect('/');
    }
}
