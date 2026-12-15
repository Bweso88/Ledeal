{{-- Taxi Manager: fleet profitability dashboard (amounts in FCFA). --}}
@props(['compact' => false])
<figure class="flex h-full w-full flex-col gap-2 font-mono text-[10px]" aria-label="Taxi Manager">
    <div class="grid grid-cols-3 gap-1.5">
        @foreach ([[tr('Recettes du mois', 'Monthly takings'), 'text-emerald'], [tr('Dépenses', 'Expenses'), 'text-brand-soft'], [tr('Marge', 'Margin'), 'text-sky']] as [$label, $color])
            <div class="rounded-md border border-line bg-ink-800 px-2 py-1.5">
                <span class="block truncate text-subtle">{{ $label }}</span>
                <span class="font-display text-[13px] font-semibold {{ $color }}">FCFA</span>
            </div>
        @endforeach
    </div>
    <div class="flex flex-1 flex-col gap-1 rounded-md border border-line bg-ink-800 p-2">
        <span class="mb-0.5 uppercase tracking-wider text-amber">{{ tr('Rentabilité par taxi', 'Profitability per taxi') }}</span>
        @foreach ([['TX-01', 86], ['TX-02', 64], ['TX-03', 41], ['TX-04', 72]] as $i => [$taxi, $value])
            @continue($compact && $i === 3)
            <span class="flex items-center gap-2">
                <x-icon name="local_taxi" class="text-[13px] text-amber" /><span class="w-10 text-muted">{{ $taxi }}</span>
                <span class="h-1.5 flex-1 rounded-full bg-ink-600"><i class="block h-full rounded-full {{ $value < 50 ? 'bg-brand' : 'bg-emerald' }}" style="width: {{ $value }}%"></i></span>
            </span>
        @endforeach
    </div>
    @unless ($compact)
        <div class="flex items-center gap-2 rounded-md border border-amber/30 bg-amber/5 px-2 py-1.5 text-amber">
            <x-icon name="notifications" class="text-[13px]" />{{ tr('Rappel : vidange TX-03 · assurance TX-01', 'Reminder: oil change TX-03 · insurance TX-01') }}
        </div>
    @endunless
</figure>
