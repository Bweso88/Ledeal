{{-- Cloud infrastructure: edge → load balancer → multi-AZ Kubernetes → managed data, with CI/CD (GitOps) and observability. --}}
@props(['compact' => false])
<figure class="flex h-full flex-col gap-2 font-mono text-[10px]" aria-label="{{ tr('Infrastructure cloud haute disponibilité', 'High-availability cloud infrastructure') }}">
    <div class="flex items-center justify-center gap-2 rounded-md border border-line bg-ink-800 py-1.5 text-muted">
        <x-icon name="public" class="text-[14px] text-sky" /> CDN · WAF <x-icon name="arrow_downward" class="text-[14px] text-line-strong" /> Load balancer
    </div>
    <div class="flex flex-1 gap-2">
        <div class="flex-1 rounded-lg border border-dashed border-indigo/40 p-2">
            <span class="mb-1.5 block uppercase tracking-wider text-indigo">{{ tr('Région cloud', 'Cloud region') }}</span>
            <div class="grid grid-cols-2 gap-2">
                @foreach (['AZ-a', 'AZ-b'] as $zone)
                    <div class="rounded-md border border-line bg-ink-800 p-1.5">
                        <span class="text-subtle">{{ $zone }} · k8s</span>
                        <div class="mt-1 grid grid-cols-3 gap-1">
                            @foreach (range(1, $compact ? 3 : 6) as $pod)<i class="h-3 rounded-sm bg-sky/25 ring-1 ring-sky/40" aria-hidden="true"></i>@endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 grid grid-cols-2 gap-2">
                <span class="flex items-center gap-1 rounded-md border border-amber/30 bg-amber/5 px-1.5 py-1 text-amber"><x-icon name="database" class="text-[13px]" /> {{ tr('Primaire', 'Primary') }}</span>
                <span class="flex items-center gap-1 rounded-md border border-amber/30 bg-amber/5 px-1.5 py-1 text-amber/80"><x-icon name="sync_alt" class="text-[13px]" /> {{ tr('Réplica', 'Replica') }}</span>
            </div>
        </div>
        @unless ($compact)
            <div class="flex w-28 flex-col gap-2">
                <div class="flex-1 rounded-md border border-line bg-ink-800 p-2 text-muted">
                    <span class="block uppercase tracking-wider text-emerald">CI/CD</span>
                    <span class="mt-1 block">git push</span><span class="block">→ tests</span><span class="block">→ scan</span><span class="block">→ GitOps</span>
                </div>
                <div class="rounded-md border border-line bg-ink-800 p-2 text-muted">
                    <span class="block uppercase tracking-wider text-brand-soft">IaC</span>Terraform
                </div>
            </div>
        @endunless
    </div>
    <div class="flex items-center justify-between rounded-md border border-line bg-ink-800 px-2 py-1.5 text-subtle">
        <span class="flex items-center gap-1"><x-icon name="monitor_heart" class="text-[14px] text-emerald" /> {{ tr('Observabilité', 'Observability') }}</span>
        <span>logs · {{ tr('métriques', 'metrics') }} · traces</span>
    </div>
</figure>
