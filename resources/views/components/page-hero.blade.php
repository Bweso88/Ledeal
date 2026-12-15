@props(['eyebrow', 'title', 'text' => null])
<section class="relative overflow-hidden border-b border-line">
    <div class="grid-bg pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>
    <div class="container-page relative grid gap-12 py-16 md:py-24 lg:grid-cols-12 lg:items-center">
        <div @class(['flex min-w-0 flex-col gap-5', 'lg:col-span-6' => isset($visual), 'lg:col-span-9' => ! isset($visual)])>
            <span class="eyebrow">{{ $eyebrow }}</span>
            <h1 class="text-[34px] leading-[40px] tracking-[-0.6px] md:text-display-lg md:leading-[58px] font-bold text-fg">{{ $title }}</h1>
            @if ($text)<p class="max-w-2xl text-body-lg text-muted">{{ $text }}</p>@endif
            {{ $slot }}
        </div>
        @isset($visual)
            <div class="min-w-0 lg:col-span-6">{{ $visual }}</div>
        @endisset
    </div>
</section>
