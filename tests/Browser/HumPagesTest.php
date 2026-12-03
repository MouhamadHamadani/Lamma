<?php

use App\Events\RoomClosed;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;

/*
 * Phase 16A, in a real browser: the pages outside the live game in the Hum look. Log in and land on the dashboard on a phone and a laptop, switch language and stay on the
 * page, drive the dashboard with the keyboard alone (tab order, visible focus, Escape closes the confirm), and never scroll sideways, at 320 and at 1920 (the landing page at
 * every width the design is checked at), with no layout shift on the landing page.
 *
 * Run:  timeout 420 vendor/bin/pest tests/Browser/HumPagesTest.php   (needs `npm run build` once; a failing assertion can hang Playwright on Windows)
 */

beforeEach(function () {
    Queue::fake();
    Event::fake([RoomClosed::class]);
});

/** Poll the page until the expression is truthy. */
function humWait($page, string $expression, int $seconds = 15): void
{
    for ($i = 0; $i < $seconds * 2; $i++) {
        if ($page->script("() => Boolean({$expression})") === true) {
            return;
        }
        $page->wait(0.5);
    }

    throw new RuntimeException("Timed out after {$seconds}s waiting for: {$expression}");
}

/*
 * No sideways scroll, and nothing sticking out past either edge. scrollWidth alone misses what overflows towards the start of a right-to-left page (that side
 * cannot be scrolled to, so the content is simply cut off), which is how a row of room-code tiles ran off a phone's left edge in Arabic. An element is excused
 * when an ancestor clips or scrolls it (a table wrapper, the torn-edge sections of the landing page).
 */
const NO_SIDEWAYS_SCROLL = <<<'JS'
    (() => {
        const vw = window.innerWidth;
        const clipped = (el) => {
            for (let p = el.parentElement; p && p !== document.body && p !== document.documentElement; p = p.parentElement) {
                if (getComputedStyle(p).overflowX !== 'visible') return true;
            }
            return false;
        };
        const sticking = [...document.body.querySelectorAll('*')].filter((el) => {
            const style = getComputedStyle(el);
            if (style.display === 'none' || style.position === 'fixed') return false;
            const r = el.getBoundingClientRect();
            if (r.width === 0 || r.height === 0) return false;
            return (r.left < -1 || r.right > vw + 1) && ! clipped(el);
        });
        return document.documentElement.scrollWidth <= vw && document.body.scrollWidth <= vw && sticking.length === 0;
    })()
    JS;

it('logs in and lands on the dashboard, on a phone and on a laptop, in both languages', function (int $width, int $height, string $locale, string $dir) {
    $user = User::factory()->create(['name' => 'Rana', 'preferred_locale' => $locale]);

    $page = visit('/login')->withLocale($locale)->resize($width, $height);
    $page->type('[name=email]', $user->email)->type('[name=password]', 'password')->click('[data-test=login-button]');
    humWait($page, "location.pathname === '/me'");
    humWait($page, "document.querySelector('[data-test=greeting]') !== null");

    $page->assertNoSmoke()
        ->assertScript("document.documentElement.lang === '{$locale}' && document.documentElement.dir === '{$dir}'")
        ->assertScript("document.querySelector('[data-test=greeting]').textContent.includes('Rana')")
        ->assertScript(NO_SIDEWAYS_SCROLL);
})->with([
    'phone, English' => [390, 844, 'en', 'ltr'],
    'phone, Arabic' => [390, 844, 'ar', 'rtl'],
    'laptop, English' => [1440, 900, 'en', 'ltr'],
    'laptop, Arabic' => [1440, 900, 'ar', 'rtl'],
]);

it('keeps the page when the language is switched, query string included', function (string $from, string $to, string $dir) {
    $this->actingAs(User::factory()->create(['preferred_locale' => $from]));

    $page = visit('/me/games?tab=played')->withLocale($from)->resize(1440, 900);
    $page->assertScript("document.documentElement.lang === '{$from}'")->click("[data-test=locale-switch-{$to}]");
    humWait($page, "document.documentElement.lang === '{$to}'");

    $page->assertScript("location.pathname === '/me/games' && location.search === '?tab=played'")
        ->assertScript("document.documentElement.dir === '{$dir}'")
        ->assertNoSmoke();
})->with([
    'English to Arabic' => ['en', 'ar', 'rtl'],
    'Arabic to English' => ['ar', 'en', 'ltr'],
]);

it('is usable with the keyboard alone: a sensible tab order, a visible focus ring and Escape closes the confirm', function () {
    $host = User::factory()->create(['preferred_locale' => 'en']);
    $room = gameRoom(host: $host);
    $this->actingAs($host);

    $page = visit('/me')->withLocale('en')->resize(1440, 900);
    humWait($page, "document.querySelector('[data-test=close-room]') !== null");

    // The first Tab lands on the logo, then the three tabs, then the language switch and the account menu: the header comes before the page.
    // (Page-level key presses: the locator `keys()` focuses its element first, which would reset the focus every time.)
    $press = fn (string $key) => $page->withKeyDown($key, fn () => null);
    $order = [];
    $press('Tab');
    for ($i = 0; $i < 6; $i++) {
        $order[] = $page->script("() => document.activeElement.dataset.test || document.activeElement.getAttribute('href') || document.activeElement.tagName");
        $press('Tab');
    }
    expect($order[0])->toBe('logo-home')->and($order[1])->toBe('tab-me.home')->and($order[2])->toBe('tab-me.games')->and($order[3])->toBe('tab-profile.edit');

    // The focus ring is the navy outline of the design: 3px, solid, offset.
    $page->assertScript("(() => { const s = getComputedStyle(document.activeElement); return s.outlineStyle === 'solid' && s.outlineWidth === '3px'; })()");

    // Close room asks first; Escape puts everything back and gives the focus to the button that asked.
    $page->script("() => document.querySelector('[data-test=close-room]').focus()");
    $press('Enter');
    humWait($page, "document.querySelector('[data-test=close-room-confirm]') !== null");
    $page->assertScript("document.activeElement.closest('[data-test=close-room-confirm]') !== null");

    $press('Escape');
    humWait($page, "document.querySelector('[data-test=close-room-confirm]') === null");
    $page->assertScript("document.activeElement.id === 'close-room-ask'");

    expect(Room::active()->whereKey($room->id)->exists())->toBeTrue();                                 // nothing was closed
});

it('never scrolls sideways at 320 and at 1920, on every page outside the game', function (string $path, string $locale, int $width, int $height) {
    $this->actingAs(User::factory()->create(['preferred_locale' => $locale]));

    $page = visit($path)->withLocale($locale)->resize($width, $height);
    $page->wait(1.5)->assertNoSmoke()->assertScript(NO_SIDEWAYS_SCROLL);
})->with([
    'landing' => '/', 'join' => '/join', 'demo' => '/demo', 'dashboard' => '/me', 'my games' => '/me/games', 'played' => '/me/games?tab=played', 'profile settings' => '/settings/profile',
])->with(['en', 'ar'])->with([[320, 640], [1920, 1080]]);

it('keeps the open-room card with its room code inside a phone, in both languages', function (string $locale, int $width) {
    $host = User::factory()->create(['preferred_locale' => $locale]);
    gameRoom(host: $host);
    $this->actingAs($host);

    $page = visit('/me')->withLocale($locale)->resize($width, 700);
    humWait($page, "document.querySelector('[data-test=close-room]') !== null");
    $page->wait(1.2)->assertNoSmoke()->assertScript(NO_SIDEWAYS_SCROLL);
})->with(['en', 'ar'])->with([320, 390]);

it('keeps the text on the navy closing block readable (AA, 4.5:1), in both languages', function (string $locale) {
    $page = visit('/')->withLocale($locale)->resize(390, 844);
    $page->wait(1);

    // landing.css is unlayered, so it beats Tailwind's text-* utilities: a lead that kept the muted ink colour was nearly invisible on the navy.
    $ratio = $page->script(<<<'JS'
        () => {
            const luminance = (rgb) => {
                const [r, g, b] = rgb.match(/\d+(\.\d+)?/g).slice(0, 3).map((v) => { v = Number(v) / 255; return v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4; });
                return 0.2126 * r + 0.7152 * g + 0.0722 * b;
            };
            const close = document.querySelector('.lp-close');
            const bg = luminance(getComputedStyle(close).backgroundColor);
            const texts = [...close.querySelectorAll('h2, .lp-lead, p')].filter((el) => el.textContent.trim() !== '' && ! el.closest('[aria-hidden=true]'));
            return Math.min(...texts.map((el) => {
                const fg = luminance(getComputedStyle(el).color);
                return (Math.max(bg, fg) + 0.05) / (Math.min(bg, fg) + 0.05);
            }));
        }
    JS);

    expect($ratio)->toBeGreaterThanOrEqual(4.5);
})->with(['en', 'ar']);

it('never scrolls sideways on the login, register and password pages either (signed out)', function (string $path, string $locale, int $width, int $height) {
    $page = visit($path)->withLocale($locale)->resize($width, $height);
    $page->wait(0.5)->assertNoSmoke()->assertScript(NO_SIDEWAYS_SCROLL);
})->with(['/login', '/register', '/forgot-password', '/no/such/page'])->with(['en', 'ar'])->with([[320, 640], [1920, 1080]]);

it('keeps the landing page free of sideways scroll at every width, and shifts nothing while it loads', function (int $width, int $height, string $locale) {
    $page = visit('/')->withLocale($locale)->resize($width, $height);
    $page->wait(1.5);

    $page->assertNoSmoke()->assertScript(NO_SIDEWAYS_SCROLL);

    // Cumulative layout shift of the load: the torn edges and the paper texture are drawn in place, nothing moves.
    $shift = $page->script(<<<'JS'
        () => new Promise(resolve => {
            let total = 0;
            new PerformanceObserver(list => { for (const e of list.getEntries()) if (! e.hadRecentInput) total += e.value; }).observe({ type: 'layout-shift', buffered: true });
            setTimeout(() => resolve(total), 400);
        })
    JS);
    expect($shift)->toBeLessThan(0.1);
})->with([[320, 640], [375, 812], [768, 1024], [1024, 768], [1280, 800], [1440, 900], [1920, 1080]])->with(['en', 'ar']);
