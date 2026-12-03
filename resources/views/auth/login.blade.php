<x-layouts.guest title="Masuk" class="bg-white">
    <div class="grid min-h-dvh lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-gradient-to-br from-brand-700 via-brand-600 to-brand-500 p-12 text-white lg:flex lg:flex-col">
            <span class="absolute -right-24 -top-24 size-96 rounded-full bg-white/10"></span>
            <span class="absolute -bottom-32 -left-16 size-[28rem] rounded-full bg-white/5"></span>

            <div class="relative flex items-center gap-3">
                <span class="rounded-2xl bg-white px-3 py-2 shadow-lg"><img src="{{ asset('images/cpduck-logo.png') }}" alt="{{ config('app.company') }}" class="h-9 w-auto"></span>
                <span class="text-lg font-extrabold tracking-wide">{{ config('app.company') }}</span>
            </div>

            <div class="relative my-auto max-w-md">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-white/70">Sistem pengecekan APAR</p>
                <h1 class="mt-3 text-4xl font-extrabold leading-tight">Cek APAR cukup scan, isi, selesai.</h1>
                <p class="mt-4 text-white/80">Setiap tabung punya QR sendiri. Petugas scan, isi checklist dari HP, dan semua riwayatnya tercatat rapi untuk audit.</p>

                <ul class="mt-8 space-y-3 text-sm">
                    @foreach (['scan-qr-code' => 'Scan QR langsung dari kamera HP', 'calendar-clock' => 'Pengingat otomatis sebelum kadaluarsa', 'file-spreadsheet' => 'Laporan bulanan siap diekspor'] as $icon => $text)
                        <li class="flex items-center gap-3">
                            <span class="grid size-9 place-items-center rounded-xl bg-white/15"><x-icon :name="$icon" class="size-[18px]" /></span>
                            {{ $text }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <p class="relative text-xs text-white/60">© {{ date('Y') }} {{ config('app.company') }}</p>
        </div>

        <div class="flex flex-col justify-center px-6 py-12 sm:px-12">
            <div class="mx-auto w-full max-w-sm">
                <img src="{{ asset('images/cpduck-logo.png') }}" alt="{{ config('app.company') }}" class="mb-8 h-14 w-auto lg:hidden">

                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Selamat datang 👋</h2>
                <p class="mt-1.5 text-sm text-slate-500">Masuk untuk mulai mengecek APAR.</p>

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf
                    <x-form.input name="username" label="Username" icon="user" placeholder="Masukkan username" autocomplete="username" autocapitalize="none" autofocus required />
                    <x-form.input name="password" type="password" label="Password" icon="lock" placeholder="Masukkan password" autocomplete="current-password" required />

                    <label class="flex items-center gap-2.5 text-sm text-slate-600">
                        <input type="checkbox" name="remember" value="1" checked class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                        Tetap masuk di perangkat ini
                    </label>

                    <x-ui.button type="submit" size="lg" class="w-full">
                        Masuk <x-icon name="arrow-right" class="size-4" />
                    </x-ui.button>
                </form>

                <p class="mt-8 rounded-xl bg-slate-50 p-3 text-center text-xs text-slate-500">
                    Lupa password? Hubungi admin untuk reset akun.
                </p>
            </div>
        </div>
    </div>
</x-layouts.guest>
