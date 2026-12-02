@props(['value' => 0, 'tone' => 'brand'])

<div {{ $attributes->class(['h-2 w-full overflow-hidden rounded-full bg-slate-100']) }}>
    <div @class([
        'h-full rounded-full transition-all',
        'bg-gradient-to-r from-brand-600 to-violet-500' => $tone === 'brand',
        'bg-emerald-500' => $tone === 'emerald',
    ]) style="width: {{ max(0, min(100, $value)) }}%"></div>
</div>
