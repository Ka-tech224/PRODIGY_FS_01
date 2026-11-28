@props([
    'name',
    'label',
    'type' => 'text',
    'hint' => null,
])

@php
    $error = $errors->first($name);
    $describedBy = trim(($hint ? "{$name}-hint " : '') . ($error ? "{$name}-error" : ''));
@endphp

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-slate-700">{{ $label }}</label>

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name) }}"
        @if ($error) aria-invalid="true" @endif
        @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->class([
            'block w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-xs transition',
            'placeholder:text-slate-400 focus:outline-hidden focus:ring-4',
            'border-slate-300 hover:border-slate-400 focus:border-indigo-500 focus:ring-indigo-500/20' => ! $error,
            'border-red-400 bg-red-50/50 focus:border-red-500 focus:ring-red-500/20' => $error,
        ]) }}
    >

    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-1.5 text-xs text-slate-500">{{ $hint }}</p>
    @endif

    <x-auth.error :message="$error" :id="$name . '-error'" />
</div>