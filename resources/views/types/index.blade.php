<x-layouts.app title="Jenis APAR">
    <x-ui.page-header title="Jenis APAR" subtitle="Jenis media pemadam yang dipakai di lokasi Anda." :breadcrumbs="['Master data', 'Jenis APAR']">
        <x-slot:actions>
            <x-ui.button :href="route('types.create')" icon="plus">Tambah jenis</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($types->isEmpty())
        <x-ui.card><x-ui.empty-state icon="layers" title="Belum ada jenis APAR" /></x-ui.card>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($types as $type)
                <div class="flex flex-col rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-200/70">
                    <div class="flex items-start justify-between gap-3">
                        <span class="grid size-11 place-items-center rounded-xl bg-gradient-to-br from-brand-600 to-violet-500 text-white"><x-icon name="flame" /></span>
                        <x-ui.badge tone="brand">{{ $type->extinguishers_count }} unit</x-ui.badge>
                    </div>
                    <p class="mt-4 font-bold text-slate-900">{{ $type->name }}</p>
                    @if ($type->fire_classes)
                        <p class="text-xs font-semibold text-brand-600">Kelas {{ $type->fire_classes }}</p>
                    @endif
                    <p class="mt-2 flex-1 text-sm text-slate-500">{{ $type->description }}</p>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                        <x-ui.button variant="ghost" size="sm" icon="pencil" :href="route('types.edit', $type)">Ubah</x-ui.button>
                        @unless ($type->extinguishers_count)
                            <x-ui.delete-button :action="route('types.destroy', $type)" confirm="Hapus jenis {{ $type->name }}?" />
                        @endunless
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.app>
