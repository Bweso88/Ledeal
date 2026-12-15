{{-- Supervised multi-agent system: planner → specialised agents with tools → reviewer → human approval → systems. --}}
@props(['compact' => false])
@php
    $workers = [
        ['travel_explore', tr('Agent recherche', 'Research agent'), [tr('Base documentaire', 'Document base'), 'Web']],
        ['analytics', tr('Agent analyse', 'Analysis agent'), ['SQL', tr('Calculs', 'Calculations')]],
        ['edit_note', tr('Agent rédaction', 'Drafting agent'), [tr('Modèles', 'Templates'), 'CRM']],
    ];
@endphp
<figure @class(['flex h-full flex-col items-stretch', 'gap-2' => $compact, 'gap-3' => ! $compact]) aria-label="{{ tr('Système multi-agents supervisé', 'Supervised multi-agent system') }}">
    <div class="flex items-center justify-center gap-2 rounded-md border border-line bg-ink-800 px-3 py-2">
        <x-icon name="flag" class="text-[16px] text-subtle" />
        <span class="font-mono text-label-sm text-muted">{{ tr('Mission : préparer le dossier de crédit', 'Mission: prepare the credit file') }}</span>
    </div>
    <div class="mx-auto h-3 w-px bg-line-strong" aria-hidden="true"></div>
    <div class="mx-auto flex items-center gap-2 rounded-md border border-brand/40 bg-brand/10 px-3 py-2">
        <x-icon name="account_tree" class="text-[18px] text-brand-soft" />
        <span class="font-mono text-label-sm text-fg">{{ tr('Agent planificateur', 'Planner agent') }}</span>
    </div>
    <div class="relative mx-[16%] h-3 border-x border-t border-line-strong" aria-hidden="true"><i class="absolute left-1/2 top-0 h-3 w-px bg-line-strong"></i></div>
    <div class="grid grid-cols-3 gap-2">
        @foreach ($workers as [$icon, $label, $tools])
            <div class="flex flex-col gap-1.5 rounded-md border border-line bg-ink-800 p-2">
                <span class="flex items-center gap-1.5"><x-icon :name="$icon" class="text-[16px] text-sky" /><span class="truncate font-mono text-[10.5px] text-fg">{{ $label }}</span></span>
                @unless ($compact)
                    <span class="flex flex-wrap gap-1">@foreach ($tools as $tool)<span class="rounded-sm bg-ink-600 px-1.5 py-0.5 font-mono text-[9.5px] text-subtle">{{ $tool }}</span>@endforeach</span>
                @endunless
            </div>
        @endforeach
    </div>
    <div class="relative mx-[16%] h-3 border-x border-b border-line-strong" aria-hidden="true"><i class="absolute bottom-0 left-1/2 h-3 w-px bg-line-strong"></i></div>
    <div class="grid grid-cols-2 gap-2">
        <div class="flex items-center gap-2 rounded-md border border-indigo/30 bg-indigo/5 px-3 py-2">
            <x-icon name="rule" class="text-[18px] text-indigo" />
            <span class="font-mono text-[10.5px] text-fg">{{ tr('Agent de revue', 'Reviewer agent') }}</span>
        </div>
        <div class="flex items-center gap-2 rounded-md border border-emerald/40 bg-emerald/10 px-3 py-2">
            <x-icon name="how_to_reg" class="text-[18px] text-emerald" />
            <span class="font-mono text-[10.5px] text-fg">{{ tr('Validation humaine', 'Human approval') }}</span>
        </div>
    </div>
    @unless ($compact)
        <div class="flex items-center justify-between rounded-md border border-dashed border-line-strong px-3 py-2 font-mono text-[10.5px] text-subtle">
            <span>{{ tr('Actions dans les systèmes métier', 'Actions in business systems') }}</span>
            <span>{{ tr('journalisées · rejouables', 'logged · replayable') }}</span>
        </div>
    @endunless
</figure>
