<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Start and end a seller's authenticated browser session.
 */
class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // Remember-me is a session option, not a column used to look up the account.
        $credentials = $request->safe()->only(['email', 'password']);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // A fresh session identifier protects the newly authenticated session.
            $request->session()->regenerate();

            return redirect()->intended(route('products.index'));
        }

        // Keep the email helpful for a retry but never put a password back in the form.
        return back()
            ->withErrors(['email' => 'These credentials do not match our records.'])
            ->onlyInput('email');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        // Invalidate the old session and CSRF token after sign-out.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('products.index')
            ->with('status', 'You have signed out.');
    }
}
