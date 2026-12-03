<x-layouts.guest :title="$title" class="bg-slate-50">
    <div class="grid min-h-dvh place-items-center px-6">
        <div class="max-w-md text-center">
            <img src="{{ asset('images/cpduck-mark.png') }}" alt="" class="mx-auto size-16 opacity-90">
            <p class="mt-6 text-sm font-bold uppercase tracking-[0.2em] text-brand-600">{{ $code }}</p>
            <h1 class="mt-2 text-2xl font-extrabold text-slate-900">{{ $title }}</h1>
            <p class="mt-2 text-slate-500">{{ $message }}</p>
            <x-ui.button class="mt-8" :href="auth()->check() ? route('dashboard') : route('login')" icon="arrow-left">Kembali ke beranda</x-ui.button>
        </div>
    </div>
</x-layouts.guest>
