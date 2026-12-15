@props(['study'])
<a href="{{ route('portfolio.show', $study) }}" class="card card-hover group flex h-full flex-col overflow-hidden" data-reveal>
    <div class="theme-dark relative h-48 overflow-hidden border-b border-line bg-ink-950 p-4">
        <x-dynamic-component :component="'visual.'.($study->visual ?: 'architecture')" compact />
    </div>
    <div class="flex flex-1 flex-col gap-3 p-6">
        <div class="flex flex-wrap items-center gap-2">
            <span @class(['chip', '!border-amber/40 !text-amber' => $study->isConcept(), '!border-emerald/40 !text-emerald' => ! $study->isConcept()])>
                {{ $study->isConcept() ? __('site.portfolio.concept_badge') : __('site.portfolio.project_badge') }}
            </span>
            @if ($study->sector)<span class="chip">{{ $study->sector->name }}</span>@endif
        </div>
        <h3 class="text-title-lg font-semibold text-fg">{{ $study->title }}</h3>
        <p class="flex-1 text-body-sm text-muted">{{ $study->summary }}</p>
        <span class="font-mono text-label-md text-subtle">{{ $study->client }}</span>
    </div>
</a>
