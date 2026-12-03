<?php

namespace App\Livewire\Host\Concerns;

use App\Actions\CreateHostedRoom;
use App\Game\NotEnoughQuestions;
use App\Game\PlayerIdentity;
use App\Models\Room;

/**
 * "Host again" on a finished game of the host's own (the dashboard's table and the Hosted tab of /me/games).
 *
 * It is NOT Phase 6's Play again: that one carries the connected players to a rematch from the results screen. This makes a NEW room with the same settings
 * (categories or Vote pool, length, time, difficulty, language, photos, double final), no players, and goes to its lobby. It ends in the same action as Create
 * room (App\Actions\CreateHostedRoom), so the same questions-available rule applies. It refuses while the host has an open room (the button is off then too; this is
 * the server's own check) and for a game that is not theirs, not real (a demo) or not finished to the end.
 */
trait HostsAgain
{
    public function hostAgain(int $roomId, CreateHostedRoom $createRoom, PlayerIdentity $identity): mixed
    {
        $host = $identity->user() ?? abort(403);
        $this->resetErrorBag();

        if (Room::query()->active()->where('host_id', $host->id)->exists()) {
            $this->addError('hostAgain', __('You already have a room open. Close it first.'));

            return null;
        }

        $old = Room::query()->real()->completed()->where('host_id', $host->id)->find($roomId) ?? abort(404);

        try {
            $room = $createRoom($host, $old->settings, $old->voteSettings());
        } catch (NotEnoughQuestions $e) {
            $this->addError('hostAgain', __('Only :available questions match this choice, but you picked :count.', ['available' => $e->available, 'count' => $e->needed]));

            return null;
        }

        return $this->redirectRoute('host.lobby', ['room' => $room->code], navigate: false);
    }
}
