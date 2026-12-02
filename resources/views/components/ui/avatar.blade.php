@props(['user', 'size' => 'md'])

<span {{ $attributes->class([
    'grid shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-violet-500 font-bold text-white',
    match ($size) { 'sm' => 'size-7 text-[11px]', 'lg' => 'size-12 text-base', default => 'size-9 text-xs' },
]) }}>{{ $user->initials() }}</span>
