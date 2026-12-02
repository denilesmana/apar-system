@props(['tone' => 'slate', 'icon' => null, 'dot' => false])

@php
    $tones = [
        'brand' => 'bg-brand-50 text-brand-700 ring-brand-600/15',
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/15',
        'amber' => 'bg-amber-50 text-amber-800 ring-amber-600/20',
        'rose' => 'bg-rose-50 text-rose-700 ring-rose-600/15',
        'sky' => 'bg-sky-50 text-sky-700 ring-sky-600/15',
        'slate' => 'bg-slate-100 text-slate-600 ring-slate-500/10',
    ];
    $dots = [
        'brand' => 'bg-brand-500', 'emerald' => 'bg-emerald-500', 'amber' => 'bg-amber-500',
        'rose' => 'bg-rose-500', 'sky' => 'bg-sky-500', 'slate' => 'bg-slate-400',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset', $tones[$tone] ?? $tones['slate']]) }}>
    @if ($dot)
        <span class="size-1.5 rounded-full {{ $dots[$tone] ?? $dots['slate'] }}"></span>
    @elseif ($icon)
        <x-icon :name="$icon" class="size-3.5" />
    @endif
    {{ $slot }}
</span>
