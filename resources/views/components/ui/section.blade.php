@props(['title', 'description' => null])

<div {{ $attributes->class(['grid gap-4 border-b border-slate-100 py-6 first:pt-0 last:border-0 last:pb-0 lg:grid-cols-3 lg:gap-8']) }}>
    <div>
        <h3 class="font-bold text-slate-900">{{ $title }}</h3>
        @if ($description)
            <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
        @endif
    </div>
    <div class="grid gap-4 sm:grid-cols-2 lg:col-span-2">
        {{ $slot }}
    </div>
</div>
