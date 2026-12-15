<x-layouts.site :title="$article->seo_title ?: $article->title" :description="$article->seo_description ?: $article->excerpt" type="article"
    :schema="['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $article->title, 'description' => $article->excerpt, 'datePublished' => $article->published_at?->toIso8601String(), 'inLanguage' => app()->getLocale(), 'author' => ['@type' => 'Organization', 'name' => $article->author ?: config('agency.name')], 'publisher' => ['@type' => 'Organization', 'name' => config('agency.name')]]">
    <article>
        <header class="border-b border-line">
            <div class="container-page flex max-w-3xl flex-col gap-5 py-16 md:py-24">
                <a href="{{ route('insights.index') }}" class="flex items-center gap-1 font-mono text-label-md text-subtle hover:text-fg"><x-icon name="arrow_back" class="text-[16px]" />{{ __('site.nav.insights') }}</a>
                <span class="eyebrow">{{ __('site.insights.categories')[$article->category] ?? $article->category }}</span>
                <h1 class="text-[32px] font-bold leading-[38px] text-fg md:text-display-md md:leading-[46px]">{{ $article->title }}</h1>
                <p class="text-body-lg text-muted">{{ $article->excerpt }}</p>
                <p class="font-mono text-label-md text-subtle">{{ $article->author }} · {{ $article->published_at?->translatedFormat('d F Y') }} · {{ $article->reading_time }} {{ __('site.common.minutes') }}</p>
            </div>
        </header>
        <div class="container-page max-w-3xl py-12 md:py-16">
            <div class="prose-article">{!! $article->bodyHtml() !!}</div>
        </div>
    </article>
    @if ($others->isNotEmpty())
        <section class="section bg-ink-950/60">
            <div class="container-page flex flex-col gap-8">
                <h2 class="text-headline-lg font-semibold text-fg">{{ __('site.common.related') }}</h2>
                <div class="grid gap-4 md:grid-cols-2">@foreach ($others as $other)<x-article-card :article="$other" />@endforeach</div>
            </div>
        </section>
    @endif
    <x-cta-band />
</x-layouts.site>
