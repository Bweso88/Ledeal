{{-- YOSEFA: document management (folders, versions, OCR, approval workflow). --}}
@props(['compact' => false])
<figure class="flex h-full w-full gap-2 font-mono text-[10px]" aria-label="YOSEFA">
    <div class="flex w-[34%] flex-col gap-1 rounded-md border border-line bg-ink-800 p-2">
        <span class="mb-1 uppercase tracking-wider text-amber">{{ tr('Dossiers', 'Folders') }}</span>
        @foreach ([tr('Comptabilité', 'Accounting'), tr('Contrats', 'Contracts'), tr('Ressources humaines', 'Human resources'), tr('Juridique', 'Legal')] as $i => $folder)
            <span @class(['flex items-center gap-1 truncate rounded-sm px-1.5 py-1', 'bg-ink-600 text-fg' => $i === 1, 'text-muted' => $i !== 1])><x-icon name="folder" class="text-[13px] text-amber" />{{ $folder }}</span>
        @endforeach
    </div>
    <div class="flex flex-1 flex-col gap-1.5">
        @foreach ([[tr('Contrat-fournisseur.pdf', 'Supplier-contract.pdf'), 'v3', 'emerald', tr('Validé', 'Approved')], [tr('Avenant-2026.pdf', 'Amendment-2026.pdf'), 'v1', 'amber', tr('En validation', 'Pending approval')], [tr('Bail-bureaux.pdf', 'Office-lease.pdf'), 'v2', 'sky', tr('Archivé', 'Archived')]] as $i => [$name, $version, $color, $status])
            @continue($compact && $i === 2)
            <div class="flex items-center gap-2 rounded-md border border-line bg-ink-800 px-2 py-1.5">
                <x-icon name="description" class="text-[15px] text-subtle" />
                <span class="flex-1 truncate text-fg">{{ $name }}</span>
                <span class="text-subtle">{{ $version }}</span>
                <span class="rounded-sm px-1.5 py-0.5 text-{{ $color }} bg-{{ $color }}/10">{{ $status }}</span>
            </div>
        @endforeach
        <div class="mt-auto grid grid-cols-3 gap-1.5 text-center text-subtle">
            <span class="rounded-sm border border-line py-1"><x-icon name="document_scanner" class="text-[13px] text-sky" /> OCR</span>
            <span class="rounded-sm border border-line py-1"><x-icon name="lock" class="text-[13px] text-emerald" /> RLS</span>
            <span class="rounded-sm border border-line py-1"><x-icon name="smartphone" class="text-[13px] text-brand-soft" /> Mobile</span>
        </div>
    </div>
</figure>
