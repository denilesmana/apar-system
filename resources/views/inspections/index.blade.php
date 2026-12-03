<x-layouts.app title="Riwayat Inspeksi">
    <x-ui.page-header title="Riwayat Inspeksi" :subtitle="$inspections->total().' catatan pengecekan'" :breadcrumbs="['Riwayat Inspeksi']">
        <x-slot:actions>
            <x-ui.button variant="secondary" icon="download" :href="route('inspections.export', request()->query())">Export CSV</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.filter-chips name="subject" :current="$filters['subject'] ?? ''" :options="['' => 'Semua alat'] + $subjects" class="mb-3" />

    <form class="mb-4 grid gap-3 rounded-2xl bg-white p-4 shadow-card ring-1 ring-slate-200/70 sm:grid-cols-4">
        <input type="hidden" name="subject" value="{{ $filters['subject'] ?? '' }}">
        <x-form.input name="q" :value="$filters['q'] ?? null" icon="search" placeholder="Kode alat atau lokasi…" class="sm:col-span-2" />
        <x-form.input name="month" type="month" :value="$filters['month'] ?? null" />
        <div class="flex gap-2">
            <x-form.select name="condition" :value="$filters['condition'] ?? null" placeholder="Semua kondisi" class="flex-1"
                :options="collect($conditions)->mapWithKeys(fn ($c) => [$c->value => $c->label()])" />
            <x-ui.button type="submit" class="h-11 w-11 !px-0" aria-label="Terapkan"><x-icon name="search" class="size-4" /></x-ui.button>
        </div>
    </form>

    <x-ui.responsive-list :empty="$inspections->isEmpty()" empty-icon="clipboard-check" empty-title="Belum ada inspeksi"
        empty-description="Belum ada pengecekan yang cocok dengan filter ini." :footer="$inspections->hasPages() ? $inspections->links() : null">
        <x-slot:table>
            <thead class="bg-slate-50/80">
                <tr><th>Waktu</th><th>Alat</th><th>Lokasi</th><th>Petugas</th><th>Kondisi</th><th>Catatan</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ($inspections as $inspection)
                    <tr>
                        <td class="whitespace-nowrap">
                            <p class="font-semibold text-slate-800">{{ $inspection->inspected_at->translatedFormat('d M Y') }}</p>
                            <p class="text-xs text-slate-500">{{ $inspection->inspected_at->format('H:i') }}</p>
                        </td>
                        <td>
                            <a href="{{ $inspection->subjectUrl() }}" class="font-bold text-slate-900 hover:text-brand-600">{{ $inspection->subject()->code }}</a>
                            <p class="text-xs text-slate-500">{{ $inspection->subjectLabel() }}</p>
                        </td>
                        <td class="max-w-52 truncate text-slate-600">{{ $inspection->subject()->location?->label() }}</td>
                        <td><span class="flex items-center gap-2"><x-ui.avatar :user="$inspection->inspector" size="sm" /> {{ $inspection->inspector->name }}</span></td>
                        <td><x-ui.badge :tone="$inspection->condition->tone()" dot>{{ $inspection->condition->label() }}</x-ui.badge></td>
                        <td class="max-w-60 truncate text-slate-500">{{ $inspection->notes ?? '—' }}</td>
                        <td class="text-right"><a href="{{ route('inspections.show', $inspection) }}" class="inline-grid size-8 place-items-center rounded-lg text-slate-500 hover:bg-slate-100"><x-icon name="chevron-right" class="size-4" /></a></td>
                    </tr>
                @endforeach
            </tbody>
        </x-slot:table>

        <x-slot:cards>
            @foreach ($inspections as $inspection)
                <a href="{{ route('inspections.show', $inspection) }}" class="flex items-center gap-3 p-4 active:bg-slate-50">
                    <x-ui.avatar :user="$inspection->inspector" />
                    <div class="min-w-0 flex-1">
                        <p class="font-bold text-slate-900">{{ $inspection->subject()->code }} <span class="text-xs font-semibold text-slate-500">· {{ $inspection->subjectLabel() }}</span></p>
                        <p class="truncate text-xs text-slate-500">{{ $inspection->inspected_at->translatedFormat('d M Y, H:i') }} · {{ $inspection->inspector->name }}</p>
                    </div>
                    <x-ui.badge :tone="$inspection->condition->tone()" dot>{{ $inspection->condition->label() }}</x-ui.badge>
                </a>
            @endforeach
        </x-slot:cards>
    </x-ui.responsive-list>
</x-layouts.app>
