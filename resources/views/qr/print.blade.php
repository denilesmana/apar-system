<x-layouts.guest title="Cetak QR" class="bg-slate-100 print:bg-white">
    <div class="no-print sticky top-0 z-10 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center gap-3 px-4 py-3">
            <a href="{{ route('extinguishers.index') }}" class="grid size-10 place-items-center rounded-xl ring-1 ring-slate-200 hover:bg-slate-50" aria-label="Kembali"><x-icon name="arrow-left" class="size-4" /></a>
            <div class="flex-1">
                <p class="font-bold text-slate-900">Cetak stiker QR</p>
                <p class="text-xs text-slate-500">{{ $extinguishers->count() }} stiker · ukuran ±6 × 8 cm · disarankan kertas stiker vinyl</p>
            </div>
            <x-ui.button onclick="window.print()" icon="printer">Cetak</x-ui.button>
        </div>
    </div>

    <div class="mx-auto grid max-w-5xl grid-cols-2 gap-4 p-4 sm:grid-cols-3 print:max-w-none print:grid-cols-3 print:gap-3 print:p-0">
        @forelse ($extinguishers as $e)
            <div class="flex break-inside-avoid flex-col items-center rounded-2xl border-2 border-brand-600 bg-white p-3 text-center print:rounded-xl">
                <div class="flex w-full items-center justify-center gap-1.5 border-b border-slate-100 pb-2">
                    <img src="{{ asset('images/cpduck-mark.png') }}" alt="" class="size-6">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-brand-700">{{ config('app.company') }}</span>
                </div>
                <div class="my-2 w-full max-w-[180px] [&>svg]:h-auto [&>svg]:w-full">{!! $e->qr_svg !!}</div>
                <p class="text-xl font-extrabold tracking-wide text-slate-900">{{ $e->code }}</p>
                <p class="line-clamp-1 text-[11px] text-slate-500">{{ $e->location?->label() ?? '' }}</p>
                <p class="mt-2 w-full rounded-lg bg-brand-600 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-white">Scan untuk cek APAR</p>
            </div>
        @empty
            <x-ui.empty-state class="col-span-full" icon="qr-code" title="Tidak ada APAR untuk dicetak" />
        @endforelse
    </div>
</x-layouts.guest>
