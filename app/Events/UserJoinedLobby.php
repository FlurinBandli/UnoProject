<?php

namespace App\Events;

use App\Models\Game;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserJoinedLobby implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $gameCode;
    /**
     * Create a new event instance.
     */
    public function __construct(public Game $game, public User $user)
    {
        $this->gameCode = $game->game_code;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PresenceChannel('lobby.' . $this->game->game_code),
        ];
    }

    public function broadcastAs(): string
    {
        return 'user-joined';
    }

    public function broadcastWith(): array
    {
        // Eager load necessary relationships for the game object
        $this->game->load('users:id,name,profile_image', 'host:id,name,profile_image');
        return [
            'game' => $this->game->toArray(),
            'user' => $this->user->only(['id', 'name', 'profile_image'])
        ];
    }
}
