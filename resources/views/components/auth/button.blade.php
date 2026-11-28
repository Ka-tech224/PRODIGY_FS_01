@props([
    'loadingText' => 'Please wait…',
])

<button
    {{ $attributes->merge(['type' => 'submit'])->class([
        'group inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white',
        'shadow-lg shadow-indigo-600/25 transition duration-200',
        'hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-600/30',
        'focus:outline-hidden focus-visible:ring-4 focus-visible:ring-indigo-500/40',
        'active:translate-y-0 active:scale-[.98]',
        'data-[loading=true]:pointer-events-none data-[loading=true]:opacity-80',
    ]) }}
>
    <svg class="hidden size-4 animate-spin group-data-[loading=true]:block" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"/>
    </svg>
    <span class="group-data-[loading=true]:hidden">{{ $slot }}</span>
    <span class="hidden group-data-[loading=true]:inline">{{ $loadingText }}</span>
</button>