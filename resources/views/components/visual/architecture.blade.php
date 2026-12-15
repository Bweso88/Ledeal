{{-- Reference software architecture: channels → API gateway → domain services + AI layer → event bus → data. --}}
@props(['compact' => false])
@php
    $row = fn (array $items, string $color) => collect($items)->map(fn ($i) => "<span class=\"flex-1 truncate rounded-sm border border-line bg-ink-800 px-1.5 py-1 text-center text-muted\">{$i}</span>")->implode('');
@endphp
<figure class="flex h-full flex-col justify-center gap-1.5 font-mono text-[10px]" aria-label="{{ tr('Architecture logicielle de référence', 'Reference software architecture') }}">
    @foreach ([
        ['sky', tr('Canaux', 'Channels'), ['Web', 'Mobile', tr('API partenaires', 'Partner APIs')]],
        ['indigo', 'Gateway', ['Auth · OAuth2', 'Rate limit', 'Routing']],
        ['vermilion', tr('Services', 'Services'), [tr('Clients', 'Customers'), tr('Paiements', 'Payments'), tr('Documents', 'Documents'), 'IA']],
        ['emerald', tr('Événements', 'Events'), ['Kafka · ' . tr('bus d’événements', 'event bus')]],
        ['amber', tr('Données', 'Data'), ['PostgreSQL', 'Redis', tr('Entrepôt', 'Warehouse')]],
    ] as $i => [$color, $label, $items])
        @continue($compact && $i === 3)
        <div class="flex items-center gap-2">
            <span @class(['w-16 shrink-0 uppercase tracking-wider', 'text-sky' => $color === 'sky', 'text-indigo' => $color === 'indigo', 'text-brand-soft' => $color === 'vermilion', 'text-emerald' => $color === 'emerald', 'text-amber' => $color === 'amber'])>{{ $label }}</span>
            <div class="flex flex-1 gap-1.5">{!! $row($items, $color) !!}</div>
        </div>
    @endforeach
</figure>
