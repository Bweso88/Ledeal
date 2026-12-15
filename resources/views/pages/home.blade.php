<x-layouts.site :title="__('site.meta.home.0')" :description="__('site.meta.home.1')">

    {{-- ───────── HERO ───────── --}}
    <section class="relative overflow-hidden">
        <div class="grid-bg pointer-events-none absolute inset-0" aria-hidden="true"></div>
        <div class="container-page relative grid gap-14 py-16 md:py-24 lg:grid-cols-12 lg:items-center">
            <div class="flex min-w-0 flex-col gap-6 lg:col-span-6">
                <span class="eyebrow">{{ __('site.home.eyebrow') }}</span>
                <h1 class="text-[36px] font-bold leading-[42px] tracking-[-0.8px] text-fg md:text-display-lg md:leading-[58px]">{{ __('site.home.title') }}</h1>
                <p class="max-w-xl text-body-lg text-muted">{{ __('site.home.text') }}</p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('contact') }}" class="btn btn-primary">{{ __('site.home.cta_primary') }} <x-icon name="arrow_forward" class="text-[18px]" /></a>
                    <a href="{{ route('ai') }}" class="btn btn-ghost">{{ __('site.home.cta_secondary') }}</a>
                </div>
                <dl class="mt-4 grid max-w-lg grid-cols-3 gap-4 border-t border-line pt-6">
                    @foreach (__('site.home.facts') as [$value, $label])
                        <div><dt class="sr-only">{{ $label }}</dt><dd class="font-display text-headline-md font-semibold text-fg">{{ $value }}</dd><dd class="font-mono text-label-sm uppercase text-subtle">{{ $label }}</dd></div>
                    @endforeach
                </dl>
            </div>
            <div class="min-w-0 lg:col-span-6"><x-visual.hero-stack /></div>
        </div>
    </section>

    {{-- ───────── BEYOND SOFTWARE DEVELOPMENT ───────── --}}
    <section class="section" id="beyond">
        <div class="container-page grid gap-14 lg:grid-cols-12 lg:items-center">
            <div class="flex flex-col gap-8 lg:col-span-6">
                <x-section-head :eyebrow="__('site.home.beyond_eyebrow')" :title="__('site.home.beyond_title')" :text="__('site.home.beyond_text')" />
                <p class="flex flex-wrap items-center gap-x-2 gap-y-2 font-mono text-label-md uppercase" aria-label="{{ implode(' + ', __('site.home.formula')) }}">
                    @foreach (__('site.home.formula') as $term)
                        <span class="rounded-sm border border-line-strong bg-ink-800 px-2.5 py-1.5 text-fg">{{ $term }}</span>
                        @unless ($loop->last)<span class="text-brand-soft" aria-hidden="true">+</span>@endunless
                    @endforeach
                </p>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach (__('site.home.pillars') as [$icon, $title, $text])
                        <div class="flex gap-3" data-reveal>
                            <x-icon :name="$icon" class="mt-0.5 text-[22px] text-brand-soft" />
                            <div><h3 class="text-title-lg font-semibold text-fg">{{ $title }}</h3><p class="mt-1 text-body-sm text-muted">{{ $text }}</p></div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="lg:col-span-6"><x-visual.convergence /></div>
        </div>
    </section>

    {{-- ───────── DIVISIONS ───────── --}}
    <section class="section bg-ink-950/60">
        <div class="container-page flex flex-col gap-12">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <x-section-head :eyebrow="__('site.home.divisions_eyebrow')" :title="__('site.home.divisions_title')" :text="__('site.home.divisions_text')" />
                <a href="{{ route('services.index') }}" class="btn btn-ghost shrink-0">{{ __('site.common.all_services') }}</a>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($divisions as $division)<x-division-card :division="$division" />@endforeach
            </div>
        </div>
    </section>

    {{-- ───────── AI & INTELLIGENT SYSTEMS ───────── --}}
    <section class="section" id="ai-systems">
        <div class="container-page flex flex-col gap-12">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <x-section-head :eyebrow="__('site.home.ai_eyebrow')" :title="__('site.home.ai_title')" :text="__('site.home.ai_text')" />
                <a href="{{ route('ai') }}" class="btn btn-ghost shrink-0">{{ __('site.home.ai_cta') }}</a>
            </div>
            <p class="flex items-start gap-2 rounded-md border border-amber/30 bg-amber/5 px-4 py-3 text-body-sm text-amber">
                <x-icon name="info" class="text-[18px]" /> {{ __('site.home.ai_note') }}
            </p>
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($aiSolutions as $solution)
                    <article class="card flex flex-col gap-5 p-5" data-reveal>
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-label-md text-subtle">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <x-icon :name="$solution->icon" class="text-[22px] text-brand-soft" />
                            </div>
                            <h3 class="text-title-lg font-semibold text-fg">{{ $solution->title }}</h3>
                            <p class="text-body-sm text-muted">{{ $solution->problem }}</p>
                            <span class="mt-1 font-mono text-label-sm uppercase text-subtle">{{ __('site.home.ai_how') }}</span>
                            <ol class="flex flex-col gap-1.5">
                                @foreach ((array) $solution->steps as $step)
                                    <li class="flex gap-2 text-body-sm text-muted"><span class="font-mono text-label-sm text-sky">{{ $loop->iteration }}</span>{{ $step }}</li>
                                @endforeach
                            </ol>
                        </div>
                        <div class="mt-auto min-h-[230px]"><x-dynamic-component :component="'mockup.'.$solution->mockup" /></div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ───────── THE ENGINEER IN THE AI ERA ───────── --}}
    <section class="section bg-ink-950/60">
        <div class="container-page grid gap-12 lg:grid-cols-12">
            <div class="flex flex-col gap-6 lg:col-span-5">
                <x-section-head :eyebrow="__('site.home.engineer_eyebrow')" :title="__('site.home.engineer_title')" :text="__('site.home.engineer_text')" />
                <blockquote class="border-l-2 border-brand pl-5 font-display text-headline-md text-fg">{{ tr('« ', '“') }}{{ __('site.home.engineer_quote') }}{{ tr(' »', '”') }}</blockquote>
            </div>
            <ol class="grid gap-px overflow-hidden rounded-xl border border-line bg-line sm:grid-cols-2 lg:col-span-7">
                @foreach (__('site.home.responsibilities') as $item)
                    <li class="flex items-start gap-3 bg-ink-800 px-5 py-4">
                        <span class="font-mono text-label-md text-brand-soft">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-body-md text-fg/90">{{ $item }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ───────── METHOD ───────── --}}
    <section class="section">
        <div class="container-page flex flex-col gap-12">
            <x-section-head :eyebrow="__('site.home.method_eyebrow')" :title="__('site.home.method_title')" />
            <ol class="grid gap-4 md:grid-cols-5">
                @foreach (__('site.home.method') as [$title, $text])
                    <li class="relative flex flex-col gap-2 border-t-2 border-line-strong pt-5" data-reveal>
                        <span class="absolute -top-[5px] left-0 size-2 rounded-full bg-brand" aria-hidden="true"></span>
                        <span class="font-mono text-label-md text-subtle">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="text-title-lg font-semibold text-fg">{{ $title }}</h3>
                        <p class="text-body-sm text-muted">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ───────── SECTORS & SCALE ───────── --}}
    <section class="section bg-ink-950/60">
        <div class="container-page flex flex-col gap-12">
            <x-section-head :eyebrow="__('site.home.sectors_eyebrow')" :title="__('site.home.sectors_title')" :text="__('site.home.sectors_text')" />
            <div class="grid gap-4 md:grid-cols-2">
                @foreach (__('site.home.scale') as [$title, $text])
                    <div class="card flex flex-col gap-2 p-6">
                        <x-icon :name="$loop->first ? 'rocket_launch' : 'corporate_fare'" class="text-[24px] text-sky" />
                        <h3 class="text-headline-md font-semibold text-fg">{{ $title }}</h3>
                        <p class="text-body-md text-muted">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
            <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($sectors as $sector)
                    <li><a href="{{ route('industries') }}#{{ $sector->slug }}" class="card card-hover flex items-center gap-3 px-4 py-3.5">
                        <x-icon :name="$sector->icon" class="text-[22px] text-brand-soft" />
                        <span class="text-body-md text-fg">{{ $sector->name }}</span>
                    </a></li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ───────── PORTFOLIO ───────── --}}
    @if ($caseStudies->isNotEmpty())
        <section class="section">
            <div class="container-page flex flex-col gap-10">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <x-section-head :eyebrow="__('site.home.portfolio_eyebrow')" :title="__('site.home.portfolio_title')" :text="__('site.portfolio.concept_note')" />
                    <a href="{{ route('portfolio.index') }}" class="btn btn-ghost shrink-0">{{ __('site.common.see_all') }}</a>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    @foreach ($caseStudies as $study)<x-case-card :study="$study" />@endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ───────── INSIGHTS ───────── --}}
    @if ($articles->isNotEmpty())
        <section class="section bg-ink-950/60">
            <div class="container-page flex flex-col gap-10">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <x-section-head :eyebrow="__('site.home.insights_eyebrow')" :title="__('site.home.insights_title')" />
                    <a href="{{ route('insights.index') }}" class="btn btn-ghost shrink-0">{{ __('site.common.see_all') }}</a>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    @foreach ($articles as $article)<x-article-card :article="$article" />@endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-band />
</x-layouts.site>
