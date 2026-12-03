{{-- A part of an app screen: a 2px navy rule on top (`rule-top`), a heading, an optional action beside it (the `action` slot), then the body.
     `level` is the heading level (2 by default; the page title is the h1). `id` ties the heading to the region for screen readers. --}}
@props(['title', 'id' => null, 'level' => 2])
@php $id ??= 'section-'.\Illuminate\Support\Str::slug($title).'-'.substr(md5($title), 0, 4); @endphp
<section {{ $attributes->class('rule-top flex min-w-0 flex-col gap-5') }} aria-labelledby="{{ $id }}">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h{{ $level }} id="{{ $id }}" class="font-display text-[1.44rem] font-extrabold leading-tight">{{ $title }}</h{{ $level }}>
        @isset($action)
            <div class="flex items-center gap-3">{{ $action }}</div>
        @endisset
    </div>

    {{ $slot }}
</section>
