<x-layouts.app :title="$layout->title">
    <x-ui.page-header :title="$layout->title" :subtitle="$layout->placeLabel()" :back="route('layouts.index')"
        :breadcrumbs="['Denah Layout' => route('layouts.index'), $layout->title]">
        <x-slot:actions>
            <x-ui.button variant="secondary" icon="download" :href="$layout->imageUrl()" download>Unduh</x-ui.button>
            @can('manage')
                <x-ui.button variant="secondary" icon="pencil" :href="route('layouts.edit', $layout)">Ubah</x-ui.button>
                <x-ui.delete-button :action="route('layouts.destroy', $layout)" confirm="Hapus denah {{ $layout->title }}? Gambarnya ikut terhapus." />
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-4">
        <div class="min-w-0 lg:col-span-3">
            <a href="{{ $layout->imageUrl() }}" target="_blank" rel="noopener"
                class="group relative block overflow-hidden rounded-2xl bg-white p-2 shadow-card ring-1 ring-slate-200/70">
                <img src="{{ $layout->imageUrl() }}" alt="Denah {{ $layout->title }}" class="mx-auto max-h-[75vh] w-auto rounded-xl object-contain">
                <span class="absolute right-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-slate-900/70 px-3 py-1.5 text-xs font-semibold text-white opacity-0 backdrop-blur transition group-hover:opacity-100">
                    <x-icon name="external-link" class="size-3.5" /> Buka ukuran penuh
                </span>
            </a>
        </div>

        <x-ui.card title="Keterangan" icon="info">
            <dl class="space-y-4">
                <x-ui.detail label="Gedung">{{ $layout->building }}</x-ui.detail>
                <x-ui.detail label="Lantai">{{ $layout->floor }}</x-ui.detail>
                <x-ui.detail label="Catatan">{{ $layout->description }}</x-ui.detail>
                <x-ui.detail label="Diunggah oleh">{{ $layout->uploader?->name }}</x-ui.detail>
                <x-ui.detail label="Terakhir diperbarui">{{ $layout->updated_at->translatedFormat('d M Y, H:i') }}</x-ui.detail>
            </dl>
        </x-ui.card>
    </div>
</x-layouts.app>
