<x-layouts.app :title="'Cek '.$light->code">
    <x-ui.page-header :title="'Cek '.$light->code" :subtitle="$light->location?->label()" :back="route('lights.show', $light)"
        :breadcrumbs="['Lampu Darurat' => route('lights.index'), $light->code => route('lights.show', $light), 'Pengecekan']" />

    <form method="POST" action="{{ route('lights.inspections.store', $light) }}" enctype="multipart/form-data" data-inspection-form class="mx-auto max-w-3xl space-y-5">
        @csrf
        <input type="hidden" name="latitude">
        <input type="hidden" name="longitude">

        <div class="flex items-center gap-4 rounded-2xl bg-white p-4 shadow-card ring-1 ring-slate-200/70">
            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600"><x-icon :name="$light->type->icon()" class="size-6" /></span>
            <div class="min-w-0 flex-1">
                <p class="font-bold text-slate-900">{{ $light->type->label() }}{{ $light->brand ? ' · '.$light->brand : '' }}</p>
                <p class="text-sm text-slate-500">
                    {{ $light->latestInspection ? 'Terakhir dicek '.$light->latestInspection->inspected_at->diffForHumans() : 'Belum pernah dicek' }}
                </p>
            </div>
            <div class="hidden sm:block"><x-light.status :light="$light" /></div>
        </div>

        @include('inspections._form', [
            'cancelUrl' => route('lights.show', $light),
            'notesPlaceholder' => $light->type === \App\Enums\LightType::Emergency
                ? 'Wajib diisi kalau kondisi tidak baik. Contoh: lampu hanya menyala 10 menit saat listrik dicabut.'
                : 'Wajib diisi kalau kondisi tidak baik. Contoh: panah arah tidak terbaca, tertutup rak.',
        ])
    </form>
</x-layouts.app>
