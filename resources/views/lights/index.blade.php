@php
    $typeChips = ['' => 'Semua'] + collect($types)->mapWithKeys(fn ($t) => [$t->value => $t->label()])->all();
    $activeFilters = collect($filters)->except(['q', 'status', 'type'])->filter()->count();
@endphp

<x-layouts.app title="Lampu Darurat">
    <x-ui.page-header title="Lampu Emergency & Exit Sign"
        :subtitle="$lights->total().' unit '.(($filters['status'] ?? '') === 'nonaktif' ? 'nonaktif' : 'aktif').' terdaftar'"
        :breadcrumbs="['Lampu Darurat']">
        <x-slot:actions>
            @can('manage')
                <x-ui.button :href="route('lights.create', ['type' => $filters['type'] ?? null])" icon="plus">Tambah lampu</x-ui.button>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <div class="mb-4 space-y-3">
        <x-ui.filter-chips name="type" :current="$filters['type'] ?? ''" :options="$typeChips" />

        <details class="group rounded-2xl bg-white shadow-card ring-1 ring-slate-200/70" @if ($activeFilters) open @endif>
            <summary class="flex cursor-pointer list-none items-center gap-2 px-4 py-3 text-sm font-semibold text-slate-700 [&::-webkit-details-marker]:hidden">
                <x-icon name="sliders-horizontal" class="size-4 text-slate-400" />
                Filter
                @if ($activeFilters)
                    <x-ui.badge tone="brand">{{ $activeFilters }} aktif</x-ui.badge>
                @endif
                <x-icon name="chevron-down" class="ml-auto size-4 text-slate-400 transition group-open:rotate-180" />
            </summary>

            <form class="grid gap-3 border-t border-slate-100 p-4 sm:grid-cols-2 lg:grid-cols-5">
                <x-form.input name="q" :value="$filters['q'] ?? null" icon="search" placeholder="Kode, merek, lokasi…" class="lg:col-span-2" />
                <x-form.select name="location" :value="$filters['location'] ?? null" placeholder="Semua lokasi" :options="$locations->mapWithKeys(fn ($l) => [$l->id => $l->label()])" />
                <x-form.select name="condition" :value="$filters['condition'] ?? null" placeholder="Semua kondisi"
                    :options="collect($conditions)->mapWithKeys(fn ($c) => [$c->value => $c->label()])->put('bermasalah', 'Rusak / perlu perbaikan')->put('belum', 'Belum pernah dicek')" />
                <x-form.select name="inspection" :value="$filters['inspection'] ?? null" placeholder="Semua jadwal" :options="['belum' => 'Belum dicek bulan ini']" />
                @can('manage')
                    <x-form.select name="status" :value="$filters['status'] ?? 'aktif'" :options="['aktif' => 'Lampu aktif', 'nonaktif' => 'Lampu nonaktif']" />
                @endcan
                <input type="hidden" name="type" value="{{ $filters['type'] ?? '' }}">
                <div class="flex gap-2 sm:col-span-2 lg:col-span-5 lg:justify-end">
                    <x-ui.button variant="ghost" :href="route('lights.index')">Reset</x-ui.button>
                    <x-ui.button type="submit" icon="search">Terapkan</x-ui.button>
                </div>
            </form>
        </details>
    </div>

    <x-ui.responsive-list :empty="$lights->isEmpty()" empty-icon="lightbulb"
        empty-title="Belum ada lampu yang cocok" empty-description="Tambahkan Lampu Emergency atau Exit Sign, atau ubah filter."
        :footer="$lights->hasPages() ? $lights->links() : null">
        <x-slot:table>
            <thead class="bg-slate-50/80">
                <tr>
                    <th>Kode</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Terakhir dicek</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($lights as $light)
                    <tr>
                        <td>
                            <a href="{{ route('lights.show', $light) }}" class="font-bold text-slate-900 hover:text-brand-600">{{ $light->code }}</a>
                            <p class="text-xs text-slate-500">{{ $light->brand ?? '—' }}</p>
                        </td>
                        <td><x-light.type :type="$light->type" /></td>
                        <td class="max-w-56">
                            <p class="truncate font-medium text-slate-800">{{ $light->location?->area ?? '—' }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $light->location ? trim($light->location->building.' '.($light->location->floor ? 'Lt. '.$light->location->floor : '')) : '' }}</p>
                        </td>
                        <td><x-light.status :light="$light" /></td>
                        <td class="text-slate-600">
                            @if ($light->last_inspected_at)
                                <span @class(['font-medium', 'text-slate-800' => $light->isInspectedThisMonth()])>{{ $light->last_inspected_at->translatedFormat('d M Y') }}</span>
                                @unless ($light->isInspectedThisMonth())
                                    <p class="text-xs font-medium text-brand-600">Belum bulan ini</p>
                                @endunless
                            @else
                                <span class="text-slate-400">Belum pernah</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="flex justify-end gap-1">
                                @can('inspect')
                                    <x-ui.button variant="soft" size="sm" icon="clipboard-check" :href="route('lights.inspections.create', $light)">Cek</x-ui.button>
                                @endcan
                                <a href="{{ route('lights.show', $light) }}" class="grid size-8 place-items-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900" title="Detail"><x-icon name="chevron-right" class="size-4" /></a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-slot:table>

        <x-slot:cards>
            @foreach ($lights as $light)
                <div class="flex items-center gap-2 pr-4">
                <a href="{{ route('lights.show', $light) }}" class="flex min-w-0 flex-1 gap-3 p-4 active:bg-slate-50">
                    <span @class([
                        'grid size-11 shrink-0 place-items-center rounded-xl',
                        'bg-emerald-50 text-emerald-600' => $light->last_condition?->tone() === 'emerald',
                        'bg-amber-50 text-amber-600' => $light->last_condition?->tone() === 'amber',
                        'bg-rose-50 text-rose-600' => $light->last_condition?->tone() === 'rose',
                        'bg-slate-100 text-slate-500' => ! $light->last_condition,
                    ])><x-icon :name="$light->type->icon()" class="size-5" /></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-bold text-slate-900">{{ $light->code }}</p>
                            <span class="text-xs font-semibold text-slate-500">{{ $light->type->label() }}</span>
                        </div>
                        <p class="truncate text-sm text-slate-500">{{ $light->location?->label() ?? 'Tanpa lokasi' }}</p>
                        <x-light.status :light="$light" class="mt-2" />
                    </div>
                </a>
                @can('inspect')
                    <x-ui.button variant="soft" size="sm" icon="clipboard-check" :href="route('lights.inspections.create', $light)" class="shrink-0">Cek</x-ui.button>
                @endcan
                </div>
            @endforeach
        </x-slot:cards>
    </x-ui.responsive-list>
</x-layouts.app>
