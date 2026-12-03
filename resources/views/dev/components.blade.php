{{-- Local-only visual check of every <x-lamma.*> component, once in English (LTR) and once in Arabic (RTL). Route: /_components. --}}
<x-layouts::lamma>
    @php
        $original = app()->getLocale();
        $planets = [['Venus', 'الزهرة'], ['Mars', 'المريخ'], ['Jupiter', 'المشتري'], ['Saturn', 'زحل']];
        $endsAt = now()->addSeconds(12);
        $endsSoon = now()->addSeconds(4);
        $icons = ['check', 'share', 'x', 'lock', 'arrow-right', 'menu', 'play', 'monitor', 'phone', 'trophy', 'chart', 'sliders', 'clock', 'arrows-v', 'globe', 'flask', 'ball', 'landmark', 'film', 'utensils', 'bulb', 'leaf', 'compass', 'sparkles', 'home', 'chevron-down', 'logout', 'user', 'trash', 'copy', 'plus', 'refresh', 'qr', 'key', 'camera', 'target'];
    @endphp

    <main class="mx-auto max-w-[1600px] space-y-20 p-8">
        <h1 class="font-display text-5xl font-extrabold">Lamma components</h1>

        @foreach (['en', 'ar'] as $loc)
            @php
                app()->setLocale($loc);
                $ar = $loc === 'ar';
                $samplePhoto = 'data:image/svg+xml;utf8,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" fill="gold"/><circle cx="32" cy="26" r="11" fill="midnightblue"/><path d="M10 64c2-16 12-22 22-22s20 6 22 22z" fill="tomato"/></svg>');
                $players = [
                    ['nickname' => $ar ? 'سارة' : 'Sara', 'locale' => $loc, 'is_ready' => true, 'avatar_url' => $samplePhoto],
                    ['nickname' => $ar ? 'علي' : 'Ali', 'locale' => 'ar', 'is_ready' => true],
                    ['nickname' => $ar ? 'مايا' : 'Maya', 'locale' => 'en', 'is_ready' => false],
                ];
                $categories = [
                    ['slug' => 'geography', 'name' => $ar ? 'جغرافيا' : 'Geography'],
                    ['slug' => 'science', 'name' => $ar ? 'علوم' : 'Science'],
                    ['slug' => 'sports', 'name' => $ar ? 'رياضة' : 'Sports'],
                    ['slug' => 'history', 'name' => $ar ? 'تاريخ' : 'History'],
                    ['slug' => 'movies-tv', 'name' => $ar ? 'أفلام ومسلسلات' : 'Movies & TV'],
                    ['slug' => 'food-drink', 'name' => $ar ? 'طعام وشراب' : 'Food & Drink'],
                ];
            @endphp

            <section lang="{{ $loc }}" dir="{{ $ar ? 'rtl' : 'ltr' }}" class="space-y-12 rounded-panel border-2 border-line bg-white p-8">
                <h2 class="font-display text-4xl font-extrabold">{{ $ar ? 'العربية (RTL)' : 'English (LTR)' }}</h2>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Logo · language switcher · chips · room code</h3>
                    <div class="flex flex-wrap items-center gap-8">
                        <x-lamma.logo size="sm" />
                        <x-lamma.logo size="md" />
                        <x-lamma.logo size="lg" />
                        <span class="inline-flex rounded-card bg-navy p-5"><x-lamma.logo size="md" on-dark /></span>
                        <x-lamma.language-switcher />
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <x-lamma.chip>Question 3 of 10</x-lamma.chip>
                        <x-lamma.chip tone="coral" icon="flask">Science</x-lamma.chip>
                        <x-lamma.chip tone="sun" size="sm">100 pts</x-lamma.chip>
                        <x-lamma.chip tone="teal" size="lg">Geography · Science</x-lamma.chip>
                        <x-lamma.chip tone="navy">Lobby</x-lamma.chip>
                        <x-lamma.chip tone="line">+0</x-lamma.chip>
                        <x-lamma.room-code code="k7mp" size="chip">Room</x-lamma.room-code>
                    </div>
                    <x-lamma.room-code code="K7MP" />
                    <x-lamma.room-code code="K7MPQ2" size="card" />
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Buttons</h3>
                    <div class="flex flex-wrap items-center gap-4">
                        <x-lamma.button icon="play">Create room</x-lamma.button>
                        <x-lamma.button size="lg" icon="arrow-right">Next question</x-lamma.button>
                        <x-lamma.button variant="teal" icon="check">I'm ready!</x-lamma.button>
                        <x-lamma.button variant="dark">Log in</x-lamma.button>
                        <x-lamma.button variant="outline">Sign up</x-lamma.button>
                        <x-lamma.button variant="danger" icon="trash">Delete account</x-lamma.button>
                        <x-lamma.button variant="ghost">Forgot password?</x-lamma.button>
                        <x-lamma.button href="#" variant="sun">As a link</x-lamma.button>
                        <x-lamma.button size="lg" disabled>Start game</x-lamma.button>
                    </div>
                    <div class="relative overflow-hidden rounded-panel bg-navy p-8">
                        <x-lamma.confetti :count="8" />
                        <div class="relative flex flex-wrap items-center gap-4">
                            <x-lamma.button on-dark size="lg">Play again</x-lamma.button>
                            <x-lamma.button variant="outline" on-dark size="lg">New game</x-lamma.button>
                            <x-lamma.button variant="sun" size="lg">Host a game</x-lamma.button>
                            <x-lamma.button variant="ghost" on-dark>Leave room</x-lamma.button>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Answers · host (default, then reveal)</h3>
                    <div class="grid grid-cols-2 gap-6">
                        @foreach ($planets as $i => [$en, $arabic])
                            @if ($ar)
                                <x-lamma.answer :index="$i" :text="$arabic" lang="ar" />
                            @else
                                <x-lamma.answer :index="$i" :text="$en" :text-alt="$arabic" />
                            @endif
                        @endforeach
                    </div>
                    <div class="grid grid-cols-2 gap-x-6 gap-y-8 pt-3">
                        @foreach ($planets as $i => [$en, $arabic])
                            <x-lamma.answer :index="$i" :text="$ar ? $arabic : $en" :text-alt="$ar ? null : $arabic" :state="$i === 1 ? 'correct' : 'faded'">
                                @if ($i === 1)
                                    <x-slot:pickers>
                                        <x-lamma.avatar name="Sara" :color="0" :size="36" />
                                        <x-lamma.avatar name="Ali" :color="1" :size="36" />
                                    </x-slot:pickers>
                                @endif
                            </x-lamma.answer>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Answers · vote (Vote mode: three across, live counts, then the winner)</h3>
                    <div class="grid grid-cols-3 gap-6 pt-3">
                        @foreach (array_slice($planets, 0, 3) as $i => [$en, $arabic])
                            <x-lamma.answer size="vote" :index="$i" :text="$ar ? $arabic : $en" :text-alt="$ar ? null : $arabic" :count="[2, 0, 1][$i]" :label="__('Category :letter: :text', ['letter' => chr(65 + $i), 'text' => $ar ? $arabic : $en])" />
                        @endforeach
                    </div>
                    <div class="grid grid-cols-3 gap-6 pt-6">
                        @foreach (array_slice($planets, 0, 3) as $i => [$en, $arabic])
                            <x-lamma.answer size="vote" :index="$i" :text="$ar ? $arabic : $en" :count="[2, 0, 1][$i]" :state="$i === 0 ? 'correct' : 'faded'" :badge="__('Winner')" @class(['z-10 scale-105' => $i === 0])>
                                @if ($i === 0)
                                    <x-slot:pickers>
                                        <x-lamma.avatar name="Sara" :color="0" :size="36" />
                                        <x-lamma.avatar name="Ali" :color="1" :size="36" />
                                    </x-slot:pickers>
                                @endif
                            </x-lamma.answer>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Answers · phone (default · selected · locked · faded · correct)</h3>
                    <div class="flex flex-wrap items-start gap-10">
                        <div class="w-[350px] space-y-3">
                            @foreach ($planets as $i => [$en, $arabic])
                                <x-lamma.answer size="phone" :index="$i" :text="$ar ? $arabic : $en" />
                            @endforeach
                        </div>
                        <div class="w-[350px] space-y-3">
                            <x-lamma.answer size="phone" :index="0" :text="$ar ? $planets[0][1] : $planets[0][0]" state="selected" />
                            <x-lamma.answer size="phone" :index="2" :text="$ar ? $planets[2][1] : $planets[2][0]" state="faded" />
                            <x-lamma.answer size="phone" :index="1" :text="$ar ? $planets[1][1] : $planets[1][0]" state="correct" />
                        </div>
                        <x-lamma.answer size="phone" :index="1" :text="$ar ? $planets[1][1] : $planets[1][0]" state="locked" />
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Question types · true/false tiles (host, phone) · a tile under a picture · the picture frame · the fun fact (host, phone)</h3>
                    @php
                        $trueFalse = [[$ar ? 'صحيح' : 'True'], [$ar ? 'خطأ' : 'False']];
                        $drawing = 'data:image/svg+xml;utf8,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300"><rect width="400" height="300" fill="cornsilk"/><polygon points="305,150 252,241 148,241 95,150 148,59 252,59" fill="gold" stroke="midnightblue" stroke-width="8" stroke-linejoin="round"/></svg>');
                    @endphp
                    <div class="grid max-w-[900px] grid-cols-2 gap-6">
                        @foreach ($trueFalse as $i => [$label])
                            <x-lamma.answer :index="$i" :text="$label" :text-alt="$ar ? null : ($i === 0 ? 'صحيح' : 'خطأ')" :tall="true" :state="$i === 0 ? 'correct' : 'faded'" />
                        @endforeach
                        @foreach ($trueFalse as $i => [$label])
                            <x-lamma.answer :index="$i" :text="$label" :tall="true" />
                        @endforeach
                        @foreach ($trueFalse as $i => [$label])
                            <x-lamma.answer :index="$i" :text="$label" :compact="true" />
                        @endforeach
                    </div>
                    <div class="flex flex-wrap items-start gap-10">
                        <div class="w-[350px] space-y-3">
                            @foreach ($trueFalse as $i => [$label])
                                <x-lamma.answer size="phone" :index="$i" :text="$label" :tall="true" />
                            @endforeach
                        </div>
                        <x-lamma.question-image :src="$drawing" class="aspect-[4/3] h-[180px]" />
                        <div class="flex w-[420px] flex-col gap-4">
                            <x-lamma.fun-fact :text="$ar ? 'يصبّ النيل في البحر الأبيض المتوسط.' : 'The Nile flows into the Mediterranean Sea.'" :lang="$loc" :alt="$ar ? null : 'يصبّ النيل في البحر الأبيض المتوسط.'" />
                            <x-lamma.fun-fact :text="$ar ? 'يصبّ النيل في البحر الأبيض المتوسط.' : 'The Nile flows into the Mediterranean Sea.'" :lang="$loc" size="phone" />
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Share result · draws the 1080x1350 card in the browser, then shares or downloads it</h3>
                    @php
                        $shareCard = [
                            'locale' => $loc, 'surface' => 'phone', 'brand' => $ar ? 'لمّة' : 'Lamma', 'logo' => '/brand/lamma-logo-stacked-dark.svg',
                            'eyebrow' => __('Game over · :count questions', ['count' => 10]), 'headline' => __(':name wins!', ['name' => $ar ? 'سارة' : 'Sara']),
                            'top' => [['rank' => 1, 'name' => $ar ? 'سارة' : 'Sara', 'score' => 1450], ['rank' => 2, 'name' => $ar ? 'علي' : 'Ali', 'score' => 1210], ['rank' => 3, 'name' => $ar ? 'مايا' : 'Maya', 'score' => 980]],
                            'me' => ['label' => __('Your place: :rank', ['rank' => App\Game\Scoreboard::ordinal(2)])], 'cta' => __('The quiz night for everyone'),
                            'host' => App\Game\ShareCard::host(), 'filename' => 'lamma-result.png', 'shareTitle' => __('My result on Lamma'), 'shareText' => App\Game\ShareCard::host(),
                        ];
                    @endphp
                    <div class="flex flex-wrap items-start gap-10">
                        <x-lamma.share-button :card="$shareCard" class="w-[320px]" />
                        <div class="rounded-panel bg-navy p-6"><x-lamma.share-button :card="$shareCard" :on-dark="true" class="w-[320px]" /></div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Closest number · the phone's number box (type a digit to unlock) · the number line · the ranked guesses</h3>
                    @php
                        $crowd = collect([['Sara', 'سارة', 1966], ['Ali', 'علي', 1969], ['Maya', 'مايا', 1972], ['Omar', 'عمر', 1960], ['Lina', 'لينا', 1900]])->map(function (array $row, int $index) use ($ar) {
                            $player = new App\Models\RoomPlayer(['nickname' => $ar ? $row[1] : $row[0]]);
                            $player->id = $index + 1;

                            return ['player' => $player, 'value' => (float) $row[2], 'distance' => abs($row[2] - 1969), 'points' => max(0, 100 - abs($row[2] - 1969) * 10) + ($row[2] === 1969 ? 50 : 0), 'closest' => $row[2] === 1969];
                        })->sortBy('distance')->values()->all();
                    @endphp
                    <div class="flex flex-wrap items-start gap-10">
                        <div class="w-[350px]">
                            <x-lamma.number-input :label="__('Your guess')" :button="__('Lock in my guess')" />
                        </div>
                        <div class="flex min-w-[560px] flex-1 flex-col gap-4">
                            <x-lamma.number-line :correct="1969" :guesses="$crowd" :colors="[1 => 0, 2 => 1, 3 => 2, 4 => 3, 5 => 4]" />
                            <x-lamma.guess-list :guesses="$crowd" :colors="[1 => 0, 2 => 1, 3 => 2, 4 => 3, 5 => 4]" :limit="4" />
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Timers · 12 s left of 20, then under 5 s (reload to restart)</h3>
                    <div class="flex flex-wrap items-center gap-10">
                        <x-lamma.timer-ring :ends-at="$endsAt" :seconds="20" />
                        <x-lamma.timer-bar :ends-at="$endsAt" :seconds="20" class="w-[350px]" />
                        <x-lamma.timer-ring :ends-at="$endsSoon" :seconds="20" />
                        <x-lamma.timer-bar :ends-at="$endsSoon" :seconds="20" class="w-[350px]" />
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Progress dots · question 3 of 10 · 5 of 5 · Vote mode, voting after 5 of 15</h3>
                    <div class="flex flex-wrap items-center gap-10">
                        <x-lamma.progress-dots :total="10" :current="3" />
                        <x-lamma.progress-dots :total="5" :current="5" />
                        <x-lamma.progress-dots :total="15" :current="5" :every="5" :voting="true" />
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Scoreboard · Ali moved up, +155 counts up</h3>
                    <x-lamma.scoreboard
                        class="h-[420px] w-[420px]"
                        :previous="[2 => 1, 1 => 0, 3 => 2]"
                        :ranking="[
                            ['rank' => 1, 'player' => ['id' => 2, 'nickname' => $ar ? 'علي' : 'Ali', 'locale' => 'ar'], 'total' => 355, 'gained' => 155, 'rank_change' => 1],
                            ['rank' => 2, 'player' => ['id' => 1, 'nickname' => $ar ? 'سارة' : 'Sara', 'locale' => $loc], 'total' => 200, 'gained' => 100],
                            ['rank' => 3, 'player' => ['id' => 3, 'nickname' => $ar ? 'مايا' : 'Maya', 'locale' => 'en'], 'total' => 100, 'gained' => 0],
                        ]"
                    >
                        <x-lamma.button icon="arrow-right" :on-dark="true" class="self-stretch">{{ __('Next question') }}</x-lamma.button>
                    </x-lamma.scoreboard>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Analytics notice (shown only when analytics is on) · cookie settings link</h3>
                    <div class="max-w-md space-y-3">
                        <x-lamma.consent-banner preview />
                        <x-lamma.cookie-settings preview />
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Sound toggle · on by default for the host, off for a phone · vibration toggle (phones that can vibrate) · light and on navy</h3>
                    <div class="flex flex-wrap items-center gap-6">
                        <x-lamma.sound-toggle />
                        <x-lamma.sound-toggle :phone="true" />
                        <x-lamma.haptics-toggle />
                        <div class="flex items-center gap-3 rounded-card bg-navy p-4"><x-lamma.sound-toggle :on-dark="true" /><x-lamma.haptics-toggle :on-dark="true" /></div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Countdown · 3 · 2 · 1 · Go! (full screen in the game; boxed here, reload to run it again) · streak chip · confetti burst</h3>
                    <div class="flex flex-wrap items-start gap-6">
                        <div class="relative h-80 w-80 overflow-hidden rounded-card border-2 border-line">
                            <x-lamma.countdown :ends-at="now()->addSeconds(3)" class="absolute! z-0!" />
                        </div>
                        <div class="flex flex-col items-start gap-4">
                            <x-lamma.streak-chip :count="3" />
                            <x-lamma.streak-chip :count="7" />
                            <div class="flex items-center gap-3">
                                <x-lamma.double-chip />
                                <x-lamma.double-chip size="lg" />
                            </div>
                            {{-- The heads-up on the reveal of the second-to-last question: an English phone (md), an Arabic phone, and the big screen (lg). --}}
                            <x-lamma.double-next />
                            <x-lamma.double-next lang="ar" />
                            <x-lamma.double-next size="lg" lang="en" />
                            <x-lamma.button size="md" x-on:click="lammaConfetti.burst($el, 28)">Confetti burst</x-lamma.button>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Avatars · players · status</h3>
                    <div class="flex flex-wrap items-center gap-4">
                        @foreach ([36, 48, 72, 120] as $n => $size)
                            <x-lamma.avatar :name="$players[$n % 3]['nickname']" :color="$n" :size="$size" />
                        @endforeach
                        <x-lamma.avatar name="Sara" :color="0" checked />
                        <x-lamma.avatar name="Maya" :color="2" class="opacity-40" />
                        {{-- A selfie (any size, same navy ring), and the fallbacks: a photo that fails to load shows the initial. --}}
                        @foreach ([36, 72, 120] as $size)
                            <x-lamma.avatar :name="$players[0]['nickname']" :size="$size" :photo="$samplePhoto" data-test="avatar-photo" />
                        @endforeach
                        <x-lamma.avatar :name="$players[2]['nickname']" :color="1" :size="72" photo="/not-a-photo.webp" data-test="avatar-broken-photo" />
                        <x-lamma.avatar :name="$players[0]['nickname']" :size="48" :photo="$samplePhoto" checked />
                        <x-lamma.status-pill ready />
                        <x-lamma.status-pill />
                    </div>
                    <div class="flex flex-wrap items-start gap-10">
                        <ul class="w-[460px] space-y-3.5">
                            @foreach ($players as $n => $player)
                                <x-lamma.player-row :player="$player" :index="$n" />
                            @endforeach
                        </ul>
                        <ul class="w-[350px] rounded-card border-2 border-line px-4 py-1.5">
                            @foreach ($players as $n => $player)
                                <x-lamma.player-row :player="$player" :index="$n" size="phone" :show-language="false" :you="$n === 0" />
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Selfie step · live camera only (no file picker) · outside a room it shows the start state</h3>
                    <div class="max-w-sm rounded-card border-2 border-line bg-white px-4 py-5">
                        <x-lamma.selfie />
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Segmented · category toggle</h3>
                    <div class="grid max-w-3xl grid-cols-2 gap-6">
                        <x-lamma.segmented label="Number of questions" :options="[5 => '5', 10 => '10', 15 => '15', 20 => '20']" :selected="10" />
                        <x-lamma.segmented label="Big-screen language" :options="['en' => 'English', 'ar' => ['label' => 'العربية', 'lang' => 'ar'], 'both' => $ar ? 'كلاهما' : 'Both']" selected="both" />
                    </div>
                    <div class="grid max-w-3xl grid-cols-3 gap-3">
                        @foreach ($categories as $n => $category)
                            <x-lamma.category-toggle :category="$category" :selected="$n < 2" />
                        @endforeach
                    </div>

                    <h3 class="pt-4 font-display text-2xl font-bold">Category with subcategories · off, partial, all · subcategory chips</h3>
                    <div class="grid max-w-3xl grid-cols-3 gap-3">
                        <x-lamma.category-toggle :category="$categories[2]" state="off" :expand="['type' => 'button']" />
                        <x-lamma.category-toggle :category="$categories[2]" state="partial" :subtitle="$ar ? '2 من 7' : '2 of 7'" :expand="['type' => 'button']" :expanded="true" />
                        <x-lamma.category-toggle :category="$categories[2]" state="all" :expand="['type' => 'button']" />
                    </div>
                    <div class="flex max-w-3xl flex-wrap gap-2">
                        <x-lamma.subcategory-chip :category="['slug' => 'football', 'name' => $ar ? 'كرة القدم' : 'Football']" tint="bg-tint-sun" :selected="true" />
                        <x-lamma.subcategory-chip :category="['slug' => 'basketball', 'name' => $ar ? 'كرة السلة' : 'Basketball']" tint="bg-tint-sun" :selected="true" />
                        <x-lamma.subcategory-chip :category="['slug' => 'tennis', 'name' => $ar ? 'التنس' : 'Tennis']" tint="bg-tint-sun" />
                        <x-lamma.subcategory-chip :category="['slug' => 'olympics', 'name' => $ar ? 'الألعاب الأولمبية' : 'Olympics']" tint="bg-tint-sun" />
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Form field (plain · password with toggle · error) · link tabs</h3>
                    @php
                        $realErrors = $errors ?? new \Illuminate\Support\ViewErrorBag;
                        $demoErrors = (new \Illuminate\Support\ViewErrorBag)->put('default', new \Illuminate\Support\MessageBag(['email' => [$ar ? 'هذا البريد الإلكتروني غير صالح.' : 'That email address is not valid.']]));
                    @endphp
                    <div class="grid max-w-3xl grid-cols-1 gap-6 md:grid-cols-3">
                        <x-lamma.field name="name" label="Name" dir="auto" placeholder="Full name" />
                        <x-lamma.field name="password" type="password" label="Password" viewable placeholder="Password" />
                        @php view()->share('errors', $demoErrors); @endphp
                        <x-lamma.field name="email" type="email" label="Email address" value="not-an-email" />
                        @php view()->share('errors', $realErrors); @endphp
                    </div>
                    <x-lamma.error>{{ $ar ? 'اختر فئة واحدة على الأقل.' : 'Pick at least one category.' }}</x-lamma.error>
                    <x-lamma.segmented class="max-w-md" selected="login" :options="['login' => ['label' => $ar ? 'تسجيل الدخول' : 'Log in', 'href' => '#login'], 'register' => ['label' => $ar ? 'سجّل الآن' : 'Sign up', 'href' => '#register']]" />
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Dots · notice · reconnecting card (hidden until the websocket drops)</h3>
                    <div class="flex flex-wrap items-center gap-6">
                        <x-lamma.dots />
                        <x-lamma.status-pill disconnected />
                        <ul class="w-[460px]">
                            <x-lamma.player-row :player="['nickname' => $ar ? 'مايا' : 'Maya', 'locale' => $loc, 'is_ready' => true, 'left_at' => now()]" :index="2" class="border-2" />
                        </ul>
                    </div>
                    @php session()->now('notice', $ar ? 'أغلق المضيف هذه الغرفة.' : 'The host closed this room.'); @endphp
                    <x-lamma.notice class="max-w-md" />
                    <x-lamma.reconnecting />
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Account menu · card · one-time code · dialog</h3>
                    <div class="flex min-h-[340px] flex-wrap items-start gap-10">
                        <x-lamma.user-menu :user="new \App\Models\User(['name' => $ar ? 'سارة' : 'Sara', 'email' => 'sara@example.com'])" />
                        <x-lamma.card class="w-[420px]" :title="$ar ? 'تغيير كلمة المرور' : 'Update password'" :description="$ar ? 'استخدم كلمة مرور طويلة وعشوائية.' : 'Use a long, random password.'">
                            <x-lamma.otp name="code-{{ $loc }}" :label="$ar ? 'رمز التحقق' : 'Authentication code'" />
                            <x-lamma.button x-data x-on:click="$dispatch('open-dialog', { name: 'demo-{{ $loc }}' })">{{ $ar ? 'افتح النافذة' : 'Open dialog' }}</x-lamma.button>
                        </x-lamma.card>
                        <x-lamma.card class="w-[320px]" :sticker="false" :title="$ar ? 'بطاقة عادية' : 'Plain card'">
                            <p class="text-ink-muted">{{ $ar ? 'حدّ بسيط بلا ظل.' : 'A plain border, no shadow.' }}</p>
                        </x-lamma.card>
                        <x-lamma.dialog name="demo-{{ $loc }}" :title="$ar ? 'هل أنت متأكد؟' : 'Are you sure?'" :description="$ar ? 'لا يمكن التراجع عن هذا الإجراء.' : 'This cannot be undone.'">
                            <form method="dialog" class="flex justify-end gap-3">
                                <x-lamma.button variant="outline" type="submit">{{ $ar ? 'إلغاء' : 'Cancel' }}</x-lamma.button>
                                <x-lamma.button variant="danger" type="submit">{{ $ar ? 'حذف' : 'Delete' }}</x-lamma.button>
                            </form>
                        </x-lamma.dialog>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Card stock buttons (sizes sm 40 · md 56 · lg 64; quiet · danger · link) · section · table · empty, error and loading states</h3>
                    <div class="flex flex-wrap items-center gap-4">
                        <x-lamma.button size="sm">{{ $ar ? 'أنشئ غرفة' : 'Create room' }}</x-lamma.button>
                        <x-lamma.button size="sm" variant="quiet">{{ $ar ? 'تابع شاشة المضيف' : 'Resume host screen' }}</x-lamma.button>
                        <x-lamma.button size="sm" variant="danger">{{ $ar ? 'إغلاق الغرفة' : 'Close room' }}</x-lamma.button>
                        <x-lamma.button size="sm" variant="link">{{ $ar ? 'المزيد من الخيارات' : 'More options' }}</x-lamma.button>
                        <x-lamma.button size="sm" disabled>{{ $ar ? 'أنشئ غرفة' : 'Create room' }}</x-lamma.button>
                    </div>
                    <div class="grid gap-10 lg:grid-cols-2">
                        <x-lamma.section :title="$ar ? 'ألعاب استضفتها' : 'Games you hosted'" :id="'demo-section-'.$loc">
                            <x-slot:action>
                                <x-lamma.button size="sm" variant="link">{{ $ar ? 'عرض الكل' : 'See all' }}</x-lamma.button>
                            </x-slot:action>
                            <x-lamma.table :columns="[$ar ? 'التاريخ' : 'Date', $ar ? 'الرمز' : 'Room code', $ar ? 'الفائز' : 'Winner']" :actions="$ar ? 'إجراءات' : 'Actions'" :caption="$ar ? 'ألعاب استضفتها' : 'Games you hosted'">
                                <tr>
                                    <td data-label="{{ $ar ? 'التاريخ' : 'Date' }}">12 Sep 2026</td>
                                    <td data-label="{{ $ar ? 'الرمز' : 'Room code' }}"><bdi dir="ltr" class="font-semibold">K7MP</bdi></td>
                                    <td data-label="{{ $ar ? 'الفائز' : 'Winner' }}">{{ $ar ? 'سارة' : 'Sara' }}</td>
                                    <td class="act"><x-lamma.button size="sm" variant="quiet">{{ $ar ? 'استضف مجددًا' : 'Host again' }}</x-lamma.button></td>
                                </tr>
                                <x-lamma.skeleton-rows :rows="2" :cols="4" />
                            </x-lamma.table>
                        </x-lamma.section>

                        <div class="grid content-start gap-6">
                            <x-lamma.empty-state :title="$ar ? 'لا توجد ألعاب بعد' : 'No games hosted yet'" :text="$ar ? 'الألعاب التي تستضيفها حتى النهاية تظهر هنا.' : 'Games you host to the end show up here.'">
                                <x-lamma.button size="sm" variant="quiet">{{ $ar ? 'ابدأ لعبة جديدة' : 'Start a new game' }}</x-lamma.button>
                            </x-lamma.empty-state>
                            <x-lamma.error-state />
                            <div class="grid gap-3" aria-hidden="true"><x-lamma.skeleton-rows :rows="2" :table="false" /></div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-2xl font-bold">Icons · answer shapes · confetti</h3>
                    <div class="flex flex-wrap items-center gap-4">
                        @foreach ($icons as $icon)
                            <x-lamma.icon :name="$icon" :size="32" />
                        @endforeach
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        @foreach (['text-coral', 'text-teal', 'text-sun', 'text-navy'] as $i => $tone)
                            <x-lamma.shape :index="$i" :size="40" class="{{ $tone }}" />
                        @endforeach
                    </div>
                    <div class="relative h-48 overflow-hidden rounded-panel bg-navy">
                        <x-lamma.confetti />
                    </div>
                </div>
            </section>
        @endforeach

        @php app()->setLocale($original); @endphp
    </main>
</x-layouts::lamma>
