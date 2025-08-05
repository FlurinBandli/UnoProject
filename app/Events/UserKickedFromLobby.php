<?php

namespace App\Events;

use App\Models\Game;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserKickedFromLobby implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $game;
    public $kickedUser;

    /**
     * Create a new event instance.
     */
    public function __construct(Game $game, User $kickedUser)
    {
        $this->game = $game;
        $this->kickedUser = $kickedUser;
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
        return 'UserKickedFromLobby';
    }

    public function broadcastWith(): array
    {
        return [
            'game_code' => $this->game->game_code,
            'kicked_user_id' => $this->kickedUser->id,
            'kicked_user_name' => $this->kickedUser->name,
        ];
    }
}
