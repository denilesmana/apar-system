@php
    $e = $extinguisher;
    $editing = $e->exists;
@endphp

<x-layouts.app :title="$editing ? 'Ubah '.$e->code : 'Tambah APAR'">
    <x-ui.page-header :title="$editing ? 'Ubah '.$e->code : 'Tambah APAR'"
        :subtitle="$editing ? 'Perbarui data tabung. Riwayat inspeksi tidak akan berubah.' : 'QR code dibuat otomatis setelah data disimpan.'"
        :back="$editing ? route('extinguishers.show', $e) : route('extinguishers.index')"
        :breadcrumbs="['Daftar APAR' => route('extinguishers.index'), $editing ? 'Ubah' : 'Tambah']" />

    <form method="POST" action="{{ $editing ? route('extinguishers.update', $e) : route('extinguishers.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-ui.card>
            <x-ui.section title="Identitas tabung" description="Kode dicetak di bawah QR, jadi buat yang mudah dibaca.">
                <x-form.input name="code" label="Kode APAR" :value="$e->code" placeholder="APAR-001" required />
                <x-form.select name="extinguisher_type_id" label="Jenis" :value="$e->extinguisher_type_id" placeholder="Pilih jenis" :options="$types->mapWithKeys(fn ($t) => [$t->id => $t->name.($t->fire_classes ? ' (Kelas '.$t->fire_classes.')' : '')])" required />
                <x-form.input name="capacity_kg" type="number" step="0.1" min="0" label="Kapasitas (kg)" :value="$e->capacity_kg" placeholder="6" required inputmode="decimal" />
                <x-form.input name="brand" label="Merk" :value="$e->brand" placeholder="Contoh: Yamato" />
                <x-form.input name="serial_number" label="No. seri" :value="$e->serial_number" class="sm:col-span-2" />
            </x-ui.section>

            <x-ui.section title="Lokasi" description="Tempat tabung dipasang. Belum ada di daftar? Tambahkan dulu di menu Lokasi.">
                <x-form.select name="location_id" label="Lokasi" :value="$e->location_id" placeholder="Pilih lokasi" class="sm:col-span-2"
                    :options="$locations->mapWithKeys(fn ($l) => [$l->id => $l->label()])" />
            </x-ui.section>

            <x-ui.section title="Tanggal penting" description="Tanggal kadaluarsa dipakai untuk pengingat otomatis 30 hari sebelumnya.">
                <x-form.input name="expires_at" id="expires_at" type="date" label="Tanggal kadaluarsa" :value="$e->expires_at?->format('Y-m-d')" required />
                <div class="flex items-end gap-2">
                    @foreach ([1 => '+1 th', 2 => '+2 th', 5 => '+5 th'] as $years => $label)
                        <button type="button" data-add-years="{{ $years }}" data-target="expires_at" data-from="last_refilled_at"
                            class="h-11 flex-1 rounded-xl bg-brand-50 text-sm font-semibold text-brand-700 hover:bg-brand-100">{{ $label }}</button>
                    @endforeach
                </div>
                <x-form.input name="last_refilled_at" id="last_refilled_at" type="date" label="Refill terakhir" :value="$e->last_refilled_at?->format('Y-m-d')" hint="Tombol +1 th dihitung dari tanggal ini." />
                <x-form.input name="manufactured_at" type="date" label="Tanggal produksi" :value="$e->manufactured_at?->format('Y-m-d')" />
            </x-ui.section>

            <x-ui.section title="Status & catatan">
                <x-form.toggle name="is_active" label="APAR aktif" description="Matikan jika tabung sudah ditarik atau dibuang. Riwayatnya tetap tersimpan." :checked="$e->is_active" class="sm:col-span-2" />
                <x-form.textarea name="notes" label="Catatan" :value="$e->notes" placeholder="Opsional" class="sm:col-span-2" />
            </x-ui.section>
        </x-ui.card>

        <div class="sticky bottom-20 z-20 mt-6 flex justify-end gap-2 rounded-2xl bg-white/90 p-3 shadow-lg ring-1 ring-slate-200 backdrop-blur lg:static lg:bg-transparent lg:p-0 lg:shadow-none lg:ring-0">
            <x-ui.button variant="ghost" :href="$editing ? route('extinguishers.show', $e) : route('extinguishers.index')">Batal</x-ui.button>
            <x-ui.button type="submit" icon="check">{{ $editing ? 'Simpan perubahan' : 'Simpan APAR' }}</x-ui.button>
        </div>
    </form>
</x-layouts.app>
