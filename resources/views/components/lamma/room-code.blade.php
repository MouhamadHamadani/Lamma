{{-- hero: big tilted card-stock tiles (the host lobby), which drop in one after the other when the page opens: each has a hard bottom edge in a deeper shade of its own colour.
     card: the same tiles scaled to fit a card on a phone (the dashboard's open room): six tiles are 8.8em wide, so 44px at most and 8.2vw below that keeps them inside 320px.
     chip: small pill, the slot is an optional label ("Room"). Always left-to-right. --}}
@props(['code', 'size' => 'hero'])
@php
    $code = strtoupper($code);
    $tiles = [
        'bg-coral [--e:var(--color-coral-700)] -rotate-3',
        'bg-teal [--e:var(--color-teal-deep)] rotate-2',
        'bg-sun [--e:var(--color-sun-deep)] -rotate-2',
        'bg-card [--e:var(--color-edge)] rotate-3',
    ];
@endphp
@if ($size === 'chip')
    <span dir="ltr" {{ $attributes->class('inline-flex h-10 items-center gap-2 rounded-chip border border-edge bg-card px-3.5 text-sm font-semibold') }}>
        {{ $slot }}
        <span class="font-display text-lg font-extrabold tracking-[3px]">{{ $code }}</span>
    </span>
@else
    {{-- The font size drives the tile size (em), so one clamp() scales the whole row. --}}
    <div
        dir="ltr" role="img" aria-label="{{ implode(' ', mb_str_split($code)) }}"
        {{ $attributes->class(['flex gap-[.2em]', 'text-[clamp(64px,6.5vw,120px)]' => $size !== 'card', 'text-[clamp(26px,8.2vw,44px)]' => $size === 'card']) }}
    >
        @foreach (mb_str_split($code) as $n => $char)
            <span
                aria-hidden="true"
                class="{{ $tiles[$n % 4] }} flex h-[1.565em] w-[1.3em] items-center justify-center rounded-[.2em] bg-[image:var(--grain)] font-display font-extrabold leading-none text-navy shadow-[inset_0_2px_0_var(--hi),0_.06em_0_0_var(--e)] motion-safe:animate-tile-bounce motion-reduce:animate-fade-in"
            style="animation-delay: {{ $n * 90 }}ms"
            >{{ $char }}</span>
        @endforeach
    </div>
@endif
