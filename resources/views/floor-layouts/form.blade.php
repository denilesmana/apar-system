@php $editing = $layout->exists; @endphp

<x-layouts.app :title="$editing ? 'Ubah denah' : 'Unggah denah'">
    <x-ui.page-header :title="$editing ? 'Ubah denah' : 'Unggah denah layout'"
        subtitle="Gambar denah penempatan APAR dan Hydrant. Format JPG, PNG, atau WEBP, maksimal 10 MB."
        :back="$editing ? route('layouts.show', $layout) : route('layouts.index')"
        :breadcrumbs="['Denah Layout' => route('layouts.index'), $editing ? 'Ubah' : 'Unggah']" />

    <form method="POST" action="{{ $editing ? route('layouts.update', $layout) : route('layouts.store') }}" enctype="multipart/form-data" class="max-w-3xl">
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-ui.card>
            <x-ui.section title="Gambar denah" :description="$editing ? 'Kosongkan jika tidak ingin mengganti gambar.' : 'Foto atau hasil scan denah yang sudah diberi tanda titik APAR & Hydrant.'">
                <div data-image-preview class="sm:col-span-2">
                    <label class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-slate-200 px-4 py-6 text-center hover:border-brand-300 hover:bg-brand-50/40">
                        <img data-image-preview-img src="{{ $editing ? $layout->imageUrl() : '' }}" alt="" @class(['max-h-64 rounded-xl object-contain', 'hidden' => ! $editing])>
                        <x-icon name="upload" class="size-6 text-brand-500" />
                        <span class="text-sm font-semibold text-slate-700" data-image-preview-label>{{ $editing ? 'Pilih gambar baru' : 'Pilih gambar denah' }}</span>
                        <span class="text-xs text-slate-500">JPG, PNG, atau WEBP · maks. 10 MB</span>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="sr-only" @required(! $editing)>
                    </label>
                    @error('image')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            </x-ui.section>

            <x-ui.section title="Informasi" description="Gedung dan lantai dipakai untuk mengelompokkan denah.">
                <x-form.input name="title" label="Judul" :value="$layout->title" placeholder="Denah APAR & Hydrant Gedung A Lt. 1" required class="sm:col-span-2" />
                <x-form.input name="building" label="Gedung" :value="$layout->building" placeholder="Gedung A" list="building-options" />
                <x-form.input name="floor" label="Lantai" :value="$layout->floor" placeholder="1" />
                <x-form.textarea name="description" label="Keterangan" :value="$layout->description" placeholder="Opsional, misal: revisi setelah penambahan APAR di area produksi." class="sm:col-span-2" />
                <datalist id="building-options">
                    @foreach ($buildings as $b)
                        <option value="{{ $b }}"></option>
                    @endforeach
                </datalist>
            </x-ui.section>
        </x-ui.card>

        <div class="mt-5 flex justify-end gap-2">
            <x-ui.button variant="ghost" :href="$editing ? route('layouts.show', $layout) : route('layouts.index')">Batal</x-ui.button>
            <x-ui.button type="submit" icon="check">{{ $editing ? 'Simpan perubahan' : 'Unggah denah' }}</x-ui.button>
        </div>
    </form>
</x-layouts.app>
