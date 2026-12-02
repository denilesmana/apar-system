@props(['name', 'label', 'description' => null, 'checked' => false])

<label {{ $attributes->class(['flex cursor-pointer items-start justify-between gap-4 rounded-xl bg-slate-50 p-4 ring-1 ring-slate-200/70']) }}>
    <span>
        <span class="block text-sm font-semibold text-slate-800">{{ $label }}</span>
        @if ($description)
            <span class="mt-0.5 block text-xs text-slate-500">{{ $description }}</span>
        @endif
    </span>
    <span class="relative mt-0.5 inline-flex shrink-0">
        <input type="hidden" name="{{ $name }}" value="0">
        <input type="checkbox" name="{{ $name }}" value="1" class="peer sr-only" @checked(old($name, $checked))>
        <span class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-brand-600 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500 peer-focus-visible:ring-offset-2"></span>
        <span class="absolute left-0.5 top-0.5 size-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
    </span>
</label>
