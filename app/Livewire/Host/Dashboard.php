<?php

namespace App\Livewire\Host;

use App\Game\PlayerIdentity;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * /me: the host dashboard, where login, register and the logo of a logged-in page land (Fortify's `home`, route `me.home`; `/me/games` is the full list). It is only a page: a greeting
 * and four cards that each load, fail and refresh on their own: Host\OpenRoom, Host\QuickStart, the join box and Host\HostedGames. No number on it is made up: each one is counted from
 * the database by the card that shows it.
 */
#[Layout('layouts::lamma')]
class Dashboard extends Component
{
    public function render(PlayerIdentity $identity): View
    {
        return view('livewire.host.dashboard', ['user' => $identity->user() ?? abort(403)])->title(__('Dashboard'));
    }
}
