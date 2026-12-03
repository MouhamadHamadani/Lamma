<?php

namespace App\Livewire\Host;

use App\Game\PlayerIdentity;
use App\Game\RoomManager;
use App\Models\Room;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

/**
 * The dashboard's "Your open room" card: the host's room in the lobby or playing (a host has one at a time, see RoomManager), with its code, how many players have joined and
 * are ready, a way back to the host screen and Close room behind an inline confirmation. It loads lazily (a skeleton first), shows an error with Try again when the
 * query fails, and refreshes every 10 seconds, which is how a player joining or tapping Ready shows up here without a channel of its own.
 */
#[Lazy]
class OpenRoom extends Component
{
    /** Close room was asked for and is waiting for the host's confirmation. */
    public bool $confirming = false;

    public function placeholder(): View
    {
        return view('livewire.host.loading', ['label' => __('Loading your room…'), 'rows' => 3, 'card' => true]);
    }

    public function askClose(): void
    {
        $this->confirming = true;
    }

    public function keepOpen(): void
    {
        $this->confirming = false;
    }

    /** Close the open room: the same call as every other way of closing one (phones are told). */
    public function close(RoomManager $rooms, PlayerIdentity $identity): void
    {
        $room = $this->openRoom($identity->user() ?? abort(403));

        if ($room !== null) {
            $rooms->close($room);
        }

        $this->confirming = false;
        $this->dispatch('open-room-changed');
    }

    #[On('open-room-changed')]
    public function refresh(): void
    {
        // Re-rendering is all it takes: render() reads the database.
    }

    public function render(PlayerIdentity $identity): View
    {
        $host = $identity->user() ?? abort(403);

        try {
            $room = $this->openRoom($host);
            $players = $room?->players()->connected()->orderBy('joined_at')->orderBy('id')->get() ?? collect();
            $failed = false;
        } catch (Throwable $e) {
            report($e);
            [$room, $players, $failed] = [null, collect(), true];
        }

        return view('livewire.host.open-room', [
            'room' => $room,
            'players' => $players,
            'ready' => $players->where('is_ready', true)->count(),
            'failed' => $failed,
            'joinHost' => preg_replace('#^https?://#', '', route('join')),
        ]);
    }

    private function openRoom(User $host): ?Room
    {
        return Room::query()->active()->where('host_id', $host->id)->latest('id')->first();
    }
}
