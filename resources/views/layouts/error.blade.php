{{-- Shell for the error and maintenance pages (Hum look): a paper page, the logo, one big rounded number tile with a card-stock edge, one line of copy and the
     buttons (the slot). It must render when the database, the session or the cache is down, so: no query, no Livewire, no Echo, no
     script at all. The page language is chosen by the errors::* view composer (App\Support\ErrorPage).
     tone: sun | coral | teal (the tile). bilingual: show Arabic and English together (the maintenance page, which is rendered once by
     `php artisan down` and served to everyone), and skip the language switcher. inline: put the built CSS in the page (same reason). --}}
@props(['code', 'title', 'message', 'tone' => 'sun', 'bilingual' => false, 'inline' => false])
@php
    $locale = $bilingual ? 'ar' : app()->getLocale();
    $css = $inline ? \App\Support\ErrorPage::inlineCss() : null;
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ config("locales.supported.{$locale}.dir", 'ltr') }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="robots" content="noindex" />
        <title>{{ $code }} · {{ $title }} - {{ config('app.name') }}</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        @if ($css !== null)
            <style>{!! $css !!}</style>
        @else
            {!! \App\Support\ErrorPage::assets() !!}
        @endif
    </head>
    <body class="lamma paper min-h-dvh bg-cream font-sans text-navy antialiased">
        <main class="relative flex min-h-dvh flex-col items-center justify-center gap-8 px-5 py-24 text-center">
            @unless ($bilingual)
                <x-lamma.language-switcher class="absolute end-5 top-5" />
            @endunless

            <a href="{{ route('home') }}" class="absolute start-5 top-5 inline-flex min-h-11 items-center"><x-lamma.logo :locale="$locale" size="sm" /></a>

            {{-- The number tile: card stock (a 2px navy ring and a hard bottom edge), not a button, so it never lifts. --}}
            <div
                @class([
                    'card-stock pointer-events-none flex size-[clamp(168px,44vw,232px)] items-center justify-center rounded-panel! bg-[image:var(--grain)] font-display text-[clamp(64px,17vw,104px)] font-extrabold leading-none [--edge-rest:10px]',
                    'bg-sun [--edge-color:var(--color-sun-deep)]' => $tone === 'sun',
                    'bg-coral [--edge-color:var(--color-coral-700)]' => $tone === 'coral',
                    'bg-teal [--edge-color:var(--color-teal-deep)]' => $tone === 'teal',
                ])
                dir="ltr" role="img" aria-label="{{ __('Error :code', ['code' => $code]) }}" data-test="error-code"
            >{{ $code }}</div>

            <div class="flex max-w-[34rem] flex-col gap-3">
                <h1 class="font-display text-[clamp(32px,6vw,48px)] font-extrabold leading-[1.1]">{{ $title }}</h1>
                <p class="text-lg leading-relaxed text-ink-muted">{{ $message }}</p>
                {{ $extra ?? '' }}
            </div>

            <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center">
                {{ $slot }}
            </div>
        </main>
    </body>
</html>
