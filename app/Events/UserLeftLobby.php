<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Game;
use App\Models\User;

class UserLeftLobby implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $game;
    public $user;

    /**
     * Create a new event instance.
     */
    public function __construct(Game $game, User $user)
    {
        $this->game = $game;
        $this->user = $user;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('lobby.' . $this->game->game_code),
        ];
    }

    public function broadcastAs(): string
    {
        return 'user-left';
    }

    public function broadcastWith(): array
    {
        // load necessary relations
        $this->game->load('users', 'host');
        return [
            'game' => $this->game->toArray(),
            'userIdWhoLeft' => $this->user->id,
        ];
    }
}
