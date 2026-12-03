# Manual test plan: one laptop, three phones, then the live domain

A full run of Lamma by hand, start to finish. It takes about 60 minutes. Tick each box as you go and write down anything that
differs from "Expect". For how to start the servers and put phones on the laptop's network, see
[realtime-testing.md](realtime-testing.md); this file assumes that works. Section 17 is the same game on the **live domain**,
after a deploy ([deployment.md](deployment.md)), section 18 is the **selfie** step on real phones (the one thing the automated tests cannot do: a real front camera), and
section 19 is **sound and motion**: what needs your ears and a real device ([sound-and-motion.md](sound-and-motion.md) lists every sound and animation).
Section 20 is **Vote mode**, the second game mode: the phones vote on the category of the next questions. Section 22 is the **new question types**: true/false, pictures, closest number and the fun fact. Section 23 is the **no-signup demo**, the **landing page**, the **nickname filter** and the **share card**.

## What the automated tests already prove

The right-hand column says **Auto** when a test already checks that step. It does **not** replace you where it says *phone*: those steps
depend on a real phone, a real socket, a real screen reader or your eyes. You can skim an Auto step and spend your time on the blank ones.

| Mark | Meaning |
| --- | --- |
| **Auto: X** | covered by test X (`tests/Feature/...` run by `composer test`, or `tests/Browser/...` run by `composer test:browser`) |
| *phone* | automated for the logic, but worth one look on a real phone |
| (blank) | by hand only |

`FullGameTest` (browser) plays a whole game in three real Chromium windows (the host's big screen, an Arabic guest on a 390x844 phone, an
English logged-in player), by clicking: log in, join, Ready, Start, answer right and wrong, reveal, three questions, podium, results. It runs
**without Reverb**: the screens follow by polling, so it proves the game works when the socket is down. It cannot prove the socket itself, so
every real-time step (a name appearing without a reload, the "Reconnecting…" card) is still yours. `SmokeTest` opens every public and account page in
English and Arabic, on a phone and a laptop, with an accessibility audit. `HostScreensTest` checks that no host screen scrolls at 1280x720 and 1920x1080. `MotionTest` (browser) opens every host and phone screen at 390x844, 1280x720 and 1920x1080
(no JavaScript or console errors, no accessibility problems, no scrolling on the host), again with reduced motion (nothing moves, no confetti), and plays a game with the
sound store recording which sounds play in which order and that nothing plays while muted. It cannot hear: that is section 19.

## What you need

| | |
| --- | --- |
| **Laptop (host)** | a browser on `http://<laptop-ip>:8000` (not `localhost`: the join address and QR code are built from the address you open). Window 1280×720 or bigger. |
| **Phone A** | a **guest, in Arabic** |
| **Phone B** | a **guest, in English** |
| **Phone C** | a **logged-in player** (English), using the seeded account `test@example.com` / `password` |
| Host account | `english@example.com` / `password` (seeded, local only) |
| Admin | `/admin`, with `ADMIN_EMAIL` / `ADMIN_PASSWORD` from `.env` |

Running: `php artisan serve --host=0.0.0.0`, `php artisan reverb:start`, `php artisan queue:listen --tries=1 --timeout=0 --sleep=1`,
`php artisan schedule:work`, and built assets (`npm run build`). `composer dev` starts all of these except the LAN binding.
Use a **private window or another browser profile** for each phone you test on the laptop instead of a real phone; two phones in
one browser share a cookie jar and would be one guest.

Start clean: `php artisan tinker --execute='App\Models\Room::query()->get()->each->delete();'`

Pass criteria: no error pages, nothing that needs a reload to appear, nothing scrolls on the host screen, every string is in the
right language, scores add up.

---

## 1. Create the room (laptop)

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | Log in as the host. **Host a game** opens *Set up your game*. | FullGameTest (login), CreateRoomTest |
| ☐ | Pick **at least two categories**, **5 questions**, **10 s**, **Mixed**, language **Both**. The summary card updates live; with no category picked, *Create room* is disabled with "Pick at least one category." | CreateRoomTest |
| ☐ | The screen does not scroll at 1280×720 or at full screen (it tightens up on short laptops). | HostScreensTest |
| ☐ | **Create room.** The lobby shows the room code (big tilted tiles), a QR code, "Go to <address>/join and enter this room code", the same line in Arabic under it, **Start game** disabled, "Waiting for more players…". | HostLobbyTest |
| ☐ | The QR code, scanned by a real phone, opens the join page with the code filled in. | |

## 2. Join (phones)

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Phone A:** open the join address (or scan the QR code), tap **عربي** first, type the code and the nickname `سارة`, **Join game**. Arabic, right-to-left, "أنت معنا، سارة!"; the code stays left-to-right. | FullGameTest (Arabic guest joins, `dir=rtl`) *phone* |
| ☐ | **Phone B:** same in English, nickname `Ben`. Try a **wrong code** first: a clear error, not a crash. | JoinRoomTest |
| ☐ | **Phone C:** log in at `/login` as `test@example.com` **first**, then join. Try the nickname `ben` (lower case): "nickname taken" (unique per room, ignoring case). Then join as `Cy`: it joins as that account. | RoomJoinerTest, FullGameTest (logged-in player joins) |
| ☐ | Host screen: each phone appears **without a reload**, the count reads "3 of 3 …", rows fade in. Names stay left-to-right in the Arabic row. | |
| ☐ | Lock phone B's screen for ~10 s: its row goes grey with **Disconnected**; unlock: it returns by itself, ready-state kept. | |
| ☐ | Host: **✕** on a row removes that player; that phone goes to `/join` with a message. Rejoin it. | RoomRosterTest, PlayerLobbyTest |
| ☐ | A phone that missed the socket still moves on when the game starts (the lobby polls every 5 s). | FullGameTest |

## 3. Ready and Start

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | Tap **I'm ready** on A and B: "2 of 3 ready", **Start game** still disabled ("Unlocks when everyone taps Ready."). | FullGameTest (Ready, Start unlocks), HostLobbyTest |
| ☐ | Tap it again on A: it un-readies. | RoomRosterTest |
| ☐ | Everyone ready: **Start game** enables (with a short wobble and a soft chime, once). Press it. The host and every phone show **3 · 2 · 1 · Go!** together, then question 1 opens on all of them at the same moment. | FullGameTest, MotionTest, GameEngineTest (the countdown) *phone* |
| ☐ | Pressing Start twice quickly starts one game. | GameEngineTest |

## 4. A question (host and phones)

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Host:** "Question 1 of 5", progress dots (one wide coral pill), the category chip in its tint, the question in English with the Arabic line under it, 2×2 answers each with its shape (triangle, circle, square, diamond) and the Arabic text on the other side, the ring draining from full, turning coral under 5 s. | HostGameTest, GameComponentsTest |
| ☐ | **Host:** "0 of 3 answered", three avatars at 40%. As phones answer, each gets a teal tick and the count goes up. | HostGameTest |
| ☐ | Nothing scrolls on the host, from 1280×720 to full screen. | HostScreensTest |
| ☐ | **Phone:** question number (`Q 1 / 5` / `س 1 / 5`), score chip, timer bar, the question and four tiles in **that player's own language**. | FullGameTest (Arabic and English phones), PlayerGameTest |
| ☐ | Tap one tile: it locks at once (no confirm). Tilted tile, "Answer locked in", pulsing dots, "N of 3 answered". | FullGameTest, PlayerGameTest |
| ☐ | Tap again / tap another tile: nothing changes (one answer per question). | AnswerTest |
| ☐ | A phone never scrolls sideways. | FullGameTest, SmokeTest |

## 5. Reveal and scoring

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | Answer on all three phones, mixing right and wrong: the reveal happens **immediately** when the last one answers. | FullGameTest, RevealAdvanceTest |
| ☐ | **Host:** wrong tiles fade to 35%, the correct tile pops with a white "Correct" badge, mini avatars show who picked it, the navy scoreboard shows rank, name, total and the real "+N" counting up, "N of 3 got it right", "Next question in 5 s" with a draining bar. | HostGameTest, HostScreensTest (fits the screen) |
| ☐ | **Phones:** **Correct!** on teal with the real "+N" and "100 + 65 speed" under it, or **Not quite!** («ليس هذه المرة!») on cream with "+0", each with "You're 1st · 165 pts" and the correct answer. | FullGameTest (Arabic «صحيح», English "Not quite"), PlayerGameTest |
| ☐ | After 5 s the next question starts by itself. **Next question** on the host skips the wait (click it twice fast: one skip only). | FullGameTest (by itself), RevealAdvanceTest |
| ☐ | Question 2: **do not answer on phone B**. When the timer ends (about half a second after 0) the reveal shows; phone B says **Time's up!** («انتهى الوقت!») with the correct answer, nothing scored for B. | AnswerTest, RevealAdvanceTest |
| ☐ | Question 3: press **Skip timer** on the host before anyone answers: the reveal now. | RevealAdvanceTest |
| ☐ | Scores add up: after each question every total is the sum of the +N that player was shown. | FullGameTest, GameSimulationTest, ScoringTest |

## 6. Reconnecting in the middle of a game

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | During a question, **reload the host**: same question, the right time left, the answers so far still ticked. | GamePayloadTest, HostGameTest |
| ☐ | During a question, **reload phone A** before answering: same question, the timer bar continuing from the right place. Answer: it counts. | PlayerGameTest |
| ☐ | Reload phone B **after** it answered: its locked-in tile, not the question again. | PlayerGameTest |
| ☐ | Turn phone C's Wi-Fi off during a question, answer on A and B: the reveal comes at the timer's end without waiting for C. Turn Wi-Fi on before the timer ends and answer on C: it still counts. | AnswerTest (logic only) |
| ☐ | Stop `reverb:start` for ~10 s: every screen shows "Reconnecting…" and recovers on its own. | |
| ☐ | Stop the queue worker (keep the host screen open) and play a question: the game still advances, a fraction of a second late. | FullGameTest (no queue worker, only the host tick) |

## 7. The end: results

Finish the game (5 questions). Try to end with a **tie** between two players if you can.

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Host:** navy screen with confetti, "<Name> wins!" with the Arabic line in coral («الفوز من نصيب …»), the podium **2 · 1 · 3** whose bars grow third, second, first, then the crown drops on first. With a tie for first: both on the first step, the headline names both. Three-way tie: "It's a tie!". | FullGameTest (winner and two steps), ResultsTest, HostResultsTest |
| ☐ | **Reload the host**: the results are still there (it does not jump to *Set up your game*). | HostResultsTest |
| ☐ | Nothing scrolls at 1280×720 or at full screen. | HostScreensTest |
| ☐ | Sound: the speaker button is **off** by default. Turn it on: question start, a tick for the last 5 seconds, a chime at the reveal, a fanfare at the podium. Reload: it stays on. Phones never make sound. | SoundsTest (the switch only) |
| ☐ | **Phone:** a big tilted rank tile (sun 1st, teal 2nd, coral 3rd and below), a line such as "So close, Ben!", "700 points · 4 of 5 correct", the leaderboard with **your own row outlined** and "(you)". | FullGameTest (rank 1 and 2), PlayerResultsTest |
| ☐ | "Stay here. If the host starts another round, you're in." and **Leave room**. | PlayerResultsTest |

## 8. Save your score

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Phones A and B (guests)** see the card **"Save your score"**. | FullGameTest, PlayerResultsTest |
| ☐ | Phone A: **Sign up**, create an account. You land **back on the results page**, and the card says **"Saved to your profile"**. | PlayerResultsTest, ClaimGuestResultsTest |
| ☐ | Phone B: **Sign up** too (a different email), or **Log in** with an account you made earlier: same. | PlayerResultsTest |
| ☐ | **Phone C** (logged in from the start) already shows **"Saved to your profile"**. | FullGameTest |
| ☐ | `/me/games` (card link): totals (played 1, wins, correct %), one card with date, categories, rank, score, "N of 5", "Players: 3". The **My games** link is in the account menu (top right) and on the landing page. | FullGameTest (played = 1), MyGamesTest, AccountAreaTest |
| ☐ | A guest who does **not** log in: `/me/games` sends them to log in; nothing about their game is listed. | MyGamesTest |
| ☐ | Switch to Arabic: right-to-left, Arabic month names, numbers stay 0-9. | MyGamesTest, SmokeTest |

## 9. Play again

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Play again** on the host: a **new lobby with a new code**, with the players who were connected (not ready, scores 0), and **every phone moves there by itself**, still in its own language. | RoomManagerTest, ResultsTest, PlayerResultsTest *phone* |
| ☐ | Turn one phone off before Play again: it is **not** copied (it can rejoin with the new code). | RoomManagerTest |
| ☐ | Ready up everyone and play one question to be sure the new room works. | |
| ☐ | **New game** goes to *Set up your game*. **Back to home** goes to the landing page. | HostResultsTest |
| ☐ | Press Play again twice quickly: one new room. | RoomManagerTest |

## 10. Leaving and closing

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | A phone on the results screen: **Leave room** goes to the landing page. Its saved result is still in `/me/games`. | PlayerResultsTest |
| ☐ | In a lobby: **Leave room** removes the player from the host's list at once. | RoomRosterTest *phone* |
| ☐ | Host **Close room** (lobby or mid-game, with the confirm): phones show "The host closed this room." and go home; the host goes to *Set up your game*. | HostLobbyTest, PlayerLobbyTest |

## 11. Admin (laptop, `/admin`)

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | Log in as the admin. A switched-off admin (`is_active` = 0) cannot. | GuardSeparationTest, ProductionTest |
| ☐ | **Dashboard**: *Active rooms right now*, *Games played per day*, *Most-played categories*, *Questions most often answered wrong* with "% correct". | DashboardWidgetsTest |
| ☐ | **Questions** list: columns **Times played** and **% correct**; sort by each. The seeded 400 questions (8 categories) are there. | DashboardWidgetsTest, ContentTest |
| ☐ | `php artisan lamma:prune` prints "Closed N abandoned lobbies, cleared M expired guest tokens." A lobby older than 6 hours is finished and its phones told. | PruneTest |

## 12. Accessibility pass (HANDOFF section 8)

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Tab** through the join screen, a question, the reveal and the results: focus order follows reading order, every button and link shows the 3px sun focus ring. | AccessibilityTest (ring rules) |
| ☐ | Answer a question with **Enter/Space** on a focused tile. | |
| ☐ | Nothing is reachable only with a mouse (Play again, New game, Next question, Skip timer, sound toggle, Log in, Sign up, Leave room, the account menu). | SmokeTest (menu opens with the keyboard, Escape closes) |
| ☐ | **Screen reader** (VoiceOver, TalkBack, NVDA): answer buttons read "Answer B: Mars"; the shapes are silent. | AccessibilityTest (names), SmokeTest (axe) |
| ☐ | Phone hears "Question 3 of 10", "Answer locked in", "Correct, plus 165 points" / "Not quite, the answer was Mars" / "Time's up, the answer was Mars". | AccessibilityTest (live regions) |
| ☐ | The countdown is spoken at **10 s and 5 s only**. | AccessibilityTest |
| ☐ | Host lobby: "<Name> joined" / "<Name> left". Host game: "Question 3 of 5", then "The correct answer is …". | HostLobbyTest, HostGameTest |
| ☐ | Turn on **Reduce motion** in the operating system: entrances become fades, nothing pulses, the sticker buttons do not slide, "+N" shows its final value. | AccessibilityTest (every animation is `motion-safe:`) |
| ☐ | Zoom the phone page to 200%: still usable. | |
| ☐ | Every text/background colour pair meets WCAG AA. | AccessibilityTest, SmokeTest (axe contrast) |

## 13. The account area (new)

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | Log in: you land on **My games** (or the page you were trying to reach). There is no dashboard. | AccountAreaTest |
| ☐ | The **account menu** (initial + name, top right) opens with the mouse and the keyboard, **Escape** closes it and returns focus to its button; it lists My games, Host a game, Settings, Log out. On the landing page, My games and Settings too. | SmokeTest, AccountAreaTest |
| ☐ | **Settings > Profile**: change name and email, **Save**: "Profile updated." Change the language to the other one and Save: the whole page reloads right-to-left or left-to-right, and the language switcher on public pages agrees. | AccountAreaTest |
| ☐ | **Settings > Security** (asks for your password first): change the password with a wrong current password (refused) and a right one ("Password updated."). | AccountAreaTest, PasswordConfirmationTest |
| ☐ | **Two-factor**: Enable 2FA, scan the QR code with an authenticator app (or type the setup key, the copy button copies it), enter the 6-digit code (paste works), see the recovery codes, regenerate them. Log out and in again: the code page asks for the code; "use a recovery code" works. Disable 2FA. | AccountAreaTest (logic and markup), TwoFactorChallengeTest *phone* |
| ☐ | **Passkeys**: Add passkey on a device that supports it, sign in with it, remove it (a dialog asks first). | AccountAreaTest (list and remove) |
| ☐ | **Delete account**: the button opens a dialog asking for the password; **Escape** or Cancel closes it; the wrong password is refused; the right one deletes the account and goes to the landing page. Other players of the games you played still see those games in **their** My games. A lobby you were hosting is closed. | AccountAreaTest, SmokeTest (dialog) |
| ☐ | There is no Appearance page and no dark mode (set the OS to dark: Lamma stays light). | AccountAreaTest |

## 14. Error pages, emails and maintenance (new)

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | An unknown address shows the Lamma **404** page (cream, the big tile, "Back to home", the language switch), in English and in Arabic. | ErrorPagesTest, SmokeTest |
| ☐ | `/host/ZZZZZZ` and `/play/ZZZZZZ` (a room that does not exist) show "That room doesn't exist" with **Join a game**. | ErrorPagesTest |
| ☐ | Leave a form open for longer than the session lifetime, then submit: the **419** "Page expired" page with "Refresh and try again". | ErrorPagesTest |
| ☐ | Too many wrong passwords or room codes: the **429** / "Too many attempts" message. | ProductionTest, JoinRoomTest |
| ☐ | **Forgot password** with a real address: the email arrives within a minute **in the account's language** (Arabic: right-to-left, «لمّة» header), the button works, the link expires after 60 minutes. | ResetPasswordEmailTest (content), the delivery is yours |
| ☐ | `php artisan down --render="errors::503"`: every page shows the bilingual maintenance page with its own styling; `php artisan up` brings the site back. | ErrorPagesTest |

## 15. Subcategories and repeated questions (new)

Run `php artisan migrate:fresh --seed` first so the subcategories and the questions are there (`php artisan lamma:questions-report` prints what each has; since Phase 15 that is 14 subcategories and 1,979 questions).

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Set up your game**: **Sports** and **General Knowledge** have a small chevron on their tile. Tap the chevron of Sports: one row of chips opens under the grid (Football, Basketball, Rugby, Tennis, Motorsport, Olympics, Combat sports), the chevron points up and a screen reader says "expanded". The other categories have no chevron. | CreateRoomTest, SubcategoriesTest (browser) |
| ☐ | Tap **Football**: the chip is selected (tint and a check), the **Sports** tile shows a dash and "1 of 7" (not a full check), the summary reads "Sports: Football" and shows how many questions are available. Tap **Basketball** too: "Sports: Football, Basketball · ..." and "2 of 7". | CreateRoomTest, SubcategoriesTest |
| ☐ | Tap the **Sports** tile: everything under it is selected (all chips on, a full check). Tap it again: all off. From a partial choice, one tap selects all of it. | CreateRoomTest |
| ☐ | With Sports fully selected, tap one chip: it goes off and the other six stay on. Tap all seven chips one by one: it becomes "Sports" as a whole again. | CreateRoomTest |
| ☐ | **1280x720**: with a category opened, the page does not scroll (the chip row scrolls sideways inside itself). On a **phone** the chips wrap and the page does not scroll sideways. Arabic mirrors everything (the chevron on the left, the chips from the right). | SubcategoriesTest (browser) |
| ☐ | Pick only **Football**, Hard: if fewer than the number of questions are available the red message names the count. Pick more categories or fewer questions and **Create room**. | CreateRoomTest |
| ☐ | Play the game: the host screen chip and the phones show **Sports · Football** (Arabic: **رياضة · كرة القدم**), in the colour of Sports. Only football questions are asked. | SubcategoriesTest (browser), SubcategoriesTest |
| ☐ | **No repeats, twice in a row with the same friends:** host a 10-question game from one or two categories with 2-3 phones, finish it, then **Play again** (or **New game** with the same categories) and play 10 more. **No question appears in both games** (and none twice inside one game). Do it a third time: still fresh while the pool allows. | QuestionHistoryTest, QuestionPickerTest |
| ☐ | Use a narrow choice (one subcategory, one difficulty) so the pool is small: **Set up your game** says "Only N fresh questions left for this group" once you have played it with the same people, and the game still starts. | CreateRoomTest |
| ☐ | A **guest** who plays, then logs in on the same phone within 24 hours, keeps not seeing those questions again (the account inherits what the guest saw). | QuestionHistoryTest |
| ☐ | **Admin > Categories**: a "Subcategories" column and a parent column; the Football row sits under Sports. Edit **Sports**: a **Subcategories** tab lists its seven. A category with subcategories has no Delete button and its parent field is locked. The parent choices never include a subcategory. | SubcategoriesAdminTest |
| ☐ | **Admin > Questions**: the category column reads "Sports · Football"; filter by **Category** (Sports shows its own and all its subcategories) and by **Subcategory**; the category select in the form is grouped by parent. **Import CSV** (and **CSV template**): import a file with a "Sports > Football" row, a slug row, an Arabic-name row and a row with an unknown category: the good rows are added, the bad one is listed with its line number. | SubcategoriesAdminTest |
| ☐ | **Dashboard > Most-played categories**: Football games count for **Sports**; switch the filter to **Subcategories** to see Football itself. | SubcategoriesAdminTest |
| ☐ | `php artisan lamma:questions-report` ends with "Every category meets its target." and exit code 0 (`echo $?`). `php artisan lamma:doctor` has a **PASS** on *Questions*. | ContentTest, DoctorTest |

## 16. Google Analytics and the cookie notice (new)

Needs a real property: set `GOOGLE_ANALYTICS_ID` (a `G-` ID) on the live server (or locally with `APP_ENV=production`), and open **Admin > DebugView** or **Reports > Realtime** in Google Analytics on
your laptop. Use a **private window** on the phone so nothing is remembered.

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | `php artisan lamma:doctor`: *Google Analytics* is **PASS**. Empty is a **WARN**, a malformed ID (`G-XXXXXXX`) a **FAIL**. | DoctorTest |
| ☐ | **Phone, first visit** to the landing page and the join page: a small notice "Help us improve Lamma" with **Accept** and **Decline** (Arabic: «أوافق» / «أرفض»), not covering the join button. **Before you tap anything** nothing shows up in Realtime and no `_ga` cookie exists (phone: Settings or, on a laptop, DevTools > Application > Cookies). | AnalyticsTest (browser) |
| ☐ | Tap **Decline**: still nothing in Realtime, the notice does not come back. **Cookie settings** (landing footer, bottom of the join page) opens it again. | AnalyticsTest (browser) |
| ☐ | Tap **Accept**: a user appears in Realtime within a minute, on a page called `join` (or `home`) whose path is `/join`, **never with a room code** in it. | AnalyticsTest (browser) |
| ☐ | **Join a game and play it** (host on the laptop, a phone, 5 questions), then **Play again**, switch the language, finish. In DebugView/Realtime the events `player_joined` (language), `game_started`, `game_finished`, `play_again_clicked`, `language_switched`, `room_created`, `subcategory_selected` (when you pick a chip) appear **once each**. | AnalyticsTest, SubcategoriesTest |
| ☐ | **Nothing personal anywhere:** open each event and the page reports: no nickname, no room code (the page is `/host/:room` or `/play/:room`), no e-mail, no user id, no token; the page title is the route name (`host.lobby`, `play`, `join`), the referrer at most a bare address. Google signals is off. | AnalyticsTest |
| ☐ | The notice is **never on the host screen** (create room, lobby, question, reveal, podium), only on the landing page, the join page and the phone results. `/admin` has no analytics at all. | AnalyticsTest |
| ☐ | On the **live site**: `view-source:` of the landing page has no `googletagmanager.com` address before consent (it is added by script only after Accept), and the Network tab shows no request to Google until you accept. | AnalyticsTest (browser) |

## 17. On the live domain (after a deploy)

Follow [deployment.md](deployment.md) section 15 with real phones on **mobile data**, and also tick:

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | `php artisan lamma:doctor` on the server: no **FAIL** rows. Read every WARN. | DoctorTest |
| ☐ | `https://<domain>` has a valid certificate; `http://<domain>` redirects to https; `www.<domain>` redirects to the bare domain. | DeployKitTest (the config) |
| ☐ | A full game with the three phones: names appear without a reload, the phones move on by themselves (the **WebSocket works through nginx**: no "Reconnecting…" card stays). | |
| ☐ | Lock a phone for 20 s and unlock: it reconnects and lands on the right screen. | |
| ☐ | Password-reset email arrives, in the right language. | |
| ☐ | `/_components` is a 404. `/admin` asks for the admin login; the test accounts (`test@example.com`) do not exist. | ProductionTest, DoctorTest |
| ☐ | A push to `main` with green tests deploys by itself (Actions: `tests`, then `deploy`); the site shows the 503 page for a short moment, then the new version. | DeployKitTest (the workflow and the script) |
| ☐ | The nightly backup file exists (`ls /var/backups/lamma`) and a restore into an empty database works. | |
| ☐ | The official logos, icons, favicons and link picture are in place (they are: the doctor no longer lists them); the four sounds are the only placeholders left. Replace them and the doctor row passes. | DoctorTest, ProductionTest |
| ☐ | `lamma:doctor` has a **PASS** on *Player photos* (GD with WebP and JPEG, fileinfo, a writable `storage/app/public/player-photos`), and section 18 below works on the live domain. | DoctorTest |

## 18. Player selfies (real phones, over https)

Needs **https**: the live domain, or a tunnel, see [realtime-testing.md](realtime-testing.md#testing-the-selfie-camera). Over plain `http://192.168...` the camera is not offered
(that is itself one check, below). Test on at least **iPhone Safari** and **Android Chrome**. Create the room with **Player photos: On** (the default).

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Create room**: a *Player photos* On / Off switch with "Players can take a selfie to show next to their name.", On by default; the summary card says *On*. | CreateRoomTest |
| ☐ | **Join page on the phone** (code entered): under the nickname a card "Your selfie (optional)" with a big circle (your initial), **Take a selfie**, **Skip** and "Your photo is shown on the host screen and deleted after the game." In Arabic everything mirrors, the nickname field stays left-to-right. | SelfieTest (browser), SelfieTest |
| ☐ | **iPhone Safari:** tap **Take a selfie**: the browser asks for the camera once, then a round **live preview** of the FRONT camera appears, **mirrored like a mirror** (raise your right hand: the preview raises its right hand). Big round shutter, **Cancel**. | SelfieTest (fake camera) *phone* |
| ☐ | **Android Chrome:** the same. | *phone* |
| ☐ | Tap the shutter: the camera light (green dot on iPhone, the camera indicator on Android) **turns off at once**, you see the photo with **Use this photo** and **Retake**. | SelfieTest (tracks stopped) *phone* |
| ☐ | **The saved photo is NOT mirrored:** hold up a book or write a word on paper and take the picture: on the phone the word reads **correctly** in the review, and on the host screen too (the live preview was mirrored, the picture is not). | SelfieTest (canvas drawn straight) *phone* |
| ☐ | **Use this photo**: a short progress bar, then your circle shows the photo with **Retake** and **Remove**. A screen reader says "Photo added". **Join game.** | SelfieTest *phone* |
| ☐ | **Cancel** in the camera panel: the camera light turns off too. Switching to another app or locking the phone while the camera is open does the same. | SelfieTest (cancel) *phone* |
| ☐ | Hold the phone in **portrait and in landscape** while taking the picture: the picture is upright and square both times, never sideways or stretched. | *phone* |
| ☐ | **There is no way to pick an existing photo:** no "Choose file", no "Photo library", no "Browse" anywhere on the join page or in the lobby panel (look at every button; long-press the circle). | SelfieTest (no file input) *phone* |
| ☐ | **Deny the camera** (tap Don't Allow, or block it in the site settings): "We couldn't open the camera. You can allow it in your browser settings, or skip." with **Try again** and **Skip**, and no file upload. **Skip** leaves you with your initial; **Join game** still works. | SelfieTest (denied) *phone* |
| ☐ | **An in-app browser** (open the join link from Instagram or WhatsApp): the camera is usually not available there: the same message, Skip works and you join. (Open in Safari/Chrome to use the camera.) | SelfieTest (no camera) |
| ☐ | **Plain http over the Wi-Fi** (`http://192.168...`): the same message, never a crash. | SelfieTest (no camera) |
| ☐ | **Host screen:** the photo appears in the lobby row **without a reload**, in a navy-ringed circle. Rows without a photo show the initial. | PhotoScreensTest |
| ☐ | **Lobby on the phone:** tap your avatar (it has a small camera badge): a panel opens with your nickname and the photo buttons; change the **nickname** (a taken one is refused) and **Retake**: the host row changes at once. **Done** closes it. | SelfieTest, PhotoModerationTest *phone* |
| ☐ | **Remove photo** on the host row (small camera-off button next to the x): the photo disappears there, and on the phone you see "The host removed your photo" and your initial; you can take another. | PhotoModerationTest *phone* |
| ☐ | **Play** a question: photos show on the "N of M answered" row, on the reveal tiles, in the scoreboard and on the **podium** (the winner's is the biggest); the phone shows them in the leaderboard. Nothing scrolls on the host at 1280x720 or full screen. | PhotoScreensTest, HostScreensTest |
| ☐ | **Play again:** the new lobby has everyone's name and photo already, and on each phone a card "Keep your name and photo for this round, or pick new ones." with **Keep** and **Change**. Change the photo on one phone and keep it on another, then Ready: the right photos show. | PhotoLifecycleTest, SelfieTest *phone* |
| ☐ | **New game** (host, from scratch): joiners start with **no photo**, and the nickname field suggests the last nickname used on that phone (never the photo). | SelfieTest |
| ☐ | **Photos Off** (create a room with it Off): the join page, the lobby and every screen show **nothing** about photos: no selfie card, no consent line, no camera badge, no Remove photo. | SelfieTest, PhotoScreensTest |
| ☐ | **Leave room** in the lobby, or the host's **x**: that player's photo is gone from the host screen at once, and the file is deleted (`ls storage/app/public/player-photos/rooms/*`). | PhotoLifecycleTest |
| ☐ | **Retention:** finish a game, then `php artisan tinker --execute='App\Models\Room::query()->update(["finished_at" => now()->subDay()->subMinute()]);'` and `php artisan lamma:prune`: "Deleted N expired player photos." and the folder is empty. A game finished a minute ago keeps its photos. | PhotoLifecycleTest |
| ☐ | **Admin:** `/admin` > Rooms > a room > the **Players** tab shows each thumbnail and a **Remove photo** action. | PhotoModerationTest |
| ☐ | **Nothing leaks:** after the game, My games shows no photos; the browser console and `storage/logs` have no photo data; `ls storage/app/public/player-photos` shows only random file names. | PhotoLifecycleTest |

## 19. Sound and motion (real phones; a laptop on a TV)

Only you can hear it. Sounds are synthesized by the browser until the official files are put in `public/sounds/` (see [sound-and-motion.md](sound-and-motion.md)); this is
the check that they are pleasant, in time, and not too loud. Test the host on a **laptop connected to a TV** if you have one, and the phones on at least **iPhone Safari** and
**Android Chrome**. Use `npm run build` first (or `npm run dev`).

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Host starts with sound on, after a click.** Open the host lobby: the speaker button (top right) shows sound on. Nothing plays until you click: press **Start game** and you hear the countdown ticks, a rising "go", then the question chime. | MotionTest (sound store), SoundTest |
| ☐ | **Mute persists.** Press the host's speaker (it shows off), reload the page: still off, and no sound at all for a whole question. Press it again: a soft tap and sound is back. | SoundTest (reload), MotionTest |
| ☐ | **A phone starts silent.** Join on a phone: the speaker button in the header shows sound **off**; Ready, the question and the reveal make **no sound**. (A room of phones must not beep.) | MotionTest, SoundsTest |
| ☐ | **Unlock on a phone.** Tap the phone's speaker: a soft tap sound. Tap **I'm ready**: a little two-note chime; tap again: a lower one. After a reload the first tap anywhere unlocks the sound again. | *phone* |
| ☐ | **iPhone silent switch.** Flip the side switch to silent: the game makes no sound on iPhone Safari (the browser obeys the switch; this is normal). Flip it back: sound returns. The vibration button is **not shown** on iPhone (Safari cannot vibrate). | *phone* |
| ☐ | **Android haptics.** The vibration button is next to the speaker, pressed. A tap on an answer: a very short buzz; **Correct**: a longer one; **Not quite** / **Time's up**: three short pulses (never harsh). Switch vibration off: none; reload: still off. | *phone* |
| ☐ | **The countdown.** Host and phones show **3 · 2 · 1 · Go!** together (within a fraction of a second of each other), one tick per number, a "go" at the end, and the first question opens right after. Reload one phone half way through the 3 · 2 · 1: it shows the right number. | MotionTest, GameEngineTest *phone* |
| ☐ | **A question (host).** The question chime; as phones answer, each answer ticks a little higher (needs the socket); the timer ring turns coral under 5 s, ticks each second and trembles in the last 3; at 0 a gentle low buzz ("time's up"). | HostMotionTest *phone* |
| ☐ | **A question (phone).** The answer tiles slide in one after the other; a tap gives an instant press, a "lock-in" sound (if on) and a tiny buzz; the tile you picked grows and settles; the timer bar breathes under 5 s. | PlayerMotionTest *phone* |
| ☐ | **The reveal (host).** The correct tile pops with a ring and a burst of confetti shapes; "reveal" swoosh; scoreboard rows slide to their new place, the +N counts up with fast ticks; a row that climbed shows a small up arrow and plays a short rising sound, once. | HostMotionTest *phone* |
| ☐ | **The reveal (phone).** Right: the teal screen wipes up, the check draws itself, the **+N** pops, a small confetti burst, a chime and a longer buzz. Wrong, or time's up: the screen stays **cream** (never red), the cross shakes once, a soft low thud, a short buzz. | PlayerMotionTest, MotionTest *phone* |
| ☐ | **Streaks.** Answer **three in a row** right: a sun chip with a bolt and "3 in a row" next to the +N, with a sparkle sound; one wrong answer resets it. A streak adds no points. | PlayerMotionTest, MotionTest |
| ☐ | **The podium.** Bars grow 3rd, 2nd, 1st with a thud each, the crown drops, then the winner's name scales in with the fanfare and about 6 seconds of gentle confetti; switch to another tab during it: the confetti stops. On the winner's phone: fanfare, a buzz and a burst; the leaderboard rows slide in and your own row swells once. | HostMotionTest, PlayerMotionTest *phone* |
| ☐ | **Reduced motion.** Turn on the system setting (iPhone: Settings > Accessibility > Motion > Reduce Motion; Android: Remove animations; Windows: Animation effects off; macOS: Reduce motion) and reload: screens **fade instead of moving**, nothing shakes, pulses or flies, there is no confetti, the check is simply there, and sound starts **off** (turn it on yourself to hear it). | MotionTest (reduced motion) *phone* |
| ☐ | **Smooth on a TV.** Host at full screen on the TV for a whole game (countdown, question, reveal, podium): no stutter, no fan noise from the laptop. | frame time measured in the Phase report |
| ☐ | **Loud enough, never harsh.** Play each sound at the volume you would use in a living room: the host's sounds are clear over talking, the phone's are soft; none clips or startles. | |
| ☐ | **Arabic.** Repeat a question and a reveal on an Arabic phone: the tiles slide in from the right, confetti mirrors, the cross and the check look the same, "انطلقوا!" counts down with the same ticks. | MotionTest (Arabic host) *phone* |

## 20. Vote mode (one laptop, three phones)

The second game mode (Phase 11): the host picks the first category and a pool; after every few questions the phones vote on the category of the next
ones. Same setup as the top of this file: **Phone A** a guest in Arabic, **Phone B** a guest in English, **Phone C** logged in (`test@example.com`). Reverb,
the queue worker and the scheduler running (`composer dev`). The host screen in **Both**.

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Set it up.** `/rooms/create`, press **Vote** beside the title. The classic category grid is replaced by **First category** (a row of chips, pick one), **Categories to vote on** (pick at least 3; the first is in it and cannot be taken out) and **Vote every 3 / 5 / 10**. Pick 20 questions, vote every 5: the summary says *Vote · N categories*, the first category, and *Every 5 questions · 3 votes*. Nothing scrolls at 1280x720. Switch back to Classic: your classic choice is still there. | CreateRoomVoteTest, VoteModeTest |
| ☐ | **It refuses what cannot work.** Only two categories: "Pick at least 3 categories…", Create is off. 10 questions with vote every 10: "Vote every 10 questions needs a game longer than 10 questions." Hard with a thin category in the pool: it is named with its count and Create is off. | CreateRoomVoteTest |
| ☐ | **The first batch.** Create, join with the three phones, Ready, Start. The lobby chip says *Vote · starts with …*. Questions 1-5 are all from the first category (the chip at the top right of the host); the progress dots show small upright markers after 5, 10 and 15. | VoteBatchTest, VoteScreensTest |
| ☐ | **A normal vote.** After the reveal of question 5 (its 5 s pause, or **Next question**): the host shows **Choose the next category** with **اختر الفئة التالية** under it, a 15 s ring, three big tiles (colour + shape + name in English and Arabic) with a count on each, and *0 of 3 voted*. The phones show the timer bar and three tiles **in their own language** (Phone A in Arabic, right to left). The question-start chime plays on the host. | VoteScreensTest, VoteModeTest *phone* |
| ☐ | **Voting.** Tap a tile on Phone A: it locks at once (no confirm), a short buzz on Android, the tile grows big and tilted, *Vote locked in*, pulsing dots, *1 of 3 voted*. The host's count on that tile goes up with a pop and Phone A's avatar gets a check, **without a reload**. Tap another tile on Phone A: nothing changes. The phones never show who voted for what. | VoteTest, VoteScreensTest *phone* |
| ☐ | **It closes early.** Phones B and C vote for the **same** category: the vote closes as soon as the third vote is in, without waiting for the ring. Host: the winner grows with a **Winner** badge, the others fade, mini avatars on each tile show who voted for it; "The next category is". The phones show the winner; the two who picked it see **Your pick won!**. About 3 s later question 6 opens, from the winner. | VoteTest, VoteModeTest |
| ☐ | **A tie.** At the next vote (after question 10), Phone A and Phone B vote for **different** categories and Phone C waits. When the ring runs out: **Tie, picking randomly** (and the Arabic line), the highlight hops between the two tied tiles for about a second with soft taps, then lands on one with the reveal sound and confetti. It is never the third tile. Phone C sees **You didn't vote** and the result. | VoteTest, VoteSimulationTest *phone* |
| ☐ | **Nobody votes.** At the last vote (after question 15) nobody taps: at 0, **Nobody voted, picking randomly**, the hop runs across all the tiles and lands on one of them. Questions 16-20 come from it. No vote after question 20: the podium follows as usual. | VoteTest, VoteSimulationTest |
| ☐ | **Reconnect mid-vote.** During a vote, lock Phone B's screen (or turn its Wi-Fi off) for 3 seconds and back: it lands on the vote with the right time left and can still vote; if it had voted, it shows its locked vote. Reload the **host** mid-vote: the same tiles in the same order, the counts, the ring at the right second. Reload a phone during the result: the result. | VoteScreensTest, VoteSimulationTest *phone* |
| ☐ | **The host skips the vote.** At a vote, after one phone voted, press **Skip vote**: it closes at once with the votes so far (that category wins), and the next question follows after the result. Double-clicking Skip vote does nothing more. | VoteTest, VoteScreensTest |
| ☐ | **Two of three always agree.** A new Vote room with the three phones: at every vote Phones A and B pick the same category and Phone C another one. A and B's pick wins every time (2 to 1, never a tie), each vote closes as soon as the third phone has voted, and a category is never offered again until every pool category has been played (then a new round of them starts, never with the one just played). | VoteTest |
| ☐ | **A shorter last batch.** Create a Vote room with 10 questions, vote every 3 (votes after 3, 6 and 9): the last batch is a single question. The game ends after question 10. | VoteBatchTest |
| ☐ | **One option left.** With a pool of exactly 3 and 15 questions every 5: the second vote has only one category left, so there is **no vote screen**: question 11 simply opens from it. | VoteTest |
| ☐ | **Play again keeps the mode.** On the podium press **Play again**: the new lobby is a Vote room with the same first category, pool and vote every (the chip says *Vote · starts with …*). | CreateRoomVoteTest |
| ☐ | **Results and admin.** On Phone C, `/me/games` lists the categories that were actually **played** (the first and the winners), not the whole pool. In `/admin`: Rooms has a **Mode** column and filter, a Vote room's page shows the pool and vote every, the dashboard's Rooms card says *N in Vote mode*, and "Most-played categories" only counts what was played. | VoteResultsTest |
| ☐ | **Classic is unchanged.** Play one short Classic game: no vote, no markers on the progress dots, everything as before. | VoteSimulationTest, GameSimulationTest |

## 21. Speed bonus, the double final question, the host's phone (Phase 12)

The same laptop and phones. Start a Classic game with the defaults and watch the numbers. Do the host's phone part with your own phone, logged in as the host.

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Create room defaults.** Time per question offers 10, 15, 20, 30 and starts on **15 s**. **Double points on the last question** is On; the summary says *Last question: Double points*. Off says *Normal points*. Nothing scrolls at 1280x720, in Arabic too. | CreateRoomTest, ScoringTest *browser* |
| ☐ | **Speed counts.** Phone A answers right at once, Phone B answers right near the end. A sees about **+200** and "100 + 100 speed"; B a smaller **+N**, such as "100 + 15 speed". The bonus is always a multiple of 5. On the host, each row's "+N" counts up to that same number and A is ahead. | ScoringTest, ScoringScreensTest, ScoringTest *browser* *phone* |
| ☐ | **Wrong and time's up.** A wrong answer shows **+0** with no speed line; so does no answer. | ScoringScreensTest |
| ☐ | **The last moment.** Answer in the last half second, as the ring hits 0 (take a few tries): the answer still counts, "100 + 0 speed". | ScoringTest, AnswerTest *phone* |
| ☐ | **The last question.** It has an **x2** sticker on the host's timer ring and in the phone's question card; a screen reader says "Double points". A right answer there shows the doubled **+N**, "100 + 65 speed" and **x2 final question**. The host's reveal has the chip after "N of M got it right". Nothing scrolls at 1280x720. Set the setting Off in the next room: no chip, nothing doubles. | ScoringTest, ScoringScreensTest, ScoringTest *browser* |
| ☐ | **Vote mode too.** The last question of a Vote game has the chip and doubles; the last question of a batch does not. | ScoringTest |
| ☐ | **Big numbers fit.** On your narrowest phone (360 px wide), with a score over 1,000: the score chip, the reveal and the results leaderboard stay on one line with no sideways scroll. The host's scoreboard and podium look the same as before. | ScoringTest *browser* *phone* |
| ☐ | **Easy to hard.** A **Mixed** game of 15 or 20 questions: the first ones feel easy and the last ones hard (the admin's room page lists them). A game on one difficulty has no such order. | QuestionPickerTest |
| ☐ | **Votes are 15 s, and +10 s.** At a vote the ring starts at 15. Press **+10 s**: the ring and every phone's bar jump up by ten **without a reload**, the button is gone, and the vote closes at the new deadline, not the old one. Votes still count in the extra time. Double-clicking does nothing more. | VoteExtendTest, VoteModeTest *phone* |
| ☐ | **The hint.** In a Vote setup with exactly 3 categories: *Pick 4 or more so every vote has a real choice.* It is not an error: Create stays on. With 4 it goes away. | CreateRoomVoteTest |
| ☐ | **The host's phone, logged in as the host.** The lobby says *Want to play too? Join from your phone with this code.* On your phone, log in with the host's account, open `/join` and enter the code. You land on the normal phone lobby, your row appears on the big screen **without a reload** and **stays there past 30 seconds** (this is the one thing the automated tests cannot run, because they have no Reverb). Lock the phone: the row goes grey with **Disconnected**; unlock: it comes back. | HostPhoneTest, ChannelAuthTest *phone* |
| ☐ | **Then play.** Start stays locked until your phone taps Ready. Answer on the phone: you score like anyone, on the big screen's scoreboard. The phone shows no Start, Skip timer, Next question, Close room or remove buttons. The big screen keeps them all and shows no answer buttons. | HostPhoneTest *phone* |
| ☐ | **The end.** The phone's results say *Saved to your profile* and the game is in `/me/games`. **Play again** on the big screen: your phone follows to the new lobby like the others. | HostPhoneTest *phone* |
| ☐ | **The host's phone as a guest.** Log out on the phone and join a new room as a guest: it works, with a Save your score card; logging in there as the host saves it. | HostPhoneTest, ClaimGuestResultsTest *phone* |

## 22. True/false, pictures, closest number and the fun fact (Phase 13)

The same laptop and phones. The shipped content has the new kinds (12 true/false, 10 closest-number and 8 picture questions), so a Mixed game of 20 questions on All categories will meet most of
them; to see one on purpose, add a question in the admin (**Questions > New**, pick the type) and play a game of just its category. Check Arabic on one phone and English on another.

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **True or false.** The big screen says *True or false?* and shows two big tiles, **True** (coral triangle, A) and **False** (teal circle, B), with «صحيح» / «خطأ» beside them in Both. A phone shows two tall tiles in its own language. One tap locks the answer. The reveal marks the right tile and scores like any answer (speed bonus included). | QuestionTypeScreensTest, QuestionTypesTest *browser* *phone* |
| ☐ | **A picture.** Open a picture question (a flag, a clock). The picture is **above the options** on the big screen and in the phone's question card, nothing scrolls at 1280x720, and every tap target on the phone is still 72 px or more (on a 640 px-tall phone the page may scroll a little). A screen reader says "Picture for this question", never what it shows. Turn the Wi-Fi off for the picture only (or break its file): the frame disappears, the question is still playable. | QuestionTypeScreensTest, QuestionTypesTest *browser* *phone* |
| ☐ | **Closest number: the guess.** The big screen has no tiles: *Type your guess on your phone* and the players' avatars, each getting a check as they guess, **N of M guessed**. On a phone you get a number box with a decimal keypad and a **Lock in my guess** button that is locked until you type a digit. Type **abc**: nothing to press. Type digits in Arabic (٠-٩) on an Arabic keyboard: it works and the locked card shows Western digits. Type **1,969** and **1969.0**: both are read. | ClosestNumberTest, GuessNumberTest, QuestionTypesTest *browser* *phone* |
| ☐ | **One go.** After locking, the card says **Guess locked in** with your number; you cannot change it, and a second tap does nothing. Reload the phone: it is still locked. Reload mid-typing on another phone: nothing is wiped by the 4 s refresh while you type. | ClosestNumberTest, QuestionTypeScreensTest *phone* |
| ☐ | **The number is a secret until the reveal.** While the question is open, look at the host's page source and the phone's: nobody's number and not the right answer anywhere (try a distinctive one, such as 7351). | QuestionTypePayloadTest |
| ☐ | **Closest number: the reveal.** Everyone's guess is an avatar on a **number line**, the right number marked under it with a check, and a **ranked list** (nearest first, **Closest** badge, **Off by N** or **Exact**, +points). The closest guess gets **+50** on top; two equal distances share it. A phone shows **Spot on!**, **Close!** or **Not quite!**, "100 + 50 closest", the correct answer and your guess. There is no speed bonus. | ClosestNumberTest, QuestionTypeScreensTest *phone* |
| ☐ | **Scoring by hand.** A number with tolerance 10: exact = 100, 3 away = 70, 5 away = 50, 10 or more away = 0. On the last question everything doubles (the +50 too). | ClosestNumberTest |
| ☐ | **Early reveal.** When every connected player has answered a question of any type (a number too), it reveals at once; a player who left is not waited for. | ClosestNumberTest, MixedTypesSimulationTest |
| ☐ | **The fun fact.** Under the correct answer on the big screen (one or two lines; the Arabic line under the English one in Both) and in a card on the phone, only after the reveal. A question without one shows nothing. The 5-second pause and Next question work as before. | QuestionTypeScreensTest |
| ☐ | **Vote mode and Classic both.** Play a Vote game with a pool whose categories contain all three kinds: every kind is asked, voted batches still work, the last question doubles. | MixedTypesSimulationTest |
| ☐ | **Admin: the form.** Questions > New: the **Type** selector shows the right fields (four options; True/False as one choice; the number and tolerance), a **Picture** upload with a preview, and Arabic / English **fun fact** tabs. Upload a GIF, a text file renamed `.jpg` and a 5 MB photo: each is refused with a plain message. Upload a normal JPEG: the preview shows and, once saved, the file in `storage/app/public/questions` is a `.webp`. | QuestionTypesAdminTest, QuestionImageTest |
| ☐ | **Admin: the list.** A Type column and filter, a Picture filter, thumbnails, a **Complete** column (hover a red one for the reason) and an **Incomplete** filter. Switch a question's type in the edit form: the options appear or go as they should. | QuestionTypesAdminTest |
| ☐ | **Admin: the import.** Download the **CSV template**: it has one example of each type. Import it with a picture chosen in the second box. A row with a missing picture, a bad number or a bad type is reported with its row number and the rest are imported. | QuestionImportTypesTest |
| ☐ | **Statistics.** After a few games: the **Questions most often answered wrong** widget shows each question's type, and a number question counts as right when the guess scored; the question list's % correct agrees. | QuestionStatsTypesTest |
| ☐ | **Deploy.** `php artisan migrate` (one migration), `php artisan db:seed --class=ContentSeeder --force` (adds the 30 new questions and copies the 8 drawings to `storage/app/public/questions/seed`), `php artisan storage:link` if missing. `lamma:doctor` has a **Question pictures** row: PASS. | DoctorTest |

---
## 23. The demo, the landing page, nicknames and the share card (Phase 14)

The same laptop and phone(s). Do the share card on a **real phone** (the Web Share API is the one thing no automated test can open), then on a laptop.

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Landing page.** At 390 and 1440 px wide, in Arabic and in English: **Host a game** and **Try a demo** side by side (stacked on a phone), the line **Hosting and playing are free for now.** under them, nothing garbled in the two phones of the mockup (name, **EN** / **ع** pill, timer), no sideways scroll. Turn the line off with `LAMMA_LANDING_FREE_LINE=false`. | LandingPhase14Test |
| ☐ | **See how it works.** Without a clip it scrolls to the three steps. Put a short `public/media/how-it-works.mp4` in place (and, if you like, `how-it-works.jpg` and `how-it-works.en.vtt` / `.ar.vtt`): it opens in a dialog, plays, pauses when you close it. | LandingPhase14Test |
| ☐ | **Start a demo (laptop).** **Try a demo** > **Start a demo game**. The lobby has the **Demo** chip, **Sara** and **Karim** with a **Bot** tag and no remove button, a QR code and the room code. **Start game** is locked. Nobody else can open this address: in a private window or another browser it is a 403. | DemoTest, Browser DemoGameTest |
| ☐ | **Join the demo (phone).** Scan the QR code with a real phone, pick a language and a name, tap Ready. The big screen shows 3 of 3 ready and unlocks **Start game**. | Browser DemoGameTest |
| ☐ | **Waiting for you?** Start another demo and do nothing: after 90 seconds the dashed row says **Waiting for you? Scan the code** and Start stays locked. | DemoTest |
| ☐ | **Play the demo.** 4 questions, 15 s each, Mixed, the last one doubles. Sara and Karim answer at different moments (the "N of 3 answered" counter moves on its own) and are right about two times in three. The question reveals at once when you have answered and both bots have. They are on the scoreboard and the podium. | DemoBotsTest, Browser DemoGameTest |
| ☐ | **The end of a demo.** The podium and your phone offer **Host your own game** (sign-up) and **Join a friend's game**; there is no **Play again**, no **New game** and no **Save your score**. | DemoTest, Browser DemoGameTest |
| ☐ | **The limit.** Start 6 demos in an hour from one browser: the 6th says to try again in N minutes (since Phase 14.1: 5 per browser cookie and 30 per address, see section 24). | DemoTest |
| ☐ | **Clean-up.** `php artisan lamma:prune` closes and deletes demo rooms older than 2 hours (change `lamma.demo.lifetime_hours` to try it): a phone still on one is told the room closed. After it, `/admin` > Rooms shows no demo and the dashboard's **Demo games** figure still counts it. | DemoExclusionsTest |
| ☐ | **Nothing of a demo leaks.** After a demo and a real game: **My games** (as a logged-in player) lists only the real one; the admin's Games per day, Most played categories and Questions most often answered wrong ignore the demo; Rooms in `/admin` says **Demo (no account)** for it and counts one player. | DemoExclusionsTest |
| ☐ | **Nickname filter.** On the join page try a rude word in English, in Arabic and in Arabizi, then with spaces, dots, stretched letters and digits (`f u c k`, `fuuuck`, `sh1t`, `ع ر ص`). Each says **Please choose another nickname.** in the same place as "taken", never naming a word. Innocent names (Cassandra, Essex, Nicole, كساب, نيكول) join. Also try renaming in the lobby. Ask a native Arabic reader to try the words they would worry about. | NicknameFilterTest |
| ☐ | **Share result (phone).** At the end of a game tap **Share result** on a real phone: the share sheet offers the PNG (WhatsApp, Messages, Save to Photos). The picture is 1080x1350, the winner, the top three and your own place, the site address, and no photo or room code. Do it once in Arabic (right to left, shaped letters) and once in English. | ShareCardTest (draws it in Chromium) |
| ☐ | **Share result (laptop).** On the podium the same button downloads `lamma-result.png` where the browser cannot share files. Closing the share sheet changes nothing. With the system's reduce-motion setting on, the status line appears without a fade. | Browser ShareCardTest |
| ☐ | **Link preview.** Paste the live address of the landing page and of `/join` into WhatsApp (or Telegram, or the Facebook sharing debugger) in both languages: title, a one-line description and the picture. A `/join?code=...` link shows no code. (The picture is the official `public/brand/og-image.png`; chat apps cache it for days.) | ShareMetaTest |
| ☐ | **Funnel.** `/admin` dashboard: **Funnel · last 30 days** has rooms created, games started, games finished, rematch rate, average players and the demo figure; after a real game they went up by one, after a demo only the demo figure did. | FunnelWidgetTest |
| ☐ | **Analytics events.** With analytics on (production, a real ID): nothing is sent before **Accept**; after it, in GA4 DebugView, `join_page_viewed`, `demo_started`, `demo_finished`, `share_clicked`, `rematch_clicked`, `host_signup` and `game_finished` (with `player_bucket` and `mode`) appear with no name, code or account. | AnalyticsTest, Browser AnalyticsTest |
| ☐ | **Deploy.** `php artisan migrate` (one migration), restart the queue workers and Reverb (`deploy.sh` does). `lamma:doctor` lists only the four sounds among the placeholders now (the official brand files, `og-image.png` included, are in place). | DoctorTest |

## 24. The follow-ups: host screen and join tab in one browser, "Next: double points", number time, 8-second reveal, a demo without the worker (Phase 14.1)

One laptop and one phone. Start the servers as in [realtime-testing.md](realtime-testing.md) (Reverb on: the first step is about the real-time channel). For the last step stop the queue worker.

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **The big screen stays the host.** On the laptop open the host screen (`/host/CODE`) in one tab. Open **a second tab of the same browser** and join the room there (`/join`). Close that second tab. The big screen's player list drops the player within about 30 seconds, and with the tab open the lobby counts it connected and **Start game** works. (Before the fix the two tabs were one presence member: the player never left, a ghost that never became ready.) | Feature HostScreenRoleTest, Browser SameBrowserTest *(the socket itself: yours)* |
| ☐ | **Join from this laptop (demo).** Start a demo and wait 90 seconds without scanning: the dashed row says **Waiting for you? Scan the code** with a link **Join from this laptop**. It opens the join page in a **new tab**; join there, tap Ready, Start, and play the demo to the end with both tabs open. The big screen stays the big screen, the link is gone once someone real has joined. | DemoTest, Browser SameBrowserTest |
| ☐ | **"Next: double points".** Play a game with **Double points on the last question** on. On the reveal of the **second-to-last** question the big screen shows a sun pill with the **x2** sticker and **Next: double points** (English; in an Arabic room, **التالي: نقاط مضاعفة**) beside "N of M got it right", and every phone shows it instead of "Next question coming up…" (also after a wrong answer or "Time's up"). With a screen reader on, the live region says it after the answer. Not on any other reveal, not with the setting off, not in a one-question game, and in a Vote game on the second-to-last question of the **whole game**. On a 360x640 phone nothing scrolls. | DoubleNextTest, Browser ScoringTest |
| ☐ | **A number question has more time.** Play with 15 s per question and a closest-number question: its ring (big screen) and bar (phone) run **20 s**, a tap question's 15 s. The phone's box still takes a guess until the very end, the answer is not shown early unless everybody has guessed. | QuestionTimingTest |
| ☐ | **The reveal stays longer when there is something to read.** After a number question, or any question with a fun fact, the "Next question in" bar counts **8 s**; after a plain tap question **5 s**. **Next question** still skips either. | QuestionTimingTest |
| ☐ | **A demo without the worker.** Stop `queue:listen`, start a demo and join it from your phone. Sara and Karim still answer, a moment after their time (the "N of 3 answered" counter moves by itself, up to two seconds late), and the demo plays to the end. Start the worker again and it is a little snappier. | DemoBotsTickTest, Browser DemoGameTest |
| ☐ | **Demo limits.** From one browser the 6th demo in an hour says to try again in N minutes (5 per browser); a private window on the same laptop gets 5 more, until the address's 30. | DemoTest |
| ☐ | **Nickname list.** On the join page try `zeb`, `teez`, `5awal`, `neek`, `FvCk`, `3ers`, `dayyous`: each says **Please choose another nickname.** Names next to them (Nayef, Khawla, Dayana, Tiziana, Zeba) join fine. In `/admin` the dashboard's **Nicknames refused today** went up by one for each refusal, and shows no word. | NicknameFilterTest, NicknameRefusalsTest |
| ☐ | **The guard.** In a terminal at the project: `php artisan migrate:fresh` refuses with a message about `LAMMA_ALLOW_DESTRUCTIVE` (your database is untouched). `php artisan lamma:backup-local` writes a dump. | DestructiveGuardTest |

## 25. The bigger question bank and Lebanon & Levant (Phase 15)

Run the content seeder first (`php artisan db:seed --class=ContentSeeder`, or `migrate:fresh --seed` on a throw-away database). It adds the new questions and the new subcategory without touching the old ones. One laptop and one phone; Arabic and English.

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Counts.** `php artisan lamma:questions-report` ends with "Every category meets its target." and exit code 0, and its second table (per top-level category) adds up to 1,979 playable questions. `php artisan lamma:doctor` has a **PASS** on *Questions*. | ContentTest, ContentSeedingTest, DoctorTest |
| ☐ | **Run the seeder twice.** The second run says `Content: 0 new question(s) added.` In `/admin` turn one Lebanon & Levant question off and delete another, run the seeder again: both stay as you left them. | LebanonLevantTest, ContentTest |
| ☐ | **Create room, English.** Open Create room, tap the arrow on **The Arab World**: one chip, **Lebanon & Levant**. Tap the chip: the summary says **The Arab World: Lebanon & Levant** and the tile shows "some of it". Tap the **tile** instead: the whole Arab World is chosen. Tap the chip again and it is off. | LebanonLevantTest |
| ☐ | **Create room, Arabic.** The same in Arabic: the chip reads **لبنان وبلاد الشام**, the summary **العالم العربي: لبنان وبلاد الشام**, the chip is at least 44 px tall and reads right to left. | LebanonLevantTest, SubcategoriesTest (browser) |
| ☐ | **A Classic game on Lebanon & Levant only.** Choose only the chip, Mixed difficulty, 10 questions, and play it. Every question's chip on the big screen and on the phone reads **The Arab World · Lebanon & Levant**; there are food, place, music and language questions, none about parties, leaders, wars or sectarian topics. | LebanonLevantTest |
| ☐ | **A Vote game.** Pick The Arab World, Science and Geography as the pool and The Arab World first. The first batch comes from The Arab World's tree (Lebanon & Levant questions among them). | LebanonLevantTest |
| ☐ | **Read the Lebanese questions.** Ask a Lebanese speaker to read the Arabic of the rows marked `dialect` in [content-review-phase-15.md](content-review-phase-15.md) (the dialect words and what they are said to mean), then the food, place and people names. Anything wrong goes to the admin's question list, not to a code change. | – |
| ☐ | **Landing page.** The six example categories are top-level ones (General Knowledge, Science, Geography, History, Sports, Food & Drink), not Football or Lebanon & Levant. | LandingTest |
| ☐ | **Not repeating.** Play two 10-question games in a row with the same players on Football (Mixed): the second game has no question from the first. | QuestionPickerTest |

## 26. The Hum look outside the game (Phase 16A)

One laptop (1440 px wide) and one phone, or a browser window dragged to about 390 px. Every step in **Arabic and in English**: switch with the language button in the header. Log in as a host who has hosted at least one game; for the empty states use a brand-new account. The live game screens are not part of this phase.

| ☐ | Step and what to expect | Auto |
| --- | --- | --- |
| ☐ | **Landing page, laptop.** Paper background with a faint texture, a torn edge under the hero and above the navy closing block, coral and teal answer tiles you can press, the join box with a six-character code field. Nothing scrolls sideways; resize the window from 1920 down to 320 px and the page just reflows. | LandingHumTest, HumPagesTest (browser) |
| ☐ | **Landing page, phone.** The bar shows the small logo, the language button and a menu button (and the account button when logged in); the menu opens, lists the sections and closes with Escape. Type a code into the join box and press the button: you land on the join page with the code filled in. **Host a game** and **Try a demo** both work. | LandingHumTest |
| ☐ | **Language button.** It shows the **other** language, flips the whole page (right to left in Arabic) and keeps you on the page you were on, query string included (try it on **My games > Played**). | HumPagesTest (browser) |
| ☐ | **Log in.** Flat navy panel with the logo and one line on the left (a slim navy header on a phone), the form on paper on the right. Wrong password shows a message under the field in coral, nothing jumps. Log in: you land on the **dashboard** (`/me`), not on a games list. **Sign up** and **Log in** switch with the control at the top of the form. | AuthScreensTest, HumPagesTest (browser) |
| ☐ | **Forgot and reset password.** Ask for a link: the page says it was sent (whether or not the address has an account). Open the email: cream page, white card, coral button with navy text, in the language of the account. The button works and the new password logs you in. | ResetPasswordEmailTest |
| ☐ | **Dashboard with an open room.** The greeting uses your name. The **Your open room** card shows the state (**In the lobby** or **Playing**), the join address and code and how many players are ready, with **Resume host screen** and **Close room**; **Close room** asks first (**Keep it open** or Escape puts everything back, the focus returns to the button that asked). | DashboardTest, HumPagesTest (browser) |
| ☐ | **Dashboard without an open room.** The open-room card says **No open room**; the **Start a new game** card (categories, number of questions, time per question, difficulty, big-screen language) and the join box are there. **Create room** makes a room with the same rules the full form would give those choices and takes you to its lobby; **More options** opens the full form. With a room already open, the card says to close it first and does not create a second one. | DashboardTest |
| ☐ | **Games hosted table and Host again.** **Games you hosted** lists your last games (date, room code, categories, players, winner). **Host again** on a row creates a new room with the same setup and opens its lobby. With a room already open the buttons are off and the table says to close it first. A new account sees **No games hosted yet** with **Start a new game**, not a blank table. | DashboardTest |
| ☐ | **Loading and error states.** Throttle the network (or stop the database for a moment): each card shows a skeleton while it loads and, if it fails, a message with **Try again** that works once the problem is gone. | DashboardTest |
| ☐ | **Past games tabs.** **My games** has two tabs: **Hosted** (10 per page) and **Played**. The tab is in the address (`?tab=played`), a reload keeps it, the browser's back button goes back to the other tab, and the page links keep the tab. An unknown tab falls back to Hosted. | MyGamesTest, AccountAreaTest |
| ☐ | **Settings.** Profile, security and the delete-account dialog use the new fields, buttons and dialog; the column is about 640 px wide on a laptop. Save the profile, change the password, open and close the delete dialog: same behaviour as before, errors in coral under the field. | AccountAreaTest, HumComponentsTest |
| ☐ | **A page that does not exist** (`/nope`). Paper page, the logo, a large rounded **404** tile, one line, a **Back to home** button and the language switch. Switch language: the message flips. Stop the database and open it again: it still renders. | ErrorPagesTest |
| ☐ | **Keyboard only.** On the dashboard press Tab from the top: logo, the three tabs, the language button, the account menu, then the page. Every stop shows a **navy ring** around it (3 px, offset); Enter on a button does what a click does; Escape closes the account menu and the confirm. | HumPagesTest (browser) |
| ☐ | **Touch.** On a real phone every control is easy to hit (they are at least 44 px with the hit area), the buttons press down on tap and come back, and nothing is hidden behind the keyboard when a field has the focus. | *phone* |
| ☐ | **Reduced motion.** Turn on "reduce motion" in the system settings: buttons no longer lift or press, nothing slides. | HumComponentsTest |
| ☐ | **Admin.** Open `/admin`: the primary colour is coral, the font is IBM Plex Sans Arabic, the logo mark is the new one. (The wordmark is still the old drawing until a new kit file is chosen; see the Phase 16A report.) | – |

## Sign-off

| Area | Result | Notes |
| --- | --- | --- |
| 1 Create room | | |
| 2 Join | | |
| 3 Ready and start | | |
| 4 A question | | |
| 5 Reveal and scoring | | |
| 6 Reconnecting | | |
| 7 Results | | |
| 8 Save your score | | |
| 9 Play again | | |
| 10 Leaving and closing | | |
| 11 Admin | | |
| 12 Accessibility | | |
| 13 Account area | | |
| 14 Errors, emails, maintenance | | |
| 15 Subcategories and repeats | | |
| 16 Google Analytics | | |
| 17 Live domain | | |
| 18 Player selfies | | |
| 19 Sound and motion | | |
| 20 Vote mode | | |
| 21 Speed bonus, double final, host's phone | | |
| 22 True/false, pictures, closest number | | |
| 23 Demo, landing, nicknames, share card | | |
| 24 Follow-ups (Phase 14.1) | | |
| 25 Question bank and Lebanon & Levant (Phase 15) | | |
| 26 The Hum look outside the game (Phase 16A) | | |

Tester: ______________  Date: ______________  Build / commit: ______________
