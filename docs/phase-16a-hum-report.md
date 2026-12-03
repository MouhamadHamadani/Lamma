# Phase 16A report: the "Hum" look outside the game

Branch `redesign-hum`. Everything outside the live game now wears the look of `docs/design/v2/landing.html` and `dashboard.html`: **card stock that presses** on a paper background. The live game screens (lobby, question, reveal, podium, the host's phone) are **Phase 16B** and were not touched, on purpose.

No game rule, event, queue job or database table changed. The only behaviour changes are the ones the prompt asked for: `/me` is a dashboard, `fortify.home` points to it, and the quick start shares its room-creating code with the Create room form.

## 1. What changed

### Foundation (`resources/css/lamma-theme.css`, `resources/css/app.css`, `vite.config.js`)

- **Tokens.** The brand token names and values are unchanged. Added: `paper-2`, `paper-3`, `rule-soft`, `card`, `edge`, `sun-deep`, `teal-deep`, and the two texture layers `--grain` and `--fibre` as inline SVG data URIs (no request).
- **Utilities.** `paper` (page background with grain and fibre), `card-stock` (the control recipe), `card-surface` (the card recipe), `rule-top` (2 px navy rule above a section). The old `sticker` utilities stay, marked deprecated in a comment, because 16B still uses them.
- **Control recipe.** Radius 14, inset 2 px navy ring, 4 px hard bottom edge. Hover lifts 1 px and the edge grows to 6 px; pressing sinks 3 px and the edge shrinks to 1 px. 120 ms, `transform` and `box-shadow` only, never `transition: all`. Reduced motion removes the lift and the press. Disabled: opacity .55, `not-allowed`, no edge, the native `disabled` attribute.
- **Cards** radius 24, soft shadow, grain, no outline. **Inputs** 2 px `ink-muted` border, radius 12, focus ring as an outline. **Segmented control and category toggle** are 48 px tall.
- **Type.** Baloo Bhaijaan 2 at 700 and 800 for headings only; IBM Plex Sans Arabic at 400 and 600 for everything else (four weights, no 500). Labels, table heads and captions are in the body face, sentence case, no tracking: every tracked uppercase label outside the game is gone. The Vite font load asks for exactly those weights; there is no Google Fonts link.
- **Focus ring.** 3 px solid navy, offset 3 px, on `:focus-visible` only (sun on navy surfaces).
- **Light theme only.**

### Components (`resources/views/components/lamma/`)

- **Restyled in place:** button (primary, quiet, danger, link; `outline` and `ghost` still work as old names; sizes `sm` 40 px for app screens and `md` 56 px for landing and auth), chip, status-pill, segmented, category-toggle, avatar, logo, room-code, user-menu, language-switcher, otp, dialog, confetti, cookie-settings.
- **New:** `card`, `section`, `field`, `table`, `empty-state`, `error-state`, `skeleton-rows`.
- Every component is in the `/_components` gallery, in both locales and with a right-to-left row (`ComponentsTest` enforces that every `components/lamma/*` file appears in the gallery; `HumComponentsTest` renders each one in both locales).

### Landing page `/` (`resources/views/landing.blade.php`, `resources/css/landing.css`)

Rebuilt as Blade from the mockup's CSS (none of its script, `data-ar` attributes, banner, preview switcher, "Mockup only" lines or example names came across). Kept: the join box (GET `/join?code=`), Host a game, Try a demo, the categories from the database (the section and its menu link disappear when there are none), the consent banner and cookie settings, analytics events, `og:` and `twitter:` meta in both languages, alt texts, the language button (shows the other language). Responsive per HANDOFF section 5; torn edges and paper texture are drawn in place and never move the layout (checked at 320, 375, 768, 1024, 1280, 1440 and 1920 px; layout shift under 0.1). No invented numbers: no counts of players or games.

### Auth (login, register, forgot, reset, 2FA challenge, confirm password, verify email)

Split layout kept, with a **flat navy panel** (no paper texture), the logo and one line; under 1024 px a slim navy header. The form side is paper with card-stock controls, `<x-lamma.field>` and the Log in / Sign up segmented control. Every Fortify behaviour, redirect, rate limit, the "Save your score" return flow and passkeys are unchanged (the existing tests pass).

### Host dashboard `/me` (route `me.home`)

`Host\Dashboard` with four independently loading cards, each with **loading, empty, error (with Try again) and full** states: **Your open room** (`Host\OpenRoom`), **Start a new game** (`Host\QuickStart`), the join box, and **Games you hosted** (`Host\HostedGames`) with **Host again**. The greeting uses the user's name. `fortify.home`, the post-login and post-register redirect and every "home" link now point to `me.home`. Shared code: `App\Actions\CreateHostedRoom` creates the room for both the full form and the quick start (one open room per host); `App\Game\SetupRules` and `App\Game\HostHistory` hold the rules; `Host\Concerns\HostsAgain` is Host again (not Phase 6's Play again).

### Account area

- `/me/games` has two link tabs through `<x-lamma.segmented>`: **Hosted** (10 per page) and **Played**, in the URL as `?tab=played`; an unknown tab falls back to Hosted; tables are `<x-lamma.table>`.
- Settings (profile, security, two-factor, passkeys, delete account) use the new card, fields, buttons and dialog; behaviour and tests unchanged; the column is about 640 px wide.
- The account header, user menu and footer share the look on every page.

### Error pages, maintenance and emails

`resources/views/errors/*` keep the Phase 7 content and rules (no database, session, Livewire or Echo needed). New look: paper page, logo, a big rounded number tile with the card-stock edge, one line, a **Back to home** button, the language switcher; Arabic and English. The mail theme (`resources/views/vendor/mail/html/themes/lamma.css`) matches: cream page, card, coral button with navy text, the control's ring and edge as inline-safe `box-shadow`, no grain or fibre images, no web fonts.

### Admin (Filament)

Layout kept. Primary colour is coral and the font is IBM Plex Sans Arabic (from the panel provider; unchanged and correct). See "Decisions" for the logo.

## 2. Where `design/v2` and `HANDOFF.md` disagreed, and what was done

| Topic | HANDOFF.md said | design/v2 shows | Done |
| --- | --- | --- | --- |
| Surfaces | Sticker: 3 px navy border, offset hard shadow | Card stock: no border, inset 2 px ring, hard bottom edge, grain | Card stock outside the game. Sticker kept and marked deprecated for 16B. HANDOFF section 2 rewritten as "Surfaces: card stock". |
| Focus ring | Sun ring | Navy ring, 3 px, offset 3 px | Navy (sun only on navy surfaces). HANDOFF section 8 updated. |
| Borders | 3 px navy on cards and fields | none on cards; 2 px `ink-muted` on inputs | Followed v2. |
| Section labels | Tracked uppercase "eyebrow" | Body face, sentence case | Followed v2; all tracked uppercase labels outside the game removed. Room codes and the OTP field keep wide spacing: they are values, not labels. |
| Weights | 400, 500, 600, 700 sans | 400 and 600 sans; display 700 and 800 | Followed v2. Game components still ask for 500 and 700 until 16B; until then the browser shows 500 as 400 and 700 as 600 (the nearest loaded weight). |
| Segmented control, category toggle | 72 px tall | 48 px | 48 px, as the prompt says. |
| Logo | Wordmark with navy outline | Flat wordmark, no outline | Flat; Arabic wordmark in `coral-700` for contrast on paper. |
| Button sizes | 56 and 60 to 64 px | 40 px in app screens, 56 px on landing and auth | `sm` 40 and `md` 56, hit area 44; `lg` 64 stays for the game. |
| Disabled | Dashed outline and lock icon | Opacity .55, no edge | Opacity .55, `not-allowed`, no edge, native `disabled`. |
| Line colour | `line` token | `rule-soft` and `edge` | Added `rule-soft` and `edge`; `line` kept for the game. |
| Dashboard | Not described | Cards on paper | New. |

## 3. Found and fixed while checking in a real browser

- **`hidden` loses against a component's own `inline-flex`.** In Tailwind 4, two display utilities on one element are ordered by name, not by where they appear in the class list, so `class="hidden sm:inline-flex"` on a component whose base string already has `inline-flex` is never hidden. Two places hit it: the landing bar's **Host a game** button (it pushed the bar 21 px past a 320 px screen) and the auth layout's large logo (both logos showed under 1024 px). Both now use the `max-sm:hidden` and `max-lg:hidden` variants, which sort after the base utilities. The landing bar also uses the small logo mark under 60 rem so the account button fits at 320 px.
- The same pattern still exists in the game screens (`hidden md:inline-flex` on `x-lamma.chip` in `host-game` and `host-lobby`); left for 16B.
- **The open-room card's room code ran off the phone in Arabic.** The code tiles were sized for the host's big screen (64 px and up), so six of them were wider than a phone and the overflow went towards the start of a right-to-left page, which `scrollWidth` cannot see. Found in a screenshot. `x-lamma.room-code` has a new `card` size (44 px at most, 8.2vw below that) and the browser test now also fails when any element sticks out past either edge of the page unless an ancestor clips or scrolls it (`HumPagesTest`, `NO_SIDEWAYS_SCROLL`; it was checked to catch an element pushed off the left edge).
- **The line under "Ready for game night?" was nearly invisible.** `landing.css` is unlayered, so its `.lp-lead` colour (muted ink) beat the `text-paper-3` utility on the paragraph inside the navy closing block. Found in the phone screenshot. `.lp-close .lp-lead` now sets `paper-3` and `HumPagesTest` measures the contrast of every text on that block in both languages (4.5:1 or better).

## 4. New translation keys (68, in `lang/en.json` and `lang/ar.json`)

No key was removed or changed. English is the key itself. **Please have a native speaker read the Arabic**, especially the landing copy.

| English (the key) | Arabic |
| --- | --- |
| Dashboard | لوحة التحكم |
| Past games | الألعاب السابقة |
| Main | الرئيسية |
| Hello, :name | أهلاً، :name |
| Pick up your open room or start a new game. | تابع غرفتك المفتوحة أو ابدأ لعبة جديدة. |
| Join | انضم |
| Your open room | غرفتك المفتوحة |
| No open room | لا توجد غرفة مفتوحة |
| Nothing is running right now | لا شيء يعمل الآن |
| Rooms you create show up here. | الغرف التي تنشئها تظهر هنا. |
| In the lobby | في الانتظار |
| Players join at | ينضم اللاعبون عبر |
| Resume host screen | تابع شاشة المضيف |
| Close this room? Players are disconnected and the code stops working. | هل تغلق هذه الغرفة؟ سيُفصل اللاعبون ويتوقف الرمز عن العمل. |
| Keep it open | أبقِها مفتوحة |
| Loading your room… | جارٍ تحميل غرفتك… |
| Loading the new game form… | جارٍ تحميل نموذج اللعبة الجديدة… |
| Loading your games… | جارٍ تحميل ألعابك… |
| Start a new game | ابدأ لعبة جديدة |
| More options | المزيد من الخيارات |
| No categories yet | لا توجد فئات بعد |
| Games need questions. Check back soon. | اللعبة تحتاج إلى أسئلة. عد قريبًا. |
| You already have a room open. Close it first. | لديك غرفة مفتوحة بالفعل. أغلقها أولاً. |
| You already have a room open. Close it first (Close room, above), then start a new one. | لديك غرفة مفتوحة بالفعل. أغلقها أولاً (إغلاق الغرفة، أعلاه) ثم ابدأ غرفة جديدة. |
| Games you hosted | ألعاب استضفتها |
| See all | عرض الكل |
| No games hosted yet | لم تستضف أي لعبة بعد |
| Games you host to the end show up here, with who won. | الألعاب التي تستضيفها حتى النهاية تظهر هنا مع اسم الفائز. |
| Host again | استضف مجددًا |
| Close your open room to host a game again. | أغلق غرفتك المفتوحة لتستضيف لعبة مجددًا. |
| Date | التاريخ |
| Actions | الإجراءات |
| No winner | لا فائز |
| Hosted | استضفتها |
| Played | لعبتها |
| Place | المركز |
| Score | النتيجة |
| Games you played | ألعاب لعبتها |
| We could not load this. Check your connection and try again. | تعذّر التحميل. تحقق من اتصالك وحاول مرة أخرى. |
| Languages | اللغات |
| Correct, the answer is :answer | صحيح، الجواب :answer |
| Not quite, the answer is :answer | ليس هذه المرة، الجواب :answer |
| How a round plays | كيف تسير الجولة |
| The host screen at three moments of a game: the lobby, a question and the reveal | الشاشة الكبيرة في ثلاث لحظات من اللعبة: الانتظار والسؤال والكشف |
| Type this code on your phone | اكتب هذا الرمز على هاتفك |
| Ali | علي |
| Sara | سارة |
| Maya | مايا |
| Join with a short code | انضم برمز قصير |
| Friends type the code from the big screen or scan it. A nickname is all it takes. | يكتب الأصدقاء الرمز الظاهر على الشاشة الكبيرة أو يمسحونه. يكفي اسم مستعار. |
| Questions up front, answers in hand | الأسئلة على الشاشة والأجوبة في يدك |
| The host screen asks and runs the timer. Every phone shows four coloured answers, each with its own shape. | تعرض الشاشة السؤال وتشغّل المؤقت. وعلى كل هاتف أربعة أجوبة ملوّنة، لكل منها شكلها. |
| Points land, then the podium | تتجمع النقاط ثم المنصّة |
| Scores update after every question. When it ends, play again with the same crowd. | تتحدث النقاط بعد كل سؤال. وفي النهاية العبوا مرة أخرى مع نفس اللمّة. |
| Everyone plays in their language | كل واحد يلعب بلغته |
| Arabic and English share one room. | العربية والإنجليزية في غرفة واحدة. |
| Each phone picks its own language when it joins. | كل هاتف يختار لغته عند الانضمام. |
| :name's phone, in English | هاتف :name، بالإنجليزية |
| :name's phone, in Arabic | هاتف :name، بالعربية |
| What you need | ما تحتاجه |
| One big screen | شاشة كبيرة |
| A laptop or a TV with a browser. | لابتوب أو تلفاز فيه متصفح. |
| One phone each | هاتف لكل لاعب |
| Any phone with a browser. No app, no account. | أي هاتف فيه متصفح. بلا تطبيق وبلا حساب. |
| A room code | رمز الغرفة |
| The big screen shows it and players type it in. | تعرضه الشاشة الكبيرة ويكتبه اللاعبون. |
| A quiz party game for friends and family. | لعبة أسئلة وسهرات للأصدقاء والعائلة. |
| The host screen showing a room code and three players getting ready, with a phone beside it | الشاشة الكبيرة تعرض كود الغرفة وثلاثة لاعبين يستعدون، وبجانبها هاتف |

## 5. Needs your decision

1. **Admin logo.** The Filament panel still shows the kit's horizontal SVG (`lamma-logo-horizontal.svg`), which has the old outlined wordmark. The app mark is the new flat one everywhere else. Send a flat horizontal logo (or say "use the mark with live text") and it is a one-line change.
2. **Landing structure.** I kept the join box in the hero and gave the closing navy block two buttons (Host a game, Try a demo) instead of a second form. The old landing page had a "Made for the living room" block that the mockup does not have; I replaced it with **What you need** (one big screen, one phone each, a room code), which says nothing that is not true of the product. Say if you want the old block back.
3. **16B leftovers on shared screens.** `/rooms/create` (including its summary card), `/join` and the host lobby still use sticker shells, and the game components still carry `font-bold`, `font-medium` and `uppercase`: they belong to 16B. The host lobby's logo still links to `home`.
4. **Small table on phones.** Under 40 rem the tables restack into cards and lose their table roles for screen readers. Fine for now; a real fix is a list pattern with headings.
5. **Your uncommitted brand kit.** The official logos, icons, favicons, the link picture and the placeholder changes (`config/lamma.php`, doctor and production tests, `docs/deployment.md`, `docs/design/og-image-source.html`) were already uncommitted when this phase started. I left them out of the 16A commit; commit them yourself, ideally first.
6. **Two test problems that are not from this phase** (details in section 6): one `MotionTest` case times out on the Reconnecting card, and `Admin/QuestionTypesAdminTest.php` crashes PHP with a segmentation fault. Neither blocks the 16A work; say if you want them looked at before 16B.

## 6. Tests

- New: `HumComponentsTest` (every restyled or new component in both locales with `dir`, plus lints for `transition: all`, tracked uppercase, `font-medium`, the sticker utilities outside the game and any `<flux:` tag), `LandingHumTest`, `DashboardTest` (loading, empty, error, full; open room; Host again; quick start), `HumPagesTest` (browser).
- Changed: `MyGamesTest` (tabs, pagination, unknown tab), `AccountAreaTest`, the auth tests (home is `me.home`), `ErrorPagesTest` (the number tile, the database down), `ResetPasswordEmailTest` (Hum mail), `LandingPhase14Test`, `SmokeTest` (+ `/me`).
- Browser (`HumPagesTest`): log in and land on the dashboard on a phone and a laptop in both languages; the language switch keeps the page and query string; the dashboard is usable with the keyboard alone (tab order, the 3 px navy ring, Escape closes the confirm and gives the focus back); no sideways scroll at 320 and 1920 on every page outside the game, and on the landing page at 320, 375, 768, 1024, 1280, 1440 and 1920 with no layout shift.
- **A full `vendor/bin/pest` run segfaults on this machine (it did before this phase). Run by directory:** `tests/Feature/<dir>` one at a time, then each file in `tests/Browser`, one file per run, with a `timeout` (a failing assertion can hang Playwright on Windows).

### Results of the final run (Pint and PHPStan level 7 clean)

**Feature and unit tests, run by directory:** Auth 37 (5 skipped by design, they need a feature that is off), Broadcasting 78, Game 1,165, Host 274, Lamma 527 (1 skipped: email verification is off), Models 11, Player 223, Settings 52, Unit 83. Files in `tests/Feature` itself: Analytics 44, ContentSeeding 23, Content 128 (about 3.5 minutes, it seeds the whole bank), DeployKit 29, DestructiveGuard 23, Doctor 42, ErrorPages 39, Example 1, LebanonLevant 8, Localization 16, Production 25, QuestionAudit 15. Admin: Branding 4, DashboardWidgets 19, FunnelWidget 15, QuestionForm 10, QuestionImportTypes 47, QuestionStatsTypes 6, SubcategoriesAdmin 40. All green.

**Browser tests, one file per run:** Analytics 8, DemoGame 3, FullGame 1, HostScreens 14, HumPages 71, Motion 11 of 12, PhotoScreens 10, QuestionTypes 13, SameBrowser 2, Scoring 12, Selfie 10, ShareCard 7, Smoke 48, Sound 4, Subcategories 10, VoteMode 4. All green except the one Motion test below.

**Not green, and why:**
- `Browser/MotionTest` > "plays the expected sounds in order for one question, and nothing while muted" times out. The phone's "Reconnecting…" card (no Reverb runs in these tests) covers the page about ten seconds after it loads, and this test is slower than that. I ran the same test on a clean checkout of the commit before this phase and it times out the same way, so it is not from 16A. I left it alone.
- `Feature/Admin/QuestionTypesAdminTest.php` ends the PHP process with a segmentation fault (exit 139) before it prints anything. This phase does not touch that file or `app/Filament`, and I did not get a clean-checkout run of it to prove the crash was there before (my first attempt at a baseline used the wrong autoloader), so treat "not caused by 16A" as likely, not verified. The other six Admin files pass.
- A full `vendor/bin/pest` run segfaults on this machine (it did before this phase): run by directory.

**Existing tests I had to change because of this phase, not because they were wrong:** `FullGameTest` and `Feature/Game/VoteResultsTest` now ask for `/me/games?tab=played` (the page opens on Hosted); `FullGameTest` and `MotionTest` wait for `/me` after login instead of `/me/games`; `SmokeTest` also visits `/me`; `SubcategoriesTest` polls for the chip's Livewire round trip instead of waiting a fixed second (it passed or hung depending on machine load). The seven PHPStan findings in the new code were fixed in the source (`CreateHostedRoom`, `SetupRules`, `QuickStart`, `HostHistory`), not ignored. One test (`HumComponentsTest`, "section with an action") uses the old `@slot` syntax because a `<x-slot:name>` tag rendered through `Blade::render()` leaves an output buffer open and PHPUnit calls that test risky; the real views use the tag and are fine.

## 7. Screenshots

`docs/screenshots/phase-16a/` (24 JPEGs, named `<page>-<en|ar>-<laptop|phone>.jpg`): landing (the whole page), login, dashboard, `/me/games` (Hosted, and `my-games-played` for the Played tab) and the profile settings page, at 1440x900 (`laptop`) and 390x844 (`phone`), in English and Arabic. The signed-in pages show the local development database's own test users and games (the Arabic user has an open room, so those dashboards show the room-code tiles). They were taken with reduced motion on so the tiles are not mid-drop. JPEG rather than PNG because the paper grain made the PNGs 28 MB.

## 8. Docs

`docs/design/HANDOFF.md` (section "Surfaces: card stock", type table, files table, focus ring), `CLAUDE.md` (Status, `me.home` as the home route, the QuickStart rule, a Phase 16A section; local file, gitignored), `docs/manual-test-plan.md` section 26 (landing, login, dashboard with and without an open room, Host again, the Past games tabs, 404, a password reset email; Arabic and English, phone and laptop).
