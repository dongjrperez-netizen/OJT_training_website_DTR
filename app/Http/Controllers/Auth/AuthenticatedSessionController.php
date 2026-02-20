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
        if ($user->hasPrivilege('view dashboard')) {
            return redirect()->intended(route('dashboard'));
        }
        if ($user->hasPrivilege('view supervisor dashboard')) {
            return redirect()->intended(route('supervisor.index'));
        }
        if ($user->hasPrivilege('view intern dashboard')) {
            return redirect()->intended(route('traineedashboard.index'));
        }
        if ($user->hasPrivilege('view task')) {
            return redirect()->intended(route('task.index-admin'));
        }
        if ($user->hasPrivilege('view supervisor')) {
            return redirect()->intended(route('employees.index'));
        }
        if ($user->hasPrivilege('view dtr')) {
            return redirect()->intended(route('dtr.index'));
        }
        if ($user->hasPrivilege('view role')) {
            return redirect()->intended(route('roles.index'));
        }
        if ($user->hasPrivilege('view privilege')) {
            return redirect()->intended(route('privileges.index'));
        }
        if ($user->hasPrivilege('view trainee task')) {
            return redirect()->intended(route('mytask.index'));
        }
        if ($user->hasPrivilege('supervisor trainee')) {
            return redirect()->intended(route('supervisortrainee.index'));
        }
        if ($user->hasPrivilege('view trainee task')) {
            return redirect()->intended(route('task.index'));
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
