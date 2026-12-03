<x-layouts.app :title="$light->code">
    <x-ui.page-header :title="$light->code" :subtitle="$light->location?->label() ?? 'Belum ada lokasi'" :back="route('lights.index')"
        :breadcrumbs="['Lampu Darurat' => route('lights.index'), $light->code]">
        <x-slot:badges>
            <x-light.type :type="$light->type" />
            @unless ($light->is_active)
                <x-ui.badge tone="slate">Nonaktif</x-ui.badge>
            @endunless
        </x-slot:badges>
        <x-slot:actions>
            @can('manage')
                <x-ui.button variant="secondary" :href="route('lights.edit', $light)" icon="pencil">Ubah</x-ui.button>
            @endcan
            @can('inspect')
                @if ($light->is_active)
                    <x-ui.button :href="route('lights.inspections.create', $light)" icon="clipboard-check">Mulai pengecekan</x-ui.button>
                @endif
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="min-w-0 space-y-6 lg:col-span-2">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-200/70">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kondisi terakhir</p>
                    <div class="mt-3"><x-light.status :light="$light" /></div>
                    <p class="mt-2 text-xs text-slate-500">{{ $light->last_inspected_at ? 'Dicek '.$light->last_inspected_at->diffForHumans() : 'Belum pernah dicek' }}</p>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-200/70">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pengecekan bulan ini</p>
                    <p class="mt-3 text-lg font-extrabold {{ $light->isInspectedThisMonth() ? 'text-emerald-600' : 'text-slate-900' }}">
                        {{ $light->isInspectedThisMonth() ? 'Sudah dicek' : 'Belum dicek' }}
                    </p>
                    <p class="text-xs text-slate-500">{{ $light->inspections->count() }} catatan terakhir</p>
                </div>
            </div>

            <x-ui.card title="Informasi lampu" icon="info">
                <dl class="grid grid-cols-2 gap-x-6 gap-y-5 sm:grid-cols-3">
                    <x-ui.detail label="Jenis">{{ $light->type->label() }}</x-ui.detail>
                    <x-ui.detail label="Merek">{{ $light->brand }}</x-ui.detail>
                    <x-ui.detail label="No. seri">{{ $light->serial_number }}</x-ui.detail>
                    <x-ui.detail label="Tanggal pemasangan">{{ $light->installed_at?->translatedFormat('d M Y') }}</x-ui.detail>
                    <x-ui.detail label="Gedung">{{ $light->location?->building }}</x-ui.detail>
                    <x-ui.detail label="Lantai">{{ $light->location?->floor }}</x-ui.detail>
                    <x-ui.detail label="Area">{{ $light->location?->area }}</x-ui.detail>
                    @if ($light->notes)
                        <x-ui.detail label="Catatan" class="col-span-full">{{ $light->notes }}</x-ui.detail>
                    @endif
                </dl>
            </x-ui.card>

            <x-ui.card title="Riwayat pengecekan" icon="clipboard-check" :padding="false">
                <x-slot:actions>
                    <a href="{{ route('inspections.index', ['q' => $light->code, 'subject' => $light->type->value]) }}" class="font-semibold text-brand-600 hover:text-brand-700">Semua</a>
                </x-slot:actions>
                @forelse ($light->inspections as $inspection)
                    <a href="{{ route('inspections.show', $inspection) }}" class="flex items-center gap-3 border-t border-slate-100 px-5 py-3.5 first:border-0 hover:bg-slate-50">
                        <x-ui.avatar :user="$inspection->inspector" size="sm" />
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-800">{{ $inspection->inspected_at->translatedFormat('d M Y, H:i') }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $inspection->inspector->name }}{{ $inspection->notes ? ' · '.$inspection->notes : '' }}</p>
                        </div>
                        <x-ui.badge :tone="$inspection->condition->tone()" dot>{{ $inspection->condition->label() }}</x-ui.badge>
                    </a>
                @empty
                    <x-ui.empty-state icon="clipboard-check" title="Belum ada pengecekan" description="Hasil pengecekan petugas untuk lampu ini akan muncul di sini." />
                @endforelse
            </x-ui.card>
        </div>

        <div class="space-y-6">
            <x-ui.card title="Cara pengecekan" icon="info">
                <ol class="list-decimal space-y-2 pl-4 text-sm text-slate-600">
                    @if ($light->type === \App\Enums\LightType::ExitSign)
                        <li>Pastikan tulisan EXIT dan panah terlihat jelas dari ujung lorong.</li>
                        <li>Cek arah panah sudah sesuai jalur evakuasi.</li>
                    @else
                        <li>Tekan tombol test, lampu harus langsung menyala.</li>
                        <li>Pastikan indikator pengisian baterai menyala saat listrik normal.</li>
                    @endif
                    <li>Matikan MCB atau cabut steker beberapa menit. Lampu harus tetap menyala.</li>
                    @can('inspect')
                        <li>Catat hasilnya lewat tombol <span class="font-semibold">Mulai pengecekan</span>.</li>
                    @endcan
                </ol>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
