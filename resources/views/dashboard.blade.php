@php
    $user = auth()->user();

    $initials = \Illuminate\Support\Str::of($user->name)
        ->squish()
        ->explode(' ')
        ->take(2)
        ->map(fn ($word) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($word, 0, 1)))
        ->implode('');

    $firstName = \Illuminate\Support\Str::before(\Illuminate\Support\Str::squish($user->name), ' ');
@endphp

<x-layouts.guest title="Dashboard">
    <div class="sm:rounded-3xl sm:border sm:border-slate-200 sm:bg-white sm:p-10 sm:shadow-xl sm:shadow-slate-900/5">

        <header class="flex items-center gap-4">
            <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-indigo-600 to-violet-600 text-lg font-bold text-white shadow-lg shadow-indigo-600/25" aria-hidden="true">
                {{ $initials }}
            </span>
            <div class="min-w-0">
                <h1 class="truncate text-2xl font-bold tracking-tight text-slate-900">Welcome, {{ $firstName }}!</h1>
                <p class="mt-0.5 text-sm text-slate-500">You are signed in to your account.</p>
            </div>
        </header>

        @if (session('status'))
            <div role="status" class="anim-rise mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                <svg class="mt-0.5 size-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.7-9.3a1 1 0 0 0-1.4-1.4L9 10.6 7.7 9.3a1 1 0 0 0-1.4 1.4l2 2a1 1 0 0 0 1.4 0l4-4Z" clip-rule="evenodd"/></svg>
                <p class="font-medium">{{ session('status') }}</p>
            </div>
        @endif

        <section aria-labelledby="account-heading" class="mt-8">
            <h2 id="account-heading" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Account details</h2>

            <dl class="mt-3 divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-slate-50/60">
                <div class="px-4 py-3.5 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-slate-500">Full name</dt>
                    <dd class="mt-1 break-words text-sm font-semibold text-slate-900 sm:col-span-2 sm:mt-0">{{ $user->name }}</dd>
                </div>
                <div class="px-4 py-3.5 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-slate-500">Email address</dt>
                    <dd class="mt-1 break-all text-sm font-semibold text-slate-900 sm:col-span-2 sm:mt-0">{{ $user->email }}</dd>
                </div>
            </dl>
        </section>

        <section aria-labelledby="session-heading" class="mt-8">
    <h2 id="session-heading" class="text-xs font-semibold uppercase tracking-wider text-slate-500">
        Session
    </h2>

    <form method="POST" action="{{ route('logout') }}" class="mt-3">
        @csrf

        <button type="submit"
            class="group inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-xs transition duration-200 hover:border-red-300 hover:bg-red-50 hover:text-red-700 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-red-500/20 active:scale-[.98]">

            <svg class="size-4" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <path d="m16 17 5-5-5-5"/>
                <path d="M21 12H9"/>
            </svg>

            Log out
        </button>
    </form>

    <p class="mt-2 text-xs text-slate-500">
        Signing out ends this session on this device.
    </p>
</section>

        <p class="mt-8 border-t border-slate-100 pt-6 text-center text-xs text-slate-400">Temporary dashboard · the full dashboard is built in a later feature.</p>
    </div>
</x-layouts.guest>