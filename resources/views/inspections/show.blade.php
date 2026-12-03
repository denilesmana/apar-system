@php $e = $inspection->subject(); @endphp

<x-layouts.app :title="'Inspeksi '.$e->code">
    <x-ui.page-header :title="'Inspeksi '.$e->code" :subtitle="$inspection->inspected_at->translatedFormat('l, d F Y · H:i')" :back="route('inspections.index')"
        :breadcrumbs="['Riwayat Inspeksi' => route('inspections.index'), $e->code]">
        <x-slot:badges>
            <x-ui.badge :tone="$inspection->condition->tone()" dot>{{ $inspection->condition->label() }}</x-ui.badge>
        </x-slot:badges>
        <x-slot:actions>
            <x-ui.button variant="secondary" :href="$inspection->subjectUrl()" :icon="$inspection->subjectIcon()">Lihat {{ $inspection->subjectLabel() }}</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="min-w-0 space-y-6 lg:col-span-2">
            <x-ui.card title="Hasil checklist" icon="list-checks" :padding="false">
                <ul class="divide-y divide-slate-100">
                    @foreach ($inspection->results->sortBy('checklistItem.sort_order') as $result)
                        <li class="flex items-start justify-between gap-4 px-5 py-3.5">
                            <div>
                                <p class="text-sm font-medium text-slate-800">{{ $result->checklistItem->name }}</p>
                                @if ($result->notes)
                                    <p class="mt-0.5 text-xs text-rose-600">{{ $result->notes }}</p>
                                @endif
                            </div>
                            <x-ui.badge :tone="$result->result->tone()" :icon="$result->result === \App\Enums\CheckResult::Ok ? 'check' : null">{{ $result->result->label() }}</x-ui.badge>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>

            @if ($inspection->photos->isNotEmpty())
                <x-ui.card title="Foto" icon="image">
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($inspection->photos as $photo)
                            <a href="{{ $photo->url() }}" target="_blank" class="block aspect-square overflow-hidden rounded-xl ring-1 ring-slate-200">
                                <img src="{{ $photo->url() }}" alt="Foto inspeksi" class="size-full object-cover transition hover:scale-105" loading="lazy">
                            </a>
                        @endforeach
                    </div>
                </x-ui.card>
            @endif
        </div>

        <x-ui.card title="Ringkasan" icon="info">
            <dl class="space-y-4">
                <div class="flex items-center gap-3">
                    <x-ui.avatar :user="$inspection->inspector" />
                    <div>
                        <p class="text-xs text-slate-500">Petugas</p>
                        <p class="text-sm font-bold text-slate-900">{{ $inspection->inspector->name }}</p>
                    </div>
                </div>
                @if ($inspection->extinguisher_id)
                    <x-ui.detail label="APAR">{{ $e->code }} · {{ $e->type->name }} {{ $e->capacity_kg }} kg</x-ui.detail>
                @else
                    <x-ui.detail :label="$inspection->subjectLabel()">{{ $e->code }}{{ $e->brand ? ' · '.$e->brand : '' }}</x-ui.detail>
                @endif
                <x-ui.detail label="Lokasi">{{ $e->location?->label() }}</x-ui.detail>
                <x-ui.detail label="Catatan">{{ $inspection->notes }}</x-ui.detail>
                @if ($inspection->latitude)
                    <x-ui.detail label="Titik GPS">
                        <a href="https://maps.google.com/?q={{ $inspection->latitude }},{{ $inspection->longitude }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-brand-600 hover:underline">
                            Buka di peta <x-icon name="external-link" class="size-3.5" />
                        </a>
                    </x-ui.detail>
                @endif
            </dl>
        </x-ui.card>
    </div>
</x-layouts.app>
