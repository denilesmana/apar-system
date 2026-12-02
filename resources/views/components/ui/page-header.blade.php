@props(['title', 'subtitle' => null, 'back' => null, 'breadcrumbs' => []])

<div {{ $attributes->class(['mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="min-w-0">
        @if ($breadcrumbs)
            <nav class="mb-2 hidden items-center gap-1.5 text-sm text-slate-500 sm:flex" aria-label="Breadcrumb">
                <a href="{{ route('dashboard') }}" class="hover:text-slate-900"><x-icon name="layout-dashboard" class="size-4" /></a>
                @foreach ($breadcrumbs as $label => $url)
                    <x-icon name="chevron-right" class="size-3.5 text-slate-300" />
                    @if (is_string($label))
                        <a href="{{ $url }}" class="hover:text-slate-900">{{ $label }}</a>
                    @else
                        <span class="font-medium text-slate-800">{{ $url }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <div class="flex items-center gap-3">
            @if ($back)
                <a href="{{ $back }}" class="grid size-9 shrink-0 place-items-center rounded-xl bg-white text-slate-500 ring-1 ring-slate-200 hover:text-slate-900 sm:hidden" aria-label="Kembali">
                    <x-icon name="arrow-left" class="size-4" />
                </a>
            @endif
            <h1 class="truncate text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">{{ $title }}</h1>
            {{ $badges ?? '' }}
        </div>

        @if ($subtitle)
            <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2 sm:justify-end">{{ $actions }}</div>
    @endisset
</div>
