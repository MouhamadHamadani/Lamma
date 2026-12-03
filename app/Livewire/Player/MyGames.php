<?php

namespace App\Livewire\Player;

use App\Game\HostHistory;
use App\Game\PlayerStats;
use App\Livewire\Host\Concerns\HostsAgain;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

/**
 * /me/games, in two tabs kept in the address (`?tab=played`; the first is the default):
 *  - Hosted: the games the user HOSTED to the end (rooms.host_id), newest first, ten a page, each with Host again (see HostsAgain).
 *  - Played: the games the user played and saved (rows tied to their account; a guest's score is not saved until it is claimed), with totals on top:
 *    games played, wins and the share of questions answered correctly.
 */
#[Layout('layouts::lamma')]
class MyGames extends Component
{
    use HostsAgain;
    use WithPagination;

    public const HOSTED_PER_PAGE = 10;

    public const TABS = ['hosted', 'played'];

    #[Url]
    public string $tab = 'hosted';

    public function render(PlayerStats $stats, HostHistory $hosted): View
    {
        $user = Auth::guard('web')->user() ?? abort(403);
        // An address with a tab we do not have (?tab=nonsense) is the first tab. Set on the property too: a view sees the property, not the array below.
        if (! in_array($this->tab, self::TABS, true)) {
            $this->tab = self::TABS[0];
        }
        $tab = $this->tab;
        $data = ['user' => $user, 'tab' => $tab, 'failed' => false];

        try {
            if ($tab === 'hosted') {
                $games = $hosted->paginate($user, self::HOSTED_PER_PAGE);
                $data += [
                    'games' => $games,
                    'rows' => $games->getCollection()->map(fn (Room $room) => $hosted->row($room))->all(),
                    'hasOpenRoom' => Room::query()->active()->where('host_id', $user->id)->exists(),
                    'totals' => null,
                ];
            } else {
                $data += ['games' => $stats->history($user), 'totals' => $stats->totals($user)];
            }
        } catch (Throwable $e) {
            report($e);
            $data = ['failed' => true, 'games' => null, 'totals' => null, 'rows' => [], 'hasOpenRoom' => false] + $data;
        }

        return view('livewire.player.my-games', $data)->title(__('My games'));
    }
}
