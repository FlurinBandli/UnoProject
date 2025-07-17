<?php

namespace App\Http\States;

use App\Models\Card;
use App\Models\User;

class GameState
{
    public array $hands = [];
    public array $storedEffects = [];
    public ?Card $topCard = null;
    public ?User $currentPlayer = null;
    public int $currentTurn = 0;
    public bool $direction = true;
    public bool $isGameOver = false;
    public bool $hasDrawnCard = false;
    public bool $waitingForUno = false;
    public ?int $unoTimer = null;
    public $players;
    public array $ranking = [];
}
