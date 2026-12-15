<x-layouts.site :title="__('site.meta.industries.0')" :description="__('site.meta.industries.1')">
    <x-page-hero :eyebrow="__('site.industries.eyebrow')" :title="__('site.industries.title')" :text="__('site.industries.text')" />

    <section class="py-16 md:py-24">
        <div class="container-page grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($sectors as $sector)
                <article id="{{ $sector->slug }}" class="card flex scroll-mt-24 flex-col gap-4 p-6" data-reveal>
                    <x-accent color="vermilion" class="size-11"><x-icon :name="$sector->icon" class="text-[24px]" /></x-accent>
                    <h2 class="text-headline-md font-semibold text-fg">{{ $sector->name }}</h2>
                    <p class="text-body-md text-muted">{{ $sector->summary }}</p>
                    @if ($sector->challenges)
                        <div class="mt-auto border-t border-line pt-4">
                            <h3 class="mb-2 font-mono text-label-sm uppercase text-subtle">{{ __('site.industries.challenges') }}</h3>
                            <ul class="flex flex-col gap-1.5">
                                @foreach ((array) $sector->challenges as $challenge)
                                    <li class="flex gap-2 text-body-sm text-fg/85"><x-icon name="arrow_right" class="text-[18px] text-brand-soft" />{{ $challenge }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </section>

    <section class="section bg-ink-950/60">
        <div class="container-page grid gap-4 md:grid-cols-2">
            @foreach (__('site.home.scale') as [$title, $text])
                <div class="card flex flex-col gap-2 p-6">
                    <h2 class="text-headline-md font-semibold text-fg">{{ $title }}</h2>
                    <p class="text-body-md text-muted">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <x-cta-band />
</x-layouts.site>
