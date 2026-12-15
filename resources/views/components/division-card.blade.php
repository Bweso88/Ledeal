@props(['division'])
<a href="{{ route('services.show', $division) }}" class="card card-hover group flex h-full flex-col gap-4 p-6" data-reveal>
    <div class="flex items-start justify-between">
        <x-accent :color="$division->accent" class="size-11"><x-icon :name="$division->icon" class="text-[24px]" /></x-accent>
        <span class="font-mono text-label-md text-subtle">{{ $division->code() }}</span>
    </div>
    <h3 class="text-title-lg font-semibold text-fg">{{ $division->name }}</h3>
    <p class="flex-1 text-body-sm text-muted">{{ $division->summary }}</p>
    <span class="flex items-center justify-between border-t border-line pt-4 font-mono text-label-md text-subtle">
        @isset($division->services_count){{ $division->services_count }} {{ __('site.services.services_count') }}@endisset
        <x-icon name="arrow_outward" class="text-[18px] transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-brand-soft" />
    </span>
</a>
