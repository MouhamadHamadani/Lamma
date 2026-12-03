@props([
    'title',
    'description',
])

{{-- The page's one h1 (the navy panel's line of copy is a paragraph). Baloo 800 is a heading face. --}}
<div class="flex w-full flex-col gap-1.5">
    <h1 class="font-display text-[34px] font-extrabold leading-[1.1] sm:text-4xl lg:text-[44px]">{{ $title }}</h1>
    <p class="text-[17px] text-ink-muted">{{ $description }}</p>
</div>
