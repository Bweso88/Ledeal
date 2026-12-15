@php
    $visuals = ['software-engineering' => 'architecture', 'artificial-intelligence' => 'agents', 'data-engineering' => 'pipeline', 'cybersecurity' => 'security', 'cloud-devops' => 'cloud', 'intelligent-automation' => 'document', 'product-design' => 'app', 'digital-transformation' => 'convergence'];
    $visual = $visuals[$division->slug] ?? 'architecture';
    $isMockup = in_array($visual, ['app']);
@endphp
<x-layouts.site :title="$division->seo_title ?: $division->name" :description="$division->seo_description ?: $division->summary"
    :schema="['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $division->name, 'description' => $division->summary, 'provider' => ['@type' => 'Organization', 'name' => config('agency.name'), 'url' => route('home')], 'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => $division->name, 'itemListElement' => $division->services->map(fn ($s) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s->name, 'description' => $s->summary]])->all()]]">
    <x-page-hero :eyebrow="__('site.common.division').' '.$division->code()" :title="$division->name" :text="$division->tagline">
        <p class="max-w-2xl text-body-md text-muted">{{ $division->description }}</p>
        <div class="flex flex-wrap gap-3 pt-2">
            <a href="{{ route('contact', ['division' => $division->id]) }}" class="btn btn-primary">{{ __('site.nav.cta') }}</a>
            <a href="{{ route('services.index') }}" class="btn btn-ghost">{{ __('site.common.all_services') }}</a>
        </div>
        <x-slot:visual>
            <x-window :title="$division->slug" :badge="false"><div class="flex min-h-[300px] items-center justify-center">
                <x-dynamic-component :component="($isMockup ? 'mockup.' : 'visual.').$visual" />
            </div></x-window>
        </x-slot:visual>
    </x-page-hero>

    <section class="py-16 md:py-24">
        <div class="container-page grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <h2 class="mb-6 text-headline-lg font-semibold text-fg">{{ __('site.services.division_services') }}</h2>
                <ul class="grid gap-3 sm:grid-cols-2">
                    @foreach ($division->services as $service)
                        <li id="{{ $service->slug }}" class="card flex gap-3 p-5">
                            <x-icon :name="$service->icon ?: 'check'" class="mt-0.5 text-[22px] text-sky" />
                            <div><h3 class="text-body-md font-semibold text-fg">{{ $service->name }}</h3><p class="mt-1 text-body-sm text-muted">{{ $service->summary }}</p></div>
                        </li>
                    @endforeach
                </ul>
            </div>
            <aside class="flex flex-col gap-6 lg:col-span-4">
                <div class="card p-6">
                    <h2 class="mb-4 font-mono text-label-md uppercase text-subtle">{{ __('site.services.division_expertise') }}</h2>
                    <ul class="flex flex-col gap-2">
                        @foreach ((array) $division->expertise as $item)
                            <li class="flex items-center gap-2 text-body-md text-fg"><i class="size-1.5 rounded-full bg-brand" aria-hidden="true"></i>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                @if ($division->capabilities->isNotEmpty())
                    <div class="card p-6">
                        <h2 class="mb-4 font-mono text-label-md uppercase text-subtle">{{ __('site.services.division_capabilities') }}</h2>
                        <ul class="flex flex-col gap-2">
                            @foreach ($division->capabilities as $capability)
                                <li><a href="{{ route($capability->page === 'ai' ? 'ai' : 'engineering') }}#{{ $capability->slug }}" class="flex items-center justify-between gap-2 text-body-md text-fg hover:text-sky">{{ $capability->title }}<x-icon name="arrow_outward" class="text-[16px] text-subtle" /></a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>

    @if ($division->caseStudies->isNotEmpty())
        <section class="section bg-ink-950/60">
            <div class="container-page flex flex-col gap-8">
                <h2 class="text-headline-lg font-semibold text-fg">{{ __('site.services.division_cases') }}</h2>
                <div class="grid gap-4 md:grid-cols-3">@foreach ($division->caseStudies as $study)<x-case-card :study="$study" />@endforeach</div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="container-page flex flex-col gap-8">
            <h2 class="text-headline-lg font-semibold text-fg">{{ __('site.services.other_divisions') }}</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">@foreach ($others->take(4) as $other)<x-division-card :division="$other" />@endforeach</div>
        </div>
    </section>

    <x-cta-band />
</x-layouts.site>
