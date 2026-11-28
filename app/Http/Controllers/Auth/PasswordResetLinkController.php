<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Show the "Forgot password" form.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Validate the email and request a password-reset link.
     */
    public function store(Request $request): RedirectResponse
    {
        // Same normalisation as registration and login.
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower(trim($request->input('email')))]);
        }

        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        // Creates a hashed token in password_reset_tokens and sends the notification.
        // The returned status is deliberately NOT shown to the user (see notes below).
        Password::sendResetLink($request->only('email'));

        return back()
            ->withInput($request->only('email'))
            ->with('status', 'If an account exists for that email address, we have sent a password reset link. Please check your inbox, and wait a minute before requesting another.');
    }
}