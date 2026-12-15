{{-- Scolia: one mobile app, a branded space per school (white label). --}}
@props(['compact' => false])
<figure class="flex h-full items-center justify-center gap-4" aria-label="Scolia">
    @foreach ([['#2563EB', tr('École Les Palmiers', 'Les Palmiers School')], ['#16A34A', tr('Collège Horizon', 'Horizon College')]] as $i => [$color, $school])
        <div class="w-[170px] rounded-[22px] border border-line-strong bg-ink-950 p-1.5 shadow-2xl {{ $i === 1 ? 'hidden sm:block '.($compact ? '' : 'translate-y-4') : '' }}">
            <div class="flex flex-col gap-1.5 overflow-hidden rounded-[16px] bg-ink-800 pb-2 text-[10px]">
                <div class="px-2.5 py-2 text-white" style="background: {{ $color }}">
                    <span class="block font-mono text-[8.5px] uppercase opacity-80">{{ $school }}</span>
                    <span class="font-display text-[12px] font-semibold">{{ tr('Cahier de liaison', 'Liaison notebook') }}</span>
                </div>
                @foreach ([['menu_book', tr('Devoirs pour demain', 'Homework for tomorrow'), '2'], ['event_busy', tr('Absence à justifier', 'Absence to justify'), '1'], ['campaign', tr('Réunion parents jeudi', 'Parents’ meeting Thursday'), null], ['chat', tr('Message du professeur', 'Message from teacher'), '1']] as $r => [$icon, $label, $badge])
                    @continue($compact && $r === 2)
                    <div class="mx-2 flex items-center gap-1.5 rounded-md border border-line bg-ink-700 px-2 py-1.5">
                        <x-icon :name="$icon" class="text-[13px] text-sky" />
                        <span class="flex-1 truncate text-muted">{{ $label }}</span>
                        @if ($badge)<span class="rounded-full px-1.5 font-mono text-[8.5px] text-white" style="background: {{ $color }}">{{ $badge }}</span>@endif
                    </div>
                @endforeach
                @unless ($compact)<span class="mt-0.5 text-center font-mono text-[8px] text-subtle">Powered by Scolia</span>@endunless
            </div>
        </div>
    @endforeach
</figure>
