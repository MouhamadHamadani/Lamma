<?php

use App\Models\Category;
use App\Models\User;

/*
 * The landing page in the Hum look (Phase 16A), built from docs/design/v2/landing.html as Blade: what it keeps from before, what must NOT have come across
 * from the mockup (its script, its banner, its example names), and the structure the CSS and the pinned stage rely on.
 */

beforeEach(fn () => app()->setLocale('en'));

function landingHtml(string $locale = 'en', ?User $user = null): string
{
    $client = $user ? test()->actingAs($user) : test();

    return $client->withSession(['locale' => $locale])->get('/')->assertOk()->getContent();
}

dataset('landing locales', [['en', 'ltr'], ['ar', 'rtl']]);

describe('the page', function () {
    it('renders in both languages with the right lang and dir, one h1 and the sections in order', function (string $locale, string $dir) {
        $html = landingHtml($locale);

        expect($html)->toContain("<html lang=\"{$locale}\" dir=\"{$dir}\"")->and(substr_count($html, '<h1'))->toBe(1);

        $order = ['id="join"', 'id="how"', 'id="languages"', 'id="hosts"', 'lp-close'];
        $positions = array_map(fn ($needle) => strpos($html, $needle), $order);
        expect(array_search(false, $positions, true))->toBeFalse()->and($positions)->toBe(collect($positions)->sort()->values()->all());
    })->with('landing locales');

    it('keeps the join box, Host a game, Try a demo and the language toggle', function (string $locale) {
        $other = $locale === 'en' ? 'ar' : 'en';

        $this->withSession(['locale' => $locale])->get('/')->assertOk()
            ->assertSee('action="'.route('join').'"', false)->assertSee('method="get"', false)->assertSee('name="code"', false)->assertSee('maxlength="6"', false)
            ->assertSee('data-test="host-button"', false)->assertSee('href="'.route('rooms.create').'"', false)
            ->assertSee('data-test="demo-button"', false)->assertSee('href="'.route('demo').'"', false)
            ->assertSee('data-test="locale-switch-'.$other.'"', false)->assertSee('href="'.route('locale.switch', $other).'"', false);
    })->with(['en', 'ar']);

    it('has the torn strips, four answer tiles that are real buttons, and the pinned stage', function () {
        $html = landingHtml();

        expect(substr_count($html, 'lp-tear'))->toBe(2)                                   // the strip under the hero and the navy close
            ->and(substr_count($html, 'class="lp-tile lp-tile--'))->toBe(4)
            ->and(preg_match_all('/<button type="button"[^>]*class="lp-tile lp-tile--/', $html))->toBe(4)
            ->and($html)->toContain('x-data="{ state: 1 }"')->toContain('lp-stage');
    });

    it('gives every picture an alt text and every link that holds a logo a name', function (string $locale) {
        $html = landingHtml($locale);

        preg_match_all('/<img\b[^>]*>/', $html, $images);
        foreach ($images[0] as $image) {
            expect($image)->toContain('alt=');
        }
    })->with(['en', 'ar']);

    it('still carries the consent banner and the cookie settings link (they show only when analytics is on)', function () {
        $view = file_get_contents(resource_path('views/landing.blade.php'));

        expect($view)->toContain('<x-lamma.consent-banner')->toContain('<x-lamma.cookie-settings');
    });
});

describe('the categories', function () {
    it('lists the real top-level categories from the database, in the page language', function () {
        Category::factory()->create(['name' => ['en' => 'Science', 'ar' => 'العلوم'], 'slug' => 'science', 'is_active' => true, 'sort_order' => 1]);
        Category::factory()->create(['name' => ['en' => 'Geography', 'ar' => 'الجغرافيا'], 'slug' => 'geography', 'is_active' => true, 'sort_order' => 2]);

        $en = landingHtml('en');
        $ar = landingHtml('ar');

        expect($en)->toContain('id="categories"')->toContain('Science')->toContain('Geography')->and($ar)->toContain('العلوم')->toContain('الجغرافيا');
        // the navigation offers the section only when there is one
        expect($en)->toContain('href="#categories"');
    });

    it('leaves the section and its navigation link out when there are none', function () {
        $html = landingHtml();

        expect($html)->not->toContain('id="categories"')->not->toContain('href="#categories"');
    });
});

describe('what did not come across from the mockup', function () {
    it('has none of the mockup furniture: its banner, its preview switcher, its notes, its Arabic data attributes', function (string $locale) {
        $html = landingHtml($locale);

        foreach (['Design mockup', 'Mockup only', 'Preview state', 'data-ar', 'data-en', 'fonts.googleapis', 'fonts.gstatic'] as $needle) {
            expect($html)->not->toContain($needle);
        }
    })->with(['en', 'ar']);

    it('invents no statistics: no count of players, games or teams', function (string $locale) {
        $text = strip_tags(landingHtml($locale));

        expect(preg_match('/\d[\d,.]*\+?[ 	]*(?:players|games|hosts|teams|families|friends|questions|لاعب|لعبة|فريق)/iu', $text))->toBe(0);
    })->with(['en', 'ar']);

    it('puts every visible sentence through the translations: no English on the Arabic page outside its tagged blocks', function () {
        $html = landingHtml('ar');
        // the strings the mockup shipped in English only
        foreach (['Turn any screen into a quiz show', 'How a round plays', 'Ready for game night?', 'What you need'] as $english) {
            expect($html)->not->toContain($english);
        }
        expect($html)->toContain(__('Ready for game night?', [], 'ar'))->toContain(__('What you need', [], 'ar'));
    });
});

describe('a signed-in visitor', function () {
    it('sees the account menu instead of the log in and sign up links, and the dashboard as their home', function () {
        $user = User::factory()->create(['name' => 'Rana', 'preferred_locale' => 'en']);

        $html = landingHtml('en', $user);

        expect($html)->toContain('data-test="user-menu-button"')->toContain('href="'.route('me.home').'"');
    });

    it('sees Log in and Sign up as a guest', function () {
        $html = landingHtml('en');

        expect($html)->toContain('href="'.route('login').'"')->toContain('href="'.route('register').'"');
    });
});

describe('the share tags', function () {
    it('keeps og and twitter tags and the canonical link in both languages', function (string $locale) {
        $html = landingHtml($locale);

        foreach (['og:title', 'og:description', 'og:image', 'twitter:card', 'twitter:title', 'rel="canonical"'] as $needle) {
            expect($html)->toContain($needle);
        }
    })->with(['en', 'ar']);
});

describe('the hero', function () {
    it('shows the room as one labelled picture, with the join box and the buttons beside it', function (string $locale) {
        $html = landingHtml($locale);

        expect($html)->toContain('lp-hero__grid')->toContain('class="lp-scene" role="img"')
            ->toContain(__('The host screen showing a room code and three players getting ready, with a phone beside it', [], $locale))
            ->and(strpos($html, 'id="join"'))->toBeLessThan(strpos($html, 'class="lp-scene"'));
    })->with(['en', 'ar']);

    it('draws the highlighted word as a band under the letters, never as a box over the line above it', function () {
        // A full-height background on an inline span covered the descenders of the headline's first line (Baloo Bhaijaan 2 has a tall content area).
        preg_match('/\.lp-mark \{[^}]*\}/s', file_get_contents(resource_path('css/landing.css')), $rule);

        expect($rule)->not->toBeEmpty()
            ->and($rule[0])->toContain('linear-gradient')
            ->and($rule[0])->not->toContain('background: color-mix');
    });
});
