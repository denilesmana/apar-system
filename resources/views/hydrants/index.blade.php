<x-layouts.app title="Daftar Hydrant">
    <x-ui.page-header title="Daftar Hydrant" subtitle="{{ $hydrants->total() }} unit Hydrant terdaftar"
        :breadcrumbs="['Daftar Hydrant']">
        <x-slot:actions>
            @can('manage')
                <x-ui.button :href="route('hydrants.create')" icon="plus">Tambah Hydrant</x-ui.button>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <form class="mb-4 grid gap-3 sm:grid-cols-[1fr_auto_auto]">
        <x-form.input name="q" :value="$filters['q'] ?? null" icon="search" placeholder="Cari kode, merek, nomor seri, atau lokasi…" />
        @can('manage')
            <x-form.select name="status" :value="$filters['status'] ?? 'aktif'" :options="['aktif' => 'Hydrant aktif', 'nonaktif' => 'Hydrant nonaktif']" />
        @endcan
        <x-ui.button type="submit" icon="search">Cari</x-ui.button>
    </form>

    <x-ui.responsive-list :empty="$hydrants->isEmpty()" empty-icon="map-pin" empty-title="Belum ada Hydrant"
        empty-description="Tambahkan data Hydrant untuk mulai mendata unit dan lokasinya."
        :footer="$hydrants->hasPages() ? $hydrants->links() : null">
        <x-slot:table>
            <thead class="bg-slate-50/80">
                <tr><th>Kode</th><th>Lokasi</th><th>Merek / nomor seri</th><th>Tanggal pemasangan</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ($hydrants as $hydrant)
                    <tr>
                        <td class="font-bold text-slate-900">{{ $hydrant->code }}</td>
                        <td>{{ $hydrant->location?->label() ?? '—' }}</td>
                        <td>
                            <span>{{ $hydrant->brand ?? '—' }}</span>
                            @if ($hydrant->serial_number)<p class="text-xs text-slate-500">{{ $hydrant->serial_number }}</p>@endif
                        </td>
                        <td>{{ $hydrant->installed_at?->translatedFormat('d M Y') ?? '—' }}</td>
                        <td>
                            <x-ui.badge :tone="$hydrant->is_active ? 'emerald' : 'slate'">
                                {{ $hydrant->is_active ? 'Aktif' : 'Nonaktif' }}
                            </x-ui.badge>
                        </td>
                        <td class="text-right">
                            @can('manage')
                                <x-ui.button variant="ghost" size="sm" icon="pencil" :href="route('hydrants.edit', $hydrant)">Ubah</x-ui.button>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-slot:table>
        <x-slot:cards>
            @foreach ($hydrants as $hydrant)
                @can('manage')
                    <a href="{{ route('hydrants.edit', $hydrant) }}" class="flex items-center gap-3 p-4">
                @else
                    <div class="flex items-center gap-3 p-4">
                @endcan
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-sky-50 text-sky-600"><x-icon name="map-pin" class="size-5" /></span>
                    <div class="min-w-0 flex-1">
                        <p class="font-bold text-slate-900">{{ $hydrant->code }}</p>
                        <p class="truncate text-sm text-slate-500">{{ $hydrant->location?->label() ?? 'Tanpa lokasi' }}</p>
                        <p class="text-xs text-slate-500">{{ $hydrant->brand ?? 'Merek tidak dicatat' }}{{ $hydrant->serial_number ? ' · '.$hydrant->serial_number : '' }}</p>
                    </div>
                    <x-ui.badge :tone="$hydrant->is_active ? 'emerald' : 'slate'">{{ $hydrant->is_active ? 'Aktif' : 'Nonaktif' }}</x-ui.badge>
                @can('manage')
                    </a>
                @else
                    </div>
                @endcan
            @endforeach
        </x-slot:cards>
    </x-ui.responsive-list>
</x-layouts.app>
