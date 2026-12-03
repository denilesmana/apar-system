@php
    $hour = now()->hour;
    $greeting = match (true) { $hour < 11 => 'Selamat pagi', $hour < 15 => 'Selamat siang', $hour < 18 => 'Selamat sore', default => 'Selamat malam' };
    $max = max(1, collect($monthly)->max('total'));
@endphp

<x-layouts.app title="Dashboard">
    <x-ui.page-header :title="$greeting.', '.Str::before(auth()->user()->name, ' ')" :subtitle="'Ringkasan kondisi APAR per '.now()->translatedFormat('l, d F Y').'.'">
        <x-slot:actions>
            @can('manage')
                <x-ui.button variant="secondary" :href="route('extinguishers.create')" icon="plus">Tambah APAR</x-ui.button>
            @endcan
            <x-ui.button :href="route('scan.index')" icon="scan-qr-code" class="sm:hidden">Scan QR</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-ui.stat-card label="Total APAR aktif" :value="$stats['total']" icon="fire-extinguisher" tone="brand" :href="route('extinguishers.index')" caption="Terdaftar di sistem" />
        <x-ui.stat-card label="Kondisi baik" :value="$stats['good']" icon="circle-check" tone="emerald" :href="route('extinguishers.index', ['condition' => 'baik'])" :caption="$stats['total'] ? round($stats['good'] / $stats['total'] * 100).'% dari total' : null" />
        <x-ui.stat-card label="Segera kadaluarsa" :value="$stats['expiring']" icon="calendar-clock" tone="cyan" :href="route('extinguishers.index', ['expiry' => 'segera'])" :caption="$stats['expired'].' sudah lewat'" />
        <x-ui.stat-card label="Perlu tindakan" :value="$stats['attention']" icon="triangle-alert" tone="orange" :href="route('extinguishers.index', ['condition' => 'bermasalah'])" caption="Rusak / perlu perbaikan" />
    </div>

    <div class="mt-4 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @php
            $shortcuts = array_filter([
                ['scan-qr-code', 'Scan QR', 'Mulai pengecekan', route('scan.index'), 'text-brand-600 bg-brand-50'],
                ['clipboard-check', 'Belum dicek', ($progress['total'] - $progress['done']).' APAR bulan ini', route('extinguishers.index', ['inspection' => 'belum']), 'text-brand-600 bg-brand-50'],
                Gate::allows('manage') ? ['printer', 'Cetak QR', 'Stiker untuk tabung', route('qr.print'), 'text-cyan-600 bg-cyan-50'] : null,
                ['file-spreadsheet', 'Laporan', 'Export CSV bulanan', route('inspections.index', ['month' => now()->format('Y-m')]), 'text-emerald-600 bg-emerald-50'],
            ]);
        @endphp
        @foreach ($shortcuts as [$icon, $label, $caption, $url, $color])
            <a href="{{ $url }}" class="group flex items-center gap-3 rounded-2xl bg-white p-4 shadow-card ring-1 ring-slate-200/70 transition hover:ring-brand-200">
                <span class="grid size-10 shrink-0 place-items-center rounded-xl {{ $color }}"><x-icon :name="$icon" class="size-5" /></span>
                <span class="min-w-0">
                    <span class="block text-sm font-bold text-slate-900">{{ $label }}</span>
                    <span class="block truncate text-xs text-slate-500">{{ $caption }}</span>
                </span>
                <x-icon name="chevron-right" class="ml-auto hidden size-4 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-brand-500 sm:block" />
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-ui.card title="Progres inspeksi bulan ini" icon="clipboard-check">
            <div class="flex items-center gap-5">
                <div class="relative grid size-28 shrink-0 place-items-center rounded-full"
                    style="background: conic-gradient(var(--color-brand-600) {{ $progress['percent'] * 3.6 }}deg, var(--color-slate-100) 0deg)">
                    <div class="grid size-[5.5rem] place-items-center rounded-full bg-white">
                        <span class="text-2xl font-extrabold text-slate-900">{{ $progress['percent'] }}%</span>
                    </div>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Sudah dicek</p>
                    <p class="text-2xl font-extrabold text-slate-900">{{ $progress['done'] }} <span class="text-base font-semibold text-slate-400">/ {{ $progress['total'] }}</span></p>
                    <a href="{{ route('extinguishers.index', ['inspection' => 'belum']) }}" class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-brand-600 hover:text-brand-700">
                        Lihat yang belum <x-icon name="arrow-right" class="size-3.5" />
                    </a>
                </div>
            </div>

            <div class="mt-6 space-y-3">
                <div class="flex h-2.5 overflow-hidden rounded-full bg-slate-100">
                    @foreach ($breakdown as $row)
                        @continue(! $row['total'])
                        <div @class([
                            'h-full',
                            'bg-emerald-500' => $row['tone'] === 'emerald',
                            'bg-amber-400' => $row['tone'] === 'amber',
                            'bg-rose-500' => $row['tone'] === 'rose',
                            'bg-slate-300' => $row['tone'] === 'slate',
                        ]) style="width: {{ $stats['total'] ? $row['total'] / $stats['total'] * 100 : 0 }}%"></div>
                    @endforeach
                </div>
                <ul class="grid grid-cols-2 gap-2 text-sm">
                    @foreach ($breakdown as $row)
                        <li class="flex items-center justify-between gap-2">
                            <x-ui.badge :tone="$row['tone']" dot class="!bg-transparent !px-0 !ring-0">{{ $row['label'] }}</x-ui.badge>
                            <span class="font-bold text-slate-800">{{ $row['total'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </x-ui.card>

        <x-ui.card title="Inspeksi 6 bulan terakhir" icon="history" class="lg:col-span-2">
            <x-slot:actions>
                <a href="{{ route('inspections.index') }}" class="inline-flex items-center gap-1 font-semibold text-brand-600 hover:text-brand-700">Detail <x-icon name="external-link" class="size-3.5" /></a>
            </x-slot:actions>

            <div class="flex h-56 items-end gap-3 sm:gap-6">
                @foreach ($monthly as $month)
                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-xs font-bold text-slate-700">{{ $month['total'] }}</span>
                        <div @class([
                            'w-full max-w-14 rounded-t-xl transition-all',
                            'bg-gradient-to-t from-brand-700 to-brand-500' => $month['current'],
                            'bg-brand-100 hover:bg-brand-200' => ! $month['current'],
                        ]) style="height: {{ max(4, $month['total'] / $max * 100) }}%"></div>
                        <span @class(['text-xs', 'font-bold text-brand-700' => $month['current'], 'text-slate-500' => ! $month['current']])>{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>

    <x-ui.card title="Lampu Emergency & Exit Sign" icon="lightbulb" class="mt-6">
        <x-slot:actions>
            <a href="{{ route('lights.index') }}" class="font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
        </x-slot:actions>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($lights as $row)
                @php $percent = $row['total'] ? (int) round($row['done'] / $row['total'] * 100) : 0; @endphp
                <div class="rounded-2xl bg-slate-50/70 p-4 ring-1 ring-slate-200/70">
                    <a href="{{ route('lights.index', ['type' => $row['type']->value]) }}" class="flex items-center gap-2 text-sm font-bold text-slate-900 hover:text-brand-700">
                        <x-icon :name="$row['type']->icon()" class="size-4 text-brand-600" /> {{ $row['type']->label() }}
                        <span class="ml-auto text-xs font-semibold text-slate-500">{{ $row['total'] }} unit aktif</span>
                    </a>
                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-200">
                        <div class="h-full rounded-full bg-brand-600" style="width: {{ $percent }}%"></div>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
                        <a href="{{ route('lights.index', ['type' => $row['type']->value, 'inspection' => 'belum']) }}" class="text-slate-600 hover:text-brand-700">
                            <span class="font-bold text-slate-900">{{ $row['done'] }}/{{ $row['total'] }}</span> dicek bulan ini
                        </a>
                        <a href="{{ route('lights.index', ['type' => $row['type']->value, 'condition' => 'bermasalah']) }}" @class(['hover:underline', 'font-semibold text-orange-600' => $row['attention'], 'text-slate-500' => ! $row['attention']])>
                            {{ $row['attention'] }} perlu tindakan
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </x-ui.card>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-ui.card title="Perlu perhatian" icon="triangle-alert" :padding="false">
            <x-slot:actions>
                <a href="{{ route('extinguishers.index', ['expiry' => 'segera']) }}" class="font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
            </x-slot:actions>

            @forelse ($attention as $item)
                <a href="{{ route('extinguishers.show', $item) }}" class="flex items-center gap-3 border-t border-slate-100 px-5 py-3.5 first:border-0 hover:bg-slate-50">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-orange-50 text-orange-600"><x-icon name="fire-extinguisher" class="size-5" /></span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-bold text-slate-900">{{ $item->code }}</span>
                        <span class="block truncate text-xs text-slate-500">{{ $item->location?->label() ?? 'Tanpa lokasi' }}</span>
                    </span>
                    <div class="hidden sm:block"><x-apar.status :extinguisher="$item" class="justify-end" /></div>
                    <x-apar.expiry :extinguisher="$item" class="text-right sm:hidden" />
                </a>
            @empty
                <x-ui.empty-state icon="shield-check" title="Semua aman" description="Tidak ada APAR yang rusak atau mendekati kadaluarsa." />
            @endforelse
        </x-ui.card>

        <x-ui.card title="Inspeksi terbaru" icon="clipboard-check" :padding="false">
            <x-slot:actions>
                <a href="{{ route('inspections.index') }}" class="font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
            </x-slot:actions>

            @forelse ($recent as $inspection)
                <a href="{{ route('inspections.show', $inspection) }}" class="flex items-center gap-3 border-t border-slate-100 px-5 py-3.5 first:border-0 hover:bg-slate-50">
                    <x-ui.avatar :user="$inspection->inspector" />
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm text-slate-600"><span class="font-bold text-slate-900">{{ $inspection->inspector->name }}</span> mengecek {{ $inspection->subject()->code }}</span>
                        <span class="block text-xs text-slate-500">{{ $inspection->inspected_at->diffForHumans() }} · {{ $inspection->subjectLabel() }}{{ $inspection->subject()->location ? ' · '.$inspection->subject()->location->area : '' }}</span>
                    </span>
                    <x-ui.badge :tone="$inspection->condition->tone()" dot>{{ $inspection->condition->label() }}</x-ui.badge>
                </a>
            @empty
                <x-ui.empty-state icon="clipboard-check" title="Belum ada inspeksi" description="Hasil pengecekan petugas akan muncul di sini." />
            @endforelse
        </x-ui.card>
    </div>
</x-layouts.app>
