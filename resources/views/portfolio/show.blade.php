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
            @if ($study->cover_image)
                <a href="{{ asset($study->cover_image) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-xl border border-line shadow-[0_24px_60px_-24px_rgba(13,19,34,.35)]">
                    <img src="{{ asset($study->cover_image) }}" alt="{{ $study->title }}" width="1600" height="1000" fetchpriority="high" class="w-full">
                </a>
            @else
            <x-window :title="$study->slug" :badge="$study->isConcept()"><div class="flex h-[300px] items-center"><div class="h-full w-full"><x-dynamic-component :component="'visual.'.($study->visual ?: 'architecture')" /></div></div></x-window>
            @endif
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

    @php($shots = collect($study->screenshots()))
    @if ($shots->isNotEmpty())
        <section class="section">
            <div class="container-page flex flex-col gap-10">
                <div class="flex flex-col gap-2">
                    <h2 class="text-headline-lg font-semibold text-fg">{{ __('site.portfolio.gallery_title') }}</h2>
                    <p class="text-body-md text-muted">{{ __('site.portfolio.gallery_note') }}</p>
                </div>
                @php($mobile = $shots->where('device', 'mobile'))
                @if ($mobile->isNotEmpty())
                    <div @class(['grid grid-cols-2 gap-x-5 gap-y-8 sm:grid-cols-3', 'lg:grid-cols-4' => $mobile->count() <= 4, 'order-last' => $shots->where('device', 'mobile')->count() < $shots->where('device', '!=', 'mobile')->count(), 'lg:grid-cols-5' => $mobile->count() === 5, 'lg:grid-cols-6' => $mobile->count() >= 6])>
                        @foreach ($mobile as $shot)
                            <figure class="flex min-w-0 flex-col gap-3">
                                <a href="{{ asset($shot['src']) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-[22px] border-[5px] border-[#0D1322] bg-[#0D1322] shadow-[0_18px_40px_-20px_rgba(13,19,34,.45)]">
                                    <img src="{{ asset($shot['src']) }}" alt="{{ $shot['alt'] }}" loading="lazy" decoding="async" class="w-full rounded-[17px]">
                                </a>
                                <figcaption class="text-body-sm text-muted">{{ $shot['alt'] }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                @endif
                @php($desktop = $shots->where('device', '!=', 'mobile'))
                @if ($desktop->isNotEmpty())
                    <div class="grid gap-8 md:grid-cols-2">
                        @foreach ($desktop as $shot)
                            <figure @class(['flex min-w-0 flex-col gap-3', 'md:col-span-2' => $shot['device'] === 'wide'])>
                                <a href="{{ asset($shot['src']) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-xl border border-line shadow-[0_18px_40px_-24px_rgba(13,19,34,.35)]">
                                    <img src="{{ asset($shot['src']) }}" alt="{{ $shot['alt'] }}" loading="lazy" decoding="async" class="w-full">
                                </a>
                                <figcaption class="text-body-sm text-muted">{{ $shot['alt'] }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if ($others->isNotEmpty())
        <section class="section">
            <div class="container-page flex flex-col gap-8">
                <h2 class="text-headline-lg font-semibold text-fg">{{ __('site.common.related') }}</h2>
                <div class="grid gap-4 md:grid-cols-2">@foreach ($others as $other)<x-case-card :study="$other" />@endforeach</div>
            </div>
        </section>
    @endif
    <x-cta-band />
</x-layouts.site>
