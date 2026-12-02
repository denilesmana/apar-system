@php $e = $extinguisher; @endphp

<x-layouts.app :title="'Perawatan '.$e->code">
    <x-ui.page-header title="Catat perawatan" :subtitle="$e->code.' · '.($e->location?->label() ?? 'Tanpa lokasi')" :back="route('extinguishers.show', $e)"
        :breadcrumbs="['Daftar APAR' => route('extinguishers.index'), $e->code => route('extinguishers.show', $e), 'Perawatan']" />

    <form method="POST" action="{{ route('maintenances.store', $e) }}" class="mx-auto max-w-3xl space-y-5">
        @csrf

        <div class="flex items-center gap-4 rounded-2xl bg-white p-4 shadow-card ring-1 ring-slate-200/70">
            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-cyan-50 text-cyan-600"><x-icon name="calendar-clock" class="size-6" /></span>
            <div>
                <p class="text-xs text-slate-500">Kadaluarsa saat ini</p>
                <x-apar.expiry :extinguisher="$e" />
            </div>
        </div>

        <x-ui.card title="Jenis perawatan" icon="wrench">
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($types as $type)
                    <x-form.radio-card name="type" :value="$type->value" :title="$type->label()"
                        :description="$type->updatesExpiry() ? 'Tanggal kadaluarsa ikut diperbarui' : 'Tanggal kadaluarsa tetap'"
                        :checked="old('type', 'refill') === $type->value" />
                @endforeach
            </div>
            @error('type')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </x-ui.card>

        <x-ui.card title="Detail" icon="calendar">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input name="performed_at" id="performed_at" type="date" label="Tanggal pengerjaan" :value="today()->format('Y-m-d')" required />
                <div data-toggle-by="type" data-toggle-values="refill,ganti_unit,uji_hidrostatik">
                    <x-form.input name="new_expires_at" id="new_expires_at" type="date" label="Kadaluarsa baru" />
                    <div class="mt-2 flex gap-2">
                        @foreach ([1, 2, 5] as $years)
                            <button type="button" data-add-years="{{ $years }}" data-target="new_expires_at" data-from="performed_at"
                                class="flex-1 rounded-lg bg-brand-50 py-1.5 text-xs font-semibold text-brand-700 hover:bg-brand-100">+{{ $years }} tahun</button>
                        @endforeach
                    </div>
                </div>
                <x-form.input name="vendor" label="Vendor" placeholder="Contoh: CV Mitra Proteksi" />
                <x-form.textarea name="notes" label="Catatan" rows="2" class="sm:col-span-2" />
            </div>
        </x-ui.card>

        <div class="sticky bottom-20 z-20 flex justify-end gap-2 rounded-2xl bg-white/90 p-3 shadow-lg ring-1 ring-slate-200 backdrop-blur lg:bottom-4">
            <x-ui.button variant="ghost" :href="route('extinguishers.show', $e)">Batal</x-ui.button>
            <x-ui.button type="submit" icon="check">Simpan perawatan</x-ui.button>
        </div>
    </form>
</x-layouts.app>
