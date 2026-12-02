@props(['label'])

<div {{ $attributes }}>
    <dt class="text-xs font-medium text-slate-500">{{ $label }}</dt>
    <dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ $slot->isEmpty() ? '—' : $slot }}</dd>
</div>
