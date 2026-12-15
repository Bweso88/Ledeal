@props(['compact' => false])
@php
    $factors = [[tr('Historique de remboursement', 'Repayment history'), 82, 'emerald'], [tr('Flux mobile money', 'Mobile money flows'), 68, 'sky'], [tr('Endettement', 'Debt ratio'), 35, 'amber']];
@endphp
<x-window :title="tr('aide-à-la-décision · crédit', 'decision-support · credit')">
    <div class="flex flex-col gap-2.5">
        <div class="flex items-center justify-between rounded-md border border-line bg-ink-800 px-2.5 py-2">
            <span class="text-muted">{{ tr('Score indicatif', 'Indicative score') }}</span>
            <span class="font-display text-[20px] font-bold text-fg">B+</span>
        </div>
        <ul class="flex flex-col gap-1.5">
            @foreach ($factors as [$label, $value, $color])
                <li>
                    <span class="flex justify-between font-mono text-[10px] text-subtle"><span>{{ $label }}</span><span>{{ $value }}</span></span>
                    <span class="mt-0.5 block h-1.5 rounded-full bg-ink-600"><i class="block h-full rounded-full bg-{{ $color }}" style="width: {{ $value }}%"></i></span>
                </li>
            @endforeach
        </ul>
        @unless ($compact)
            <div class="grid grid-cols-2 gap-2 font-mono text-[10px]">
                <span class="rounded-md border border-emerald/40 bg-emerald/10 py-1.5 text-center text-emerald">{{ tr('Approuver', 'Approve') }}</span>
                <span class="rounded-md border border-line-strong py-1.5 text-center text-muted">{{ tr('Demander un avis', 'Request review') }}</span>
            </div>
        @endunless
        <span class="font-mono text-[9.5px] text-subtle">{{ tr('La décision finale reste humaine et tracée.', 'The final decision stays human and logged.') }}</span>
    </div>
</x-window>
