<x-layouts.site :title="__('site.meta.services.0')" :description="__('site.meta.services.1')">
    <x-page-hero :eyebrow="__('site.services.eyebrow')" :title="__('site.services.title')" :text="__('site.services.text')">
        <nav class="grid gap-2 pt-2 sm:grid-cols-2" aria-label="{{ __('site.footer.divisions') }}">
            @foreach ($divisions as $division)
                <a href="#{{ $division->slug }}" class="flex items-center gap-2 font-mono text-label-md text-subtle hover:text-fg">
                    <span class="text-brand-soft">{{ $division->code() }}</span>{{ $division->name }}
                </a>
            @endforeach
        </nav>
    </x-page-hero>

    @foreach ($divisions as $division)
        <section id="{{ $division->slug }}" class="scroll-mt-20 border-b border-line py-16 md:py-20 {{ $loop->even ? 'bg-ink-950/60' : '' }}">
            <div class="container-page grid gap-10 lg:grid-cols-12">
                <div class="flex flex-col gap-4 lg:col-span-4">
                    <div class="flex items-center gap-3">
                        <x-accent :color="$division->accent" class="size-12"><x-icon :name="$division->icon" class="text-[26px]" /></x-accent>
                        <span class="font-mono text-label-md text-subtle">{{ __('site.common.division') }} {{ $division->code() }}</span>
                    </div>
                    <h2 class="text-headline-lg font-semibold text-fg">{{ $division->name }}</h2>
                    <p class="text-body-md text-muted">{{ $division->summary }}</p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ((array) $division->expertise as $item)<span class="chip">{{ $item }}</span>@endforeach
                    </div>
                    <a href="{{ route('services.show', $division) }}" class="btn btn-ghost mt-2 self-start">{{ __('site.services.view') }} <x-icon name="arrow_forward" class="text-[18px]" /></a>
                </div>
                <ul class="grid gap-3 sm:grid-cols-2 lg:col-span-8">
                    @foreach ($division->services as $service)
                        <li class="card flex gap-3 p-4">
                            <x-icon :name="$service->icon ?: 'check'" class="mt-0.5 text-[20px] text-sky" />
                            <div>
                                <h3 class="text-body-md font-semibold text-fg">{{ $service->name }}</h3>
                                <p class="mt-0.5 text-body-sm text-muted">{{ $service->summary }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endforeach

    <x-cta-band />
</x-layouts.site>
