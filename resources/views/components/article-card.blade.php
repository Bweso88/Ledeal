@props(['article'])
<a href="{{ route('insights.show', $article) }}" class="card card-hover group flex h-full flex-col gap-4 p-6" data-reveal>
    <div class="flex items-center justify-between font-mono text-label-md text-subtle">
        <span class="text-brand-soft uppercase">{{ __('site.insights.categories')[$article->category] ?? $article->category }}</span>
        <span>{{ $article->published_at?->translatedFormat('d M Y') }}</span>
    </div>
    <h3 class="text-title-lg font-semibold text-fg group-hover:text-white">{{ $article->title }}</h3>
    <p class="flex-1 text-body-sm text-muted">{{ $article->excerpt }}</p>
    <span class="font-mono text-label-md text-subtle">{{ $article->reading_time }} {{ __('site.common.minutes') }}</span>
</a>
