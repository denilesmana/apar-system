@php $editing = $type->exists; @endphp

<x-layouts.app :title="$editing ? 'Ubah jenis' : 'Tambah jenis'">
    <x-ui.page-header :title="$editing ? 'Ubah jenis APAR' : 'Tambah jenis APAR'" :back="route('types.index')" :breadcrumbs="['Jenis APAR' => route('types.index'), $editing ? 'Ubah' : 'Tambah']" />

    <form method="POST" action="{{ $editing ? route('types.update', $type) : route('types.store') }}" class="max-w-2xl">
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-ui.card>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input name="name" label="Nama jenis" :value="$type->name" placeholder="Dry Powder ABC" required />
                <x-form.input name="fire_classes" label="Kelas kebakaran" :value="$type->fire_classes" placeholder="A, B, C" />
                <x-form.input name="description" label="Keterangan" :value="$type->description" class="sm:col-span-2" />
            </div>
        </x-ui.card>

        <div class="mt-5 flex justify-end gap-2">
            <x-ui.button variant="ghost" :href="route('types.index')">Batal</x-ui.button>
            <x-ui.button type="submit" icon="check">Simpan</x-ui.button>
        </div>
    </form>
</x-layouts.app>
