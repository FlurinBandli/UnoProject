<?php

namespace App\Events;

use App\Models\Game;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserKickedFromLoading implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Game $game;
    public User $kickedUser;
    public int $byUserId;

    public function __construct(Game $game, User $kickedUser, int $byUserId)
    {
        $this->game = $game;
        $this->kickedUser = $kickedUser;
        $this->byUserId = $byUserId;
    }

    public function broadcastOn(): array
    {
        return [
            new PresenceChannel('lobby.' . $this->game->game_code),
            new PrivateChannel('user' . $this->kickedUser->id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'UserKickedFromLoading';
    }

    public function broadcastWith(): array
    {
        return [
            'game_code' => $this->game->game_code,
            'kicked_user_id' => $this->kickedUser->id,
            'kicked_user_name' => $this->kickedUser->name,
            'by_user_id' => $this->byUserId,
        ];
    }
}