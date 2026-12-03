{{-- Language toggle: shows the OTHER language ("عربي" on an English page, "EN" on an Arabic one) and links to locale.switch.
     A full reload (not wire:navigate) so <html lang dir> flips with it. A 2px navy pill, 40px tall with a 44px hit area. `onDark` for a navy surface. --}}
@props(['onDark' => false])
@foreach (config('locales.supported') as $code => $locale)
    @unless ($code === app()->getLocale())
        <a
            href="{{ route('locale.switch', $code) }}"
            lang="{{ $code }}"
            hreflang="{{ $code }}"
            aria-label="{{ $locale['name'] }}"
            data-test="locale-switch-{{ $code }}"
            {{ $attributes->class([
                'relative inline-flex h-10 min-w-11 items-center justify-center rounded-chip border-2 px-4 font-semibold transition-colors after:absolute after:-inset-0.5',
                'border-navy text-navy hover:bg-tint-sun' => ! $onDark,
                'border-cream text-cream hover:bg-white/10' => $onDark,
            ]) }}
        >{{ $locale['short'] }}</a>
    @endunless
@endforeach
