@props(['compact' => false])
<div class="flex h-full items-center justify-center">
    <div class="relative w-[190px] rounded-[26px] border border-line-strong bg-ink-950 p-2 shadow-2xl">
        <div class="mx-auto mb-2 h-1 w-12 rounded-full bg-line-strong" aria-hidden="true"></div>
        <div class="flex flex-col gap-2 rounded-[18px] bg-ink-800 p-3 text-[11px]">
            <span class="font-mono text-[9px] uppercase text-amber">{{ __('site.common.concept_demo') }}</span>
            <span class="font-display text-[13px] font-semibold text-fg">{{ tr('Bonjour Awa', 'Hello Awa') }}</span>
            <div class="rounded-lg border border-brand/30 bg-brand/10 p-2 text-muted">
                <span class="mb-0.5 flex items-center gap-1 font-mono text-[9px] text-brand-soft"><x-icon name="auto_awesome" class="text-[11px]" /> {{ tr('Suggestion IA', 'AI suggestion') }}</span>
                {{ tr('Vos dépenses de transport ont augmenté de 18 % ce mois-ci. Créer un budget ?', 'Your transport spending rose 18% this month. Create a budget?') }}
            </div>
            <div class="flex items-center gap-1.5 rounded-full border border-line-strong px-2.5 py-1.5 text-subtle"><x-icon name="mic" class="text-[13px]" /> {{ tr('Demandez en langage naturel…', 'Ask in plain language…') }}</div>
            @unless ($compact)
                <div class="grid grid-cols-3 gap-1.5" aria-hidden="true">@foreach (range(1, 3) as $i)<i class="h-8 rounded-md bg-ink-600"></i>@endforeach</div>
                <span class="flex items-center gap-1 font-mono text-[9px] text-emerald"><x-icon name="wifi_off" class="text-[11px]" /> {{ tr('Fonctionne hors ligne', 'Works offline') }}</span>
            @endunless
        </div>
    </div>
</div>
