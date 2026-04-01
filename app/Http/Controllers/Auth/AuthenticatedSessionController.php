<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
            'type' => $request->query('type', 'ojt'), // Default to 'ojt' if not specified
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // Regenerate session to prevent session fixation
        $request->session()->regenerate();

        // Check which guard is authenticated and redirect accordingly
        if (Auth::guard('trainee')->check()) {
            return redirect()->route('traineedashboard.index');
        }

        $user = Auth::guard('web')->user();

        if (!$user) {
            return redirect()->intended('/');
        }

        if ($user->hasPrivilege('Admin Dashboard')) {
            return redirect()->intended(route('dashboard'));
        }

        if ($user->hasPrivilege('Supervisor Dashboard')) {
            return redirect()->intended(route('supervisor.index'));
        }

        if ($user->hasPrivilege('Trainee Dashboard')) {
            return redirect()->intended(route('traineedashboard.index'));
        }

        return redirect()->intended('/');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Logout from both guards
        if (Auth::guard('trainee')->check()) {
            Auth::guard('trainee')->logout();
        }
        
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        // Invalidate the session
        $request->session()->invalidate();
        
        // Regenerate CSRF token
        $request->session()->regenerateToken();
        
        // Flush all session data
        $request->session()->flush();

        return redirect('/')->with('status', 'You have been logged out successfully.');
    }
}
