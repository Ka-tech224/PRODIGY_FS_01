@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title . ' · ' : '' }}{{ config('app.name') }}</title>

    {{-- Optional: same font Laravel's default theme expects. Remove both lines to use the system font stack. --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes rise {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: none; }
        }
        @keyframes drift {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50%      { transform: translate3d(24px, -28px, 0) scale(1.06); }
        }
        .anim-rise       { animation: rise .6s cubic-bezier(.16, 1, .3, 1) both; }
        .anim-drift      { animation: drift 10s ease-in-out infinite; }
        .anim-drift-slow { animation: drift 15s ease-in-out infinite reverse; }

        @media (prefers-reduced-motion: reduce) {
            .anim-rise, .anim-drift, .anim-drift-slow { animation: none; }
        }
    </style>
</head>
<body class="min-h-full bg-slate-50 font-sans text-slate-900 antialiased">

<a href="#main"
   class="sr-only rounded-lg bg-white px-4 py-2 text-sm font-semibold text-indigo-700 shadow focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50">
    Skip to main content
</a>

<div class="grid min-h-screen lg:grid-cols-2">

    {{-- ============ Brand panel (desktop only) ============ --}}
    <aside class="relative hidden overflow-hidden bg-slate-950 p-12 text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col lg:justify-between xl:p-16">
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            <div class="anim-drift absolute -left-24 -top-24 size-96 rounded-full bg-indigo-600/40 blur-3xl"></div>
            <div class="anim-drift-slow absolute -bottom-32 -right-16 size-112 rounded-full bg-violet-500/30 blur-3xl"></div>
            <div class="absolute inset-0"
                 style="background-image:linear-gradient(to right,rgb(255 255 255/.05) 1px,transparent 1px),linear-gradient(to bottom,rgb(255 255 255/.05) 1px,transparent 1px);background-size:48px 48px;-webkit-mask-image:radial-gradient(ellipse at center,black 30%,transparent 75%);mask-image:radial-gradient(ellipse at center,black 30%,transparent 75%);"></div>
        </div>

        <div class="relative flex items-center gap-3">
            <span class="flex size-11 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/20 backdrop-blur">
                <svg class="size-6 text-indigo-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4 6v6c0 4.5 3.2 8.2 8 9 4.8-.8 8-4.5 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
            </span>
            <span class="text-lg font-semibold tracking-tight">{{ config('app.name') }}</span>
        </div>

        <div class="relative max-w-lg">
            <h2 class="anim-rise text-4xl font-bold leading-tight tracking-tight xl:text-5xl">
                Secure access,
                <span class="bg-linear-to-r from-indigo-200 to-violet-300 bg-clip-text text-transparent">beautifully simple.</span>
            </h2>
            <p class="anim-rise mt-5 text-lg leading-relaxed text-slate-300" style="animation-delay:.1s">
                Create your account in under a minute. We handle the security so you can focus on your work.
            </p>

            <ul class="mt-10 space-y-5">
                @foreach ([
                    ['Passwords are hashed', 'Stored with bcrypt, never in plain text.'],
                    ['Forms are CSRF-protected', 'Every submission is verified against your session.'],
                    ['Sign-up is rate limited', 'Automated abuse is throttled per IP address.'],
                ] as $i => [$heading, $text])
                    <li class="anim-rise flex gap-4" style="animation-delay: {{ 0.2 + $i * 0.1 }}s">
                        <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-indigo-500/20 ring-1 ring-indigo-400/40">
                            <svg class="size-3.5 text-indigo-200" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.8 3.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold">{{ $heading }}</p>
                            <p class="mt-0.5 text-sm leading-relaxed text-slate-400">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <p class="relative text-sm text-slate-500">
            © {{ date('Y') }} {{ config('app.name') }} · Prodigy InfoTech Internship Project
        </p>
    </aside>

    {{-- ============ Content panel ============ --}}
    <main id="main" class="flex items-center justify-center px-4 py-10 sm:px-8 sm:py-14">
        <div class="anim-rise w-full max-w-md sm:max-w-lg lg:max-w-md">

            {{-- Compact logo on small and medium screens --}}
            <div class="mb-8 flex items-center gap-3 lg:hidden">
                <span class="flex size-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/30">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4 6v6c0 4.5 3.2 8.2 8 9 4.8-.8 8-4.5 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                </span>
                <span class="text-lg font-semibold tracking-tight">{{ config('app.name') }}</span>
            </div>

            {{ $slot }}
        </div>
    </main>
</div>

@stack('scripts')
</body>
</html>