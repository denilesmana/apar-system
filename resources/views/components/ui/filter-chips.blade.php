@props(['options', 'name', 'current' => null])

<div {{ $attributes->class(['-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 scrollbar-thin sm:mx-0 sm:flex-wrap sm:px-0']) }}>
    @foreach ($options as $value => $label)
        @php $active = (string) $current === (string) $value; @endphp
        <a href="{{ request()->fullUrlWithQuery([$name => $value ?: null, 'page' => null]) }}"
            @class([
                'shrink-0 rounded-full px-3.5 py-1.5 text-sm font-semibold transition',
                'bg-brand-600 text-white shadow-float' => $active,
                'bg-white text-slate-600 ring-1 ring-slate-200 hover:ring-slate-300' => ! $active,
            ])>{{ $label }}</a>
    @endforeach
</div>
