@props(['compact' => false])
@php
    $steps = [
        ['done', tr('Réception de la pièce', 'Document received'), tr('classée : facture', 'classified: invoice')],
        ['done', tr('Rapprochement comptable', 'Accounting match'), tr('commande BC-1182', 'PO-1182')],
        ['active', tr('Approbation', 'Approval'), tr('seuil > 2 M XOF → DAF', 'threshold > 2M XOF → CFO')],
        ['todo', tr('Comptabilisation & archivage', 'Posting & archiving'), 'ERP'],
    ];
@endphp
<x-window :title="tr('workflow · comptes-fournisseurs', 'workflow · accounts-payable')">
    <ol class="flex flex-col">
        @foreach ($steps as [$state, $label, $hint])
            <li class="flex gap-2.5">
                <span class="flex flex-col items-center">
                    <span @class(['flex size-5 items-center justify-center rounded-full border',
                        'border-emerald bg-emerald/15 text-emerald' => $state === 'done',
                        'border-brand bg-brand/20 text-brand-soft animate-pulse-soft' => $state === 'active',
                        'border-line-strong text-subtle' => $state === 'todo'])>
                        <x-icon :name="$state === 'done' ? 'check' : ($state === 'active' ? 'hourglass_top' : 'more_horiz')" class="text-[12px]" />
                    </span>
                    @unless ($loop->last)<i class="w-px flex-1 bg-line-strong" aria-hidden="true"></i>@endunless
                </span>
                <span class="pb-3">
                    <span class="block text-fg">{{ $label }}</span>
                    @unless ($compact)<span class="font-mono text-[10px] text-subtle">{{ $hint }}</span>@endunless
                </span>
            </li>
        @endforeach
    </ol>
</x-window>
