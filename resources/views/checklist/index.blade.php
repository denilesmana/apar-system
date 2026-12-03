<x-layouts.app title="Checklist">
    <x-ui.page-header title="Checklist pengecekan" subtitle="Poin yang harus dicek petugas setiap inspeksi, per jenis alat. Urutan di sini = urutan di form." :breadcrumbs="['Master data', 'Checklist']">
        <x-slot:actions>
            <x-ui.button :href="route('checklist.create', ['category' => $category->value])" icon="plus">Tambah poin {{ $category->label() }}</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.filter-chips name="category" :current="$category->value" class="mb-4"
        :options="collect($categories)->mapWithKeys(fn ($c) => [$c->value => $c->label()])" />

    <x-ui.card :padding="false" class="max-w-3xl">
        @forelse ($items as $item)
            <div @class(['flex items-center gap-4 border-t border-slate-100 px-5 py-4 first:border-0', 'opacity-60' => ! $item->is_active])>
                <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-slate-100 text-xs font-bold text-slate-600">{{ $item->sort_order }}</span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-slate-800">{{ $item->name }}</p>
                    @if ($item->description)<p class="text-xs text-slate-500">{{ $item->description }}</p>@endif
                </div>
                @unless ($item->is_active)<x-ui.badge>Nonaktif</x-ui.badge>@endunless
                <div class="flex shrink-0 gap-1">
                    <a href="{{ route('checklist.edit', $item) }}" class="grid size-8 place-items-center rounded-lg text-slate-500 hover:bg-slate-100" title="Ubah"><x-icon name="pencil" class="size-4" /></a>
                    <form method="POST" action="{{ route('checklist.destroy', $item) }}" data-confirm="Hapus poin ini?">
                        @csrf @method('DELETE')
                        <button class="grid size-8 place-items-center rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600" title="Hapus"><x-icon name="trash-2" class="size-4" /></button>
                    </form>
                </div>
            </div>
        @empty
            <x-ui.empty-state icon="list-checks" :title="'Checklist '.$category->label().' masih kosong'" description="Tambahkan poin yang harus dicek petugas untuk alat ini." />
        @endforelse
    </x-ui.card>
</x-layouts.app>
