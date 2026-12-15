{{-- Returns accent utility classes for a division accent key. --}}
@props(['color' => 'sky'])
@php
    $map = [
        'sky' => 'text-sky bg-sky/10 border-sky/25',
        'vermilion' => 'text-brand-soft bg-brand/12 border-brand/30',
        'amber' => 'text-amber bg-amber/10 border-amber/25',
        'emerald' => 'text-emerald bg-emerald/10 border-emerald/25',
        'indigo' => 'text-indigo bg-indigo/10 border-indigo/25',
    ];
@endphp
<span {{ $attributes->class(['inline-flex shrink-0 items-center justify-center rounded-md border', $map[$color] ?? $map['sky']]) }}>{{ $slot }}</span>
