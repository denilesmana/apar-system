<a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
    <img src="{{ asset('images/cpduck-mark.png') }}" alt="" class="size-9 object-contain">
    <span class="leading-tight">
        <span class="block text-[15px] font-extrabold tracking-tight text-slate-900">{{ config('app.name') }}</span>
        <span class="block text-[10px] font-bold uppercase tracking-[0.2em] text-brand-600">{{ config('app.company') }}</span>
    </span>
</a>
