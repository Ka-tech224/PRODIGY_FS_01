<x-layouts.guest title="Sign in">
    <div class="sm:rounded-3xl sm:border sm:border-slate-200 sm:bg-white sm:p-10 sm:shadow-xl sm:shadow-slate-900/5">

        <header>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Welcome back</h1>
            <p class="mt-2 text-slate-500">Sign in to continue to your account.</p>
        </header>

        {{-- Session status message --}}
        @if (session('status'))
            <div role="status" class="anim-rise mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                <svg class="mt-0.5 size-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.7-9.3a1 1 0 0 0-1.4-1.4L9 10.6 7.7 9.3a1 1 0 0 0-1.4 1.4l2 2a1 1 0 0 0 1.4 0l4-4Z" clip-rule="evenodd"/></svg>
                <p class="font-medium">{{ session('status') }}</p>
            </div>
        @endif

        {{-- Error summary --}}
        @if ($errors->any())
            <div role="alert" class="anim-rise mt-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <svg class="mt-0.5 size-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.3 3.2a2 2 0 0 1 3.4 0l6 10.4A2 2 0 0 1 16 16.6H4a2 2 0 0 1-1.7-3L8.3 3.2ZM10 7a1 1 0 0 1 1 1v2.5a1 1 0 1 1-2 0V8a1 1 0 0 1 1-1Zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                <p class="font-medium">We couldn’t sign you in. Please review the details below.</p>
            </div>
        @endif

        <form id="login-form" method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5" novalidate>
            @csrf

            <x-auth.input label="Email address" name="email" type="email"
                          placeholder="you@example.com" autocomplete="username"
                          inputmode="email" autocapitalize="none" spellcheck="false"
                          required autofocus />

            <x-auth.password-input label="Password" name="password"
                                   placeholder="Enter your password"
                                   autocomplete="current-password" required />

            {{-- Forgot password link (-mt-2 tightens the gap left by the form's space-y-5) --}}
            <div class="-mt-2 flex justify-end">
                <a href="{{ route('password.request') }}"
                   class="rounded-sm text-sm font-medium text-indigo-600 transition hover:text-indigo-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    Forgot password?
                </a>
            </div>

            <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                       class="size-4.5 shrink-0 cursor-pointer rounded-sm border-slate-300 accent-indigo-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                <span>Keep me signed in on this device</span>
            </label>

            <x-auth.button data-submit loading-text="Signing you in…">Sign in</x-auth.button>
        </form>

        <p class="mt-8 text-center text-sm text-slate-500">
            Don’t have an account?
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 transition hover:text-indigo-700 hover:underline">Create one</a>
        </p>
    </div>

    @push('scripts')
        <script>
            (() => {
                const form = document.getElementById('login-form');
                if (!form) return;

                /* ---- Loading state + double-submit protection ---- */
                const button = form.querySelector('[data-submit]');
                let submitting = false;

                form.addEventListener('submit', (event) => {
                    if (submitting) {
                        event.preventDefault();
                        return;
                    }
                    submitting = true;
                    button.dataset.loading = 'true';
                    button.setAttribute('aria-busy', 'true');
                });

                // Restore the button if the user returns via the back/forward cache.
                window.addEventListener('pageshow', (event) => {
                    if (!event.persisted) return;
                    submitting = false;
                    delete button.dataset.loading;
                    button.removeAttribute('aria-busy');
                });

                /* ---- After a failed sign-in, move focus to the first invalid field ---- */
                form.querySelector('[aria-invalid="true"]')?.focus();
            })();
        </script>
    @endpush
</x-layouts.guest>