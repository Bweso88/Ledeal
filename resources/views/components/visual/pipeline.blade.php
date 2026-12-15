{{-- Data pipeline: sources → ingestion → transformation & quality → warehouse → consumption (BI, ML, AI). --}}
@props(['compact' => false])
@php
    $stages = [
        ['amber', tr('Sources', 'Sources'), [['dns', 'ERP'], ['groups', 'CRM'], ['account_balance', 'Core banking'], ['phone_android', 'Mobile money']]],
        ['sky', tr('Ingestion', 'Ingestion'), [['sync', 'CDC'], ['schedule', 'Batch'], ['stream', 'Streaming']]],
        ['indigo', tr('Transformation', 'Transform'), [['functions', 'dbt'], ['fact_check', tr('Tests qualité', 'Quality tests')], ['account_tree', tr('Lignage', 'Lineage')]]],
        ['vermilion', tr('Usages', 'Consumption'), [['dashboard', 'BI'], ['query_stats', 'ML'], ['neurology', 'IA / RAG']]],
    ];
    $text = ['sky' => 'text-sky', 'vermilion' => 'text-brand-soft', 'indigo' => 'text-indigo', 'amber' => 'text-amber'];
@endphp
<figure class="grid h-full grid-cols-4 items-center gap-2 sm:gap-3" aria-label="{{ tr('Pipeline de données', 'Data pipeline') }}">
    @foreach ($stages as $i => [$color, $label, $items])
        <div class="relative flex flex-col gap-1.5">
            <span class="font-mono text-[9.5px] uppercase tracking-wider {{ $text[$color] }} sm:text-label-sm">{{ $label }}</span>
            @foreach ($compact ? array_slice($items, 0, 3) : $items as [$icon, $item])
                <span class="flex items-center gap-1.5 rounded-md border border-line bg-ink-800 px-2 py-1.5">
                    <x-icon :name="$icon" class="text-[14px] {{ $text[$color] }}" />
                    <span class="truncate font-mono text-[9.5px] text-muted sm:text-[10.5px]">{{ $item }}</span>
                </span>
            @endforeach
            @if ($i === 2)
                <span class="mt-1 flex items-center gap-1.5 rounded-md border border-amber/40 bg-amber/10 px-2 py-1.5">
                    <x-icon name="warehouse" class="text-[14px] text-amber" />
                    <span class="truncate font-mono text-[9.5px] text-fg sm:text-[10.5px]">{{ tr('Entrepôt', 'Warehouse') }}</span>
                </span>
            @endif
            @if (! $loop->last)
                <x-icon name="chevron_right" class="absolute -right-3 top-1/2 text-[16px] text-line-strong sm:-right-3.5" />
            @endif
        </div>
    @endforeach
</figure>
