@props(['name', 'label' => null, 'value' => null, 'hint' => null, 'rows' => 3, 'required' => false])

@php $invalid = $errors->has($name); @endphp

<x-form.field :label="$label" :for="$name" :hint="$hint" :error="$name" :required="$required" :class="$attributes->get('class')">
    <textarea name="{{ $name }}" id="{{ $name }}" rows="{{ $rows }}"
        {{ $attributes->except('class')->class([
            'block w-full rounded-xl border-0 bg-white px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset placeholder:text-slate-400 focus:ring-2 focus:ring-inset',
            'ring-slate-200 focus:ring-brand-500' => ! $invalid,
            'ring-rose-300 focus:ring-rose-500' => $invalid,
        ]) }}>{{ old($name, $value) }}</textarea>
</x-form.field>
