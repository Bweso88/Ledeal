{{-- Application window frame used by interface mockups. --}}
@props(['title', 'badge' => true])
<div {{ $attributes->class('theme-dark flex h-full min-w-0 flex-col overflow-hidden rounded-lg border border-line-strong/70 bg-ink-850 shadow-[0_20px_60px_-20px_rgba(0,0,0,.6)]') }}>
    <div class="flex items-center gap-2 border-b border-line bg-ink-800 px-3 py-2">
        <span class="flex gap-1.5" aria-hidden="true"><i class="size-2 rounded-full bg-line-strong"></i><i class="size-2 rounded-full bg-line-strong"></i><i class="size-2 rounded-full bg-line-strong"></i></span>
        <span class="truncate font-mono text-label-sm text-subtle">{{ $title }}</span>
        @if ($badge)<span class="ml-auto shrink-0 rounded-sm border border-amber/30 px-1.5 py-0.5 font-mono text-[9px] uppercase tracking-wider text-amber">{{ __('site.common.concept_demo') }}</span>@endif
    </div>
    <div class="flex-1 p-3 text-body-sm">{{ $slot }}</div>
</div>
