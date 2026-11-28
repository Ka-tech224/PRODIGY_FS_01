@props(['message' => null, 'id' => null])

@if ($message)
    <p @if ($id) id="{{ $id }}" @endif class="anim-rise mt-1.5 flex items-start gap-1.5 text-sm font-medium text-red-600">
        <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-4a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0V7a1 1 0 0 1 1-1Zm0 8a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
        <span>{{ $message }}</span>
    </p>
@endif