@props(['type'])

<x-ui.badge :tone="$type->tone()" :icon="$type->icon()" {{ $attributes }}>{{ $type->label() }}</x-ui.badge>
