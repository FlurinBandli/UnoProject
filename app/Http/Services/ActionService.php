<?php

namespace App\Http\Services;

use App\Models\Card;
use App\Models\Action;
use App\Models\Color;
use App\Http\Services\GameService;

class ActionService
{

    public  GameService $game;

    public function __construct()
    {
        $this->game = new GameService();
    }

    public function handleActions(Card $card)
    {
        foreach ($card->action as $action) {
            switch ($action->action_name) {
                case 'skip':
                    $this->applySkip();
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

    public function applySkip()
    {
        $this->game->nextPlayer();
    }

    public function applyReverse()
    {
        $this->game->state->direction = !$this->game->state->direction;
    }

    public function applyPlusTwo()
    {
        $this->game->drawMultipleCards($this->game->getNextPlayerId(), 2);
    }

    public function applyPlusFour()
    {
        $this->game->drawMultipleCards($this->game->getNextPlayerId(), 4);
    }

    public function applyWild() {}

    public function chooseColor(int $colorId) {}
}
