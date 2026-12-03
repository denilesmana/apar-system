@props(['name', 'label' => null, 'value' => null, 'type' => 'text', 'hint' => null, 'icon' => null, 'required' => false])

@php
    $id = $attributes->get('id', str_replace(['[', ']', '.'], '_', $name));
    $key = str_replace(['[', ']'], ['.', ''], $name);
    $invalid = $errors->has($key);
@endphp

<x-form.field :label="$label" :for="$id" :hint="$hint" :error="$key" :required="$required" :class="$attributes->get('class')">
    <div class="relative">
        @if ($icon)
            <x-icon :name="$icon" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
        @endif
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}"
            value="{{ $type === 'password' ? '' : old($key, $value) }}"
            @required($required)
            {{ $attributes->except('class')->class([
                'block h-11 w-full rounded-xl border-0 bg-white text-sm text-slate-900 ring-1 ring-inset placeholder:text-slate-400 focus:ring-2 focus:ring-inset',
                'pl-10' => $icon,
                'pl-3.5' => ! $icon,
                'pr-11' => $type === 'password',
                'pr-3.5' => $type !== 'password',
                'ring-slate-200 focus:ring-brand-500' => ! $invalid,
                'ring-rose-300 focus:ring-rose-500' => $invalid,
            ]) }}>
        @if ($type === 'password')
            <button type="button" data-password-toggle="{{ $id }}" aria-label="Tampilkan password" aria-pressed="false"
                class="absolute right-1.5 top-1/2 grid size-8 -translate-y-1/2 place-items-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
                <x-icon name="eye" class="size-4" />
                <x-icon name="eye-off" class="size-4" hidden />
            </button>
        @endif
    </div>
</x-form.field>
