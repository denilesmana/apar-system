@props(['light'])

<div {{ $attributes->class(['flex flex-wrap items-center gap-1.5']) }}>
    @if ($light->last_condition)
        <x-ui.badge :tone="$light->last_condition->tone()" dot>{{ $light->last_condition->label() }}</x-ui.badge>
    @else
        <x-ui.badge tone="slate" dot>Belum dicek</x-ui.badge>
    @endif
</div>
