@props(['extinguisher'])

@php
    $days = $extinguisher->days_until_expiry;
    $status = $extinguisher->expiry_status;
@endphp

<div {{ $attributes }}>
    <p class="text-sm font-semibold text-slate-800">{{ $extinguisher->expires_at->translatedFormat('d M Y') }}</p>
    <p @class([
        'text-xs font-medium',
        'text-rose-600' => $status === \App\Enums\ExpiryStatus::Expired,
        'text-amber-600' => $status === \App\Enums\ExpiryStatus::Soon,
        'text-slate-500' => $status === \App\Enums\ExpiryStatus::Safe,
    ])>
        @if ($days < 0)
            Lewat {{ abs($days) }} hari
        @elseif ($days === 0)
            Kadaluarsa hari ini
        @else
            {{ $days }} hari lagi
        @endif
    </p>
</div>
