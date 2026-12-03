{{-- tone: white (a 1px edge rule on card paper) | coral | sun | teal | navy (soft tints) | line. size: sm 34 | md 36 | lg 40. A plain pill: no ring, no edge. --}}
@props(['tone' => 'white', 'size' => 'md', 'icon' => null])
<span {{ $attributes->class([
    'inline-flex items-center gap-2 whitespace-nowrap rounded-chip px-3.5 font-semibold',
    'h-[34px] text-[13px]' => $size === 'sm',
    'h-9 text-sm' => $size === 'md',
    'h-10 text-[15px]' => $size === 'lg',
    'border border-edge bg-card' => $tone === 'white',
    'bg-tint-coral' => $tone === 'coral',
    'bg-tint-sun' => $tone === 'sun',
    'bg-tint-teal' => $tone === 'teal',
    'bg-tint-navy' => $tone === 'navy',
    'bg-paper-3' => $tone === 'line',
]) }}>
    @if ($icon)
        <x-lamma.icon :name="$icon" :size="18" />
    @endif
    {{ $slot }}
</span>
