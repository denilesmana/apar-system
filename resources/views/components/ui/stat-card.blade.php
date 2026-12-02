@props(['label', 'value', 'icon', 'tone' => 'brand', 'href' => null, 'caption' => null])

@php
    $gradients = [
        'brand' => 'from-brand-600 via-brand-500 to-violet-500',
        'emerald' => 'from-emerald-500 to-green-600',
        'cyan' => 'from-cyan-500 to-sky-600',
        'orange' => 'from-orange-500 to-rose-500',
    ];
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif
    {{ $attributes->class(['group relative block overflow-hidden rounded-2xl bg-gradient-to-br p-5 text-white shadow-card transition hover:-translate-y-0.5 hover:shadow-lg', $gradients[$tone]]) }}>
    <span class="pointer-events-none absolute -right-6 -top-8 size-28 rounded-full bg-white/10"></span>
    <span class="pointer-events-none absolute -bottom-12 right-2 size-32 rounded-full bg-white/10"></span>

    <div class="relative flex items-start justify-between gap-3">
        <p class="text-sm font-medium text-white/85">{{ $label }}</p>
        <span class="grid size-10 place-items-center rounded-xl bg-white/20 backdrop-blur-sm">
            <x-icon :name="$icon" class="size-5" />
        </span>
    </div>

    <p class="relative mt-2 text-3xl font-extrabold tracking-tight">{{ $value }}</p>

    @if ($caption)
        <p class="relative mt-1 text-xs font-medium text-white/80">{{ $caption }}</p>
    @endif
</{{ $tag }}>
