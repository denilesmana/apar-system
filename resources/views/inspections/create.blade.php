@php $e = $extinguisher; @endphp

<x-layouts.app :title="'Inspeksi '.$e->code">
    <x-ui.page-header :title="'Inspeksi '.$e->code" :subtitle="$e->location?->label()" :back="route('extinguishers.show', $e)"
        :breadcrumbs="['Daftar APAR' => route('extinguishers.index'), $e->code => route('extinguishers.show', $e), 'Inspeksi']" />

    <form method="POST" action="{{ route('inspections.store', $e) }}" enctype="multipart/form-data" data-inspection-form class="mx-auto max-w-3xl space-y-5">
        @csrf
        <input type="hidden" name="latitude">
        <input type="hidden" name="longitude">

        <div class="flex items-center gap-4 rounded-2xl bg-white p-4 shadow-card ring-1 ring-slate-200/70">
            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600"><x-icon name="fire-extinguisher" class="size-6" /></span>
            <div class="min-w-0 flex-1">
                <p class="font-bold text-slate-900">{{ $e->type->name }} · {{ $e->capacity_kg }} kg</p>
                <p class="text-sm text-slate-500">Kadaluarsa {{ $e->expires_at->translatedFormat('d M Y') }}
                    @if ($e->latestInspection) · terakhir dicek {{ $e->latestInspection->inspected_at->diffForHumans() }} @endif
                </p>
            </div>
            <div class="hidden sm:block"><x-apar.status :extinguisher="$e" /></div>
        </div>

        @if ($e->expiry_status !== \App\Enums\ExpiryStatus::Safe)
            <div class="flex gap-3 rounded-2xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200">
                <x-icon name="calendar-clock" class="mt-0.5 text-amber-600" />
                <p><span class="font-bold">{{ $e->expiry_status->label() }}.</span> Laporkan ke admin supaya dijadwalkan refill.</p>
            </div>
        @endif

        @include('inspections._form', [
            'cancelUrl' => route('extinguishers.show', $e),
            'notesPlaceholder' => 'Wajib diisi kalau kondisi tidak baik. Contoh: jarum manometer di area merah.',
        ])
    </form>
</x-layouts.app>
