{{-- Defence in depth: identity, network, application, data and AI controls around critical assets. --}}
@props(['compact' => false])
@php
    $rings = [
        [46, 'emerald', tr('Identité · SSO · MFA', 'Identity · SSO · MFA')],
        [37, 'sky', tr('Réseau · WAF · segmentation', 'Network · WAF · segmentation')],
        [28, 'indigo', tr('Application · OWASP · SAST/DAST', 'Application · OWASP · SAST/DAST')],
        [19, 'amber', tr('Données · chiffrement', 'Data · encryption')],
    ];
    $stroke = ['emerald' => 'var(--color-emerald)', 'sky' => 'var(--color-sky)', 'indigo' => 'var(--color-indigo)', 'amber' => 'var(--color-amber)'];
@endphp
<figure class="relative mx-auto aspect-square h-full max-h-full w-auto max-w-full" aria-label="{{ tr('Défense en profondeur', 'Defence in depth') }}">
    <svg viewBox="0 0 100 100" class="size-full" role="img">
        @foreach ($rings as [$r, $color, $label])
            <circle cx="50" cy="50" r="{{ $r }}" fill="none" stroke="{{ $stroke[$color] }}" stroke-opacity=".45" stroke-width=".4" stroke-dasharray="{{ $loop->first ? '1.2 1.2' : '0' }}" />
            @unless ($compact)
                <text x="50" y="{{ 50 - $r + 4 }}" text-anchor="middle" fill="{{ $stroke[$color] }}" font-family="Reddit Mono, monospace" font-size="2.7">{{ $label }}</text>
            @endunless
        @endforeach
        <circle cx="50" cy="50" r="10" fill="rgba(217,67,38,.15)" stroke="var(--color-brand)" stroke-width=".5" />
        <text x="50" y="49.5" text-anchor="middle" fill="var(--color-fg)" font-family="Reddit Mono, monospace" font-size="2.6">{{ tr('Actifs', 'Critical') }}</text>
        <text x="50" y="53" text-anchor="middle" fill="var(--color-fg)" font-family="Reddit Mono, monospace" font-size="2.6">{{ tr('critiques', 'assets') }}</text>
        @unless ($compact)
            <text x="50" y="97" text-anchor="middle" fill="var(--color-brand-soft)" font-family="Reddit Mono, monospace" font-size="2.6">{{ tr('IA · garde-fous · anti-injection de prompt', 'AI · guardrails · prompt-injection defence') }}</text>
        @endunless
    </svg>
</figure>
