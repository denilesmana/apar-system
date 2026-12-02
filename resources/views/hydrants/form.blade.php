@php $editing = $hydrant->exists; @endphp

<x-layouts.app :title="$editing ? 'Ubah '.$hydrant->code : 'Tambah Hydrant'">
    <x-ui.page-header :title="$editing ? 'Ubah '.$hydrant->code : 'Tambah Hydrant'"
        :subtitle="$editing ? 'Perbarui data Hydrant.' : 'Catat identitas dan lokasi Hydrant.'"
        :back="route('hydrants.index')"
        :breadcrumbs="['Daftar Hydrant' => route('hydrants.index'), $editing ? 'Ubah' : 'Tambah']" />

    <form method="POST" action="{{ $editing ? route('hydrants.update', $hydrant) : route('hydrants.store') }}" class="max-w-3xl">
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-ui.card>
            <x-ui.section title="Identitas Hydrant" description="Kode harus unik agar setiap unit mudah dikenali.">
                <x-form.input name="code" label="Kode Hydrant" :value="$hydrant->code" placeholder="HYD-001" required />
                <x-form.input name="brand" label="Merek" :value="$hydrant->brand" placeholder="Opsional" />
                <x-form.input name="serial_number" label="Nomor seri" :value="$hydrant->serial_number" placeholder="Opsional" />
                <x-form.input name="installed_at" type="date" label="Tanggal pemasangan" :value="$hydrant->installed_at?->format('Y-m-d')" />
            </x-ui.section>

            <x-ui.section title="Lokasi" description="Lokasi menggunakan master data lokasi yang sama dengan APAR.">
                <x-form.select name="location_id" label="Lokasi" :value="$hydrant->location_id" placeholder="Pilih lokasi"
                    class="sm:col-span-2" :options="$locations->mapWithKeys(fn ($location) => [$location->id => $location->label()])" />
            </x-ui.section>

            <x-ui.section title="Status & catatan">
                <x-form.toggle name="is_active" label="Hydrant aktif" description="Matikan jika unit sudah tidak digunakan. Data tetap tersimpan." :checked="$hydrant->is_active" class="sm:col-span-2" />
                <x-form.textarea name="notes" label="Catatan" :value="$hydrant->notes" placeholder="Opsional" class="sm:col-span-2" />
            </x-ui.section>
        </x-ui.card>

        <div class="mt-5 flex justify-end gap-2">
            <x-ui.button variant="ghost" :href="route('hydrants.index')">Batal</x-ui.button>
            <x-ui.button type="submit" icon="check">{{ $editing ? 'Simpan perubahan' : 'Simpan Hydrant' }}</x-ui.button>
        </div>
    </form>
</x-layouts.app>
