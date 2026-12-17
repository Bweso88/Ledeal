@php($footerDivisions = \App\Models\Division::published()->ordered()->get(['id', 'slug', 'name']))
<footer class="border-t border-line bg-ink-950">
    <div class="container-page grid grid-cols-1 gap-10 py-16 md:grid-cols-2 lg:grid-cols-12">
        <div class="flex flex-col gap-4 lg:col-span-4">
            <a href="{{ route('home') }}" class="self-start"><x-logo /></a>
            <p class="max-w-sm text-body-sm text-subtle">{{ __('site.footer.desc') }}</p>
            <p class="font-mono text-label-sm uppercase tracking-[0.12em] text-subtle">Human expertise + AI + Engineering + Business</p>
        </div>
        <div class="flex flex-col gap-2.5 lg:col-span-2">
            <h2 class="mb-1 font-mono text-label-md font-semibold uppercase tracking-[0.1em] text-fg">{{ __('site.footer.explore') }}</h2>
            @foreach (['services.index' => 'services', 'ai' => 'ai', 'engineering' => 'engineering', 'industries' => 'industries', 'portfolio.index' => 'portfolio', 'insights.index' => 'insights', 'about' => 'about'] as $route => $key)
                <a href="{{ route($route) }}" class="text-body-sm text-subtle hover:text-fg">{{ __("site.nav.$key") }}</a>
            @endforeach
        </div>
        <div class="flex flex-col gap-2.5 lg:col-span-4">
            <h2 class="mb-1 font-mono text-label-md font-semibold uppercase tracking-[0.1em] text-fg">{{ __('site.footer.divisions') }}</h2>
            @foreach ($footerDivisions as $division)
                <a href="{{ route('services.show', $division) }}" class="text-body-sm text-subtle hover:text-fg">{{ $division->name }}</a>
            @endforeach
        </div>
        <div class="flex flex-col gap-2.5 lg:col-span-2">
            <h2 class="mb-1 font-mono text-label-md font-semibold uppercase tracking-[0.1em] text-fg">{{ __('site.footer.contact') }}</h2>
            <a href="mailto:{{ config('agency.email') }}" class="text-body-sm text-subtle hover:text-fg">{{ config('agency.email') }}</a>
            <a href="tel:{{ preg_replace('/[^+0-9]/', '', config('agency.phone')) }}" class="text-body-sm text-subtle hover:text-fg">{{ config('agency.phone') }}</a>
            <span class="text-body-sm text-fg/80">{{ config('agency.city') }}, {{ tr('République du Congo', 'Republic of the Congo') }}</span>
            <span class="text-body-sm text-subtle">{{ config('agency.offices') }}</span>
        </div>
    </div>
    <div class="border-t border-line">
        <div class="container-page flex flex-col items-center justify-between gap-3 py-5 sm:flex-row">
            <p class="text-body-sm text-subtle">© {{ date('Y') }} {{ config('agency.name') }} {{ __('site.footer.rights') }}</p>
            <a href="{{ route('admin.dashboard') }}" class="text-body-sm text-subtle hover:text-fg" rel="nofollow">{{ __('site.footer.admin') }}</a>
        </div>
    </div>
</footer>
