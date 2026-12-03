{{-- Ready (a teal-tint pill with a 2px teal ring and a check), Not ready (dashed edge) or Disconnected (dashed, muted). The state is always in the text, never colour alone.
     size: md 36 | sm 30 (phone). --}}
@props(['ready' => false, 'disconnected' => false, 'size' => 'md'])
@php $ready = $ready && ! $disconnected; @endphp
<span {{ $attributes->class([
    'inline-flex items-center gap-2 whitespace-nowrap rounded-chip px-3.5 font-semibold',
    'h-9 text-sm' => $size === 'md',
    'h-[30px] text-xs' => $size === 'sm',
    'bg-tint-teal text-navy shadow-[inset_0_0_0_2px_var(--color-teal)]' => $ready,
    'border-2 border-dashed border-ink-muted bg-card text-ink-muted' => ! $ready,
]) }}>
    @if ($ready)
        <x-lamma.icon name="check" :size="16" :stroke="3" />
        {{ __('Ready') }}
    @elseif ($disconnected)
        {{ __('Disconnected') }}
    @else
        {{ __('Not ready') }}
    @endif
</span>
