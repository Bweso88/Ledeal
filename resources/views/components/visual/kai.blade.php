{{-- KA-I CONGO: bilingual corporate website with quote request. --}}
@props(['compact' => false])
<figure class="flex h-full w-full flex-col overflow-hidden rounded-md border border-line bg-ink-800 text-[10px]" aria-label="KA-I CONGO">
    <div class="flex items-center justify-between border-b border-line px-2.5 py-1.5 font-mono">
        <span class="font-semibold text-fg">KA-I CONGO</span>
        <span class="flex gap-2 text-subtle"><span>{{ tr('Domaines', 'Domains') }}</span><span>{{ tr('Prestations', 'Services') }}</span><span class="text-fg">FR / EN</span></span>
    </div>
    <div class="flex flex-1 flex-col justify-center gap-2 bg-gradient-to-br from-[#0B2545] to-ink-800 px-3 py-3">
        <span class="font-mono text-[8.5px] uppercase text-amber">Pointe-Noire · {{ tr('République du Congo', 'Republic of the Congo') }}</span>
        <span class="font-display text-[14px] font-semibold leading-tight text-white">{{ tr('Solutions industrielles & maritimes', 'Industrial & maritime solutions') }}</span>
        <span class="self-start rounded-sm bg-amber px-2 py-1 font-mono text-[9px] font-semibold text-ink-900">{{ tr('Demander un devis', 'Request a quote') }}</span>
    </div>
    @unless ($compact)
        <div class="grid grid-cols-4 gap-1 border-t border-line p-2 font-mono text-[9px] text-muted">
            @foreach ([tr('Instrumentation', 'Instrumentation'), tr('Électricité', 'Electrical'), 'QHSE', 'Marine'] as $domain)<span class="truncate rounded-sm bg-ink-600 px-1.5 py-1 text-center">{{ $domain }}</span>@endforeach
        </div>
    @endunless
</figure>
