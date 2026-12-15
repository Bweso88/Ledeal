@props(['size' => 'md'])
<span {{ $attributes->class([
    'inline-flex items-center rounded-sm bg-brand font-display font-bold tracking-tight text-paper leading-none',
    'px-2.5 py-1.5 text-[19px]' => $size === 'md',
    'px-2 py-1 text-[15px]' => $size === 'sm',
]) }}>le deal.</span>
