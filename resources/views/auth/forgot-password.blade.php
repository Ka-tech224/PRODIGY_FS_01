<x-layouts.guest title="Forgot password">
    <div class="sm:rounded-3xl sm:border sm:border-slate-200 sm:bg-white sm:p-10 sm:shadow-xl sm:shadow-slate-900/5">

        <header>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                Forgot your password?
            </h1>

            <p class="mt-2 text-slate-500">
                No worries. Enter your email address and we'll help you reset it.
            </p>
        </header>

        {{-- Success status --}}
        @if (session('status'))
            <div role="status"
                 class="anim-rise mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                <p class="font-medium">{{ session('status') }}</p>
            </div>
        @endif

        {{-- Error summary --}}
        @if ($errors->any())
            <div role="alert"
                 class="anim-rise mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-medium">
                    Please check your email address and try again.
                </p>
            </div>
        @endif

        <form method="POST"
              action="{{ route('password.email') }}"
              class="mt-8 space-y-5">

            @csrf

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
            />

            <x-auth.button data-submit loading-text="Sending reset link…">
                Send password reset link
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
