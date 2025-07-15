<?php

namespace App\Http\Services;

use App\Models\Card;
use App\Models\Action;
use App\Models\Color;
use App\Models\Game;

class ActionService
{
    private array $players;

    public function __construct(array $players = [])
    {
        $this->players = $players;
    }
    public function getNextPlayerId($id, $direction): int
    {
        $testplayer = array_filter($this->players, function ($obj) use ($id) {
            return $obj->id == $id;
        });

        //TODO: Löschen wenn nicht mehr benötigt
        $id = $direction ? $this->players . next($testplayer)->id : $this->players . prev($testplayer)->id;
        return $direction ? $this->players . next($testplayer)->id : $this->players . prev($testplayer)->id;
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
