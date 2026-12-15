@props(['eyebrow' => null, 'title', 'text' => null, 'center' => false, 'as' => 'h2'])
<div {{ $attributes->class(['flex flex-col gap-4 max-w-3xl', 'mx-auto items-center text-center' => $center]) }}>
    @if ($eyebrow)<span class="eyebrow">{{ $eyebrow }}</span>@endif
    <{{ $as }} class="text-headline-lg md:text-display-md font-semibold text-fg">{{ $title }}</{{ $as }}>
    @if ($text)<p class="text-body-lg text-muted">{{ $text }}</p>@endif
</div>
