{{--
    Satu komponen untuk dua tampilan:
    - layar >= md : slot "table"
    - layar <  md : slot "cards"
--}}
@props(['empty' => false, 'emptyTitle' => 'Belum ada data', 'emptyDescription' => null, 'emptyIcon' => 'search', 'footer' => null])

<div {{ $attributes->class(['overflow-hidden rounded-2xl bg-white shadow-card ring-1 ring-slate-200/70']) }}>
    @if ($empty)
        <x-ui.empty-state :icon="$emptyIcon" :title="$emptyTitle" :description="$emptyDescription">{{ $emptyAction ?? '' }}</x-ui.empty-state>
    @else
        <div class="hidden overflow-x-auto scrollbar-thin md:block">
            <table class="w-full text-left text-sm [&_tbody_tr]:border-t [&_tbody_tr]:border-slate-100 [&_tbody_tr:hover]:bg-slate-50/70 [&_td]:px-4 [&_td]:py-3 [&_th]:whitespace-nowrap [&_th]:px-4 [&_th]:py-3 [&_th]:text-xs [&_th]:font-semibold [&_th]:uppercase [&_th]:tracking-wide [&_th]:text-slate-500">
                {{ $table }}
            </table>
        </div>

        <div class="divide-y divide-slate-100 md:hidden">
            {{ $cards }}
        </div>
    @endif

    @if ($footer)
        <div class="border-t border-slate-100 px-4 py-3">{!! $footer !!}</div>
    @endif
</div>
