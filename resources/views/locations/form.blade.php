@php $editing = $location->exists; @endphp

<x-layouts.app :title="$editing ? 'Ubah lokasi' : 'Tambah lokasi'">
    <x-ui.page-header :title="$editing ? 'Ubah lokasi' : 'Tambah lokasi'" :back="route('locations.index')" :breadcrumbs="['Lokasi' => route('locations.index'), $editing ? 'Ubah' : 'Tambah']" />

    <form method="POST" action="{{ $editing ? route('locations.update', $location) : route('locations.store') }}" class="max-w-2xl">
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-ui.card>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input name="building" label="Gedung" :value="$location->building" placeholder="Gedung A" required />
                <x-form.input name="floor" label="Lantai" :value="$location->floor" placeholder="2" />
                <x-form.input name="area" label="Area" :value="$location->area" placeholder="Lorong dekat tangga darurat" required class="sm:col-span-2" />
                <x-form.textarea name="notes" label="Catatan" :value="$location->notes" rows="2" class="sm:col-span-2" />
            </div>
        </x-ui.card>

        <div class="mt-5 flex justify-end gap-2">
            <x-ui.button variant="ghost" :href="route('locations.index')">Batal</x-ui.button>
            <x-ui.button type="submit" icon="check">Simpan</x-ui.button>
        </div>
    </form>
</x-layouts.app>
