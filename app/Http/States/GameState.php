<?php

namespace App\Http\States;

use App\Models\Card;
use App\Models\User;

/**
 * GameState
 *
 * Diese Klasse speichert den aktuellen Zustand eines Spiels.
 * Sie enthält Informationen zu Spielerhänden, Spielrichtung, aktuellem Spieler,
 * dem Top-Kartenstatus sowie temporären Spielfeldern wie Uno-Timer oder Spielende.
 * Wird zentral im GameService verwendet.
 */

class GameState
{
    public array $houseRules = [];
    public int $penaltyCount = 0;
    public array $hands = [];
    public array $storedEffects = [];
    public ?Card $topCard = null;
    public array $topCardHistory = [];
    public ?User $currentPlayer = null;
    public int $currentTurn = 0;
    public bool $direction = true;
    public bool $isGameOver = false;
    public bool $hasDrawnCard = false;
    public bool $waitingForUno = false;
    public ?int $unoTimer = null;
    public $players;
    public array $playerOrder = [];
    public array $ranking = [];
}
