<?php

use App\Models\User;
use Illuminate\Support\Facades\Blade;

/*
 * Phase 16A: every restyled or new component of the Hum look, rendered inside the page shell in both languages (the shell carries <html lang dir>),
 * plus the rules they all follow: logical utilities only, no tracked or uppercase labels, no 500 or bold weights, no `transition: all`, no Flux.
 */

/** A file without its comments: what a rule is about is the code, not the sentence that explains why a word is not used. */
function humCode(string $source): string
{
    return preg_replace(['/\{\{--.*?--\}\}/s', '#/\*.*?\*/#s'], '', $source);
}

/** A snippet rendered inside <x-layouts::lamma>, in the given locale. */
function hum(string $blade, string $locale, array $data = []): string
{
    app()->setLocale($locale);

    return Blade::render('<x-layouts::lamma title="T">'.$blade.'</x-layouts::lamma>', $data);
}

/** name => [blade snippet, things the markup must hold]. The snippets use $user, a made (not saved) user. */
dataset('hum components', [
    'card' => ['<x-lamma.card title="Hello" description="Under it">Body</x-lamma.card>', ['card-surface', 'rounded-card' => false, 'Hello', 'Under it', 'Body']],
    'card (flat)' => ['<x-lamma.card :sticker="false">Body</x-lamma.card>', ['border-edge', 'Body']],
    'section' => ['<x-lamma.section title="Open room">Body</x-lamma.section>', ['rule-top', 'aria-labelledby="section-open-room-', 'Open room', 'Body']],
    // The old @slot syntax on purpose: a `<x-slot:name>` rendered through Blade::render() leaves an output buffer open (PHPUnit then calls the test risky). The real views use the tag and are fine.
    'section with an action' => ["@component('components.lamma.section', ['title' => 'Games'])@slot('action')<a href=\"/x\">All</a>@endslot Body @endcomponent", ['<h2', 'href="/x"']],
    'field' => ['<x-lamma.field name="name" label="Name" />', ['for="field-name"', 'id="field-name"', 'h-12', 'border-ink-muted', 'rounded-input']],
    'field (app size)' => ['<x-lamma.field name="name" label="Name" size="sm" help="One word" />', ['h-10', 'id="field-name-help"', 'One word']],
    'table' => ['<x-lamma.table :columns="[\'Date\', \'Score\']" actions="Actions" caption="Games"><tr><td data-label="Date">1</td><td data-label="Score">2</td></tr></x-lamma.table>', ['lamma-table', 'scope="col"', '<caption class="sr-only">Games', 'data-label="Date"']],
    'empty state' => ['<x-lamma.empty-state title="Nothing yet" text="Start one.">Go</x-lamma.empty-state>', ['<h3', 'Nothing yet', 'Start one.', 'Go']],
    'error state' => ['<x-lamma.error-state wire:click="load" />', ['role="alert"', 'wire:click="load"', 'card-stock']],
    'skeleton rows' => ['<x-lamma.table :columns="[\'A\']"><x-lamma.skeleton-rows :rows="2" :cols="1" /></x-lamma.table>', ['lamma-skeleton', 'aria-hidden="true"']],
    'segmented' => ['<x-lamma.segmented selected="a" label="Pick" :options="[\'a\' => \'One\', \'b\' => \'Two\']" />', ['role="group"', 'aria-label="Pick"', 'bg-paper-2', 'bg-navy font-semibold text-cream']],
    'segmented (tabs as links)' => ['<x-lamma.segmented selected="b" :options="[\'a\' => [\'label\' => \'One\', \'href\' => \'/a\'], \'b\' => [\'label\' => \'Two\', \'href\' => \'/b\']]" />', ['href="/a"', 'aria-current="page"']],
    'category toggle' => ['<x-lamma.category-toggle :category="[\'slug\' => \'science\', \'name\' => \'Science\']" state="all" />', ['aria-pressed="true"', 'Science', 'min-h-12']],
    'category toggle (partial)' => ['<x-lamma.category-toggle :category="[\'slug\' => \'science\', \'name\' => \'Science\']" state="partial" />', ['aria-pressed="mixed"']],
    'chip' => ['<x-lamma.chip tone="sun">Easy</x-lamma.chip>', ['rounded-chip', 'bg-tint-sun', 'Easy']],
    'status pill' => ['<x-lamma.status-pill :ready="true" />', ['bg-tint-teal', 'rounded-chip']],
    'avatar' => ['<x-lamma.avatar name="Rana" />', ['R', 'rounded-full']],
    'logo' => ['<x-lamma.logo />', ['brand/lamma-icon.svg']],
    'room code' => ['<x-lamma.room-code code="K7MP" />', ['dir="ltr"', 'aria-label="K 7 M P"']],
    'room code (chip)' => ['<x-lamma.room-code code="k7mp" size="chip">Room</x-lamma.room-code>', ['K7MP', 'Room']],
    'user menu' => ['<x-lamma.user-menu :user="$user" />', ['aria-expanded="false"', 'data-test="user-menu-button"', 'data-test="user-menu-me.home"', 'data-test="logout-button"']],
    'button' => ['<x-lamma.button size="sm">Go</x-lamma.button>', ['card-stock', 'min-h-10']],
    'language switcher' => ['<x-lamma.language-switcher />', ['hreflang=', 'min-w-11']],
]);

it('renders in English and Arabic with the right lang and dir on the page', function (string $blade, array $needles, string $locale, string $dir) {
    $html = hum($blade, $locale, ['user' => User::factory()->make(['name' => 'Rana'])]);

    expect($html)->toContain("<html lang=\"{$locale}\" dir=\"{$dir}\"")->not->toContain('<x-lamma')->not->toContain('<flux:');

    foreach ($needles as $key => $needle) {
        // 'text' => false means "must NOT be there"
        is_string($key) ? expect($html)->not->toContain($key) : expect($html)->toContain($needle);
    }
})->with('hum components')->with([['en', 'ltr'], ['ar', 'rtl']]);

describe('the pieces that say something use the page language', function () {
    it('translates the default words of the error state and the language switch', function () {
        expect(hum('<x-lamma.error-state />', 'en'))->toContain('Try again')->toContain('We could not load this.');
        expect(hum('<x-lamma.error-state />', 'ar'))->toContain(__('Try again', [], 'ar'))->not->toContain('Try again');
        expect(hum('<x-lamma.language-switcher />', 'en'))->toContain('عربي');
        expect(hum('<x-lamma.language-switcher />', 'ar'))->toContain('>EN<');
    });

    it('keeps a room code, an email and a password left to right in an Arabic page', function () {
        $html = hum('<x-lamma.field name="email" type="email" label="x" /><x-lamma.field name="password" type="password" label="y" /><x-lamma.room-code code="K7MP" />', 'ar');

        expect(substr_count($html, 'dir="ltr"'))->toBeGreaterThanOrEqual(3);
    });

    it('marks the segmented link of the current page, in both languages', function (string $locale) {
        $html = hum('<x-lamma.segmented selected="b" :options="[\'a\' => [\'label\' => \'One\', \'href\' => \'/a\'], \'b\' => [\'label\' => \'Two\', \'href\' => \'/b\']]" />', $locale);

        expect(substr_count($html, 'aria-current="page"'))->toBe(1)->and($html)->toMatch('/aria-current="page"[^>]*>Two</');
    })->with(['en', 'ar']);
});

describe('the rules every Hum component follows', function () {
    $hum = ['card', 'section', 'field', 'table', 'empty-state', 'error-state', 'skeleton-rows', 'segmented', 'category-toggle', 'chip', 'status-pill', 'avatar', 'logo', 'room-code', 'user-menu',
        'button', 'language-switcher', 'dialog', 'otp', 'notice', 'error', 'consent-banner', 'cookie-settings'];

    it('uses only logical utilities, so Arabic mirrors for free', function (string $name) {
        $source = humCode(file_get_contents(resource_path("views/components/lamma/{$name}.blade.php")));

        // ml-, mr-, pl-, pr-, left-, right-, text-left, text-right, border-l, border-r, rounded-l, rounded-r (and the same behind a variant)
        expect(preg_match('/(?<![\w-])(?:[\w\[\]:-]+:)?(?:-?m[lr]-|p[lr]-|left-|right-|text-left|text-right|border-[lr](?:-|\b)|rounded-[lr](?:-|\b))/', $source, $m))->toBe(0, 'physical utility: '.($m[0] ?? ''));
    })->with($hum);

    it('has no tracked or uppercase labels, no 500 or bold body weight and no animate-everything', function (string $name) {
        $source = humCode(file_get_contents(resource_path("views/components/lamma/{$name}.blade.php")));

        // room-code spaces the letters of a CODE (a value, not a label): the one allowed tracking.
        $source = $name === 'room-code' ? str_replace('tracking-[3px]', '', $source) : $source;
        $source = $name === 'otp' ? str_replace('tracking-[.5em]', '', $source) : $source;

        expect($source)->not->toContain('uppercase')->not->toContain('tracking-')->not->toContain('font-medium')->not->toContain('font-bold')->not->toContain('font-black')
            ->not->toContain('transition-all')->not->toContain('transition: all')->not->toContain('<flux:');
        // the card keeps `sticker` as the name of its old prop (true = raised); nothing else may wear the sticker
        expect($name === 'card' ? str_replace('sticker', '', $source) : $source)->not->toContain('sticker');
    })->with($hum);

    it('is in the gallery', function (string $name) {
        expect(file_get_contents(resource_path('views/dev/components.blade.php')))->toContain("<x-lamma.{$name}");
    })->with($hum);

    it('has no Flux anywhere in the views', function () {
        $hits = collect(File::allFiles(resource_path('views')))->filter(fn ($file) => str_contains($file->getContents(), '<flux:'))->map->getRelativePathname()->all();

        expect($hits)->toBe([]);
    });
});

describe('the theme', function () {
    it('keeps the old sticker utilities, marked deprecated, for the live game screens until Phase 16B', function () {
        $css = file_get_contents(resource_path('css/lamma-theme.css'));

        expect($css)->toContain('@utility sticker {')->toContain('DEPRECATED (Phase 16A');
    });

    it('defines the surfaces, the control recipe and the added tokens', function () {
        $css = file_get_contents(resource_path('css/lamma-theme.css'));

        foreach (['@utility paper', '@utility card-surface', '@utility rule-top', '@utility card-stock', '--color-paper-2', '--color-paper-3', '--color-rule-soft', '--color-card', '--color-edge', '--color-sun-deep', '--color-teal-deep', '--grain:', '--fibre:'] as $needle) {
            expect($css)->toContain($needle);
        }
        // the press: 120 ms, translate and box-shadow, never everything
        expect($css)->toContain('transition: translate 120ms')->toContain('--edge: calc(var(--edge-rest) * 1.5)')->toContain('--edge: calc(var(--edge-rest) / 4)');
    });

    it('takes the reduced-motion preference seriously: no lift, no press', function () {
        $css = file_get_contents(resource_path('css/app.css'));

        expect($css)->toContain('prefers-reduced-motion: reduce')->toContain('.card-stock');
    });

    it('loads two font families at four weights and no Google Fonts link', function () {
        $config = file_get_contents(base_path('vite.config.js'));

        expect($config)->toContain('weights: [400, 600]')->toContain('weights: [700, 800]')->not->toContain('500');
        foreach (File::allFiles(resource_path('views')) as $file) {
            expect($file->getContents())->not->toContain('fonts.googleapis.com')->not->toContain('fonts.gstatic.com');
        }
    });

    it('never animates width, height, top or left, and no stylesheet has `transition: all`', function () {
        foreach (['app.css', 'lamma-theme.css', 'landing.css'] as $file) {
            $css = humCode(file_get_contents(resource_path("css/{$file}")));

            expect($css)->not->toContain('transition: all')->not->toContain('transition-property: all');
            expect(preg_match('/transition(?:-property)?:[^;]*\b(?:width|height|top|left|right|bottom|inset)\b/', $css))->toBe(0);
        }
    });

    it('keeps every grid track of the landing page shrinkable (minmax(0, 1fr)), so nothing pushes the page sideways', function () {
        $css = file_get_contents(resource_path('css/landing.css'));
        preg_match_all('/grid-template-columns:\s*([^;]+);/', $css, $matches);

        foreach ($matches[1] as $tracks) {
            expect(preg_match('/(?<!minmax\(0, )\b\d*\.?\d*fr\b/', preg_replace('/minmax\(0, \d*\.?\d*fr\)/', '', $tracks)))->toBe(0, 'bare fr track: '.$tracks);
        }
    });
});
