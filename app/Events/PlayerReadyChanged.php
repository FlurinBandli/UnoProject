<?php

namespace App\Events;

use App\Models\Game;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PlayerReadyChanged implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Game $game,
        public int $playerId,
        public bool $isReady,
    ) {}

    public function broadcastOn(): array
    {
        return [ new PresenceChannel('lobby.' . $this->game->game_code) ];
    }

    public function broadcastAs(): string
    {
        return 'PlayerReadyChanged';
    }

    public function broadcastWith(): array
    {
        return [
            'player_id' => $this->playerId,
            'is_ready' => $this->isReady,
        ];
    }
}