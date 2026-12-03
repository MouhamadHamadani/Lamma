<?php

use App\Enums\Difficulty;
use App\Enums\RoomStatus;
use App\Events\GameFinished;
use App\Events\GameStarted;
use App\Events\RoomClosed;
use App\Game\RoomSettings;
use App\Game\SetupRules;
use App\Livewire\Host\CreateRoom;
use App\Livewire\Host\Dashboard;
use App\Livewire\Host\HostedGames;
use App\Livewire\Host\OpenRoom;
use App\Livewire\Host\QuickStart;
use App\Models\Category;
use App\Models\Room;
use App\Models\RoomPlayer;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

/*
| The host dashboard (Phase 16A): /me, with its four cards. Every card is its own Livewire component, so the tests mount them directly; the page test only checks the shell
| (the lazy cards show their loading state first, which is itself one of the states).
*/

beforeEach(function () {
    Event::fake([GameStarted::class, GameFinished::class, RoomClosed::class]);
    Queue::fake();
    app()->setLocale('en');
    $this->host = User::factory()->create(['name' => 'Rana', 'preferred_locale' => 'en']);
});

function openRoomFor(User $host, array $attributes = []): Room
{
    return Room::factory()->create(['host_id' => $host->id, ...$attributes]);
}

/** A card mounted on its own: the lazy placeholder is skipped (the page test below looks at the placeholders themselves). */
function card(string $component, ?User $user = null): Testable
{
    Livewire::withoutLazyLoading();

    return Livewire::actingAs($user ?? test()->host)->test($component);
}

/** Make loading a model fail, to see the error state: until the returned function is called, reading one throws. */
function breakReading(string $model): Closure
{
    $broken = true;
    $model::retrieved(function () use (&$broken) {
        if ($broken) {
            throw new RuntimeException('The database went away.');
        }
    });

    return function () use (&$broken) {
        $broken = false;
    };
}

describe('the page', function () {
    it('is for logged-in users: a guest is sent to log in', function () {
        $this->get(route('me.home'))->assertRedirect(route('login'));
        expect(route('me.home', absolute: false))->toBe('/me');
    });

    it('greets the host by name and shows the shell: the tabs, the cards and the join box', function () {
        $this->actingAs($this->host)->get('/me')
            ->assertOk()->assertSeeLivewire(Dashboard::class)
            ->assertSeeLivewire(OpenRoom::class)->assertSeeLivewire(QuickStart::class)->assertSeeLivewire(HostedGames::class)
            ->assertSee('Hello, ')->assertSeeHtml('<bdi>Rana</bdi>')
            ->assertSeeHtml('data-test="tab-me.home"')->assertSeeHtml('data-test="tab-me.games"')->assertSeeHtml('data-test="tab-profile.edit"')
            ->assertSeeHtml('aria-current="page"')
            ->assertSeeHtml('action="'.route('join').'"')->assertSeeHtml('data-test="join-box"')
            ->assertDontSee('<flux:', false);
    });

    it('points the three tabs, the logo and the account menu at the right pages', function () {
        $html = $this->actingAs($this->host)->get('/me')->getContent();

        expect($html)->toContain('href="'.route('me.home').'" class="rounded-input"')   // the logo: home is the dashboard when logged in
            ->toContain('href="'.route('me.games').'"')->toContain('href="'.route('profile.edit').'"')
            ->toContain('data-test="user-menu-me.home"');
    });

    it('shows each lazy card in its loading state first, with a spoken status', function () {
        $html = $this->actingAs($this->host)->get('/me')->getContent();

        expect(substr_count($html, 'data-test="loading"'))->toBe(3)
            ->and($html)->toContain('Loading your room…')->toContain('Loading the new game form…')->toContain('Loading your games…');
    });

    it('is Arabic and right to left in Arabic, with the greeting translated', function () {
        $this->host->update(['preferred_locale' => 'ar']);

        $this->actingAs($this->host)->withSession(['locale' => 'ar'])->get('/me')
            ->assertOk()->assertSee('<html lang="ar" dir="rtl"', false)->assertSee('أهلاً')->assertSee('لوحة التحكم')->assertDontSee('Hello, ');
    });

    it('takes the join box to /join with the code in the address, like the landing page', function () {
        $html = $this->actingAs($this->host)->get('/me')->getContent();

        expect($html)->toMatch('/<form method="GET" action="[^"]*\/join"/')->and($html)->toContain('name="code"')->toContain('maxlength="6"')->toContain('dir="ltr"');
    });
});

describe('where login lands', function () {
    it('is the dashboard: Fortify home is /me and /me/games is the full list', function () {
        expect(config('fortify.home'))->toBe('/me');

        $this->post(route('login.store'), ['email' => $this->host->email, 'password' => 'password'])->assertRedirect('/me');
    });
});

describe('the open room card', function () {
    it('shows an empty state with the one action when there is no open room', function () {
        card(OpenRoom::class)->assertSee('No open room')->assertSee('Rooms you create show up here.')->assertSeeHtml('href="#quick-start-title"')->assertDontSeeHtml('data-test="resume-host"');
    });

    it('shows the lobby room: code tiles, status, players and ready, and the way back to the host screen', function () {
        $room = openRoomFor($this->host);
        RoomPlayer::factory()->for($room)->count(2)->create(['is_ready' => true, 'left_at' => null]);
        RoomPlayer::factory()->for($room)->create(['is_ready' => false, 'left_at' => null]);

        card(OpenRoom::class)
            ->assertSee('Your open room')->assertSee('In the lobby')
            ->assertSeeHtml('aria-label="'.implode(' ', str_split($room->code)).'"')
            ->assertSee('2 of 3 ready')
            ->assertSeeHtml('data-test="resume-host"')->assertSeeHtml('href="'.route('host.lobby', $room->code).'"')
            ->assertDontSee('No open room');
    });

    it('also shows a room that is playing', function () {
        openRoomFor($this->host, ['status' => RoomStatus::Playing]);

        card(OpenRoom::class)->assertSee('Playing')->assertDontSee('In the lobby');
    });

    it('does not count a player whose phone has gone', function () {
        $room = openRoomFor($this->host);
        RoomPlayer::factory()->for($room)->create(['is_ready' => true, 'left_at' => null]);
        RoomPlayer::factory()->for($room)->create(['is_ready' => true, 'left_at' => now()->subMinute()]);

        card(OpenRoom::class)->assertSee('1 of 1 ready');
    });

    it('shows only this host\'s own open room, never another host\'s or a finished one', function () {
        openRoomFor(User::factory()->create());
        openRoomFor($this->host, ['status' => RoomStatus::Finished, 'finished_at' => now()]);

        card(OpenRoom::class)->assertSee('No open room');
    });

    it('closes the room only after an inline confirmation, through the same rule as every other way to close one', function () {
        $room = openRoomFor($this->host);

        $page = card(OpenRoom::class)
            ->assertDontSeeHtml('data-test="close-room-confirm"')
            ->call('askClose')
            ->assertSee('Close this room? Players are disconnected and the code stops working.')->assertSeeHtml('data-test="close-room-yes"')->assertSeeHtml('data-test="close-room-no"');
        expect($room->fresh()->status)->toBe(RoomStatus::Lobby);

        $page->call('keepOpen')->assertDontSeeHtml('data-test="close-room-confirm"');
        expect($room->fresh()->status)->toBe(RoomStatus::Lobby);

        $page->call('askClose')->call('close')->assertSee('No open room')->assertDispatched('open-room-changed');
        expect($room->fresh()->status)->toBe(RoomStatus::Finished)->and($room->fresh()->finished_at)->not->toBeNull();
        Event::assertDispatched(RoomClosed::class);
    });

    it('closes nobody else\'s room', function () {
        $mine = openRoomFor($this->host);
        $theirs = openRoomFor(User::factory()->create());

        card(OpenRoom::class)->call('close');

        expect($mine->fresh()->status)->toBe(RoomStatus::Finished)->and($theirs->fresh()->status)->toBe(RoomStatus::Lobby);
    });

    it('polls every ten seconds, which is how a player joining shows up', function () {
        openRoomFor($this->host);

        card(OpenRoom::class)->assertSeeHtml('wire:poll.10s');
    });

    it('shows an error with Try again when the room cannot be read, and recovers', function () {
        openRoomFor($this->host);
        $repair = breakReading(Room::class);

        $page = card(OpenRoom::class)->assertSeeHtml('data-test="open-room-error"')->assertSee('We could not load this.')->assertSee('Try again')->assertDontSee('No open room');

        $repair();
        $page->call('$refresh')->assertDontSeeHtml('data-test="open-room-error"')->assertSee('Your open room');
    });

    it('is in Arabic too', function () {
        openRoomFor($this->host);
        app()->setLocale('ar');

        card(OpenRoom::class)->assertSee('غرفتك المفتوحة')->assertSee('في الانتظار')->assertSee('تابع شاشة المضيف')->assertSee('إغلاق الغرفة');
    });
});

describe('the quick form', function () {
    it('starts with Create room\'s own defaults', function () {
        $quick = new QuickStart;
        $full = new CreateRoom;
        $defaults = SetupRules::defaults();

        foreach (['questionCount', 'secondsPerQuestion', 'difficulty', 'hostScreenLocale'] as $property) {
            expect($quick->{$property})->toBe($defaults[$property])->and($full->{$property})->toBe($defaults[$property]);
        }
        expect($defaults)->toBe(['questionCount' => 10, 'secondsPerQuestion' => 15, 'difficulty' => 'mixed', 'hostScreenLocale' => 'both']);
    });

    it('lists the active top-level categories only, and the full form is one link away', function () {
        $science = Category::factory()->create(['name' => ['en' => 'Science', 'ar' => 'علوم'], 'slug' => 'science']);
        Category::factory()->create(['name' => ['en' => 'Football', 'ar' => 'كرة القدم'], 'parent_id' => $science->id]);
        Category::factory()->inactive()->create(['name' => ['en' => 'Secret Topic', 'ar' => 'سري']]);

        card(QuickStart::class)->assertSee('Science')->assertDontSee('Football')->assertDontSee('Secret Topic')
            ->assertSeeHtml('href="'.route('rooms.create').'"')->assertSee('More options');
    });

    it('keeps Create room off, with a reason, until a category is chosen', function () {
        $category = categoryWithQuestions(12);

        card(QuickStart::class)
            ->assertSee('Pick at least one category to continue.')->assertSeeHtml('data-test="quick-create"')->assertSeeHtml('disabled')
            ->call('toggleCategory', $category->id)->assertSet('categoryIds', [$category->id])->assertSee('available')->assertSee("You'll get a room code to share.")
            ->call('toggleCategory', $category->id)->assertSet('categoryIds', []);
    });

    it('ignores unknown and inactive categories', function () {
        $inactive = Category::factory()->inactive()->create();

        card(QuickStart::class)->call('toggleCategory', $inactive->id)->call('toggleCategory', 99999)->assertSet('categoryIds', []);
    });

    it('shows a live summary of what the game will be', function () {
        $science = categoryWithQuestions(12, Difficulty::Hard, category: ['name' => ['en' => 'Science', 'ar' => 'علوم']]);
        $geography = categoryWithQuestions(12, Difficulty::Hard, category: ['name' => ['en' => 'Geography', 'ar' => 'جغرافيا']]);

        card(QuickStart::class)->call('toggleCategory', $science->id)->call('toggleCategory', $geography->id)
            ->set('questionCount', 15)->set('secondsPerQuestion', 20)->set('difficulty', 'hard')->set('hostScreenLocale', 'ar')
            ->assertSeeHtml('data-test="quick-summary-categories">Science · Geography<')->assertSeeHtml('data-test="quick-summary-questions">15<')->assertSee('20 s each')->assertSee('Hard');
    });

    it('makes the room through Create room\'s own action: same settings, same defaults for what it leaves out, then the lobby', function () {
        $category = categoryWithQuestions(12, Difficulty::Easy);

        $quick = card(QuickStart::class)->call('toggleCategory', $category->id)->set('questionCount', 5)->set('secondsPerQuestion', 20)->set('difficulty', 'easy')->set('hostScreenLocale', 'en')->call('create');
        $room = Room::query()->where('host_id', $this->host->id)->sole();
        $quick->assertRedirect(route('host.lobby', $room->code));

        expect($room->status)->toBe(RoomStatus::Lobby)->and($room->is_demo)->toBeFalse()
            ->and($room->settings->toArray())->toBe([
                'category_ids' => [$category->id], 'question_count' => 5, 'seconds_per_question' => 20, 'difficulty' => 'easy',
                'host_screen_locale' => 'en', 'show_photos' => true, 'double_final' => true,
            ]);

        // the full form, given the same choices, makes the very same room settings
        Room::query()->delete();
        $full = Livewire::actingAs($this->host)->test(CreateRoom::class)->call('toggleCategory', $category->id)->set('questionCount', 5)->set('secondsPerQuestion', 20)->set('difficulty', 'easy')->set('hostScreenLocale', 'en')->call('create');
        expect(Room::query()->where('host_id', $this->host->id)->sole()->settings->toArray())->toBe($room->settings->toArray());
    });

    it('applies the same rules: nothing chosen, a bad value, and not enough questions each fail as in Create room', function () {
        $thin = categoryWithQuestions(3);

        card(QuickStart::class)->call('create')->assertHasErrors(['categoryIds' => 'required'])->assertSee('Pick at least one category.');
        card(QuickStart::class)->set('categoryIds', [$thin->id])->set('questionCount', 7)->call('create')->assertHasErrors(['questionCount']);
        card(QuickStart::class)->set('categoryIds', [$thin->id])->set('secondsPerQuestion', 99)->call('create')->assertHasErrors(['secondsPerQuestion']);
        card(QuickStart::class)->set('categoryIds', [$thin->id])->set('hostScreenLocale', 'fr')->call('create')->assertHasErrors(['hostScreenLocale']);
        card(QuickStart::class)->set('categoryIds', [99999])->call('create')->assertHasErrors(['categoryIds.0']);

        // 3 questions for a game of 10: the same refusal, with the same words, as Create room
        $quick = card(QuickStart::class)->set('categoryIds', [$thin->id])->call('create')->assertHasErrors(['questionCount'])
            ->assertSee('Only 3 questions match this choice, but you picked 10.')->assertNoRedirect();
        $full = Livewire::actingAs($this->host)->test(CreateRoom::class)->set('categoryIds', [$thin->id])->call('create')->assertHasErrors(['questionCount']);
        expect($quick->errors()->first('questionCount'))->toBe($full->errors()->first('questionCount'))
            ->and(Room::query()->count())->toBe(0);
    });

    it('is off while a room is open, says why, and refuses on the server too', function () {
        $category = categoryWithQuestions(12);
        $open = openRoomFor($this->host);

        $quick = card(QuickStart::class)->set('categoryIds', [$category->id])
            ->assertSee('You already have a room open. Close it first (Close room, above), then start a new one.')
            ->assertSeeHtml('data-test="quick-create"');
        expect($quick->html())->toMatch('/<button[^>]*data-test="quick-create"[^>]*disabled|<button[^>]*disabled[^>]*data-test="quick-create"/s');

        $quick->call('create')->assertHasErrors(['openRoom'])->assertNoRedirect();
        expect(Room::query()->count())->toBe(1)->and($open->fresh()->status)->toBe(RoomStatus::Lobby);

        // once the room is closed (the event is what the open-room card sends), the form is on again
        $open->update(['status' => RoomStatus::Finished, 'finished_at' => now()]);
        $quick->dispatch('open-room-changed')->assertDontSee('You already have a room open.')->call('create')->assertRedirect();
        expect(Room::query()->active()->where('host_id', $this->host->id)->count())->toBe(1);
    });

    it('shows an empty state when there are no categories, and an error with Try again when they cannot be read', function () {
        card(QuickStart::class)->assertSeeHtml('data-test="quick-start-empty"')->assertSee('No categories yet')->assertDontSeeHtml('data-test="quick-create"');

        Category::factory()->create();
        breakReading(Category::class);
        card(QuickStart::class)->assertSeeHtml('data-test="quick-start-error"')->assertSee('Try again')->assertDontSeeHtml('data-test="quick-create"');
    });

    it('is translated in Arabic', function () {
        Category::factory()->create();
        app()->setLocale('ar');

        card(QuickStart::class)->assertSee('ابدأ لعبة جديدة')->assertSee('المزيد من الخيارات')->assertSee('أنشئ الغرفة')->assertDontSee('Start a new game');
    });
});

describe('the games you hosted table', function () {
    it('shows an empty state with the one action that fills it', function () {
        card(HostedGames::class)->assertSee('No games hosted yet')->assertSeeHtml('data-test="hosted-games-empty"')->assertSeeHtml('href="#quick-start-title"')->assertDontSeeHtml('data-test="see-all"');
    });

    it('lists the finished games newest first with date, code, categories played, players and winner', function () {
        $science = categoryWithQuestions(6, category: ['name' => ['en' => 'Science', 'ar' => 'علوم']]);
        $geography = categoryWithQuestions(6, category: ['name' => ['en' => 'Geography', 'ar' => 'جغرافيا']]);
        $old = finishedGame(['Ali' => 800, 'Maya' => 500], settings: ['categoryIds' => [$science->id, $geography->id]], host: $this->host);
        $old->update(['finished_at' => '2026-09-20 18:30:00', 'code' => 'AAAA']);
        $new = finishedGame(['Sara' => 300, 'Omar' => 300], host: $this->host);
        $new->update(['finished_at' => '2026-09-25 18:30:00', 'code' => 'BBBB']);

        $page = card(HostedGames::class)
            ->assertSeeHtmlInOrder(['>BBBB<', '>AAAA<'])
            ->assertSee('20 Sep 2026')->assertSee('25 Sep 2026')->assertSee('Science · Geography')
            ->assertSeeHtml('data-label="Date"')->assertSeeHtml('data-label="Room code"')->assertSeeHtml('data-label="Categories"')->assertSeeHtml('data-label="Players"')->assertSeeHtml('data-label="Winner"')
            ->assertSeeHtml('data-test="see-all"')->assertSeeHtml('href="'.route('me.games').'"');

        expect(substr_count($page->html(), 'data-test="hosted-row"'))->toBe(2)
            ->and($page->html())->toContain('<bdi dir="ltr" data-test="players">2</bdi>')   // players
            ->and($page->html())->toContain('<bdi>Ali</bdi>')           // the winner
            ->and($page->html())->toContain('<bdi>Omar, Sara</bdi>');   // a tie lists both, A to Z
    });

    it('shows five rows and the rest behind See all', function () {
        foreach (range(1, 7) as $n) {
            finishedGame(['Ali' => 100 * $n], host: $this->host)->update(['finished_at' => now()->subDays(10 - $n)]);
        }

        $page = card(HostedGames::class);

        expect(substr_count($page->html(), 'data-test="hosted-row"'))->toBe(5);
        $page->assertSeeHtml('data-test="see-all"');
    });

    it('never lists a demo room, a bot, another host\'s game, or a game that was not played to the end', function () {
        $demo = finishedGame(['Ali' => 800], host: $this->host);
        $demo->update(['is_demo' => true, 'code' => 'DEMO']);
        finishedGame(['Ali' => 800], host: User::factory()->create())->update(['code' => 'THEM']);
        $partway = finishedGame(['Ali' => 800], host: $this->host);
        $partway->update(['code' => 'HALF']);
        $partway->roomQuestions()->where('position', 3)->update(['revealed_at' => null]);
        openRoomFor($this->host, ['code' => 'OPEN']);
        $mine = finishedGame(['Ali' => 800, 'Bot' => 900], host: $this->host);
        $mine->update(['code' => 'MINE']);
        $mine->players()->where('nickname', 'Bot')->update(['is_bot' => true]);

        $html = card(HostedGames::class)->html();

        expect($html)->toContain('>MINE<')->not->toContain('>DEMO<')->not->toContain('>THEM<')->not->toContain('>HALF<')->not->toContain('>OPEN<')
            ->and($html)->toContain('<bdi>Ali</bdi>')->not->toContain('<bdi>Bot</bdi>')      // a bot never wins
            ->and($html)->toContain('<bdi dir="ltr" data-test="players">1</bdi>');                                // and is not a player
    });

    it('says No winner when nobody scored', function () {
        finishedGame(['Ali' => 0, 'Maya' => 0], host: $this->host);

        card(HostedGames::class)->assertSee('No winner');
    });

    it('hosts again: a NEW room with the same settings and nobody in it, then its lobby', function () {
        $category = categoryWithQuestions(12, Difficulty::Hard);
        $old = finishedGame(['Ali' => 800, 'Maya' => 500], questions: 5, settings: ['categoryIds' => [$category->id], 'secondsPerQuestion' => 30, 'difficulty' => Difficulty::Hard, 'doubleFinal' => false, 'showPhotos' => false], host: $this->host);

        $page = card(HostedGames::class)->call('hostAgain', $old->id);

        $new = Room::query()->where('host_id', $this->host->id)->where('id', '!=', $old->id)->sole();
        $page->assertRedirect(route('host.lobby', $new->code));
        expect($new->status)->toBe(RoomStatus::Lobby)->and($new->code)->not->toBe($old->code)->and($new->players()->count())->toBe(0)
            ->and($new->settings->toArray())->toBe($old->settings->toArray())
            ->and($new->settings->secondsPerQuestion)->toBe(30)->and($new->settings->difficulty)->toBe(Difficulty::Hard)->and($new->settings->doubleFinal)->toBeFalse()->and($new->settings->showPhotos)->toBeFalse()
            ->and($old->fresh()->next_room_id)->toBeNull();   // it is not Play again: the old game is not linked to the new one
    });

    it('is off while a room is open, says why, and refuses on the server too', function () {
        $old = finishedGame(['Ali' => 800], host: $this->host);
        $open = openRoomFor($this->host);

        $page = card(HostedGames::class)->assertSee('Close your open room to host a game again.')->assertSeeHtml('aria-describedby="host-again-note"');
        expect($page->html())->toMatch('/<button[^>]*data-test="host-again"[^>]*disabled|<button[^>]*disabled[^>]*data-test="host-again"/s');

        $page->call('hostAgain', $old->id)->assertHasErrors(['hostAgain'])->assertSee('You already have a room open. Close it first.')->assertNoRedirect();
        expect(Room::query()->count())->toBe(2)->and($open->fresh()->status)->toBe(RoomStatus::Lobby);
    });

    it('turns Host again back on when the open room is closed', function () {
        finishedGame(['Ali' => 800], host: $this->host);
        $open = openRoomFor($this->host);
        $page = card(HostedGames::class)->assertSee('Close your open room to host a game again.');

        $open->update(['status' => RoomStatus::Finished, 'finished_at' => now()]);

        $page->dispatch('open-room-changed')->assertDontSee('Close your open room to host a game again.');
    });

    it('refuses to host again a game that is not the host\'s own, not a real one, or not finished', function () {
        $theirs = finishedGame(['Ali' => 800], host: User::factory()->create());
        $demo = finishedGame(['Ali' => 800], host: $this->host);
        $demo->update(['is_demo' => true]);
        $lobby = openRoomFor($this->host);
        $lobby->update(['status' => RoomStatus::Finished, 'finished_at' => now()]);   // closed before it had questions: not a completed game

        foreach ([$theirs, $demo, $lobby] as $room) {
            card(HostedGames::class)->call('hostAgain', $room->id)->assertNotFound();
        }
        expect(Room::query()->active()->count())->toBe(0);
    });

    it('says so when the settings no longer have enough questions', function () {
        $category = categoryWithQuestions(12);
        $old = finishedGame(['Ali' => 800], questions: 5, settings: ['categoryIds' => [$category->id]], host: $this->host);
        $category->update(['is_active' => false]);

        card(HostedGames::class)->call('hostAgain', $old->id)->assertHasErrors(['hostAgain'])->assertSee('questions match this choice')->assertNoRedirect();
        expect(Room::query()->active()->count())->toBe(0);
    });

    it('shows an error with Try again when the games cannot be read, and recovers', function () {
        finishedGame(['Ali' => 800], host: $this->host);
        $repair = breakReading(Room::class);

        $page = card(HostedGames::class)->assertSeeHtml('data-test="hosted-games-error"')->assertSee('Try again')->assertDontSeeHtml('data-test="hosted-row"');

        $repair();
        $page->call('$refresh')->assertDontSeeHtml('data-test="hosted-games-error"')->assertSeeHtml('data-test="hosted-row"');
    });

    it('is translated in Arabic, with Western digits', function () {
        finishedGame(['Ali' => 800], host: $this->host)->update(['finished_at' => '2026-09-20 18:30:00']);
        app()->setLocale('ar');

        $html = card(HostedGames::class)->assertSee('ألعاب استضفتها')->assertSee('استضف مجددًا')->assertSee('عرض الكل')->html();

        expect($html)->not->toMatch('/[٠-٩]/u')->and($html)->toContain('2026');
    });
});

describe('what the dashboard shares with Create room', function () {
    it('gives both screens one list of rules', function () {
        $rules = SetupRules::classic();

        expect(array_keys($rules))->toBe(['categoryIds', 'categoryIds.*', 'questionCount', 'secondsPerQuestion', 'difficulty', 'hostScreenLocale'])
            ->and(RoomSettings::QUESTION_COUNTS)->toBe([5, 10, 15, 20]);
    });

    it('builds the same room settings from the same choices', function () {
        $category = Category::factory()->create();
        $settings = SetupRules::settings([$category->id, $category->id], 15, 20, 'mixed', 'ar');

        expect($settings->categoryIds)->toBe([$category->id])->and($settings->difficulty)->toBeNull()
            ->and($settings->questionCount)->toBe(15)->and($settings->showPhotos)->toBeTrue()->and($settings->doubleFinal)->toBeTrue();
    });
});
