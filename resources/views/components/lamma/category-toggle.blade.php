{{-- Multi-select category tile (the dashboard mockup's `.cat`): 48px tall, a 2px rule border, radius 14; on = the category's tint with a navy border and a navy check ring.
     `category` is a Category or array (slug, name). The icon comes from the slug (no emoji), the tint is stable per slug.
     Wire it up from the page: wire:click="toggleCategory({{ $id }})".
     state: off | partial (some subcategories chosen: aria-pressed="mixed", a dash instead of the check) | all; `selected` is the old on/off shorthand.
     A category with subcategories passes `expand` (attributes for the chevron button, e.g. ['wire:click' => 'toggleExpanded(3)']), `expanded` and the id of the
     panel it opens in `panel`; `subtitle` is the small line under the name ("2 of 7"). `icon` (default true) false drops the icon well, for the compact dashboard form. --}}
@props(['category', 'selected' => false, 'state' => null, 'subtitle' => null, 'expand' => null, 'expanded' => false, 'panel' => null, 'icon' => true])
@php
    $state ??= $selected ? 'all' : 'off';
    $slug = (string) data_get($category, 'slug');
    $iconName = \App\Support\CategoryStyle::icon($slug);
    $tint = \App\Support\CategoryStyle::tint($slug);
    $name = data_get($category, 'name');
@endphp
<div @class([
    'flex min-h-12 w-full items-stretch rounded-btn border-2 transition-colors',
    "$tint border-navy" => $state === 'all',
    'border-navy bg-card' => $state === 'partial',
    'border-rule-soft bg-card hover:border-navy' => $state === 'off',
])>
    <button
        type="button" aria-pressed="{{ ['all' => 'true', 'partial' => 'mixed', 'off' => 'false'][$state] }}"
        {{ $attributes->class('flex min-w-0 grow items-center gap-3 rounded-[12px] ps-3 text-start') }}
    >
        @if ($icon)
            <span @class(['flex size-8 shrink-0 items-center justify-center rounded-[10px]', 'bg-card' => $state === 'all', $tint => $state !== 'all'])>
                <x-lamma.icon :name="$iconName" :size="20" />
            </span>
        @endif
        <span class="flex min-w-0 grow flex-col py-1">
            <span class="font-semibold leading-tight">{{ $name }}</span>
            @if ($subtitle)
                <span class="text-[13px] leading-tight text-ink-muted">{{ $subtitle }}</span>
            @endif
        </span>
        @if ($state === 'all')
            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-navy text-cream">
                <x-lamma.icon name="check" :size="14" :stroke="3" />
            </span>
        @elseif ($state === 'partial')
            <span class="flex size-6 shrink-0 items-center justify-center rounded-full border-2 border-navy text-navy">
                <x-lamma.icon name="minus" :size="14" :stroke="3" />
            </span>
        @else
            <span class="size-6 shrink-0 rounded-full border-2 border-ink-muted"></span>
        @endif
    </button>

    @if ($expand !== null)
        <button
            type="button" aria-expanded="{{ $expanded ? 'true' : 'false' }}" @if ($panel) aria-controls="{{ $panel }}" @endif
            aria-label="{{ __('Subcategories of :category', ['category' => $name]) }}"
            {{ (new \Illuminate\View\ComponentAttributeBag($expand))->class('flex w-11 shrink-0 items-center justify-center rounded-e-[12px] text-navy') }}
        >
            <x-lamma.icon name="chevron-down" :size="22" :stroke="2.4" :class="$expanded ? 'rotate-180 motion-safe:transition-transform' : 'motion-safe:transition-transform'" />
        </button>
    @else
        <span class="w-3 shrink-0"></span>
    @endif
</div>
