<x-layouts.site :title="__('site.meta.portfolio.0')" :description="__('site.meta.portfolio.1')">
    <x-page-hero :eyebrow="__('site.portfolio.eyebrow')" :title="__('site.portfolio.title')" :text="__('site.portfolio.text')">
        @if ($caseStudies->contains(fn ($study) => $study->isConcept()))
            <p class="flex max-w-2xl items-start gap-2 rounded-md border border-amber/30 bg-amber/5 px-4 py-3 text-body-sm text-amber"><x-icon name="info" class="text-[18px]" />{{ __('site.portfolio.concept_note') }}</p>
        @endif
    </x-page-hero>
    <section class="py-16 md:py-24">
        <div class="container-page">
            @if ($caseStudies->isEmpty())
                <p class="text-body-lg text-muted">{{ __('site.portfolio.empty') }}</p>
            @else
                <div class="grid gap-4 md:grid-cols-2">@foreach ($caseStudies as $study)<x-case-card :study="$study" />@endforeach</div>
            @endif
        </div>
    </section>
    <x-cta-band />
</x-layouts.site>
