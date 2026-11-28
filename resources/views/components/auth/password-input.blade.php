@props([
    'name',
    'label',
])

@php
    $error = $errors->first($name);
    $describedBy = trim(($attributes->get('aria-describedby') ?? '') . ' ' . ($error ? "{$name}-error" : ''));
@endphp

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-slate-700">{{ $label }}</label>

    <div class="relative">
        {{-- Passwords are intentionally never re-populated with old() --}}
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="password"
            @if ($error) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except('aria-describedby')->class([
                'block w-full rounded-xl border bg-white py-3 pl-4 pr-12 text-sm text-slate-900 shadow-xs transition',
                'placeholder:text-slate-400 focus:outline-hidden focus:ring-4',
                'border-slate-300 hover:border-slate-400 focus:border-indigo-500 focus:ring-indigo-500/20' => ! $error,
                'border-red-400 bg-red-50/50 focus:border-red-500 focus:ring-red-500/20' => $error,
            ]) }}
        >

        <button type="button"
                data-password-toggle="{{ $name }}"
                aria-controls="{{ $name }}"
                aria-pressed="false"
                aria-label="Toggle {{ \Illuminate\Support\Str::lower($label) }} visibility"
                class="absolute inset-y-0 right-0 flex w-12 cursor-pointer items-center justify-center rounded-r-xl text-slate-400 transition hover:text-slate-700 focus-visible:text-indigo-600 focus-visible:outline-hidden focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-indigo-500/20">
            <svg data-icon-show class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
            <svg data-icon-hide class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.9 17.9A10.7 10.7 0 0 1 12 19c-6.5 0-10-7-10-7a18.5 18.5 0 0 1 5.1-5.9M9.9 5.2A9.9 9.9 0 0 1 12 5c6.5 0 10 7 10 7a18.6 18.6 0 0 1-2.2 3.2M1 1l22 22"/><path d="M14.1 14.1a3 3 0 1 1-4.2-4.2"/></svg>
        </button>
    </div>

    <x-auth.error :message="$error" :id="$name . '-error'" />

    {{ $slot }}
</div>

@once
    @push('scripts')
        <script>
            // One delegated listener powers every password toggle on the page.
            document.addEventListener('click', (event) => {
                const button = event.target.closest('[data-password-toggle]');
                if (!button) return;

                const input = document.getElementById(button.dataset.passwordToggle);
                if (!input) return;

                const reveal = input.type === 'password';
                input.type = reveal ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(reveal));
                button.querySelector('[data-icon-show]').classList.toggle('hidden', reveal);
                button.querySelector('[data-icon-hide]').classList.toggle('hidden', !reveal);
            });
        </script>
    @endpush
@endonce