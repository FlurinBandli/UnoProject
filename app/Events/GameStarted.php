<?php

namespace App\Events;

use App\Models\Game;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Queue\SerializesModels;

class GameStarted implements ShouldBroadcastNow
{
    use Dispatchable, InteractWithSockets, SerializesModels;

    public function __construct(
        public Game $game,
        public string $url
    ) {}

    public function broadcastOn(): array
    {
        return [ new PresenceChannel('loading.' . $this->game->game_code) ];
    }

    public function broadcastAs(): string
    {
        return 'game-started';
    }

    public function broadcastWith(): array
    {
        return [
            'game_code' => $this->game->game_code,
            'url' => $this->url,
        ];
    }
}