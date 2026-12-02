@props(['name', 'label' => null, 'options' => [], 'value' => null, 'placeholder' => null, 'hint' => null, 'required' => false])

@php
    $id = $attributes->get('id', $name);
    $selected = (string) old($name, $value instanceof \BackedEnum ? $value->value : $value);
    $invalid = $errors->has($name);
@endphp

<x-form.field :label="$label" :for="$id" :hint="$hint" :error="$name" :required="$required" :class="$attributes->get('class')">
    <div class="relative">
        <select name="{{ $name }}" id="{{ $id }}" @required($required)
            {{ $attributes->except('class')->class([
                'block h-11 w-full appearance-none rounded-xl border-0 bg-white pl-3.5 pr-10 text-sm text-slate-900 ring-1 ring-inset focus:ring-2 focus:ring-inset',
                'ring-slate-200 focus:ring-brand-500' => ! $invalid,
                'ring-rose-300 focus:ring-rose-500' => $invalid,
            ]) }}>
            @if ($placeholder !== null)
                <option value="">{{ $placeholder }}</option>
            @endif
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected($selected === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
        <x-icon name="chevron-down" class="pointer-events-none absolute right-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
    </div>
</x-form.field>
