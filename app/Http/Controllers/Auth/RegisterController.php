<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle a registration request.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        // Only these three validated keys can ever reach the model.
        // "terms" and "password_confirmation" are deliberately excluded.
        $validated = $request->safe()->only(['name', 'email', 'password']);

        try {
            // The User model's "hashed" cast bcrypts the password on assignment.
            $user = User::create($validated);
        } catch (UniqueConstraintViolationException) {
            // Two simultaneous requests can both pass the validation-level
            // unique check; the database constraint is the final authority.
            return back()
                ->withInput($request->safe()->only(['name', 'email']))
                ->withErrors(['email' => 'An account with this email address already exists.']);
        }

        event(new Registered($user));

        Auth::login($user);

        // Issue a new session ID after authentication to prevent session fixation.
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('status', 'Welcome aboard! Your account has been created.');
    }
}