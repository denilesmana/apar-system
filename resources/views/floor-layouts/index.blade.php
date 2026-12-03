<x-layouts.app title="Denah Layout">
    <x-ui.page-header title="Denah Layout APAR & Hydrant" :subtitle="$layouts->total().' gambar denah'" :breadcrumbs="['Denah Layout']">
        <x-slot:actions>
            @can('manage')
                <x-ui.button :href="route('layouts.create')" icon="upload">Unggah denah</x-ui.button>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    @if ($buildings->isNotEmpty())
        <x-ui.filter-chips name="building" :current="$building ?? ''" class="mb-4"
            :options="['' => 'Semua gedung'] + $buildings->mapWithKeys(fn ($b) => [$b => $b])->all()" />
    @endif

    @if ($layouts->isEmpty())
        <div class="rounded-2xl bg-white shadow-card ring-1 ring-slate-200/70">
            <x-ui.empty-state icon="map" title="Belum ada denah"
                description="Denah menunjukkan titik penempatan APAR dan Hydrant di tiap gedung atau lantai.">
                @can('manage')
                    <x-ui.button :href="route('layouts.create')" icon="upload">Unggah denah pertama</x-ui.button>
                @endcan
            </x-ui.empty-state>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($layouts as $layout)
                <a href="{{ route('layouts.show', $layout) }}" class="group overflow-hidden rounded-2xl bg-white shadow-card ring-1 ring-slate-200/70 transition hover:ring-brand-300">
                    <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                        <img src="{{ $layout->imageUrl() }}" alt="Denah {{ $layout->title }}" loading="lazy"
                            class="size-full object-contain transition duration-300 group-hover:scale-[1.03]">
                    </div>
                    <div class="flex items-start gap-3 border-t border-slate-100 p-4">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="map" class="size-5" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-bold text-slate-900">{{ $layout->title }}</p>
                            <p class="truncate text-sm text-slate-500">{{ $layout->placeLabel() }}</p>
                            <p class="mt-1 text-xs text-slate-400">Diperbarui {{ $layout->updated_at->translatedFormat('d M Y') }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        @if ($layouts->hasPages())
            <div class="mt-6">{{ $layouts->links() }}</div>
        @endif
    @endif
</x-layouts.app>
