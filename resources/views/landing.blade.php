{{-- Public landing page, Phase 16A "Hum": docs/design/v2/landing.html rebuilt as Blade. Paper with grain, a banner then a bar that stays, a hero with the four answer tiles pressed on a torn strip,
     "how a round plays" with the host screen pinned beside three steps, the real categories, the languages demo, what you need, and a torn navy close with the podium.
     Kept from before: the join box (GET /join?code=), Host a game, Try a demo, the free line, the optional how-it-works clip, the consent banner, the two labelled navigations,
     and the language toggle. Every string is __(); the examples (a planet question, K7MP, Ali, Sara, Maya) are made up and say so nowhere because they are illustrations. --}}
@use('App\Support\Isolate')
@php
    // A guest is sent to log in by the page itself and comes back to room creation afterwards (and a new sign-up is counted as a host's).
    $hostUrl = route('rooms.create');
    $demoUrl = route('demo');
    $joinUrl = route('join');
    $showFree = (bool) config('lamma.landing.show_free_line');
    $nav = [['#how', __('How it works')]];
    if ($categories->isNotEmpty()) {
        $nav[] = ['#categories', __('Categories')];
    }
    $nav[] = ['#languages', __('Languages')];
    $nav[] = ['#hosts', __('For hosts')];
    // The bilingual demo shows both languages whatever the page language is.
    $t = fn (string $key, array $replace = [], string $locale = 'en') => __($key, $replace, $locale);
    // The four answers of the example question, in the game's colours and shapes (triangle, circle, square, diamond); Mars is the right one.
    $planets = [['Venus', 'a'], ['Mars', 'b'], ['Jupiter', 'c'], ['Saturn', 'd']];
    $link = 'rounded-input px-1 py-2 hover:underline underline-offset-4';
@endphp
<x-layouts::lamma :title="__('The quiz night for everyone')" :share="true">
<div class="lp paper">
    {{-- BANNER: scrolls away; the bar below stays --}}
    <p class="bg-sun px-4 py-2 text-center text-sm text-navy">{{ __("No app needed. It runs in your phone's browser.") }}</p>

    {{-- BAR --}}
    <header x-data="{ open: false }" class="paper sticky top-0 z-40 shadow-[0_1px_0_var(--color-rule-soft)]">
        <div class="lp-container relative flex h-16 items-center justify-between gap-3 min-[60rem]:h-[72px] min-[60rem]:gap-6">
            {{-- the smaller mark below 60rem keeps the bar inside 320px with the account menu in it --}}
            <a href="{{ route('home') }}" class="rounded-input">
                <x-lamma.logo size="sm" class="min-[60rem]:hidden" />
                <x-lamma.logo class="max-[59.99rem]:hidden" />
            </a>

            <nav class="hidden gap-10 min-[60rem]:flex" aria-label="{{ __('Main menu') }}">
                @foreach ($nav as [$href, $label])
                    <a href="{{ $href }}" class="{{ $link }}">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2 min-[60rem]:gap-4">
                <x-lamma.language-switcher />
                @auth
                    <x-lamma.user-menu />
                @else
                    <a href="{{ route('login') }}" class="hidden {{ $link }} min-[60rem]:block">{{ __('Log in') }}</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="hidden {{ $link }} min-[60rem]:block">{{ __('Sign up') }}</a>
                    @endif
                @endauth
                <x-lamma.button :href="$hostUrl" size="sm" class="max-sm:hidden">{{ __('Host a game') }}</x-lamma.button>

                <button
                    type="button" aria-controls="mobile-menu" x-on:click="open = ! open" x-bind:aria-expanded="open"
                    x-bind:aria-label="open ? {{ Js::from(__('Close menu')) }} : {{ Js::from(__('Open menu')) }}"
                    aria-label="{{ __('Open menu') }}"
                    class="card-stock flex size-10 items-center justify-center bg-card text-navy after:absolute after:-inset-0.5 min-[60rem]:hidden"
                >
                    <x-lamma.icon name="menu" :size="20" :stroke="2.2" x-show="! open" />
                    <x-lamma.icon name="x" :size="20" :stroke="2.2" x-show="open" x-cloak />
                </button>
            </div>

            <template x-if="open">
            <nav id="mobile-menu" aria-label="{{ __('Main menu') }}" x-on:click.outside="open = false" x-on:keydown.escape.window="open = false" class="card-surface absolute inset-x-4 top-full z-20 mt-2 flex flex-col p-3 min-[60rem]:hidden">
                @foreach ($nav as [$href, $label])
                    <a href="{{ $href }}" x-on:click="open = false" class="flex h-12 items-center rounded-input px-3 font-semibold hover:bg-paper-2">{{ $label }}</a>
                @endforeach
                @auth
                    <a href="{{ route('me.games') }}" class="flex h-12 items-center rounded-input px-3 font-semibold hover:bg-paper-2">{{ __('My games') }}</a>
                @else
                    <a href="{{ route('login') }}" class="flex h-12 items-center rounded-input px-3 font-semibold hover:bg-paper-2">{{ __('Log in') }}</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="flex h-12 items-center rounded-input px-3 font-semibold hover:bg-paper-2">{{ __('Sign up') }}</a>
                    @endif
                @endauth
            </nav>
            </template>
        </div>
    </header>

    <main id="main">
        @if (session('notice'))
            <div class="lp-container pt-4"><x-lamma.notice /></div>
        @endif

        {{-- HERO: the words and the two ways in on one side, a live room on the other (the host screen with its room code, three players getting ready and a phone beside it,
             built from the real components' look, not a picture); under it the torn strip with the four answer tiles. The join box is its own grid child so a phone shows
             the room before it, and a laptop shows it under the buttons. --}}
        <section class="relative flex flex-col">
            <div class="lp-hero">
                <div class="lp-container lp-hero__grid">
                    <div class="lp-hero__copy">
                        <h1 class="lp-h1 lp-h1--hero">{{ __('Turn any screen into a') }} <span class="lp-mark">{{ __('quiz show.') }}</span></h1>
                        <p class="lp-lead">{{ __('One screen shows the questions. Everyone answers from their own phone, in Arabic or English. Most points wins.') }}</p>

                        <div class="lp-hero__cta">
                            <x-lamma.button :href="$hostUrl" icon="play" data-test="host-button">{{ __('Host a game') }}</x-lamma.button>
                            <x-lamma.button :href="$demoUrl" variant="quiet" data-test="demo-button">{{ __('Try a demo') }}</x-lamma.button>
                        </div>
                        <div class="lp-hero__meta">
                            @if ($showFree)
                                <p class="font-semibold text-ink-muted" data-test="free-line">{{ __('Hosting and playing are free for now.') }}</p>
                            @endif
                            {{-- With a recorded clip (public/media/how-it-works.mp4) this opens it in a dialog; without one, it scrolls to the steps. --}}
                            <a
                                href="#how" class="inline-flex items-center gap-2 rounded-input font-semibold underline-offset-4 hover:underline" data-test="how-link"
                                @if ($howVideo) x-data x-on:click.prevent="$dispatch('open-dialog', { name: 'how-video' })" @endif
                            >
                                {{ __('See how it works') }}
                                <x-lamma.icon name="arrow-right" :size="18" :stroke="2.2" class="rtl:-scale-x-100" />
                            </a>
                        </div>
                    </div>

                    {{-- Joining from a phone is the other half of the page: it is up here, not at the bottom. --}}
                    <form action="{{ $joinUrl }}" method="get" class="lp-join card-surface" id="join">
                        <label for="join-code" class="font-semibold">{{ __('Got a room code?') }}</label>
                        <div class="flex flex-col gap-3 sm:flex-row">
                            <input
                                id="join-code" name="code" type="text" dir="ltr" maxlength="6" autocomplete="off" autocapitalize="characters" spellcheck="false" inputmode="text"
                                placeholder="{{ __('e.g. K7MP') }}"
                                class="h-14 min-w-0 grow rounded-input border-2 border-ink-muted bg-card px-4 text-center font-display text-2xl font-extrabold uppercase tracking-[6px] placeholder:text-ink-subtle placeholder:normal-case placeholder:tracking-normal sm:text-start"
                            >
                            <x-lamma.button type="submit" variant="dark">{{ __('Join game') }}</x-lamma.button>
                        </div>
                        <p class="text-sm text-ink-muted">{{ __("No app needed. It runs in your phone's browser.") }}</p>
                    </form>

                    {{-- The room, live: one picture of the first thing that happens. Decorative shapes float; the screen and the phone are one labelled image. --}}
                    <div class="lp-scene" role="img" aria-label="{{ __('The host screen showing a room code and three players getting ready, with a phone beside it') }}">
                        @foreach ([[0, 'coral', '2%', '3%', '-14deg', '0s'], [3, 'navy', '46%', '0%', '12deg', '-1.5s'], [1, 'teal', '56%', '93%', '0deg', '-3s'], [2, 'sun', '3%', '70%', '20deg', '-2s']] as [$shape, $tone, $x, $y, $turn, $delay])
                            <i class="lp-conf lp-conf--l" style="--cf:var(--color-{{ $tone }});--x:{{ $x }};--y:{{ $y }};--r:{{ $turn }};--d:{{ $delay }}" aria-hidden="true"><x-lamma.shape :index="$shape" :size="44" /></i>
                        @endforeach
                        <div class="lp-scene__in" aria-hidden="true">
                            <div class="lp-host">
                                <div class="lp-layer lp-s1">
                                    <p class="lp-note">{{ __('Type this code on your phone') }}</p>
                                    <div class="lp-code">
                                        <b style="--cc:var(--color-coral);--ce:var(--color-coral-700);--r:-4deg">K</b><b style="--cc:var(--color-teal);--ce:var(--color-teal-deep);--r:3deg">7</b><b style="--cc:var(--color-sun);--ce:var(--color-sun-deep);--r:-2deg">M</b><b style="--cc:var(--color-card);--ce:var(--color-edge);--r:4deg">P</b>
                                    </div>
                                    <ul class="lp-pills">
                                        @foreach ([['Ali', true], ['Sara', true], ['Maya', false]] as [$who, $ready])
                                            <li @class(['lp-pill', 'is-off' => ! $ready])>
                                                <i>@if ($ready)<x-lamma.icon name="check" :stroke="3.2" />@else{{ mb_substr(__($who), 0, 1) }}@endif</i>{{ __($who) }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="lp-phone">
                                <div class="lp-pl lp-p1">
                                    <div class="lp-av">{{ mb_substr(__('Ali'), 0, 1) }}</div>
                                    <p class="lp-pnote">{!! __(':ready of :total ready', ['ready' => Isolate::ltr(2), 'total' => Isolate::ltr(3)]) !!}</p>
                                    <div class="lp-pbtn"><x-lamma.icon name="check" :stroke="3.2" />{{ __("I'm ready") }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lp-strip lp-tear">
                <div
                    class="lp-container flex flex-col items-center gap-4"
                    x-data="{
                        open: false, said: '', timer: null,
                        pick(right) {
                            clearTimeout(this.timer)
                            this.open = true
                            this.said = right ? {{ Js::from(__('Correct, the answer is :answer', ['answer' => __('Mars')])) }} : {{ Js::from(__('Not quite, the answer is :answer', ['answer' => __('Mars')])) }}
                            this.timer = setTimeout(() => { this.open = false }, 3200)
                        },
                    }"
                >
                    <p class="text-center font-display text-[1.5625rem] font-bold">{{ __('Which planet is known as the Red Planet?') }}</p>
                    <div class="lp-tiles" x-bind:class="{ 'is-open': open }">
                        @foreach ($planets as $i => [$planet, $tone])
                            <button type="button" x-on:click="pick({{ $i === 1 ? 'true' : 'false' }})" @class(['lp-tile', 'lp-tile--'.$tone, 'is-right' => $i === 1])>
                                @if ($i === 1)
                                    <span class="lp-badge">{{ __('Correct') }}</span>
                                @endif
                                <x-lamma.shape :index="$i" :size="32" />
                                <span>{{ __($planet) }}</span>
                            </button>
                        @endforeach
                    </div>
                    <p class="sr-only" role="status" aria-live="polite" x-text="said"></p>
                </div>
            </div>
        </section>

        {{-- HOW A ROUND PLAYS: the host screen stays pinned while three steps scroll past; a phone sits on its corner. Without JavaScript it shows the first state. --}}
        <section id="how" class="lp-section">
            <div class="lp-container">
                <h2 class="lp-h2 mb-16">{{ __('How a round plays') }}</h2>
                <div
                    class="lp-pin"
                    x-data="{ state: 1 }"
                    x-init="
                        if ('IntersectionObserver' in window) {
                            const io = new IntersectionObserver((entries) => entries.forEach((e) => { if (e.isIntersecting) state = Number(e.target.dataset.state) }), { rootMargin: '-45% 0px -45% 0px' })
                            $root.querySelectorAll('.lp-panel').forEach((p) => io.observe(p))
                        }
                    "
                >
                    <div class="lp-stage" x-bind:data-state="state" data-state="1">
                        <div class="lp-host" role="img" aria-label="{{ __('The host screen at three moments of a game: the lobby, a question and the reveal') }}">
                            <div class="lp-layer lp-s1">
                                <p class="lp-note">{{ __('Type this code on your phone') }}</p>
                                <div class="lp-code">
                                    <b style="--cc:var(--color-coral);--ce:var(--color-coral-700);--r:-4deg">K</b><b style="--cc:var(--color-teal);--ce:var(--color-teal-deep);--r:3deg">7</b><b style="--cc:var(--color-sun);--ce:var(--color-sun-deep);--r:-2deg">M</b><b style="--cc:var(--color-tint-coral);--ce:var(--color-edge);--r:4deg">P</b>
                                </div>
                                <ul class="lp-pills">
                                    @foreach ([['Ali', true], ['Sara', true], ['Maya', false]] as [$who, $ready])
                                        <li @class(['lp-pill', 'is-off' => ! $ready])>
                                            <i>@if ($ready)<x-lamma.icon name="check" :stroke="3.2" />@else{{ mb_substr(__($who), 0, 1) }}@endif</i>{{ __($who) }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="lp-layer lp-s2">
                                <div class="lp-qrow"><span>{{ __('Question 3 / 10') }}</span><div class="lp-ring lp-num"><span>14</span></div></div>
                                <p class="lp-qtext">{{ __('Which planet is known as the Red Planet?') }}</p>
                                <div class="lp-grid4">
                                    @foreach ($planets as $i => [$planet, $tone])
                                        <div @class(['lp-mt', 'lp-tc-'.$tone, 'lp-mt--d' => $i === 3])><x-lamma.shape :index="$i" :size="32" /><span class="lp-tx">{{ __($planet) }}</span></div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="lp-layer lp-s3">
                                <div class="lp-reveal"><span class="lp-badge">{{ __('Correct') }}</span><x-lamma.shape :index="1" :size="32" style="width:7cqw;height:7cqw" />{{ __('Mars') }}</div>
                                <div class="lp-board">
                                    <p class="lp-bh">{{ __('Scoreboard') }}</p>
                                    <ul class="grid gap-[1.2cqw]">
                                        @foreach ([['Ali', 1, 'sun', 300, '+100'], ['Sara', 2, 'teal', 200, '+100'], ['Maya', 3, 'coral', 100, '+0']] as [$who, $rank, $colour, $score, $gain])
                                            <li><i style="--ac:var(--color-{{ $colour }})" class="lp-num">{{ $rank }}</i>{{ __($who) }}<em class="lp-num">{{ $gain }}</em><b class="lp-num">{{ $score }}</b></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="lp-phone" aria-hidden="true">
                            <div class="lp-pl lp-p1">
                                <div class="lp-av">{{ mb_substr(__('Ali'), 0, 1) }}</div>
                                <p class="lp-pnote">{!! __(':ready of :total ready', ['ready' => Isolate::ltr(2), 'total' => Isolate::ltr(3)]) !!}</p>
                                <div class="lp-pbtn"><x-lamma.icon name="check" :stroke="3.2" />{{ __("I'm ready") }}</div>
                            </div>
                            <div class="lp-pl lp-p2">
                                <div class="lp-timer"><i></i></div>
                                <div class="lp-pa">
                                    @foreach ($planets as $i => [$planet, $tone])
                                        <div @class(['lp-mt', 'lp-tc-'.$tone, 'lp-mt--d' => $i === 3])><x-lamma.shape :index="$i" :size="32" /><span class="lp-tx">{{ __($planet) }}</span></div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="lp-pl lp-p3">
                                <div class="lp-chk"><x-lamma.icon name="check" :stroke="3.2" /></div>
                                <p class="lp-h5">{{ __('Correct') }}</p>
                                <span class="lp-chip lp-num">+100</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid">
                        @foreach ([
                            [1, 'coral', 'Join with a short code', 'Friends type the code from the big screen or scan it. A nickname is all it takes.'],
                            [2, 'teal', 'Questions up front, answers in hand', 'The host screen asks and runs the timer. Every phone shows four coloured answers, each with its own shape.'],
                            [3, 'sun', 'Points land, then the podium', 'Scores update after every question. When it ends, play again with the same crowd.'],
                        ] as [$n, $tone, $title, $text])
                            <div class="lp-panel" data-state="{{ $n }}">
                                <span class="lp-step lp-num" style="--pc:var(--color-{{ $tone }});--pe:var(--color-{{ $tone === 'coral' ? 'coral-700' : $tone.'-deep' }})" aria-hidden="true">{{ $n }}</span>
                                <h3 class="lp-h3 !text-[clamp(1.75rem,1.2vw+1.4rem,2.441rem)] !leading-[1.15]">{{ __($title) }}</h3>
                                <p class="max-w-[40ch] text-[clamp(1.125rem,0.35vw+1rem,1.375rem)] leading-normal text-ink-muted">{{ __($text) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- CATEGORIES (real ones from the database) --}}
        @if ($categories->isNotEmpty())
            <section id="categories" class="lp-section pt-0">
                <div class="lp-container flex flex-col gap-10">
                    <div class="flex flex-col gap-4 min-[60rem]:flex-row min-[60rem]:items-end min-[60rem]:justify-between">
                        <h2 class="lp-h2">{{ __('Pick what you love') }}</h2>
                        <p class="lp-lead max-w-[38ch]">{{ __('Play one category or mix several in one game.') }}</p>
                    </div>
                    <ul @class([
                        'grid grid-cols-2 gap-4 min-[60rem]:grid-cols-3 min-[60rem]:gap-6',
                        [3 => 'xl:grid-cols-3', 4 => 'xl:grid-cols-4', 5 => 'xl:grid-cols-5', 6 => 'xl:grid-cols-6'][max(3, $categories->count())],
                    ])>
                        @foreach ($categories as $category)
                            <li class="{{ \App\Support\CategoryStyle::tint($category->slug) }} flex min-h-28 min-w-0 flex-col justify-between gap-4 rounded-card p-4 shadow-card min-[60rem]:min-h-[200px] min-[60rem]:p-6">
                                <span class="flex size-12 items-center justify-center rounded-btn bg-card">
                                    <x-lamma.icon :name="\App\Support\CategoryStyle::icon($category->slug)" :size="28" />
                                </span>
                                <span class="font-display text-lg font-bold min-[60rem]:text-[22px]">{{ $category->name }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif

        {{-- LANGUAGES: the host screen in one language or both (try it), and two phones in two languages. Each is tagged with its own language whatever the page language is. --}}
        <section id="languages" class="lp-section" style="background: var(--grain), var(--fibre), var(--color-paper-2)">
            <div class="lp-container grid items-center gap-16 min-[60rem]:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] min-[60rem]:gap-24" x-data="{ m: 'both' }">
                <div class="grid min-w-0 gap-6">
                    <h2 class="lp-h2">{{ __('Everyone plays in their language') }}</h2>
                    <p class="lp-lead">{{ __('Arabic and English share one room.') }}</p>
                    <fieldset class="grid min-w-0 gap-3 border-0 p-0">
                        <legend class="mb-3 font-semibold">{{ __('Big-screen language') }}</legend>
                        <div class="lp-seg">
                            @foreach ([['ar', config('locales.supported.ar.name')], ['en', config('locales.supported.en.name')], ['both', null]] as [$value, $name])
                                <input type="radio" name="host-language" id="hm-{{ $value }}" value="{{ $value }}" x-model="m" @checked($value === 'both')>
                                <label for="hm-{{ $value }}" @if ($name) lang="{{ $value }}" @endif>{{ $name ?? __('Both') }}</label>
                            @endforeach
                        </div>
                    </fieldset>
                    <p class="max-w-[52ch]">{{ __('Each phone picks its own language when it joins.') }}</p>
                </div>

                <div class="grid min-w-0 gap-10">
                    <div class="lp-host lp-host--q" dir="ltr" x-bind:dir="m === 'ar' ? 'rtl' : 'ltr'" aria-live="polite">
                        <div class="lp-layer">
                            <div class="lp-qrow">
                                <span lang="en" x-show="m !== 'ar'">{{ $t('Question 3 / 10') }}</span>
                                <span lang="ar" dir="rtl" x-show="m !== 'en'">{{ $t('Question 3 / 10', [], 'ar') }}</span>
                            </div>
                            <p class="lp-qtext">
                                <span lang="en" x-show="m !== 'ar'">{{ $t('Which planet is known as the Red Planet?') }}</span>
                                <span lang="ar" dir="rtl" x-show="m !== 'en'" x-bind:class="m === 'both' ? 'lp-sub' : ''">{{ $t('Which planet is known as the Red Planet?', [], 'ar') }}</span>
                            </p>
                            <div class="lp-grid4">
                                @foreach ($planets as $i => [$planet, $tone])
                                    <div @class(['lp-mt', 'lp-tc-'.$tone, 'lp-mt--d' => $i === 3])>
                                        <x-lamma.shape :index="$i" :size="32" />
                                        <span class="lp-tx">
                                            <span lang="en" x-show="m !== 'ar'">{{ $t($planet) }}</span>
                                            <span lang="ar" dir="rtl" x-show="m !== 'en'">{{ $t($planet, [], 'ar') }}</span>
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="lp-duo">
                        @foreach (['en', 'ar'] as $loc)
                            <div class="lp-pcard" lang="{{ $loc }}" dir="{{ $loc === 'ar' ? 'rtl' : 'ltr' }}">
                                <div class="lp-pci">
                                    <p class="lp-ph">{{ $loc === 'ar' ? $t(":name's phone, in Arabic", ['name' => $t('Sara', [], 'ar')], 'ar') : $t(":name's phone, in English", ['name' => $t('Ali', [], 'en')], 'en') }}</p>
                                    @foreach ($planets as $i => [$planet, $tone])
                                        <div @class(['lp-mt', 'lp-tc-'.$tone, 'lp-mt--d' => $i === 3, 'lp-picked' => $loc === 'en' && $i === 1])><x-lamma.shape :index="$i" :size="32" /><span class="lp-tx">{{ $t($planet, [], $loc) }}</span></div>
                                    @endforeach
                                    <p class="lp-pfoot">{{ $t($loc === 'en' ? 'Answer locked in' : 'Pick your answer', [], $loc) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- WHAT YOU NEED --}}
        <section id="hosts" class="lp-section">
            <div class="lp-container lp-need">
                <h2 class="lp-h2">{{ __('What you need') }}</h2>
                <ul class="lp-rows">
                    @foreach ([
                        ['One big screen', 'A laptop or a TV with a browser.'],
                        ['One phone each', 'Any phone with a browser. No app, no account.'],
                        ['A room code', 'The big screen shows it and players type it in.'],
                    ] as [$title, $text])
                        <li>
                            <h3 class="lp-h3 !text-[clamp(1.5rem,1vw+1.2rem,1.953rem)]">{{ __($title) }}</h3>
                            <p class="text-[clamp(1.125rem,0.35vw+1rem,1.375rem)] leading-snug text-ink-muted">{{ __($text) }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- CLOSE: ready, the two ways in again, a podium; the footer sits on the same torn navy --}}
        <section class="lp-close lp-tear">
            <div class="lp-container lp-close-grid">
                <div class="grid min-w-0 gap-10">
                    <h2 class="lp-h2 text-cream">{{ __('Ready for game night?') }}</h2>
                    <p class="lp-lead">{{ __('Create a room, share the code, and let the questions begin.') }}</p>
                    <div class="flex flex-wrap items-center gap-4">
                        <x-lamma.button variant="sun" :href="$hostUrl">{{ __('Host a game') }}</x-lamma.button>
                        <x-lamma.button variant="quiet" on-dark :href="$joinUrl">{{ __('Join a room') }}</x-lamma.button>
                    </div>
                    @if ($showFree)
                        <p class="font-semibold text-ink-on-dark">{{ __('Hosting and playing are free for now.') }}</p>
                    @endif
                </div>

                {{-- Decorative podium: 2nd, 1st, 3rd --}}
                <div class="lp-podium" aria-hidden="true">
                    @foreach ([[4, 10, 12, 'coral', 0], [88, 4, -8, 'teal', 1], [84, 30, 20, 'sun', 2], [6, 22, 0, 'cream', 3]] as [$x, $y, $r, $colour, $shape])
                        <span class="lp-conf" style="--x:{{ $x }}%;--y:{{ $y }}%;--r:{{ $r }}deg;--cf:var(--color-{{ $colour }})"><x-lamma.shape :index="$shape" :size="22" /></span>
                    @endforeach
                    <h3 class="font-display text-cream">{{ __(':name wins!', ['name' => __('Ali')]) }}</h3>
                    @foreach ([[2, 'Sara', 200], [1, 'Ali', 300], [3, 'Maya', 100]] as [$rank, $who, $score])
                        <div class="lp-pod lp-pod--{{ $rank }}"><span class="lp-nm">{{ __($who) }}</span><span class="lp-sc lp-num">{{ $score }}</span><div class="lp-bar2 lp-num">{{ $rank }}</div></div>
                    @endforeach
                </div>
            </div>

            {{-- FOOTER --}}
            <footer class="lp-container grid justify-items-start gap-6 pb-10 pt-24">
                <a href="{{ route('home') }}" class="rounded-input"><x-lamma.logo on-dark /></a>
                <p class="max-w-[30ch] font-display text-[1.953rem] font-bold leading-tight text-cream">{{ __('A quiz party game for friends and family.') }}</p>
                <nav class="flex flex-wrap gap-x-10 gap-y-2 text-cream" aria-label="{{ __('Footer menu') }}">
                    <a href="#how" class="rounded-input underline-offset-4 hover:underline">{{ __('How it works') }}</a>
                    @if ($categories->isNotEmpty())
                        <a href="#categories" class="rounded-input underline-offset-4 hover:underline">{{ __('Categories') }}</a>
                    @endif
                    @auth
                        <a href="{{ route('me.games') }}" class="rounded-input underline-offset-4 hover:underline">{{ __('My games') }}</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-input underline-offset-4 hover:underline">{{ __('Log in') }}</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-input underline-offset-4 hover:underline">{{ __('Sign up') }}</a>
                        @endif
                    @endauth
                    <x-lamma.cookie-settings />
                </nav>
                <p class="mt-6 text-sm text-paper-3">&copy; {{ now()->year }} Lamma · <span lang="ar">لمّة</span></p>
            </footer>
        </section>
    </main>

    @if ($howVideo)
        <x-lamma.dialog name="how-video" :title="__('How it works')" class="max-w-3xl!" x-on:close="$el.querySelector('video')?.pause()">
            <video controls playsinline preload="none" class="aspect-video w-full rounded-input bg-navy" @if ($howVideo['poster']) poster="{{ $howVideo['poster'] }}" @endif data-test="how-video">
                <source src="{{ $howVideo['src'] }}" type="video/mp4">
                @foreach ($howVideo['captions'] as $track)
                    <track kind="captions" src="{{ $track['src'] }}" srclang="{{ $track['lang'] }}" label="{{ $track['label'] }}" @if ($track['lang'] === app()->getLocale()) default @endif>
                @endforeach
            </video>
            <form method="dialog"><x-lamma.button variant="quiet" type="submit" class="w-full">{{ __('Close') }}</x-lamma.button></form>
        </x-lamma.dialog>
    @endif

    <x-lamma.consent-banner floating />
</div>
</x-layouts::lamma>
