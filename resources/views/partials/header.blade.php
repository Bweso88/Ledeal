@php
    $links = [
        'services.index' => 'services', 'ai' => 'ai', 'engineering' => 'engineering', 'industries' => 'industries',
        'portfolio.index' => 'portfolio', 'insights.index' => 'insights', 'about' => 'about',
    ];
    $isActive = fn (string $route) => request()->routeIs(str_replace('.index', '.*', $route)) || request()->routeIs($route);
    $other = app()->getLocale() === 'fr' ? 'en' : 'fr';
@endphp
<header class="sticky top-0 z-50 border-b border-line/80 bg-ink-900/85 backdrop-blur-md">
    <div class="container-page flex h-[72px] items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="{{ config('agency.name') }} — {{ __('site.nav.home') }}">
            <x-logo />
            <span class="hidden font-mono text-label-sm uppercase tracking-[0.14em] text-subtle 2xl:block">{{ __('site.positioning_short') }}</span>
        </a>

        <nav aria-label="{{ __('site.nav.main') }}" class="hidden items-center gap-5 xl:flex">
            @foreach ($links as $route => $key)
                <a href="{{ route($route) }}" @class([
                    'whitespace-nowrap font-mono text-label-lg font-medium transition-colors',
                    'text-fg' => $isActive($route),
                    'text-subtle hover:text-fg' => ! $isActive($route),
                ]) @if ($isActive($route)) aria-current="page" @endif>{{ __("site.nav.$key") }}</a>
            @endforeach
        </nav>

        <div class="flex shrink-0 items-center gap-3">
            <a href="{{ localized_url($other) }}" hreflang="{{ $other }}" lang="{{ $other }}"
               class="inline-flex items-center gap-1 rounded-full border border-line-strong px-3 py-1.5 font-mono text-label-md"
               title="{{ __('site.nav.switch_lang') }}">
                <span @class(['text-fg' => app()->getLocale() === 'fr', 'text-subtle' => app()->getLocale() !== 'fr'])>FR</span>
                <span class="text-line-strong">/</span>
                <span @class(['text-fg' => app()->getLocale() === 'en', 'text-subtle' => app()->getLocale() !== 'en'])>EN</span>
            </a>
            <a href="{{ route('contact') }}" class="btn btn-primary hidden !py-2.5 sm:inline-flex">{{ __('site.nav.cta') }}</a>

            <details data-menu class="group relative xl:hidden">
                <summary class="flex size-10 cursor-pointer list-none items-center justify-center rounded border border-line-strong [&::-webkit-details-marker]:hidden" aria-label="{{ __('site.nav.menu') }}">
                    <span class="group-open:hidden"><x-icon name="menu" /></span>
                    <span class="hidden group-open:inline"><x-icon name="close" /></span>
                </summary>
                <nav aria-label="{{ __('site.nav.main') }}" class="absolute right-0 top-12 w-64 rounded-lg border border-line bg-ink-800 p-2 shadow-2xl">
                    @foreach ($links + ['contact' => 'contact'] as $route => $key)
                        <a href="{{ route($route) }}" class="block rounded px-3 py-2.5 font-mono text-label-lg text-muted hover:bg-ink-700 hover:text-fg">{{ __("site.nav.$key") }}</a>
                    @endforeach
                </nav>
            </details>
        </div>
    </div>
</header>
