{{-- Mark + wordmark, flat (Hum look: no outline, no shadow). EN: navy. AR: coral-700 (the mockups' coral-deep, AA on paper). On navy: plain cream. --}}
@props(['size' => 'md', 'locale' => null, 'onDark' => false])
@php
    $locale ??= app()->getLocale();
    [$mark, $text] = ['sm' => [34, 'text-[22px]'], 'md' => [48, 'text-[30px]'], 'lg' => [64, 'text-[40px]']][$size];
@endphp
<span {{ $attributes->class('inline-flex items-center gap-2.5') }}>
    <img src="{{ asset('brand/lamma-icon.svg') }}" alt="" width="{{ $mark }}" class="h-auto">
    <span
        lang="{{ $locale }}"
        @class([
            $text,
            'font-display font-extrabold leading-none',
            'text-cream' => $onDark,
            'wordmark' => ! $onDark,
            'text-navy' => ! $onDark && $locale !== 'ar',
            'text-coral-700' => ! $onDark && $locale === 'ar',
        ])
    >{{ $locale === 'ar' ? 'لمّة' : 'Lamma' }}</span>
</span>
