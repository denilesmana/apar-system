@props(['extinguisher'])

<div {{ $attributes->class(['flex flex-wrap items-center gap-1.5']) }}>
    @if ($extinguisher->last_condition)
        <x-ui.badge :tone="$extinguisher->last_condition->tone()" dot>{{ $extinguisher->last_condition->label() }}</x-ui.badge>
    @else
        <x-ui.badge tone="slate" dot>Belum dicek</x-ui.badge>
    @endif

    @if ($extinguisher->expiry_status !== \App\Enums\ExpiryStatus::Safe)
        <x-ui.badge :tone="$extinguisher->expiry_status->tone()" icon="calendar-clock">{{ $extinguisher->expiry_status->label() }}</x-ui.badge>
    @endif
</div>
