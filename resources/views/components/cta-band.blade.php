<section class="border-t border-line">
    <div class="container-page py-20">
        <div class="relative overflow-hidden rounded-2xl border border-brand/30 bg-gradient-to-br from-brand/20 via-ink-800 to-ink-800 p-8 md:p-14">
            <div class="grid-bg pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
            <div class="relative flex flex-col items-start gap-6 md:flex-row md:items-end md:justify-between">
                <div class="flex max-w-2xl flex-col gap-3">
                    <h2 class="text-headline-lg md:text-display-md font-semibold text-fg">{{ __('site.home.cta_title') }}</h2>
                    <p class="text-body-lg text-muted">{{ __('site.home.cta_text') }}</p>
                </div>
                <a href="{{ route('contact') }}" class="btn btn-primary shrink-0">{{ __('site.nav.cta') }} <x-icon name="arrow_forward" class="text-[18px]" /></a>
            </div>
        </div>
    </div>
</section>
