@php $e = $extinguisher; @endphp

<x-layouts.app :title="$e->code">
    <x-ui.page-header :title="$e->code" :subtitle="$e->location?->label() ?? 'Belum ada lokasi'" :back="route('extinguishers.index')"
        :breadcrumbs="['Daftar APAR' => route('extinguishers.index'), $e->code]">
        <x-slot:badges>
            @unless ($e->is_active)
                <x-ui.badge tone="slate">Nonaktif</x-ui.badge>
            @endunless
        </x-slot:badges>
        <x-slot:actions>
            @can('manage')
                <x-ui.button variant="secondary" :href="route('extinguishers.edit', $e)" icon="pencil">Ubah</x-ui.button>
                <x-ui.button variant="secondary" :href="route('maintenances.create', $e)" icon="wrench">Catat refill</x-ui.button>
            @endcan
            @can('inspect')
                @if ($e->is_active)
                    <x-ui.button :href="route('inspections.create', $e)" icon="clipboard-check">Mulai inspeksi</x-ui.button>
                @endif
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="min-w-0 space-y-6 lg:col-span-2">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-200/70">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kondisi terakhir</p>
                    <div class="mt-3"><x-apar.status :extinguisher="$e" /></div>
                    <p class="mt-2 text-xs text-slate-500">{{ $e->last_inspected_at ? 'Dicek '.$e->last_inspected_at->diffForHumans() : 'Belum pernah dicek' }}</p>
                </div>
                <div @class([
                    'rounded-2xl p-5 shadow-card ring-1',
                    'bg-white ring-slate-200/70' => $e->expiry_status === \App\Enums\ExpiryStatus::Safe,
                    'bg-amber-50 ring-amber-200' => $e->expiry_status === \App\Enums\ExpiryStatus::Soon,
                    'bg-rose-50 ring-rose-200' => $e->expiry_status === \App\Enums\ExpiryStatus::Expired,
                ])>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kadaluarsa</p>
                    <x-apar.expiry :extinguisher="$e" class="mt-3 [&>p:first-child]:text-lg [&>p:first-child]:font-extrabold" />
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-200/70">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Refill terakhir</p>
                    <p class="mt-3 text-lg font-extrabold text-slate-900">{{ $e->last_refilled_at?->translatedFormat('d M Y') ?? '—' }}</p>
                    <p class="text-xs text-slate-500">{{ $e->maintenances->count() }} catatan perawatan</p>
                </div>
            </div>

            <x-ui.card title="Informasi APAR" icon="info">
                <dl class="grid grid-cols-2 gap-x-6 gap-y-5 sm:grid-cols-3">
                    <x-ui.detail label="Jenis">{{ $e->type->name }}</x-ui.detail>
                    <x-ui.detail label="Kelas kebakaran">{{ $e->type->fire_classes }}</x-ui.detail>
                    <x-ui.detail label="Kapasitas">{{ $e->capacity_kg }} kg</x-ui.detail>
                    <x-ui.detail label="Merk">{{ $e->brand }}</x-ui.detail>
                    <x-ui.detail label="No. seri">{{ $e->serial_number }}</x-ui.detail>
                    <x-ui.detail label="Tanggal produksi">{{ $e->manufactured_at?->translatedFormat('d M Y') }}</x-ui.detail>
                    <x-ui.detail label="Gedung">{{ $e->location?->building }}</x-ui.detail>
                    <x-ui.detail label="Lantai">{{ $e->location?->floor }}</x-ui.detail>
                    <x-ui.detail label="Area">{{ $e->location?->area }}</x-ui.detail>
                    @if ($e->notes)
                        <x-ui.detail label="Catatan" class="col-span-full">{{ $e->notes }}</x-ui.detail>
                    @endif
                </dl>
            </x-ui.card>

            <x-ui.card title="Riwayat inspeksi" icon="clipboard-check" :padding="false">
                <x-slot:actions>
                    <a href="{{ route('inspections.index', ['q' => $e->code]) }}" class="font-semibold text-brand-600 hover:text-brand-700">Semua</a>
                </x-slot:actions>
                @forelse ($e->inspections as $inspection)
                    <a href="{{ route('inspections.show', $inspection) }}" class="flex items-center gap-3 border-t border-slate-100 px-5 py-3.5 first:border-0 hover:bg-slate-50">
                        <x-ui.avatar :user="$inspection->inspector" size="sm" />
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-800">{{ $inspection->inspected_at->translatedFormat('d M Y, H:i') }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $inspection->inspector->name }}{{ $inspection->notes ? ' · '.$inspection->notes : '' }}</p>
                        </div>
                        <x-ui.badge :tone="$inspection->condition->tone()" dot>{{ $inspection->condition->label() }}</x-ui.badge>
                    </a>
                @empty
                    <x-ui.empty-state icon="clipboard-check" title="Belum ada inspeksi" description="Scan QR pada tabung untuk mulai pengecekan pertama." />
                @endforelse
            </x-ui.card>

            <x-ui.card title="Riwayat perawatan" icon="wrench" :padding="false">
                @forelse ($e->maintenances as $m)
                    <div class="flex items-start gap-3 border-t border-slate-100 px-5 py-3.5 first:border-0">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-cyan-50 text-cyan-600"><x-icon name="wrench" class="size-4" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-800">{{ $m->type->label() }} <span class="font-normal text-slate-500">· {{ $m->performed_at->translatedFormat('d M Y') }}</span></p>
                            @if ($m->new_expires_at)
                                <p class="text-xs text-slate-500">Kadaluarsa {{ $m->previous_expires_at?->translatedFormat('d M Y') }} → <span class="font-semibold text-emerald-600">{{ $m->new_expires_at->translatedFormat('d M Y') }}</span></p>
                            @endif
                            <p class="text-xs text-slate-500">{{ collect([$m->vendor, $m->notes, 'oleh '.$m->user->name])->filter()->implode(' · ') }}</p>
                        </div>
                    </div>
                @empty
                    <x-ui.empty-state icon="wrench" title="Belum ada perawatan" description="Catat refill atau servis supaya tanggal kadaluarsa selalu up to date." />
                @endforelse
            </x-ui.card>
        </div>

        <div class="space-y-6">
            <x-ui.card title="QR Code" icon="qr-code">
                <div class="mx-auto w-fit rounded-2xl bg-white p-3 ring-1 ring-slate-200">
                    <img src="{{ route('extinguishers.qr', $e) }}" alt="QR {{ $e->code }}" class="size-48">
                </div>
                <p class="mt-3 break-all text-center text-xs text-slate-500">{{ $e->scanUrl() }}</p>

                <div class="mt-4 grid grid-cols-2 gap-2">
                    <x-ui.button variant="secondary" size="sm" icon="download" :href="route('extinguishers.qr', $e)" download="qr-{{ $e->code }}.svg">Unduh</x-ui.button>
                    <x-ui.button variant="secondary" size="sm" icon="printer" :href="route('qr.print', ['ids' => [$e->id]])" target="_blank">Cetak</x-ui.button>
                    <x-ui.button variant="ghost" size="sm" icon="external-link" :href="$e->scanUrl()" class="col-span-2">Buka halaman scan</x-ui.button>
                </div>

                @can('manage')
                    <form method="POST" action="{{ route('extinguishers.token', $e) }}" class="mt-4 border-t border-slate-100 pt-4"
                        data-confirm="Buat QR baru? Stiker yang sudah tertempel tidak akan berlaku lagi.">
                        @csrf @method('PUT')
                        <button class="flex w-full items-center justify-center gap-2 text-xs font-semibold text-slate-500 hover:text-rose-600">
                            <x-icon name="refresh-cw" class="size-3.5" /> Stiker hilang/rusak? Buat QR baru
                        </button>
                    </form>
                @endcan
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
