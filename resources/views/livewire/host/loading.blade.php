{{-- What a lazy dashboard card shows until its data arrives: the shape of the card in paper bars, and a status line for screen readers.
     $label = what is loading, $rows = how many bars (3), $card = inside a card, as the open room is (false: bare, as the form and the table are). --}}
@php
    $rows ??= 3;
    $card ??= false;
@endphp
<div @class(['card-surface p-6' => $card, 'min-w-0']) role="status" aria-live="polite" data-test="loading">
    <span class="sr-only">{{ $label }}</span>
    <div class="grid gap-3" aria-hidden="true">
        <div class="lamma-skeleton"><i class="w-2/5"></i></div>
        <x-lamma.skeleton-rows :rows="$rows" :table="false" />
    </div>
</div>
