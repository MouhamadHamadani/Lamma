{{-- Auth shell (Phase 16A, the Hum look): a FLAT navy panel (no paper texture, no confetti) with the logo and one line of copy beside the form; the form side is paper.
     Below lg the panel is a slim navy header (logo and the language switch) above the form. One language switch, one logo link, one h1 (the page's own, in <x-auth-header>). --}}
@props(['title' => null])
@php
    $other = collect(array_keys(config('locales.supported')))->first(fn ($code) => $code !== app()->getLocale());
    $dir = fn (string $code) => config("locales.supported.{$code}.dir");
    $tagline = 'The quiz night for everyone';
@endphp
<x-layouts::lamma :title="$title">
    <div class="flex min-h-dvh flex-col lg:flex-row">
        <aside class="flex shrink-0 flex-col bg-navy text-cream lg:w-[42%] lg:max-w-[600px] lg:justify-between lg:px-[clamp(32px,4.4vw,64px)] lg:py-14">
            <div class="flex items-center justify-between gap-3 px-5 py-3 lg:items-start lg:p-0">
                <a href="{{ route('home') }}" class="relative inline-flex min-h-11 items-center">
                    <x-lamma.logo size="sm" on-dark class="lg:hidden" />
                    <x-lamma.logo size="lg" on-dark class="max-lg:hidden" />
                </a>
                <x-lamma.language-switcher on-dark />
            </div>

            <div class="hidden flex-col gap-3 lg:flex">
                <p class="font-display text-[clamp(36px,3.8vw,54px)] font-extrabold leading-[1.08]">{{ __($tagline) }}.</p>
                <p><span lang="{{ $other }}" dir="{{ $dir($other) }}" class="inline-block font-display text-[clamp(22px,2vw,28px)] font-bold text-coral">{{ __($tagline, [], $other) }}</span></p>
            </div>

            <div class="hidden lg:block" aria-hidden="true"></div>
        </aside>

        <main class="paper flex grow items-start justify-center px-5 pb-12 pt-8 sm:items-center lg:py-12">
            <div class="flex w-full max-w-[440px] flex-col gap-5">
                {{ $slot }}
            </div>
        </main>
    </div>
</x-layouts::lamma>
