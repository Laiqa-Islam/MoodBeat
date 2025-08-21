<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
  public function store(LoginRequest $request): RedirectResponse
{
    // Attempt authentication
    $request->authenticate();

    // Check if the authenticated user is active
    if (!Auth::user()->is_active) {
        // Log the user back out immediately
        Auth::logout();
         $request->session()->invalidate();
        $request->session()->regenerateToken();
        // Redirect them to the "BlockedUser" view
        return redirect()->route('BlockedUser');
    }

    // Regenerate session if user is active
    $request->session()->regenerate();

    return redirect()->intended(route('user.index', absolute: false));
}


    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
