@props(['compact' => false])
<x-window :title="tr('assistant-client · banque', 'customer-assistant · bank')">
    <div class="flex flex-col gap-2.5">
        <div class="ml-auto max-w-[80%] rounded-lg rounded-br-sm bg-ink-600 px-3 py-2 text-fg">{{ tr('Ma carte a été bloquée à l’étranger, que faire ?', 'My card was blocked abroad, what should I do?') }}</div>
        <div class="flex max-w-[90%] gap-2">
            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-brand/20"><x-icon name="smart_toy" class="text-[14px] text-brand-soft" /></span>
            <div class="flex flex-col gap-1.5 rounded-lg rounded-tl-sm border border-line bg-ink-800 px-3 py-2 text-muted">
                <span>{{ tr('J’ai vérifié votre compte : la carte a été bloquée par mesure de sécurité. Vous pouvez la débloquer depuis l’application, rubrique Cartes.', 'I checked your account: the card was blocked as a security measure. You can unblock it in the app, under Cards.') }}</span>
                @unless ($compact)
                    <span class="flex flex-wrap gap-1"><span class="rounded-sm bg-ink-600 px-1.5 py-0.5 font-mono text-[9.5px] text-sky">↗ {{ tr('Procédure cartes v4.2', 'Card procedure v4.2') }}</span><span class="rounded-sm bg-ink-600 px-1.5 py-0.5 font-mono text-[9.5px] text-sky">↗ {{ tr('Historique client', 'Customer history') }}</span></span>
                @endunless
            </div>
        </div>
        <div class="flex items-center justify-between rounded-md border border-emerald/30 bg-emerald/5 px-2.5 py-1.5 font-mono text-[10px] text-emerald">
            <span class="flex items-center gap-1"><x-icon name="support_agent" class="text-[14px]" /> {{ tr('Transfert conseiller disponible', 'Advisor handoff available') }}</span>
            <span>FR · EN · Lingala</span>
        </div>
    </div>
</x-window>
