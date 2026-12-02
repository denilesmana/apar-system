@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'icon' => null,
    'type' => 'button',
])

@php
    $classes = [
        'inline-flex items-center justify-center gap-2 rounded-xl font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500 disabled:pointer-events-none disabled:opacity-60',
        match ($size) {
            'sm' => 'h-9 px-3 text-sm',
            'lg' => 'h-12 px-5 text-base',
            default => 'h-10 px-4 text-sm',
        },
        match ($variant) {
            'secondary' => 'bg-white text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50 hover:ring-slate-300',
            'soft' => 'bg-brand-50 text-brand-700 hover:bg-brand-100',
            'danger' => 'bg-rose-50 text-rose-700 hover:bg-rose-100',
            'ghost' => 'text-slate-600 hover:bg-slate-100 hover:text-slate-900',
            default => 'bg-brand-600 text-white shadow-float hover:bg-brand-700',
        },
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($icon) <x-icon :name="$icon" class="size-4" /> @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
        @if ($icon) <x-icon :name="$icon" class="size-4" /> @endif
        {{ $slot }}
    </button>
@endif
