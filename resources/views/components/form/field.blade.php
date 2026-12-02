@props(['label' => null, 'for' => null, 'hint' => null, 'error' => null, 'required' => false])

<div {{ $attributes }}>
    @if ($label)
        <label @if ($for) for="{{ $for }}" @endif class="mb-1.5 block text-sm font-semibold text-slate-700">
            {{ $label }}
            @if ($required) <span class="text-rose-500">*</span> @endif
        </label>
    @endif

    {{ $slot }}

    @if ($error && $errors->has($error))
        <p class="mt-1.5 flex items-center gap-1 text-sm text-rose-600">
            <x-icon name="circle-x" class="size-3.5" /> {{ $errors->first($error) }}
        </p>
    @elseif ($hint)
        <p class="mt-1.5 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
