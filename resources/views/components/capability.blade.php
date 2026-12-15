{{-- Detailed offer: problem → solution → technology → value → approach. --}}
@props(['capability', 'index' => 0])
<article id="{{ $capability->slug }}" class="scroll-mt-24 grid gap-8 border-t border-line py-14 lg:grid-cols-12" data-reveal>
    <div class="flex flex-col gap-4 lg:col-span-4">
        <span class="font-mono text-label-md text-subtle">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
        <x-accent color="vermilion" class="size-12"><x-icon :name="$capability->icon" class="text-[26px]" /></x-accent>
        <h3 class="text-headline-lg font-semibold text-fg">{{ $capability->title }}</h3>
        <p class="text-body-md text-muted">{{ $capability->summary }}</p>
        @if ($capability->technologies->isNotEmpty())
            <div class="flex flex-wrap gap-2 pt-2">
                @foreach ($capability->technologies as $tech)<span class="chip">{{ $tech->name }}</span>@endforeach
            </div>
        @endif
    </div>
    <dl class="grid gap-px overflow-hidden rounded-xl border border-line bg-line sm:grid-cols-2 lg:col-span-8">
        @foreach (['problem' => 'report', 'solution' => 'lightbulb', 'technology' => 'memory', 'value' => 'trending_up', 'approach' => 'route'] as $field => $icon)
            <div @class(['flex flex-col gap-2 bg-ink-800 p-6', 'sm:col-span-2' => $field === 'approach'])>
                <dt class="flex items-center gap-2 font-mono text-label-md uppercase text-subtle">
                    <x-icon :name="$icon" :class="$field === 'value' ? 'text-[18px] text-brand-soft' : 'text-[18px] text-sky'" />
                    {{ __("site.capability.$field") }}
                </dt>
                <dd class="text-body-md text-fg/90">{{ $capability->$field }}</dd>
            </div>
        @endforeach
    </dl>
</article>
