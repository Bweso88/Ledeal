{{-- Layered "intelligent system" architecture: experience → intelligence → engineering → data → platform,
     framed by human oversight and security. --}}
@php
    $layers = [
        ['sky', tr('Expérience', 'Experience'), ['Web', 'Mobile', tr('Portails', 'Portals'), tr('Assistants', 'Assistants')]],
        ['vermilion', tr('Intelligence', 'Intelligence'), ['LLM', tr('Agents', 'Agents'), 'RAG', tr('Évaluation', 'Evaluation')]],
        ['indigo', tr('Ingénierie', 'Engineering'), ['APIs', 'Microservices', tr('Intégration', 'Integration'), 'Tests']],
        ['amber', tr('Données', 'Data'), ['Pipelines', tr('Entrepôt', 'Warehouse'), 'BI', 'ML']],
        ['emerald', tr('Plateforme', 'Platform'), ['Cloud', 'Kubernetes', 'CI/CD', tr('Observabilité', 'Observability')]],
    ];
    $text = ['sky' => 'text-sky', 'vermilion' => 'text-brand-soft', 'indigo' => 'text-indigo', 'amber' => 'text-amber', 'emerald' => 'text-emerald'];
    $bar = ['sky' => 'bg-sky', 'vermilion' => 'bg-brand', 'indigo' => 'bg-indigo', 'amber' => 'bg-amber', 'emerald' => 'bg-emerald'];
@endphp
<figure class="relative" aria-label="{{ tr('Architecture d’un système numérique intelligent', 'Architecture of an intelligent digital system') }}">
    <div class="absolute -inset-6 rounded-[32px] bg-[radial-gradient(ellipse_at_top_right,rgba(217,67,38,.18),transparent_60%)]" aria-hidden="true"></div>
    <div class="relative rounded-xl border border-line-strong/70 bg-ink-850/95 p-4 shadow-2xl md:p-5">
        <div class="mb-4 flex items-center justify-between font-mono text-label-sm text-subtle">
            <span>{{ tr('architecture.systeme-intelligent', 'architecture.intelligent-system') }}</span>
            <span class="flex items-center gap-1.5 text-emerald"><i class="size-1.5 animate-pulse-soft rounded-full bg-emerald"></i>{{ tr('en production', 'in production') }}</span>
        </div>
        <div class="grid grid-cols-[18px_1fr_18px] gap-2 sm:grid-cols-[22px_1fr_22px] sm:gap-3">
            <div class="flex items-center justify-center rounded-md border border-sky/25 bg-sky/5">
                <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-sky [writing-mode:vertical-rl] rotate-180">{{ tr('Supervision humaine', 'Human oversight') }}</span>
            </div>
            <div class="flex flex-col gap-2">
                @foreach ($layers as [$color, $label, $items])
                    <div class="flex items-center gap-3 rounded-md border border-line bg-ink-800 px-3 py-2.5">
                        <i class="h-8 w-0.5 shrink-0 self-stretch rounded-full {{ $bar[$color] }}" aria-hidden="true"></i>
                        <div class="flex min-w-0 flex-1 flex-col gap-1.5 sm:flex-row sm:items-center sm:gap-3">
                        <span class="shrink-0 font-mono text-label-sm uppercase sm:w-24 {{ $text[$color] }}">{{ $label }}</span>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($items as $item)<span class="rounded-sm bg-ink-600/70 px-2 py-1 font-mono text-[10.5px] text-muted">{{ $item }}</span>@endforeach
                        </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center justify-center rounded-md border border-emerald/25 bg-emerald/5">
                <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-emerald [writing-mode:vertical-rl]">{{ tr('Sécurité par conception', 'Security by design') }}</span>
            </div>
        </div>
        <div class="mt-4 flex items-center justify-between gap-3 rounded-md border border-brand/30 bg-brand/10 px-3 py-2.5">
            <span class="font-mono text-label-sm uppercase text-brand-soft">{{ tr('Valeur métier', 'Business value') }}</span>
            <span class="flex flex-wrap justify-end gap-x-3 gap-y-1 font-mono text-[10.5px] text-muted">
                <span>{{ tr('délais', 'lead time') }}</span><span>·</span><span>{{ tr('coûts', 'cost') }}</span><span>·</span><span>{{ tr('qualité', 'quality') }}</span><span>·</span><span>{{ tr('satisfaction', 'satisfaction') }}</span>
            </span>
        </div>
    </div>
</figure>
