<x-layouts.site :title="$study->seo_title ?: $study->title" :description="$study->seo_description ?: $study->summary" type="article">
    <x-page-hero :eyebrow="$study->isConcept() ? __('site.portfolio.concept_badge') : __('site.portfolio.project_badge')" :title="$study->title" :text="$study->summary">
        <div class="flex flex-wrap gap-2">
            <span class="chip">{{ $study->client }}</span>
            @if ($study->sector)<span class="chip">{{ $study->sector->name }}</span>@endif
            @if ($study->division)<a href="{{ route('services.show', $study->division) }}" class="chip hover:text-fg">{{ $study->division->name }}</a>@endif
        </div>
        @if ($study->url)
            <a href="{{ $study->url }}" target="_blank" rel="noopener" class="btn btn-primary self-start">{{ __('site.portfolio.visit') }} <x-icon name="open_in_new" class="text-[18px]" /></a>
        @endif
        @if ($study->isConcept())
            <p class="flex max-w-2xl items-start gap-2 rounded-md border border-amber/30 bg-amber/5 px-4 py-3 text-body-sm text-amber"><x-icon name="info" class="text-[18px]" />{{ __('site.portfolio.concept_note') }}</p>
        @endif
        <x-slot:visual>
            <x-window :title="$study->slug" :badge="$study->isConcept()"><div class="flex h-[300px] items-center"><div class="h-full w-full"><x-dynamic-component :component="'visual.'.($study->visual ?: 'architecture')" /></div></div></x-window>
        </x-slot:visual>
    </x-page-hero>

    <section class="py-16 md:py-24">
        <div class="container-page grid gap-12 lg:grid-cols-12">
            <div class="flex flex-col gap-10 lg:col-span-8">
                @foreach (['challenge', 'solution', 'outcome'] as $part)
                    <div class="flex flex-col gap-3">
                        <h2 class="eyebrow">{{ __("site.portfolio.$part") }}</h2>
                        <p class="text-body-lg text-fg/90">{{ $study->$part }}</p>
                    </div>
                @endforeach
            </div>
            <aside class="flex flex-col gap-6 lg:col-span-4">
                @if ($study->metrics)
                    <div class="card p-6">
                        <h2 class="mb-3 font-mono text-label-md uppercase text-subtle">{{ __('site.portfolio.highlights') }}</h2>
                        <ul class="flex flex-col gap-2">@foreach ((array) $study->metrics as $metric)<li class="flex items-center gap-2 text-body-md text-fg"><x-icon name="check" class="text-[18px] text-emerald" />{{ $metric }}</li>@endforeach</ul>
                    </div>
                @endif
                @if ($study->technologies->isNotEmpty())
                    <div class="card p-6">
                        <h2 class="mb-3 font-mono text-label-md uppercase text-subtle">{{ __('site.common.technologies') }}</h2>
                        <div class="flex flex-wrap gap-2">@foreach ($study->technologies as $tech)<span class="chip">{{ $tech->name }}</span>@endforeach</div>
                    </div>
                @endif
            </aside>
        </div>
    </section>

    @if ($others->isNotEmpty())
        <section class="section bg-ink-950/60">
            <div class="container-page flex flex-col gap-8">
                <h2 class="text-headline-lg font-semibold text-fg">{{ __('site.common.related') }}</h2>
                <div class="grid gap-4 md:grid-cols-2">@foreach ($others as $other)<x-case-card :study="$other" />@endforeach</div>
            </div>
        </section>
    @endif
    <x-cta-band />
</x-layouts.site>
