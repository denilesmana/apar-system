@props(['title' => null, 'icon' => null, 'padding' => true])

<section {{ $attributes->class(['min-w-0 rounded-2xl bg-white shadow-card ring-1 ring-slate-200/70']) }}>
    @if ($title || isset($actions))
        <header class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <h2 class="flex items-center gap-2 text-[15px] font-bold text-slate-900">
                @if ($icon) <x-icon :name="$icon" class="size-[18px] text-brand-600" /> @endif
                {{ $title }}
            </h2>
            @isset($actions)
                <div class="flex items-center gap-2 text-sm">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div @class(['p-5' => $padding])>
        {{ $slot }}
    </div>
</section>
