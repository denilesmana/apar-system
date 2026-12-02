<x-layouts.app title="Scan QR">
    <x-ui.page-header title="Scan QR" subtitle="Arahkan kamera ke stiker QR yang tertempel di tabung APAR." :breadcrumbs="['Scan QR']" />

    <div class="mx-auto grid max-w-4xl gap-6 lg:grid-cols-5">
        <div data-scanner class="lg:col-span-3">
            <div class="relative aspect-square overflow-hidden rounded-3xl bg-slate-900 shadow-xl sm:aspect-[4/3]">
                <video class="size-full object-cover" playsinline muted></video>
                <div class="pointer-events-none absolute inset-0 grid place-items-center">
                    <div class="size-56 rounded-3xl border-2 border-white/40"></div>
                </div>
                <button type="button" data-scanner-start hidden
                    class="absolute inset-0 m-auto flex h-12 w-fit items-center gap-2 rounded-xl bg-white px-5 text-sm font-bold text-slate-900">
                    <x-icon name="camera" class="size-4" /> Nyalakan kamera
                </button>
            </div>
            <p data-scanner-status class="mt-3 text-center text-sm text-slate-500" aria-live="polite">Menyiapkan kamera…</p>
        </div>

        <div class="space-y-4 lg:col-span-2">
            <x-ui.card title="Ketik kode manual" icon="keyboard">
                <p class="mb-4 text-sm text-slate-500">QR rusak atau kamera tidak bisa dibuka? Ketik kode yang tercetak di bawah QR.</p>
                <form method="POST" action="{{ route('scan.lookup') }}" class="space-y-3">
                    @csrf
                    <x-form.input name="code" placeholder="APAR-001" autocapitalize="characters" required />
                    <x-ui.button type="submit" class="w-full" icon="search">Cari APAR</x-ui.button>
                </form>
            </x-ui.card>

            <div class="rounded-2xl bg-brand-50 p-5 text-sm text-brand-900">
                <p class="flex items-center gap-2 font-bold"><x-icon name="info" class="size-4" /> Tips</p>
                <p class="mt-1.5 text-brand-800/80">Kamera HP bawaan juga bisa langsung scan stiker QR. Halaman ini berguna kalau ingin scan beberapa APAR berturut-turut.</p>
            </div>
        </div>
    </div>
</x-layouts.app>
