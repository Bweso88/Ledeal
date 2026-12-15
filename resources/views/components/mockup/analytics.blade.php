@props(['compact' => false])
@php($bars = [42, 55, 48, 63, 58, 71, 69, 82])
<x-window :title="tr('analytique · langage-naturel', 'analytics · natural-language')">
    <div class="flex flex-col gap-2.5">
        <div class="rounded-md border border-line-strong bg-ink-800 px-2.5 py-2 text-fg">{{ tr('Évolution des ventes par trimestre, région Ouest ?', 'Sales trend by quarter, West region?') }}</div>
        <div class="flex h-24 items-end gap-1.5 rounded-md border border-line bg-ink-800 p-2.5" aria-hidden="true">
            @foreach ($bars as $i => $h)<i class="flex-1 rounded-t-sm {{ $loop->last ? 'bg-brand' : 'bg-sky/50' }}" style="height: {{ $h }}%"></i>@endforeach
        </div>
        <p class="text-muted">{{ tr('Tendance haussière sur 8 trimestres ; le dernier trimestre est le plus élevé de la série.', 'Upward trend over 8 quarters; the latest quarter is the highest in the series.') }}</p>
        @unless ($compact)
            <code class="block truncate rounded-sm bg-ink-950 px-2 py-1 font-mono text-[9.5px] text-subtle">SELECT quarter, SUM(amount) FROM sales WHERE region = 'West' GROUP BY quarter</code>
        @endunless
    </div>
</x-window>
