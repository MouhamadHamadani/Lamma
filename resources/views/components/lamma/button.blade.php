{{-- Card stock that presses (the `card-stock` utility: a 2px navy ring and a hard bottom edge). variant: primary (coral) | teal (an "on" toggle, e.g. Ready) | dark | sun (CTA on navy)
     | quiet (transparent, ring only; `outline` is the old name) | danger (coral-700 text and ring, destructive) | link (`ghost` is the old name: a plain text link).
     size: sm 40 (app screens: dashboard, settings, tables; the hit area is 44) | md 56 (landing, auth, game) | lg 64 (game). Disabled is the native attribute: 55% opacity, no edge, not-allowed. --}}
@props(['variant' => 'primary', 'size' => 'md', 'icon' => null, 'href' => null, 'type' => 'button', 'onDark' => false, 'disabled' => false])
@php
    $disabled = (bool) $disabled;
    $tag = $href && ! $disabled ? 'a' : 'button';
    $variant = ['outline' => 'quiet', 'ghost' => 'link'][$variant] ?? $variant;
    $stock = $variant !== 'link';
    $fill = in_array($variant, ['primary', 'teal', 'dark', 'sun'], true);
@endphp
<{{ $tag }}
    @if ($tag === 'a') href="{{ $href }}" @else type="{{ $type }}" @disabled($disabled) @endif
    {{ $attributes->class([
        'inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold',
        'card-stock px-6' => $stock,
        'min-h-10 px-4 text-base after:absolute after:-inset-0.5' => $stock && $size === 'sm',
        'min-h-14 text-[17px]' => $stock && $size === 'md',
        'min-h-16 text-[19px]' => $stock && $size === 'lg',
        'bg-[image:var(--grain)]' => $fill,
        'bg-coral text-navy [--edge-color:var(--color-coral-700)]' => $variant === 'primary',
        'bg-teal text-navy [--edge-color:var(--color-teal-deep)]' => $variant === 'teal',
        'bg-navy text-cream [--edge-color:var(--color-navy-900)]' => $variant === 'dark',
        'bg-sun text-navy [--edge-color:var(--color-sun-deep)]' => $variant === 'sun',
        'bg-transparent [--edge-rest:0px]' => in_array($variant, ['quiet', 'danger'], true),
        'text-navy hover:bg-tint-sun' => $variant === 'quiet' && ! $onDark,
        'text-cream [--ring-color:var(--color-cream)] hover:bg-white/10' => $variant === 'quiet' && $onDark,
        'text-coral-700 [--ring-color:var(--color-coral-700)] hover:bg-tint-coral' => $variant === 'danger',
        'min-h-11 px-2 underline underline-offset-4 hover:no-underline' => ! $stock,
        'text-navy' => ! $stock && ! $onDark,
        'text-cream' => ! $stock && $onDark,
        'cursor-not-allowed opacity-55' => ! $stock && $disabled,
    ]) }}
>
    @if ($icon)
        <x-lamma.icon :name="$icon" :size="20" :stroke="2.4" />
    @endif
    {{ $slot }}
</{{ $tag }}>
