
<x-layouts.guest title="Reset password">
    <div class="sm:rounded-3xl sm:border sm:border-slate-200 sm:bg-white sm:p-10 sm:shadow-xl sm:shadow-slate-900/5">

        <header>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                Create a new password
            </h1>

            <p class="mt-2 text-slate-500">
                Choose a strong password you haven't used before.
            </p>
        </header>

        {{-- Error summary --}}
        @if ($errors->any())
            <div role="alert"
                 class="anim-rise mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-medium">
                    We couldn't reset your password. Please review the details below.
                </p>
            </div>
        @endif

        <form method="POST"
              action="{{ route('password.store') }}"
              class="mt-8 space-y-5">

            @csrf

            {{-- Reset token from the email link --}}
            <input type="hidden" name="token" value="{{ $token }}">

            <x-auth.input
                label="Email address"
                name="email"
                type="email"
                placeholder="you@example.com"
                autocomplete="email"
                inputmode="email"
                autocapitalize="none"
                spellcheck="false"
                required
                autofocus
                :value="$email"
            />

            <x-auth.password-input
                label="New password"
                name="password"
                placeholder="Enter your new password"
                autocomplete="new-password"
                required
            />

            <x-auth.password-input
                label="Confirm new password"
                name="password_confirmation"
                placeholder="Re-enter your new password"
                autocomplete="new-password"
                required
            />

            <x-auth.button data-submit loading-text="Resetting password…">
                Reset password
            </x-auth.button>
        </form>

        <p class="mt-8 text-center text-sm text-slate-500">
            Remember your password?
            <a href="{{ route('login') }}"
               class="font-semibold text-indigo-600 transition hover:text-indigo-700 hover:underline">
                Sign in
            </a>
        </p>
    </div>
</x-layouts.guest>
