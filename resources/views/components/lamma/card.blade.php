{{-- A card for a form, a settings section or a block of the dashboard: radius 24, paper grain, a soft shadow, no outline. `sticker` (the old prop name) true = raised (default);
     false = flat: a 1px edge rule and no shadow, for a card that sits inside another. title / description add a heading block; the slot is the body. --}}
@props(['title' => null, 'description' => null, 'sticker' => true])
<section {{ $attributes->class([
    'flex flex-col gap-5 p-5 sm:p-6',
    'card-surface' => $sticker,
    'rounded-card border border-edge bg-card' => ! $sticker,
]) }}>
    @if ($title)
        <header class="flex flex-col gap-1">
            <h2 class="font-display text-2xl font-extrabold leading-tight">{{ $title }}</h2>
            @if ($description)
                <p class="text-[15px] leading-relaxed text-ink-muted">{{ $description }}</p>
            @endif
        </header>
    @endif

    {{ $slot }}
</section>
