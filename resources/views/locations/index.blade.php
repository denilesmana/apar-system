<x-layouts.app title="Lokasi">
    <x-ui.page-header title="Lokasi" subtitle="Tempat pemasangan APAR, Hydrant, dan lampu darurat: gedung, lantai, dan area." :breadcrumbs="['Master data', 'Lokasi']">
        <x-slot:actions>
            <x-ui.button :href="route('locations.create')" icon="plus">Tambah lokasi</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <form class="mb-4 max-w-sm">
        <x-form.input name="q" :value="request('q')" icon="search" placeholder="Cari gedung atau area…" />
    </form>

    <x-ui.responsive-list :empty="$locations->isEmpty()" empty-icon="map-pin" empty-title="Belum ada lokasi"
        empty-description="Tambahkan lokasi dulu sebelum mendaftarkan APAR atau Hydrant." :footer="$locations->hasPages() ? $locations->links() : null">
        <x-slot:table>
            <thead class="bg-slate-50/80"><tr><th>Gedung</th><th>Lantai</th><th>Area</th><th>Jumlah aset aktif</th><th></th></tr></thead>
            <tbody>
                @foreach ($locations as $location)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $location->building }}</td>
                        <td>{{ $location->floor ?? '—' }}</td>
                        <td>
                            {{ $location->area }}
                            @if ($location->notes)<p class="text-xs text-slate-500">{{ $location->notes }}</p>@endif
                        </td>
                        <td>
                            <a href="{{ route('extinguishers.index', ['location' => $location->id]) }}" class="font-semibold text-brand-600 hover:underline">{{ $location->extinguishers_count }} APAR</a>
                            <span class="text-slate-400">·</span>
                            <a href="{{ route('hydrants.index', ['location_id' => $location->id]) }}" class="font-semibold text-sky-700 hover:underline">{{ $location->hydrants_count }} Hydrant</a>
                            <span class="text-slate-400">·</span>
                            <a href="{{ route('lights.index', ['location' => $location->id]) }}" class="font-semibold text-amber-700 hover:underline">{{ $location->emergency_lights_count }} Lampu</a>
                        </td>
                        <td>
                            <div class="flex justify-end gap-1">
                                <x-ui.button variant="ghost" size="sm" icon="pencil" :href="route('locations.edit', $location)">Ubah</x-ui.button>
                                <x-ui.delete-button :action="route('locations.destroy', $location)" confirm="Hapus lokasi {{ $location->label() }}?" />
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-slot:table>
        <x-slot:cards>
            @foreach ($locations as $location)
                <a href="{{ route('locations.edit', $location) }}" class="flex items-center gap-3 p-4">
                    <span class="grid size-10 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="map-pin" class="size-5" /></span>
                    <div class="min-w-0 flex-1">
                        <p class="font-bold text-slate-900">{{ $location->area }}</p>
                        <p class="text-sm text-slate-500">{{ $location->building }}{{ $location->floor ? ' · Lt. '.$location->floor : '' }}</p>
                    </div>
                    <span class="text-right">
                        <x-ui.badge tone="brand">{{ $location->extinguishers_count }} APAR</x-ui.badge>
                        <span class="mt-1 block"><x-ui.badge tone="sky">{{ $location->hydrants_count }} Hydrant</x-ui.badge></span>
                        <span class="mt-1 block"><x-ui.badge tone="amber">{{ $location->emergency_lights_count }} Lampu</x-ui.badge></span>
                    </span>
                </a>
            @endforeach
        </x-slot:cards>
    </x-ui.responsive-list>
</x-layouts.app>
