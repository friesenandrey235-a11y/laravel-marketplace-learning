<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Show the seller sign-up form and create a new marketplace account.
 */
class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        // The User model hashes password values through its password cast.
        $user = User::create($request->validated());

        Auth::login($user);

        // Replace the session identifier after authentication to prevent session fixation.
        $request->session()->regenerate();

        return redirect()
            ->intended(route('products.index'))
            ->with('status', 'Your seller account is ready. You can now list a product.');
    }
}
