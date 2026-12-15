{{-- GERIA: bilingual institutional website (organisation, agenda, publications, membership). --}}
@props(['compact' => false])
<figure class="flex h-full w-full flex-col overflow-hidden rounded-md border border-line bg-ink-800 text-[10px]" aria-label="GERIA">
    <div class="flex items-center justify-between border-b border-line px-2.5 py-1.5 font-mono">
        <span class="font-semibold text-fg">GERIA</span>
        <span class="flex gap-2 text-subtle"><span>{{ tr('Organisation', 'Organisation') }}</span><span class="hidden sm:inline">{{ tr('Agenda', 'Agenda') }}</span><span>{{ tr('Médiathèque', 'Media') }}</span><span class="text-fg">FR / EN</span></span>
    </div>
    <div class="grid flex-1 grid-cols-5 gap-2 p-2.5">
        <div class="col-span-3 flex flex-col justify-center gap-2 rounded-sm bg-gradient-to-br from-[#123524] to-ink-700 px-3 py-2">
            <span class="font-mono text-[8.5px] uppercase text-emerald">Brazzaville · {{ tr('Afrique', 'Africa') }}</span>
            <span class="font-display text-[13px] font-semibold leading-tight text-white">{{ tr('Réformes institutionnelles en Afrique', 'Institutional reforms in Africa') }}</span>
            <span class="self-start rounded-sm bg-emerald px-2 py-1 font-mono text-[9px] font-semibold text-ink-900">{{ tr('Devenir membre', 'Become a member') }}</span>
        </div>
        <div class="col-span-2 flex flex-col gap-1.5">
            <span class="font-mono text-[8.5px] uppercase text-subtle">{{ tr('Publications', 'Publications') }}</span>
            @foreach (['Réformer №001', 'Réformer №002', tr('Livret GERIA', 'GERIA booklet')] as $n => $pub)
                @continue($compact && $n === 2)
                <span class="flex items-center gap-1.5 rounded-sm border border-line bg-ink-700 px-1.5 py-1 text-muted"><x-icon name="picture_as_pdf" class="text-[12px] text-brand-soft" /><span class="truncate">{{ $pub }}</span></span>
            @endforeach
        </div>
    </div>
    @unless ($compact)
        <div class="grid grid-cols-3 gap-1 border-t border-line p-2 font-mono text-[9px] text-muted">
            @foreach ([tr('Débats du GERIA', 'GERIA debates'), tr('Formations', 'Training'), tr('Agenda', 'Agenda')] as $item)<span class="truncate rounded-sm bg-ink-600 px-1.5 py-1 text-center">{{ $item }}</span>@endforeach
        </div>
    @endunless
</figure>
