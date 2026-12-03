<?php

namespace App\Game;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * The games a user HOSTED that ran to the end (rooms.host_id is the user), newest first, for the dashboard and /me/games. A demo room has no host account, so it can
 * never appear; a bot is never counted as a player or a winner. Each row is a plain array so a screen needs no model.
 */
class HostHistory
{
    /**
     * @return LengthAwarePaginator<int, Room>
     */
    public function paginate(User $host, int $perPage): LengthAwarePaginator
    {
        return $this->query($host)->paginate($perPage);
    }

    /** @return Collection<int, Room> */
    public function latest(User $host, int $limit): Collection
    {
        return $this->query($host)->limit($limit)->get();
    }

    /**
     * What a table row shows for one room.
     *
     * @return array{id: int, code: string, finished_at: Carbon|null, categories: string, players: int, winner: string|null}
     */
    public function row(Room $room): array
    {
        $players = $room->players->reject->is_bot;
        $top = (int) $players->max('score');
        // A tie lists everyone at the top, A to Z, so the cell reads the same on every load (the relation has no order of its own).
        $winners = $top > 0 ? $players->where('score', $top)->map->nickname->sort(SORT_NATURAL | SORT_FLAG_CASE)->values() : collect();

        return [
            'id' => $room->id,
            'code' => $room->code,
            'finished_at' => $room->finished_at,
            'categories' => CategorySelection::label($room->categoryIds()),
            'players' => $players->count(),
            'winner' => $winners->isEmpty() ? null : $winners->implode(', '),
        ];
    }

    /** @return Builder<Room> */
    private function query(User $host)
    {
        return Room::query()->real()->completed()
            ->where('host_id', $host->id)
            ->with('players')
            ->orderByDesc('finished_at')->orderByDesc('id');
    }
}
