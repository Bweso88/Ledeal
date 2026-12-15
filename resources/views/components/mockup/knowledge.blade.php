@props(['compact' => false])
<x-window :title="tr('base-de-connaissances · interne', 'knowledge-base · internal')">
    <div class="flex flex-col gap-2.5">
        <div class="flex items-center gap-2 rounded-md border border-line-strong bg-ink-800 px-2.5 py-2">
            <x-icon name="search" class="text-[16px] text-subtle" />
            <span class="text-fg">{{ tr('Quel est le plafond de crédit sans garantie pour une PME ?', 'What is the unsecured credit ceiling for an SME?') }}</span>
        </div>
        <div class="rounded-md border border-line bg-ink-800 p-2.5 text-muted">
            {{ tr('Selon la politique de crédit 2026, le plafond sans garantie est fixé par segment de risque', 'According to the 2026 credit policy, the unsecured ceiling is set per risk segment') }}<sup class="text-sky">[1]</sup>{{ tr(', avec validation du comité au-delà', ', with committee approval above it') }}<sup class="text-sky">[2]</sup>.
        </div>
        @unless ($compact)
            <ul class="flex flex-col gap-1 font-mono text-[10px]">
                <li class="flex items-center justify-between rounded-sm bg-ink-700 px-2 py-1"><span class="text-sky">[1] {{ tr('Politique de crédit 2026 · §4.2', 'Credit policy 2026 · §4.2') }}</span><span class="text-subtle">0.91</span></li>
                <li class="flex items-center justify-between rounded-sm bg-ink-700 px-2 py-1"><span class="text-sky">[2] {{ tr('Délégations de pouvoir · art. 7', 'Delegation of authority · art. 7') }}</span><span class="text-subtle">0.87</span></li>
            </ul>
        @endunless
        <span class="flex items-center gap-1 font-mono text-[9.5px] text-emerald"><x-icon name="lock" class="text-[12px]" /> {{ tr('Résultats filtrés selon vos habilitations', 'Results filtered by your permissions') }}</span>
    </div>
</x-window>
