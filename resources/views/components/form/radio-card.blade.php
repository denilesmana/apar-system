@props(['name', 'value', 'checked' => false, 'tone' => 'brand', 'icon' => null, 'title', 'description' => null])

@php
    $ring = [
        'brand' => 'has-[:checked]:bg-brand-50 has-[:checked]:ring-brand-500',
        'emerald' => 'has-[:checked]:bg-emerald-50 has-[:checked]:ring-emerald-500',
        'amber' => 'has-[:checked]:bg-amber-50 has-[:checked]:ring-amber-500',
        'rose' => 'has-[:checked]:bg-rose-50 has-[:checked]:ring-rose-500',
    ][$tone];
    $iconColor = [
        'brand' => 'text-brand-600', 'emerald' => 'text-emerald-600', 'amber' => 'text-amber-600', 'rose' => 'text-rose-600',
    ][$tone];
@endphp

<label {{ $attributes->class(['relative flex cursor-pointer gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200 transition hover:ring-slate-300 has-[:checked]:ring-2', $ring]) }}>
    <input type="radio" name="{{ $name }}" value="{{ $value }}" class="peer sr-only" @checked($checked)>
    @if ($icon)
        <x-icon :name="$icon" class="mt-0.5 size-5 {{ $iconColor }}" />
    @endif
    <span class="min-w-0">
        <span class="block text-sm font-bold text-slate-900">{{ $title }}</span>
        @if ($description)
            <span class="mt-0.5 block text-xs text-slate-500">{{ $description }}</span>
        @endif
    </span>
    <span class="ml-auto hidden size-5 shrink-0 place-items-center rounded-full bg-brand-600 text-white peer-checked:grid">
        <x-icon name="check" class="size-3.5" stroke-width="3" />
    </span>
</label>
