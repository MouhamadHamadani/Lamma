<?php

namespace App\Livewire\Host;

use App\Actions\CreateHostedRoom;
use App\Enums\Difficulty;
use App\Game\CategorySelection;
use App\Game\NotEnoughQuestions;
use App\Game\PlayerIdentity;
use App\Game\QuestionPool;
use App\Game\RoomSettings;
use App\Game\SetupRules;
use App\Models\Category;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * The dashboard's "Start a new game" card: a Classic game from five choices (categories, questions, time, difficulty, big-screen language) and a live summary.
 *
 * It is NOT a second way of making a room: the validation is App\Game\SetupRules and the creation is App\Actions\CreateHostedRoom, the very code Create room
 * runs, so the same questions-available rule (and its error) applies. What it leaves out (modes, double final, selfies, bots, subcategories) is one link away
 * on the full form, and a game made here has Create room's defaults for them.
 *
 * One open room at a time: while the host has a room in the lobby or playing, Create room is disabled and says why (the room above has Close room); create() checks
 * again on the server, because the page may be older than the room.
 *
 * @property-read Collection<int, Category> $categories
 * @property-read int $available
 * @property-read Room|null $openRoom
 */
#[Lazy]
class QuickStart extends Component
{
    /** @var list<int> top-level category ids (choosing one means all of it) */
    public array $categoryIds = [];

    public int $questionCount = 10;

    public int $secondsPerQuestion = 15;

    /** easy | medium | hard | mixed */
    public string $difficulty = 'mixed';

    /** ar | en | both */
    public string $hostScreenLocale = 'both';

    public function placeholder(): View
    {
        return view('livewire.host.loading', ['label' => __('Loading the new game form…'), 'rows' => 5]);
    }

    public function toggleCategory(int $id): void
    {
        if (! $this->categories->contains('id', $id)) {
            return;
        }

        $this->categoryIds = in_array($id, $this->categoryIds, true)
            ? array_values(array_diff($this->categoryIds, [$id]))
            : [...$this->categoryIds, $id];
    }

    /** @return Collection<int, Category> the active top-level categories */
    #[Computed]
    public function categories(): Collection
    {
        return Category::query()->active()->topLevel()->orderBy('sort_order')->orderBy('id')->get();
    }

    /** How many playable questions the choice has (the same count Create room shows). */
    #[Computed]
    public function available(): int
    {
        return $this->categoryIds === [] ? 0 : app(QuestionPool::class)->available($this->settings());
    }

    #[Computed]
    public function openRoom(): ?Room
    {
        $host = app(PlayerIdentity::class)->user();

        return $host === null ? null : Room::query()->active()->where('host_id', $host->id)->latest('id')->first();
    }

    public function settings(): RoomSettings
    {
        return SetupRules::settings($this->categoryIds, $this->questionCount, $this->secondsPerQuestion, $this->difficulty, $this->hostScreenLocale);
    }

    public function create(CreateHostedRoom $createRoom, PlayerIdentity $identity): mixed
    {
        $host = $identity->user() ?? abort(403);
        $this->resetErrorBag();

        if ($this->openRoom !== null) {
            $this->addError('openRoom', __('You already have a room open. Close it first.'));

            return null;
        }

        $this->validate(SetupRules::classic(), SetupRules::messages());

        try {
            $room = $createRoom($host, $this->settings());
        } catch (NotEnoughQuestions $e) {
            $this->addError('questionCount', __('Only :available questions match this choice, but you picked :count.', ['available' => $e->available, 'count' => $e->needed]));

            return null;
        }

        return $this->redirectRoute('host.lobby', ['room' => $room->code], navigate: false);
    }

    /** The open room was closed or opened elsewhere on the page: the helper text and the disabled button follow. */
    #[On('open-room-changed')]
    public function refresh(): void
    {
        unset($this->openRoom);
    }

    public function render(): View
    {
        // A database that is down must not take the whole dashboard with it: report it, show the error state.
        $loaded = rescue(fn () => $this->categories);
        $failed = $loaded === null;
        $categories = $loaded ?? collect();

        $picked = $this->categoryIds !== [];

        return view('livewire.host.quick-start', [
            'categories' => $categories,
            'failed' => $failed,
            'openRoom' => $failed ? null : $this->openRoom,
            'picked' => $picked,
            'available' => $failed ? 0 : $this->available,
            'short' => $picked && ! $failed && $this->available < $this->questionCount,
            'chosen' => $picked ? CategorySelection::label(CategorySelection::normalize($this->categoryIds)) : null,
            'difficultyLabel' => Difficulty::tryFrom($this->difficulty)?->getLabel() ?? __('Mixed'),
        ]);
    }
}
