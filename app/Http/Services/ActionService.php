<?php

namespace App\Http\Services;

use App\Models\Card;
use App\Models\Action;
use App\Models\Color;
use App\Models\Game;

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


    public function handleActions(Card $card, int $id, bool $direction)
    {
        foreach ($card->action as $action) {
            switch ($action->action_name) {
                case 'skip':
                    $this->applySkip($id, $direction);
                    break;
                case 'reverse':
                    $this->applyReverse();
                    break;
                case '+2':
                    $this->applyPlusTwo();
                    break;
                case '+4':
                    $this->applyPlusFour();
                    break;
                case 'wild':
                    $this->applyWild();
                    break;
                default:
                    break;
            }
        }
    }

    public function applySkip($id, $direction)
    {
        return $this->getNextPlayerId($id, $direction);
    }

    public function applyReverse()
    {
        // $game->state->direction = !$game->state->direction;
    }

    public function applyPlusTwo()
    {
        // $game->drawMultipleCards($game->getNextPlayerId(), 2);
    }

    public function applyPlusFour()
    {
        // $game->drawMultipleCards($game->getNextPlayerId(), 4);
    }

    public function applyWild() {}

    public function chooseColor() {}
}
