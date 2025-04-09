<?php

use App\Models\Card;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\GameController;

//Testmethoden

class GameControllerTest {

    public function testDrawStartingHand(){
    $handsOutput = [];
    foreach ($this->players as $player) {
        $handsOutput[$player->id] = $this->hands[$player->id];
    }

    return response()->json([
        'topCard' => $this->topCard,
        'hands' => $handsOutput
    ]);
}

    public function testStartGame(){
        $this->startGame();

        return response()->json([
            'currentPlayer' => $this->currentPlayer,
            'direction' => $this->direction,
            'topCard' => $this->topCard
        ]);
    }

    public function testStorePlayerCards(){

    }

    public function testStartTurn(){

    }

    public function testEndTurn(){
        $this->startGame();

        $this->currentPlayerIndex = 0;
        $this->currentPlayer = $this->players[$this->currentPlayerIndex];

        $nextPlayer = $this->endTurn();

        return response()->json([
            'currentPlayer' => $this->currentPlayer,
            'nextPlayer' => $nextPlayer
        ]);
    }

    public function testNextPlayer(){
        $this->startGame();

        $this->currentPlayerIndex = 0;
        $this->currentPlayer = $this->players[$this->currentPlayerIndex];

        $this->direction = true;
        $nextClockwise = $this->nextPlayer();

        $this->currentPlayerIndex = 0;
        $this->direction = false;
        $nextCounterClockwise = $this->nextPlayer();

        return response()->json([
            'startingPlayer' => $this->players[0],
            'clockwiseNext' => $nextClockwise,
            'counterClockwiseNext' => $nextCounterClockwise
        ]);

    }

    public function testDrawCard(){
        $drawnCards = [];

        for ($i = 0; $i <100; $i++){
            $drawnCards[] = $this->drawCard();
        }
        return response()->json([
            'drawnCard' => $drawnCards
        ]);
    }

    public function testSetDirection(){}

    public function testCheckValidInput(){}

    public function testDrawCardIfNoValidInput(){}

    public function testCheckUnoCall(){}

    public function testApplyPenalty(){}

    public function testCheckWinner(){}

    public function testEndGame(){}

    public function testGetGameState(){}
}
