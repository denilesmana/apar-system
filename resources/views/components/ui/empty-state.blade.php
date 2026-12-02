@props(['icon' => 'search', 'title', 'description' => null])

<div {{ $attributes->class(['flex flex-col items-center px-6 py-12 text-center']) }}>
    <span class="grid size-14 place-items-center rounded-2xl bg-brand-50 text-brand-600">
        <x-icon :name="$icon" class="size-6" />
    </span>
    <p class="mt-4 font-bold text-slate-900">{{ $title }}</p>
    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-slate-500">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
