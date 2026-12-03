@php $editing = $item->exists; @endphp

<x-layouts.app :title="$editing ? 'Ubah poin' : 'Tambah poin'">
    <x-ui.page-header :title="$editing ? 'Ubah poin checklist' : 'Tambah poin checklist'" :back="route('checklist.index', ['category' => $item->category->value])" :breadcrumbs="['Checklist' => route('checklist.index', ['category' => $item->category->value]), $editing ? 'Ubah' : 'Tambah']" />

    <form method="POST" action="{{ $editing ? route('checklist.update', $item) : route('checklist.store') }}" class="max-w-2xl">
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-ui.card>
            <div class="grid gap-4 sm:grid-cols-4">
                <x-form.select name="category" label="Untuk alat" :value="$item->category" required class="sm:col-span-4"
                    :options="collect($categories)->mapWithKeys(fn ($c) => [$c->value => $c->label()])" />
                <x-form.input name="name" label="Poin pengecekan" :value="$item->name" :placeholder="$item->category->placeholder()" required class="sm:col-span-3" />
                <x-form.input name="sort_order" type="number" min="0" label="Urutan" :value="$item->sort_order" required />
                <x-form.input name="description" label="Penjelasan untuk petugas" :value="$item->description" placeholder="Opsional" class="sm:col-span-4" />
                <x-form.toggle name="is_active" label="Tampilkan di form inspeksi" :checked="$item->is_active" class="sm:col-span-4" />
            </div>
        </x-ui.card>

        <div class="mt-5 flex justify-end gap-2">
            <x-ui.button variant="ghost" :href="route('checklist.index', ['category' => $item->category->value])">Batal</x-ui.button>
            <x-ui.button type="submit" icon="check">Simpan</x-ui.button>
        </div>
    </form>
</x-layouts.app>
