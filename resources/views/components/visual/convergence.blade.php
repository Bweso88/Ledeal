{{-- Seven capabilities converging on measurable business value. --}}
@php
    $nodes = [
        ['psychology_alt', tr('Expertise humaine', 'Human expertise'), 'sky'],
        ['neurology', tr('Intelligence artificielle', 'Artificial intelligence'), 'vermilion'],
        ['code_blocks', tr('Ingénierie logicielle', 'Software engineering'), 'indigo'],
        ['database', tr('Data intelligence', 'Data intelligence'), 'amber'],
        ['shield_lock', tr('Cybersécurité', 'Cybersecurity'), 'emerald'],
        ['cloud', tr('Infrastructure cloud', 'Cloud infrastructure'), 'indigo'],
        ['lightbulb', tr('Innovation métier', 'Business innovation'), 'sky'],
    ];
    $count = count($nodes);
    $points = [];
    foreach ($nodes as $i => $node) {
        $angle = deg2rad(-90 + $i * 360 / $count);
        $points[] = [50 + 39 * cos($angle), 50 + 39 * sin($angle)];
    }
@endphp
<figure class="relative mx-auto aspect-square w-full max-w-[560px]" aria-label="{{ tr('Convergence des expertises vers la valeur métier', 'Capabilities converging on business value') }}">
    <svg viewBox="0 0 100 100" class="absolute inset-0 size-full" aria-hidden="true">
        <circle cx="50" cy="50" r="39" fill="none" stroke="var(--color-line)" stroke-width=".25" />
        <circle cx="50" cy="50" r="27" fill="none" stroke="var(--color-line)" stroke-width=".2" stroke-dasharray=".8 1.2" />
        @foreach ($points as $i => [$x, $y])
            <line x1="{{ $x }}" y1="{{ $y }}" x2="50" y2="50" stroke="{{ $i === 1 ? 'var(--color-brand)' : 'var(--color-line-strong)' }}" stroke-width=".3" class="flow-line" />
            @php([$nx, $ny] = $points[($i + 2) % $count])
            <line x1="{{ $x }}" y1="{{ $y }}" x2="{{ $nx }}" y2="{{ $ny }}" stroke="var(--color-line)" stroke-width=".15" />
        @endforeach
    </svg>
    <div class="absolute left-1/2 top-1/2 flex size-[30%] -translate-x-1/2 -translate-y-1/2 flex-col items-center justify-center rounded-full border border-brand/50 bg-ink-850 text-center shadow-[0_0_60px_-10px_rgba(217,67,38,.45)]">
        <x-icon name="trending_up" class="text-[26px] text-brand-soft" />
        <span class="mt-1 px-3 font-display text-[11px] font-semibold leading-tight text-fg sm:text-[13px]">{{ tr('Valeur métier mesurable', 'Measurable business value') }}</span>
    </div>
    @foreach ($nodes as $i => [$icon, $label, $color])
        <div class="absolute flex w-[27%] -translate-x-1/2 -translate-y-1/2 flex-col items-center gap-1.5 text-center" style="left: {{ $points[$i][0] }}%; top: {{ $points[$i][1] }}%">
            <span class="rounded-md bg-ink-900"><x-accent :color="$color" class="size-10 sm:size-12"><x-icon :name="$icon" class="text-[20px] sm:text-[24px]" /></x-accent></span>
            <span class="font-mono text-[9.5px] uppercase leading-tight tracking-wide text-muted sm:text-label-sm">{{ $label }}</span>
        </div>
    @endforeach
</figure>
