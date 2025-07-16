<?php

namespace App\Http\Services;

use App\Models\Card;

class ActionService
{
    private  $players;

    public function __construct($players)
    {
        $this->players = $players;
    }
    public function getNextPlayerId($id, $direction): int
    {
        $currentIndex = $this->players->search(fn($obj) => $obj->id == $id);

        $count = $this->players->count();

        $nextIndex = $direction
            ? ($currentIndex + 1) % $count           // clockwise
            : ($currentIndex - 1 + $count) % $count; // counter-clockwise wrap

        return $this->players->values()[$nextIndex]->id;
    }

    public function handleActions(Card $card): array
    {
        $effects = [
            'skip' => false,
            'reverse' => false,
            'draw' => false,
            'wild' => false,
        ];

        foreach ($card->action as $action) {
            switch ($action->action_name) {
                case 'skip':
                    $effects['skip'] = true;
                    break;
                case 'reverse':
                    $effects['reverse'] = true;
                    break;
                case '+2':
                    $effects['draw'] = 2;
                    break;
                case '+4':
                    $effects['draw'] = 4;
                    $effects['wild'] = true;
                    break;
                case 'wild':
                    $effects['wild'] = true;
                    break;
            }
        }
        return $effects;
    }
}
