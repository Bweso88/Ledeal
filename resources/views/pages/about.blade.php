<x-layouts.site :title="__('site.meta.about.0')" :description="__('site.meta.about.1')">
    <x-page-hero :eyebrow="__('site.about.eyebrow')" :title="__('site.about.title')" :text="__('site.about.text')" />

    <section class="py-16 md:py-24">
        <div class="container-page grid gap-6 md:grid-cols-2">
            @foreach (['vision', 'mission'] as $block)
                <div class="card flex flex-col gap-4 p-8">
                    <span class="eyebrow">{{ __("site.about.{$block}_label") }}</span>
                    <h2 class="text-headline-md font-semibold text-fg">{{ __("site.about.{$block}_title") }}</h2>
                    <p class="text-body-md text-muted">{{ __("site.about.{$block}_text") }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="section bg-ink-950/60">
        <div class="container-page grid gap-12 lg:grid-cols-12 lg:items-center">
            <div class="flex flex-col gap-6 lg:col-span-6">
                <x-section-head :eyebrow="__('site.home.engineer_eyebrow')" :title="__('site.home.engineer_title')" :text="__('site.home.engineer_text')" />
                <p class="flex flex-wrap items-center gap-2 font-mono text-label-md uppercase">
                    @foreach (__('site.home.formula') as $term)
                        <span class="rounded-sm border border-line-strong bg-ink-800 px-2.5 py-1.5 text-fg">{{ $term }}</span>
                        @unless ($loop->last)<span class="text-brand-soft" aria-hidden="true">+</span>@endunless
                    @endforeach
                </p>
            </div>
            <div class="lg:col-span-6"><x-visual.convergence /></div>
        </div>
    </section>

    <section class="section">
        <div class="container-page flex flex-col gap-10">
            <x-section-head :title="__('site.about.values_title')" />
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (__('site.about.values') as [$icon, $title, $text])
                    <div class="card flex flex-col gap-3 p-6" data-reveal>
                        <x-icon :name="$icon" class="text-[26px] text-sky" />
                        <h3 class="text-title-lg font-semibold text-fg">{{ $title }}</h3>
                        <p class="text-body-sm text-muted">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-ink-950/60">
        <div class="container-page grid gap-10 lg:grid-cols-2 lg:items-center">
            <x-section-head :eyebrow="__('site.about.roots_label')" :title="__('site.about.roots_title')" :text="__('site.about.roots_text')" />
            <figure class="card relative overflow-hidden p-8" aria-label="{{ config('agency.offices') }}">
                <div class="grid-bg pointer-events-none absolute inset-0 opacity-70" aria-hidden="true"></div>
                <ul class="relative grid grid-cols-3 gap-4 text-center">
                    @foreach ([['public', tr('Afrique', 'Africa'), tr('Ancrage', 'Roots')], ['euro', tr('Europe', 'Europe'), tr('Clients & partenaires', 'Clients & partners')], ['language', tr('Amérique du Nord', 'North America'), tr('Clients & partenaires', 'Clients & partners')]] as [$icon, $region, $role])
                        <li class="flex flex-col items-center gap-2">
                            <x-accent :color="$loop->first ? 'vermilion' : 'sky'" class="size-14"><x-icon :name="$icon" class="text-[28px]" /></x-accent>
                            <span class="font-display text-title-lg font-semibold text-fg">{{ $region }}</span>
                            <span class="font-mono text-label-sm uppercase text-subtle">{{ $role }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="relative mt-8 text-center font-mono text-label-md uppercase tracking-[0.12em] text-muted">FR · EN · {{ tr('équipes bilingues', 'bilingual teams') }}</p>
            </figure>
        </div>
    </section>

    <x-cta-band />
</x-layouts.site>
