@props(['compact' => false])
@php
    $fields = [
        [tr('Fournisseur', 'Supplier'), 'SOTRAL SARL', 98],
        [tr('N° facture', 'Invoice no.'), 'F-2026-0418', 99],
        [tr('Montant TTC', 'Total incl. VAT'), '4 250 000 XAF', 97],
        [tr('Échéance', 'Due date'), '30/01/2027', 74],
    ];
@endphp
<x-window :title="tr('extraction · factures-fournisseurs', 'extraction · supplier-invoices')">
    <div class="grid h-full grid-cols-5 gap-3">
        <div class="col-span-2 flex flex-col gap-1.5 rounded-md bg-paper/90 p-2.5" aria-hidden="true">
            <i class="h-2 w-2/3 rounded-sm bg-ink-500/50"></i><i class="h-1.5 w-1/2 rounded-sm bg-ink-500/30"></i>
            <i class="mt-2 h-1.5 w-full rounded-sm bg-ink-500/25"></i><i class="h-1.5 w-5/6 rounded-sm bg-ink-500/25"></i><i class="h-1.5 w-full rounded-sm bg-ink-500/25"></i>
            <i class="mt-auto h-3 w-1/2 self-end rounded-sm bg-brand/50 ring-2 ring-brand"></i>
        </div>
        <dl class="col-span-3 flex flex-col gap-1.5">
            @foreach ($compact ? array_slice($fields, 0, 3) : $fields as [$label, $value, $confidence])
                <div @class(['rounded-md border px-2 py-1.5', 'border-line bg-ink-800' => $confidence >= 90, 'border-amber/40 bg-amber/5' => $confidence < 90])>
                    <dt class="flex justify-between font-mono text-[9.5px] text-subtle"><span>{{ $label }}</span><span @class(['text-emerald' => $confidence >= 90, 'text-amber' => $confidence < 90])>{{ $confidence }}%</span></dt>
                    <dd class="font-mono text-[11px] text-fg">{{ $value }}</dd>
                </div>
            @endforeach
            @unless ($compact)
                <span class="font-mono text-[9.5px] text-amber">⚠ {{ tr('1 champ envoyé en validation humaine', '1 field sent for human validation') }}</span>
            @endunless
        </dl>
    </div>
</x-window>
