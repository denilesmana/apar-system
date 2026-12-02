@props(['href', 'icon', 'active' => false])

<a href="{{ $href }}" @class([
    'flex flex-1 flex-col items-center gap-1 py-2 text-[11px] font-semibold',
    'text-brand-600' => $active,
    'text-slate-500' => ! $active,
])>
    <x-icon :name="$icon" class="size-[22px]" />
    {{ $slot }}
</a>
