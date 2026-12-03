@php $editing = $light->exists; @endphp

<x-layouts.app :title="$editing ? 'Ubah '.$light->code : 'Tambah lampu'">
    <x-ui.page-header :title="$editing ? 'Ubah '.$light->code : 'Tambah Lampu Emergency / Exit Sign'"
        :subtitle="$editing ? 'Perbarui data lampu.' : 'Catat identitas dan lokasi lampu.'"
        :back="$editing ? route('lights.show', $light) : route('lights.index')"
        :breadcrumbs="['Lampu Darurat' => route('lights.index'), $editing ? 'Ubah' : 'Tambah']" />

    <form method="POST" action="{{ $editing ? route('lights.update', $light) : route('lights.store') }}" class="max-w-3xl"
        @unless ($editing) data-light-form data-code-suggestions='@json($suggestedCodes)' @endunless>
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-ui.card>
            <x-ui.section title="Jenis lampu" description="Jenis menentukan poin checklist yang muncul saat pengecekan.">
                @foreach ($types as $type)
                    <x-form.radio-card name="type" :value="$type->value" :tone="$type->tone()" :icon="$type->icon()" :title="$type->label()"
                        :description="$type === \App\Enums\LightType::Emergency ? 'Lampu penerangan darurat saat listrik padam' : 'Penunjuk arah jalur keluar / evakuasi'"
                        :checked="old('type', $light->type?->value) === $type->value" />
                @endforeach
                @error('type')<p class="text-sm text-rose-600 sm:col-span-2">{{ $message }}</p>@enderror
            </x-ui.section>

            <x-ui.section title="Identitas" description="Kode harus unik agar setiap lampu mudah dikenali di lapangan.">
                <x-form.input name="code" label="Kode lampu" :value="$light->code" placeholder="EL-001" required data-code-input />
                <x-form.input name="brand" label="Merek" :value="$light->brand" placeholder="Opsional" />
                <x-form.input name="serial_number" label="Nomor seri" :value="$light->serial_number" placeholder="Opsional" />
                <x-form.input name="installed_at" type="date" label="Tanggal pemasangan" :value="$light->installed_at?->format('Y-m-d')" />
            </x-ui.section>

            <x-ui.section title="Lokasi" description="Memakai master data lokasi yang sama dengan APAR dan Hydrant.">
                <x-form.select name="location_id" label="Lokasi" :value="$light->location_id" placeholder="Pilih lokasi"
                    class="sm:col-span-2" :options="$locations->mapWithKeys(fn ($location) => [$location->id => $location->label()])" />
            </x-ui.section>

            <x-ui.section title="Status & catatan">
                <x-form.toggle name="is_active" label="Lampu aktif" description="Matikan jika unit sudah dibongkar. Riwayat tetap tersimpan." :checked="$light->is_active" class="sm:col-span-2" />
                <x-form.textarea name="notes" label="Catatan" :value="$light->notes" placeholder="Opsional" class="sm:col-span-2" />
            </x-ui.section>
        </x-ui.card>

        <div class="mt-5 flex justify-end gap-2">
            <x-ui.button variant="ghost" :href="$editing ? route('lights.show', $light) : route('lights.index')">Batal</x-ui.button>
            <x-ui.button type="submit" icon="check">{{ $editing ? 'Simpan perubahan' : 'Simpan lampu' }}</x-ui.button>
        </div>
    </form>
</x-layouts.app>
