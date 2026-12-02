@props(['href', 'icon', 'active' => false, 'badge' => null])

<a href="{{ $href }}" @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
        'bg-brand-50 text-brand-700' => $active,
        'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! $active,
    ]) }}>
    <x-icon :name="$icon" @class(['size-[18px]', 'text-brand-600' => $active, 'text-slate-400 group-hover:text-slate-600' => ! $active]) />
    <span class="flex-1">{{ $slot }}</span>
    @if ($badge)
        <span class="rounded-full bg-rose-500 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white">{{ $badge }}</span>
    @endif
</a>
