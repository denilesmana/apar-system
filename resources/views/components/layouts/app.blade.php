@props(['title' => null])

@php
    $user = auth()->user();
    $is = fn (string ...$patterns) => request()->routeIs(...$patterns);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="min-h-dvh">
    <div data-sidebar-backdrop hidden class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-sm lg:hidden"></div>

    <aside data-sidebar data-open="false"
        class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-slate-200/80 bg-white transition-transform duration-200 data-[open=true]:translate-x-0 lg:w-64 lg:translate-x-0">
        <div class="flex h-16 items-center justify-between gap-3 border-b border-slate-100 px-5">
            @include('partials.brand')
            <button type="button" data-sidebar-toggle class="grid size-9 place-items-center rounded-lg text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Tutup menu">
                <x-icon name="x" />
            </button>
        </div>

        <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5 scrollbar-thin">
            <div class="space-y-1">
                <p class="px-3 pb-1 text-[11px] font-bold uppercase tracking-widest text-slate-400">Menu utama</p>
                <x-nav.link :href="route('dashboard')" icon="layout-dashboard" :active="$is('dashboard')">Dashboard</x-nav.link>
                <x-nav.link :href="route('scan.index')" icon="scan-qr-code" :active="$is('scan.*')">Scan QR</x-nav.link>
                <x-nav.link :href="route('extinguishers.index')" icon="fire-extinguisher" :active="$is('extinguishers.*', 'maintenances.*')" :badge="$attentionCount ?: null">Daftar APAR</x-nav.link>
                <x-nav.link :href="route('hydrants.index')" icon="map-pin" :active="$is('hydrants.*')">Daftar Hydrant</x-nav.link>
                <x-nav.link :href="route('lights.index')" icon="lightbulb" :active="$is('lights.*')">Lampu Darurat</x-nav.link>
                <x-nav.link :href="route('layouts.index')" icon="map" :active="$is('layouts.*')">Denah Layout</x-nav.link>
                <x-nav.link :href="route('inspections.index')" icon="clipboard-check" :active="$is('inspections.*')">Riwayat Inspeksi</x-nav.link>
            </div>

            @can('manage')
                <div class="space-y-1">
                    <p class="px-3 pb-1 text-[11px] font-bold uppercase tracking-widest text-slate-400">Master data</p>
                    <x-nav.link :href="route('locations.index')" icon="map-pin" :active="$is('locations.*')">Lokasi</x-nav.link>
                    <x-nav.link :href="route('types.index')" icon="layers" :active="$is('types.*')">Jenis APAR</x-nav.link>
                    <x-nav.link :href="route('checklist.index')" icon="list-checks" :active="$is('checklist.*')">Checklist</x-nav.link>
                    <x-nav.link :href="route('users.index')" icon="users" :active="$is('users.*')">Pengguna</x-nav.link>
                </div>
            @endcan
        </nav>

        <div class="border-t border-slate-100 p-3">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl p-2 hover:bg-slate-50">
                <x-ui.avatar :user="$user" />
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-bold text-slate-900">{{ $user->name }}</span>
                    <span class="flex items-center gap-1 text-xs text-slate-500">
                        <x-icon name="shield-check" class="size-3.5 text-emerald-500" /> {{ $user->role->label() }}
                    </span>
                </span>
                <x-icon name="settings" class="size-4 text-slate-400" />
            </a>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/85 backdrop-blur-md">
            <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
                <button type="button" data-sidebar-toggle class="grid size-10 place-items-center rounded-xl text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50 lg:hidden" aria-label="Buka menu">
                    <x-icon name="menu" />
                </button>

                <form action="{{ route('extinguishers.index') }}" class="relative min-w-0 flex-1 sm:max-w-md">
                    <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                    <input type="search" name="q" value="{{ request()->routeIs('extinguishers.index') ? request('q') : '' }}" data-global-search
                        placeholder="Cari APAR atau lokasi…"
                        class="h-10 w-full rounded-xl border-0 bg-slate-100/80 pl-10 pr-16 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-brand-500">
                    <kbd class="pointer-events-none absolute right-3 top-1/2 hidden -translate-y-1/2 rounded-md bg-white px-1.5 py-0.5 font-sans text-[11px] font-semibold text-slate-500 ring-1 ring-slate-200 sm:block">Ctrl K</kbd>
                </form>

                <div class="ml-auto flex items-center gap-2">
                    <div class="hidden sm:block"><x-ui.button :href="route('scan.index')" icon="scan-qr-code">Scan QR</x-ui.button></div>

                    <a href="{{ route('extinguishers.index', ['expiry' => 'segera']) }}" class="relative grid size-10 place-items-center rounded-xl text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50" aria-label="APAR perlu perhatian">
                        <x-icon name="bell" class="size-[18px]" />
                        @if ($attentionCount)
                            <span class="absolute right-2 top-2 size-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
                        @endif
                    </a>

                    <details class="group relative">
                        <summary class="flex cursor-pointer list-none items-center gap-2 rounded-xl p-1 ring-1 ring-slate-200 hover:bg-slate-50 sm:pr-2.5 [&::-webkit-details-marker]:hidden">
                            <x-ui.avatar :user="$user" size="sm" />
                            <span class="hidden text-left leading-tight sm:block">
                                <span class="block text-xs font-bold text-slate-900">{{ \Illuminate\Support\Str::limit($user->name, 18) }}</span>
                                <span class="block text-[11px] text-slate-500">{{ $user->role->label() }}</span>
                            </span>
                            <x-icon name="chevron-down" class="hidden size-4 text-slate-400 transition group-open:rotate-180 sm:block" />
                        </summary>
                        <div class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl bg-white p-1.5 shadow-xl ring-1 ring-slate-200">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                                <x-icon name="circle-user-round" class="size-4 text-slate-400" /> Profil & password
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50">
                                    <x-icon name="log-out" class="size-4" /> Keluar
                                </button>
                            </form>
                        </div>
                    </details>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 pb-28 pt-6 sm:px-6 lg:px-8 lg:pb-12 lg:pt-8">
            {{ $slot }}
        </main>
    </div>

    <nav class="safe-bottom fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white/95 backdrop-blur-md lg:hidden" aria-label="Navigasi bawah">
        <div class="mx-auto flex max-w-md items-end px-2">
            <x-nav.bottom-link :href="route('dashboard')" icon="layout-dashboard" :active="$is('dashboard')">Beranda</x-nav.bottom-link>
            <x-nav.bottom-link :href="route('extinguishers.index')" icon="fire-extinguisher" :active="$is('extinguishers.*')">APAR</x-nav.bottom-link>
            <a href="{{ route('scan.index') }}" class="-mt-6 flex flex-1 flex-col items-center gap-1 pb-2 text-[11px] font-semibold text-brand-700">
                <span class="grid size-14 place-items-center rounded-2xl bg-brand-600 text-white shadow-float ring-4 ring-white">
                    <x-icon name="scan-qr-code" class="size-6" />
                </span>
                Scan
            </a>
            <x-nav.bottom-link :href="route('inspections.index')" icon="history" :active="$is('inspections.*')">Riwayat</x-nav.bottom-link>
            <x-nav.bottom-link :href="route('profile.edit')" icon="circle-user-round" :active="$is('profile.*')">Akun</x-nav.bottom-link>
        </div>
    </nav>

    <x-ui.flash />
</body>
</html>
