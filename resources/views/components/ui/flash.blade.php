@php
    $messages = array_filter([
        'success' => session('success'),
        'error' => session('error'),
    ]);
@endphp

@if ($messages)
    <div class="pointer-events-none fixed inset-x-4 top-4 z-[60] flex flex-col items-end gap-2 sm:inset-x-auto sm:right-6">
        @foreach ($messages as $type => $message)
            <div data-flash role="status"
                @class([
                    'pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl bg-white p-4 shadow-xl ring-1 transition duration-300',
                    'ring-emerald-200' => $type === 'success',
                    'ring-rose-200' => $type === 'error',
                ])>
                <span @class([
                    'grid size-8 shrink-0 place-items-center rounded-full',
                    'bg-emerald-50 text-emerald-600' => $type === 'success',
                    'bg-rose-50 text-rose-600' => $type === 'error',
                ])>
                    <x-icon :name="$type === 'success' ? 'circle-check' : 'triangle-alert'" class="size-[18px]" />
                </span>
                <p class="flex-1 pt-1 text-sm font-medium text-slate-700">{{ $message }}</p>
                <button type="button" data-flash-close class="text-slate-400 hover:text-slate-600" aria-label="Tutup">
                    <x-icon name="x" class="size-4" />
                </button>
            </div>
        @endforeach
    </div>
@endif
