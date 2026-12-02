@php $e = $extinguisher; @endphp

<x-layouts.app :title="'Inspeksi '.$e->code">
    <x-ui.page-header :title="'Inspeksi '.$e->code" :subtitle="$e->location?->label()" :back="route('extinguishers.show', $e)"
        :breadcrumbs="['Daftar APAR' => route('extinguishers.index'), $e->code => route('extinguishers.show', $e), 'Inspeksi']" />

    <form method="POST" action="{{ route('inspections.store', $e) }}" enctype="multipart/form-data" data-inspection-form class="mx-auto max-w-3xl space-y-5">
        @csrf
        <input type="hidden" name="latitude">
        <input type="hidden" name="longitude">

        <div class="flex items-center gap-4 rounded-2xl bg-white p-4 shadow-card ring-1 ring-slate-200/70">
            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600"><x-icon name="fire-extinguisher" class="size-6" /></span>
            <div class="min-w-0 flex-1">
                <p class="font-bold text-slate-900">{{ $e->type->name }} · {{ $e->capacity_kg }} kg</p>
                <p class="text-sm text-slate-500">Kadaluarsa {{ $e->expires_at->translatedFormat('d M Y') }}
                    @if ($e->latestInspection) · terakhir dicek {{ $e->latestInspection->inspected_at->diffForHumans() }} @endif
                </p>
            </div>
            <div class="hidden sm:block"><x-apar.status :extinguisher="$e" /></div>
        </div>

        @if ($e->expiry_status !== \App\Enums\ExpiryStatus::Safe)
            <div class="flex gap-3 rounded-2xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200">
                <x-icon name="calendar-clock" class="mt-0.5 text-amber-600" />
                <p><span class="font-bold">{{ $e->expiry_status->label() }}.</span> Laporkan ke admin supaya dijadwalkan refill.</p>
            </div>
        @endif

        <x-ui.card title="Checklist pengecekan" icon="list-checks" :padding="false">
            <x-slot:actions>
                <span class="text-xs font-semibold text-slate-500"><span data-checklist-progress>0/{{ $items->count() }}</span> terisi</span>
            </x-slot:actions>

            <div class="flex items-center justify-between gap-3 bg-slate-50/70 px-5 py-3">
                <p class="text-xs text-slate-500">Pilih hasil untuk tiap poin. Kalau semua normal, pakai tombol ini:</p>
                <button type="button" data-mark-all-ok class="shrink-0 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-100">
                    Semua sesuai
                </button>
            </div>

            <ol class="divide-y divide-slate-100">
                @foreach ($items as $item)
                    @php $field = "results.{$item->id}"; @endphp
                    <li data-check-group class="px-5 py-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-800"><span class="mr-1 text-slate-400">{{ $loop->iteration }}.</span> {{ $item->name }}</p>
                                @if ($item->description)
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $item->description }}</p>
                                @endif
                                @error("$field.result")
                                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="grid shrink-0 grid-cols-3 gap-1 rounded-xl bg-slate-100 p-1">
                                @foreach ($results as $result)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="results[{{ $item->id }}][result]" value="{{ $result->value }}" class="peer sr-only"
                                            @checked(old("$field.result") === $result->value)>
                                        <span @class([
                                            'block rounded-lg px-3 py-2 text-center text-xs font-bold text-slate-500 transition peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500',
                                            'peer-checked:bg-emerald-500 peer-checked:text-white' => $result === \App\Enums\CheckResult::Ok,
                                            'peer-checked:bg-rose-500 peer-checked:text-white' => $result === \App\Enums\CheckResult::NotOk,
                                            'peer-checked:bg-white peer-checked:text-slate-700 peer-checked:shadow' => $result === \App\Enums\CheckResult::NotApplicable,
                                        ])>{{ $result->label() }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <input type="text" name="results[{{ $item->id }}][notes]" value="{{ old("$field.notes") }}" data-check-note hidden
                            placeholder="Apa masalahnya? (opsional)"
                            class="mt-3 block h-10 w-full rounded-xl border-0 bg-rose-50/60 px-3.5 text-sm ring-1 ring-inset ring-rose-200 placeholder:text-rose-300 focus:ring-2 focus:ring-rose-400">
                    </li>
                @endforeach
            </ol>
        </x-ui.card>

        <x-ui.card title="Kesimpulan kondisi" icon="shield-check">
            <div class="grid gap-3 sm:grid-cols-3">
                @foreach ($conditions as $condition)
                    <x-form.radio-card name="condition" :value="$condition->value" :tone="$condition->tone()" :icon="$condition->icon()"
                        :title="$condition->label()" :description="$condition->hint()" :checked="old('condition') === $condition->value" />
                @endforeach
            </div>
            @error('condition')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
            <p data-condition-hint hidden class="mt-3 flex items-center gap-2 rounded-xl bg-amber-50 px-3 py-2 text-xs font-medium text-amber-800">
                <x-icon name="triangle-alert" class="size-4" /> Ada poin yang tidak sesuai. Yakin kondisinya "Baik"?
            </p>

            <x-form.textarea name="notes" label="Catatan" class="mt-5" rows="3"
                placeholder="Wajib diisi kalau kondisi tidak baik. Contoh: jarum manometer di area merah." />
        </x-ui.card>

        <x-ui.card title="Foto (opsional)" icon="camera">
            <div data-photo-input>
                <div data-photo-preview class="grid grid-cols-4 gap-2 empty:hidden"></div>
                <label data-photo-add class="mt-2 flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-slate-200 px-4 py-6 text-center hover:border-brand-300 hover:bg-brand-50/40">
                    <x-icon name="camera" class="size-6 text-brand-500" />
                    <span class="text-sm font-semibold text-slate-700">Ambil atau pilih foto</span>
                    <span class="text-xs text-slate-500">Maks. 4 foto, otomatis dikecilkan sebelum diunggah</span>
                    <input type="file" name="photos[]" accept="image/*" capture="environment" multiple data-max="4" class="sr-only">
                </label>
            </div>
            @error('photos')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            @error('photos.*')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </x-ui.card>

        <div class="sticky bottom-20 z-20 flex gap-2 rounded-2xl bg-white/90 p-3 shadow-lg ring-1 ring-slate-200 backdrop-blur lg:bottom-4">
            <x-ui.button variant="ghost" :href="route('extinguishers.show', $e)">Batal</x-ui.button>
            <x-ui.button type="submit" size="lg" icon="check" class="flex-1">Simpan hasil cek</x-ui.button>
        </div>
    </form>
</x-layouts.app>
