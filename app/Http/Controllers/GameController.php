<?php

namespace App\Http\Controllers;

use App\Models\Card;

class GameController extends Controller{
    // filled with dummies for testing
    public $players= ['player1', 'player2', 'player3', 'player4'];
    public $currentPlayer;
    public $currentTurn= 0;
    // true = clockwise, false = counter-clockwise
    public $direction= true;
    public $topCard;
    public $currentPenalty = 0;
    public $isGameOver = false;


    public function drawCard(){
        return Card::inRandomOrder()->first();
    }

    public function startGame() {
        $startPlayer = array_rand($this->players);
        $this->currentPlayer = $this->players[$startPlayer];
        $this->direction = true;

        return response()->json(['currentPlayer' => $this->currentPlayer, 'direction' => $this->direction]);
    }

    public function startTurn(){
        $this->currentPlayer = $this->nextPlayer();
        $this->currentTurn++;
    }

    public function dealCards(){}

    public function checkValidInput(){}

    public function drawCardIfNoValidInput(){}

    public function setDirection(){}

    public function checkUnoCall(){}

    public function applyPenalty(){}

    public function checkWinner(){}

    public function getGameState(){}

    public function endTurn(){}

    public function nextPlayer(){}

    public function applyHouseRules(){}

    public function endGame(){}

}
