<?php

namespace App\Actions;

use App\Game\NotEnoughQuestions;
use App\Game\RoomManager;
use App\Game\RoomSettings;
use App\Game\VoteSettings;
use App\Models\Room;
use App\Models\User;
use App\Support\Analytics;

/**
 * The one way a host's room is made from a screen: Create room, the dashboard's quick form and "Host again" all end here, so the game rules
 * (enough questions, one open room per host: App\Game\RoomManager) and the analytics event are never written twice.
 */
class CreateHostedRoom
{
    public function __construct(private readonly RoomManager $rooms) {}

    /** @throws NotEnoughQuestions */
    public function __invoke(User $host, RoomSettings $settings, ?VoteSettings $vote = null): Room
    {
        $room = $this->rooms->create($host, $settings, $vote);

        Analytics::flash('room_created', [
            'difficulty' => $settings->difficulty->value ?? 'mixed',
            'question_count' => $room->settings->questionCount,
            'categories_count' => count($vote->poolIds ?? $room->settings->categoryIds),
        ]);

        return $room;
    }
}
