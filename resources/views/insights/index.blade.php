<x-layouts.site :title="__('site.meta.insights.0')" :description="__('site.meta.insights.1')">
    <x-page-hero :eyebrow="__('site.insights.eyebrow')" :title="__('site.insights.title')" :text="__('site.insights.text')" />
    <section class="py-16 md:py-24">
        <div class="container-page flex flex-col gap-10">
            @if ($articles->isEmpty())
                <p class="text-body-lg text-muted">{{ __('site.insights.empty') }}</p>
            @else
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">@foreach ($articles as $article)<x-article-card :article="$article" />@endforeach</div>
                {{ $articles->links() }}
            @endif
        </div>
    </section>
</x-layouts.site>
