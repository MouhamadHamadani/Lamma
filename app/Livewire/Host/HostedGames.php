<?php

namespace App\Livewire\Host;

use App\Game\HostHistory;
use App\Game\PlayerIdentity;
use App\Livewire\Host\Concerns\HostsAgain;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

/**
 * The dashboard's "Games you hosted" table: the host's last five finished games (a demo room and a bot never appear: App\Game\HostHistory), each with Host again
 * (see the HostsAgain trait: a new room with the same settings, off while the host has an open room).
 *
 * Loads lazily (a skeleton first); a failed query shows an error with Try again; no games shows an empty state with the one action that fills it.
 */
#[Lazy]
class HostedGames extends Component
{
    use HostsAgain;

    /** How many rows the dashboard shows; the rest is "See all" (/me/games). */
    public const ROWS = 5;

    public function placeholder(): View
    {
        return view('livewire.host.loading', ['label' => __('Loading your games…'), 'rows' => 5]);
    }

    /** The open room was closed or opened elsewhere on the page: Host again follows. */
    #[On('open-room-changed')]
    public function refresh(): void
    {
        // Re-rendering is all it takes: render() reads the database.
    }

    public function render(HostHistory $history, PlayerIdentity $identity): View
    {
        $host = $identity->user() ?? abort(403);

        try {
            $rows = $history->latest($host, self::ROWS)->map(fn (Room $room) => $history->row($room))->all();
            $hasOpenRoom = Room::query()->active()->where('host_id', $host->id)->exists();
            $failed = false;
        } catch (Throwable $e) {
            report($e);
            [$rows, $hasOpenRoom, $failed] = [[], false, true];
        }

        return view('livewire.host.hosted-games', compact('rows', 'hasOpenRoom', 'failed'));
    }
}
