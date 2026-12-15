<x-layouts.site :title="__('site.meta.ai.0')" :description="__('site.meta.ai.1')">
    <x-page-hero :eyebrow="__('site.ai.eyebrow')" :title="__('site.ai.title')" :text="__('site.ai.text')">
        <nav class="flex flex-wrap gap-2 pt-2" aria-label="{{ __('site.ai.capabilities_title') }}">
            @foreach ($capabilities as $capability)
                <a href="#{{ $capability->slug }}" class="chip hover:border-line-strong hover:text-fg">{{ $capability->title }}</a>
            @endforeach
        </nav>
        <x-slot:visual><x-window :title="tr('orchestration · multi-agents', 'orchestration · multi-agent')" class="p-1"><x-visual.agents /></x-window></x-slot:visual>
    </x-page-hero>

    <section class="section !border-t-0">
        <div class="container-page flex flex-col gap-10">
            <x-section-head :title="__('site.ai.principles_title')" />
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (__('site.ai.principles') as [$icon, $title, $text])
                    <div class="card flex flex-col gap-3 p-6" data-reveal>
                        <x-icon :name="$icon" class="text-[26px] text-brand-soft" />
                        <h3 class="text-title-lg font-semibold text-fg">{{ $title }}</h3>
                        <p class="text-body-sm text-muted">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-ink-950/60">
        <div class="container-page">
            <x-section-head :eyebrow="__('site.ai.eyebrow')" :title="__('site.ai.capabilities_title')" />
            <div class="mt-10">
                @foreach ($capabilities as $capability)<x-capability :capability="$capability" :index="$loop->index" />@endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-page grid gap-12 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-4"><x-section-head :title="__('site.ai.rag_title')" :text="__('site.ai.rag_text')" /></div>
            <div class="lg:col-span-8"><x-visual.rag /></div>
        </div>
    </section>

    <section class="section bg-ink-950/60">
        <div class="container-page flex flex-col gap-10">
            <x-section-head :title="__('site.ai.solutions_title')" :text="__('site.home.ai_note')" />
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($aiSolutions as $solution)
                    <article class="card flex flex-col gap-4 p-4" data-reveal>
                        <div class="h-[300px]"><x-dynamic-component :component="'mockup.'.$solution->mockup" compact /></div>
                        <h3 class="text-title-lg font-semibold text-fg">{{ $solution->title }}</h3>
                        <p class="text-body-sm text-muted">{{ $solution->outcome }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band />
</x-layouts.site>
