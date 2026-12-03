{{-- Pick one. options: value => label, or value => ['label' => ..., 'lang' => 'ar', 'href' => '/x'].
     Bind with wire:model (add .live to sync instantly), or pass `selected` for a standalone control.
     An option with an `href` renders as a link (aria-current) instead of a button, e.g. the Log in / Sign up switch between pages, or the tabs of /me/games.
     Hum look: a paper-2 well with a soft rule, options 40px tall (the hit area is 44), the chosen one navy with cream text at weight 600. --}}
@props(['options', 'selected' => null, 'label' => null])
@php
    $model = $attributes->wire('model');
    $state = $model->value()
        ? '$wire.$entangle('.Js::from($model->value()).($model->hasModifier('live') ? ', true' : '').')'
        : Js::from($selected);
@endphp
<div
    x-data="{ value: {!! $state !!} }"
    role="group" @if ($label) aria-label="{{ $label }}" @endif
    {{ $attributes->whereDoesntStartWith('wire:model')->class('flex gap-1 rounded-btn border-2 border-rule-soft bg-paper-2 p-1') }}
>
    @foreach ($options as $value => $option)
        @php [$text, $lang, $href] = is_array($option) ? [$option['label'], $option['lang'] ?? null, $option['href'] ?? null] : [$option, null, null]; @endphp
        @if ($href)
            @php $current = (string) $value === (string) $selected; @endphp
            <a
                href="{{ $href }}"
                @if ($lang) lang="{{ $lang }}" @endif
                @if ($current) aria-current="page" @endif
                @class([
                    'relative flex h-10 grow items-center justify-center rounded-[10px] px-3 text-base transition-colors after:absolute after:inset-x-0 after:-inset-y-0.5',
                    'bg-navy font-semibold text-cream' => $current,
                    'text-navy hover:bg-paper-3' => ! $current,
                ])
            >{{ $text }}</a>
        @else
            <button
                type="button"
                @if ($lang) lang="{{ $lang }}" @endif
                x-on:click="value = {{ Js::from($value) }}"
                x-bind:aria-pressed="String(value) === {{ Js::from((string) $value) }}"
                x-bind:class="String(value) === {{ Js::from((string) $value) }} ? 'bg-navy font-semibold text-cream' : 'text-navy hover:bg-paper-3'"
                class="relative h-10 grow rounded-[10px] px-3 text-base transition-colors after:absolute after:inset-x-0 after:-inset-y-0.5"
            >{{ $text }}</button>
        @endif
    @endforeach
</div>
