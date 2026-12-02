@php
    $quick = [
        '' => 'Semua',
        'belum' => 'Belum dicek bulan ini',
    ];
    $activeFilters = collect($filters)->except(['q', 'status'])->filter()->count();
@endphp

<x-layouts.app title="Daftar APAR">
    <x-ui.page-header title="Daftar APAR" :subtitle="$extinguishers->total().' unit '.(($filters['status'] ?? '') === 'nonaktif' ? 'nonaktif' : 'aktif').' terdaftar'" :breadcrumbs="['Daftar APAR']">
        <x-slot:actions>
            @can('manage')
                <x-ui.button variant="secondary" icon="printer" data-bulk-action :data-base-url="route('qr.print')" :href="route('qr.print')" target="_blank">
                    Cetak QR <span data-bulk-count></span>
                </x-ui.button>
                <x-ui.button :href="route('extinguishers.create')" icon="plus">Tambah APAR</x-ui.button>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <div class="mb-4 space-y-3">
        <x-ui.filter-chips name="inspection" :current="$filters['inspection'] ?? ''" :options="$quick" />

        <details class="group rounded-2xl bg-white shadow-card ring-1 ring-slate-200/70" @if ($activeFilters) open @endif>
            <summary class="flex cursor-pointer list-none items-center gap-2 px-4 py-3 text-sm font-semibold text-slate-700 [&::-webkit-details-marker]:hidden">
                <x-icon name="sliders-horizontal" class="size-4 text-slate-400" />
                Filter
                @if ($activeFilters)
                    <x-ui.badge tone="brand">{{ $activeFilters }} aktif</x-ui.badge>
                @endif
                <x-icon name="chevron-down" class="ml-auto size-4 text-slate-400 transition group-open:rotate-180" />
            </summary>

            <form class="grid gap-3 border-t border-slate-100 p-4 sm:grid-cols-2 lg:grid-cols-6">
                <x-form.input name="q" :value="$filters['q'] ?? null" icon="search" placeholder="Kode, merk, lokasi…" class="lg:col-span-2" />
                <x-form.select name="location" :value="$filters['location'] ?? null" placeholder="Semua lokasi" :options="$locations->mapWithKeys(fn ($l) => [$l->id => $l->label()])" />
                <x-form.select name="type" :value="$filters['type'] ?? null" placeholder="Semua jenis" :options="$types->pluck('name', 'id')" />
                <x-form.select name="condition" :value="$filters['condition'] ?? null" placeholder="Semua kondisi"
                    :options="collect($conditions)->mapWithKeys(fn ($c) => [$c->value => $c->label()])->put('bermasalah', 'Rusak / perlu perbaikan')->put('belum', 'Belum pernah dicek')" />
                <x-form.select name="expiry" :value="$filters['expiry'] ?? null" placeholder="Semua masa berlaku"
                    :options="collect($expiryStatuses)->mapWithKeys(fn ($e) => [$e->value => $e->label()])" />
                @can('manage')
                    <x-form.select name="status" :value="$filters['status'] ?? 'aktif'" :options="['aktif' => 'APAR aktif', 'nonaktif' => 'APAR nonaktif']" />
                @endcan
                <input type="hidden" name="inspection" value="{{ $filters['inspection'] ?? '' }}">
                <div class="flex gap-2 sm:col-span-2 lg:col-span-6 lg:justify-end">
                    <x-ui.button variant="ghost" :href="route('extinguishers.index')">Reset</x-ui.button>
                    <x-ui.button type="submit" icon="search">Terapkan</x-ui.button>
                </div>
            </form>
        </details>
    </div>

    <x-ui.responsive-list data-bulk :empty="$extinguishers->isEmpty()" empty-icon="fire-extinguisher"
        empty-title="Tidak ada APAR yang cocok" empty-description="Coba ubah kata kunci atau reset filter."
        :footer="$extinguishers->hasPages() ? $extinguishers->links() : null">
        <x-slot:table>
            <thead class="bg-slate-50/80">
                <tr>
                    @can('manage')
                        <th class="w-10"><input type="checkbox" data-bulk-all class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500" aria-label="Pilih semua"></th>
                    @endcan
                    <th>Kode</th>
                    <th>Lokasi</th>
                    <th>Jenis</th>
                    <th>Kondisi</th>
                    <th>Kadaluarsa</th>
                    <th>Terakhir dicek</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($extinguishers as $item)
                    <tr>
                        @can('manage')
                            <td><input type="checkbox" data-bulk-item value="{{ $item->id }}" class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500" aria-label="Pilih {{ $item->code }}"></td>
                        @endcan
                        <td>
                            <a href="{{ route('extinguishers.show', $item) }}" class="font-bold text-slate-900 hover:text-brand-600">{{ $item->code }}</a>
                            <p class="text-xs text-slate-500">{{ $item->brand ?? '—' }}</p>
                        </td>
                        <td class="max-w-56">
                            <p class="truncate font-medium text-slate-800">{{ $item->location?->area ?? '—' }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $item->location ? trim($item->location->building.' '.($item->location->floor ? 'Lt. '.$item->location->floor : '')) : '' }}</p>
                        </td>
                        <td>
                            <p class="font-medium text-slate-800">{{ $item->type->name }}</p>
                            <p class="text-xs text-slate-500">{{ $item->capacity_kg }} kg</p>
                        </td>
                        <td><x-apar.status :extinguisher="$item" /></td>
                        <td><x-apar.expiry :extinguisher="$item" /></td>
                        <td class="text-slate-600">
                            @if ($item->last_inspected_at)
                                <span @class(['font-medium', 'text-slate-800' => $item->isInspectedThisMonth()])>{{ $item->last_inspected_at->translatedFormat('d M Y') }}</span>
                                @unless ($item->isInspectedThisMonth())
                                    <p class="text-xs font-medium text-violet-600">Belum bulan ini</p>
                                @endunless
                            @else
                                <span class="text-slate-400">Belum pernah</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="flex justify-end gap-1">
                                @can('inspect')
                                    <a href="{{ route('inspections.create', $item) }}" class="grid size-8 place-items-center rounded-lg text-slate-500 hover:bg-brand-50 hover:text-brand-600" title="Inspeksi"><x-icon name="clipboard-check" class="size-4" /></a>
                                @endcan
                                <a href="{{ route('extinguishers.show', $item) }}" class="grid size-8 place-items-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900" title="Detail"><x-icon name="chevron-right" class="size-4" /></a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-slot:table>

        <x-slot:cards>
            @foreach ($extinguishers as $item)
                <a href="{{ route('extinguishers.show', $item) }}" class="flex gap-3 p-4 active:bg-slate-50">
                    <span @class([
                        'grid size-11 shrink-0 place-items-center rounded-xl',
                        'bg-emerald-50 text-emerald-600' => $item->last_condition?->tone() === 'emerald',
                        'bg-amber-50 text-amber-600' => $item->last_condition?->tone() === 'amber',
                        'bg-rose-50 text-rose-600' => $item->last_condition?->tone() === 'rose',
                        'bg-slate-100 text-slate-500' => ! $item->last_condition,
                    ])><x-icon name="fire-extinguisher" class="size-5" /></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-bold text-slate-900">{{ $item->code }}</p>
                            <x-apar.expiry :extinguisher="$item" class="text-right" />
                        </div>
                        <p class="truncate text-sm text-slate-500">{{ $item->location?->label() ?? 'Tanpa lokasi' }}</p>
                        <x-apar.status :extinguisher="$item" class="mt-2" />
                    </div>
                </a>
            @endforeach
        </x-slot:cards>
    </x-ui.responsive-list>
</x-layouts.app>
