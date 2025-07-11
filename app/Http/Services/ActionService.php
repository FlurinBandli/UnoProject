<?php
/*
namespace App\Http\Services;

use App\Models\Card;
use App\Models\Action;
use App\Models\Color;

class ActionService
{
    protected GameService $game;

    public function __construct()
    {
        $this->game = new GameService();
    }

    public function handleActions(Card $card)
    {
        foreach ($card->actions as $action) {
            match ($action->action_name) {
                'skip' => $this->applySkip(),
                'reverse' => $this->applyReverse(),
                '+2' => $this->applyPlusTwo(),
                '+4' => $this->applyPlusFour(),
                'wild' => $this->applyWild(),
                default => null,
            };
        }
    }

    public function applySkip()
    {
        $this->game->nextPlayer();
        $this->game->nextPlayer();
    }
}
