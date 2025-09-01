<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class MoveToLoadingScreen implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public string $gameCode,
        public string $url
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return new PresenceChannel('lobby.'.$this->gameCode);
    }

    public function broadcastAs()
    {
        return 'game-started';
    }

    public function broadcastWith()
    {
        return [
            'gameCode' => $this->gameCode,
            'url' => $this->url,
        ];
    }
}
