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
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        if (Auth::guard('trainee')->check()) {
            return redirect()->route('traineedashboard.index');

        }

        $user = Auth::guard('web')->user();

        if (!$user) {
            return redirect()->intended('/');
        }

        // $user = $request->user();
        if ($user->hasPrivilege('Admin Dashboard')) {
            return redirect()->intended(route('dashboard'));
        }

        //Supervisor
        if ($user->hasPrivilege('Supervisor Dashboard')) {
            return redirect()->intended(route('supervisor.index'));
        }

        //trainees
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
        Auth::guard('web')->logout();
        Auth::guard('trainee')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
