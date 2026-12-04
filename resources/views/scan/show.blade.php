@php
    $e = $extinguisher;
    $user = auth()->user();
    $tone = match (true) {
        ! $e->is_active => 'slate',
        $e->expiry_status === \App\Enums\ExpiryStatus::Expired, $e->last_condition === \App\Enums\Condition::Rusak => 'rose',
        $e->expiry_status === \App\Enums\ExpiryStatus::Soon, $e->last_condition === \App\Enums\Condition::PerluPerbaikan => 'amber',
        $e->last_condition === null => 'brand',
        default => 'emerald',
    };
    $headline = match ($tone) {
        'slate' => 'APAR ini sudah nonaktif',
        'rose' => 'Perlu tindakan segera',
        'amber' => 'Perlu perhatian',
        'brand' => 'Belum pernah dicek',
        default => 'Siap digunakan',
    };
@endphp

<x-layouts.guest :title="$e->code" class="bg-slate-100">
    <div class="mx-auto flex min-h-dvh max-w-md flex-col">
        <div @class([
            'relative overflow-hidden px-5 pb-16 pt-6 text-white',
            'bg-gradient-to-br from-emerald-500 to-green-600' => $tone === 'emerald',
            'bg-gradient-to-br from-amber-500 to-orange-500' => $tone === 'amber',
            'bg-gradient-to-br from-rose-500 to-red-600' => $tone === 'rose',
            'bg-gradient-to-br from-brand-700 to-brand-500' => $tone === 'brand',
            'bg-gradient-to-br from-slate-500 to-slate-700' => $tone === 'slate',
        ])>
            <span class="absolute -right-10 -top-10 size-40 rounded-full bg-white/10"></span>
            <div class="relative flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="grid size-9 place-items-center rounded-xl bg-white"><img src="{{ asset('images/cpduck-mark.png') }}" alt="" class="size-7"></span>
                    <span class="text-sm font-bold">{{ config('app.company') }}</span>
                </div>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-white/20 px-3 py-1.5 text-xs font-semibold backdrop-blur">Dashboard</a>
                @endauth
            </div>

            <div class="relative mt-8">
                <p class="text-sm font-medium text-white/80">{{ $headline }}</p>
                <h1 class="mt-1 text-4xl font-extrabold tracking-tight">{{ $e->code }}</h1>
                <p class="mt-1 flex items-center gap-1.5 text-sm text-white/90"><x-icon name="map-pin" class="size-4" /> {{ $e->location?->label() ?? 'Lokasi belum diatur' }}</p>
            </div>
        </div>

        <div class="relative z-10 -mt-10 flex-1 space-y-4 px-4 pb-32">
            <div class="rounded-3xl bg-white p-5 shadow-xl ring-1 ring-slate-200/70">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs font-medium text-slate-500">Kondisi terakhir</p>
                        <div class="mt-1.5"><x-apar.status :extinguisher="$e" /></div>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Kadaluarsa</p>
                        <x-apar.expiry :extinguisher="$e" class="mt-1" />
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Jenis</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $e->type->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Kapasitas</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $e->capacity_kg }} kg</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-3xl bg-white p-5 ring-1 ring-slate-200/70">
                <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600"><x-icon name="clock" /></span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500">Pengecekan terakhir</p>
                    @if ($e->latestInspection)
                        <p class="text-sm font-semibold text-slate-800">{{ $e->latestInspection->inspected_at->translatedFormat('d M Y, H:i') }}</p>
                        @auth
                            <p class="text-xs text-slate-500">oleh {{ $e->latestInspection->inspector->name }}</p>
                        @endauth
                    @else
                        <p class="text-sm font-semibold text-slate-800">Belum pernah</p>
                    @endif
                </div>
                @if ($e->isInspectedThisMonth())
                    <x-ui.badge tone="emerald" icon="check" class="ml-auto">Bulan ini</x-ui.badge>
                @endif
            </div>

            @guest
                <p class="px-2 text-center text-xs text-slate-500">Anda melihat info publik. Petugas perlu masuk untuk mengisi hasil pengecekan.</p>
            @endguest
        </div>

        <div class="safe-bottom fixed inset-x-0 bottom-0 z-20 border-t border-slate-200 bg-white/95 backdrop-blur">
            <div class="mx-auto max-w-md space-y-2 p-4">
                @guest
                    <x-ui.button size="lg" class="w-full" icon="lock" :href="route('login')">Masuk untuk mengisi pengecekan</x-ui.button>
                @else
                    @if ($user->canInspect() && $e->is_active)
                        <x-ui.button size="lg" class="w-full" icon="clipboard-check" :href="route('inspections.create', $e)">
                            {{ $e->isInspectedThisMonth() ? 'Cek ulang APAR ini' : 'Mulai pengecekan' }}
                        </x-ui.button>
                    @endif
                    <x-ui.button variant="secondary" class="w-full" :href="route('extinguishers.show', $e)">Lihat detail & riwayat</x-ui.button>
                @endguest
            </div>
        </div>
    </div>
</x-layouts.guest>
