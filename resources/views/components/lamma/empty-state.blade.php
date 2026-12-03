{{-- What a region shows when there is nothing in it yet: a title, one sentence, and the ONE action that fills it (the slot). --}}
@props(['title', 'text' => null])
<div {{ $attributes->class('grid justify-items-start gap-3 py-4') }}>
    <h3 class="font-display text-xl font-extrabold leading-tight">{{ $title }}</h3>
    @if ($text)
        <p class="max-w-[52ch] text-ink-muted">{{ $text }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="flex flex-wrap items-center gap-3">{{ $slot }}</div>
    @endif
</div>
