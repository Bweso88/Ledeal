<x-layouts.site :title="__('site.meta.engineering.0')" :description="__('site.meta.engineering.1')">
    <x-page-hero :eyebrow="__('site.engineering.eyebrow')" :title="__('site.engineering.title')" :text="__('site.engineering.text')">
        <x-slot:visual>
            <x-window :title="tr('architecture · référence', 'architecture · reference')" :badge="false"><div class="h-[260px]"><x-visual.architecture /></div></x-window>
        </x-slot:visual>
    </x-page-hero>

    <section class="section !border-t-0">
        <div class="container-page flex flex-col gap-10">
            <x-section-head :title="__('site.engineering.attributes_title')" :text="__('site.engineering.attributes_text')" />
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach (__('site.engineering.attributes') as [$icon, $title, $text])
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
        <div class="container-page flex flex-col gap-10">
            <x-section-head :title="__('site.engineering.diagram_title')" :text="__('site.engineering.diagram_text')" />
            <div class="grid gap-4 lg:grid-cols-3">
                <x-window :title="tr('cloud · haute-disponibilité', 'cloud · high-availability')" :badge="false"><div class="h-[250px]"><x-visual.cloud /></div></x-window>
                <x-window :title="tr('données · pipeline', 'data · pipeline')" :badge="false"><div class="flex h-[250px] items-center"><x-visual.pipeline /></div></x-window>
                <x-window :title="tr('sécurité · défense-en-profondeur', 'security · defence-in-depth')" :badge="false"><div class="h-[250px]"><x-visual.security /></div></x-window>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-page">
            <x-section-head :eyebrow="__('site.engineering.eyebrow')" :title="__('site.engineering.capabilities_title')" />
            <div class="mt-10">
                @foreach ($capabilities as $capability)<x-capability :capability="$capability" :index="$loop->index" />@endforeach
            </div>
        </div>
    </section>

    <section class="section bg-ink-950/60">
        <div class="container-page flex flex-col gap-10">
            <x-section-head :title="__('site.engineering.stack_title')" :text="__('site.engineering.stack_text')" />
            <dl class="grid gap-px overflow-hidden rounded-xl border border-line bg-line md:grid-cols-3">
                @foreach (\App\Models\Technology::CATEGORIES as $key => $label)
                    @continue(! $technologies->has($key))
                    <div class="flex flex-col gap-3 bg-ink-800 p-6">
                        <dt class="font-mono text-label-md uppercase text-brand-soft">{{ $label }}</dt>
                        <dd class="flex flex-wrap gap-2">@foreach ($technologies[$key] as $tech)<span class="chip">{{ $tech->name }}</span>@endforeach</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <x-cta-band />
</x-layouts.site>
