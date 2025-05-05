<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\User;
use Illuminate\Http\Request;

class GameTestController extends GameController {

    public function testDrawStartingHand(){
    $handsOutput = [];
    foreach ($this->players as $player) {
        $formattedCards = [];
        foreach ($this->hands[$player->id] as $card) {
            $formattedCards[] = $this->formatCard($card);
        }
        $handsOutput[$player->id] = $formattedCards;
    }

    return response()->json([
        'topCard' => $this->formatCard($this->topCard),
        'hands' => $handsOutput
        ]);
    }

    public function testStartGame(){
        $this->startGame();

        return response()->json([
            'currentPlayer' => $this->currentPlayer,
            'direction' => $this->direction,
            'topCard' => $this->formatCard($this->topCard),
        ]);
    }

    public function testStorePlayerCards(){
        $this->drawStartingHand();
        $player = $this->players[0];
        $cards = [$this->drawCard(), $this->drawCard()];
        $this->hands[$player->id] = $cards;

        return response()->json([
            'player' => $player,
            'cards' => $this->hands[$player->id]
        ]);
    }

    public function testStartTurn(){
        $this->startGame();
        $this->startTurn();

        return response()->json([
            'currentPlayer' => $this->currentPlayer,
            'currentTurn' => $this->currentTurn,
            'direction' => $this->direction,
            'topCard' => $this->formatCard($this->topCard),
        ]);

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

    public function testSetDirection(){
        $card = (object)['action' => 'reverse'];
        $this->direction = false;
        $this->setDirection($card);

        return response()->json([
            'direction' => $this->direction
        ]);
    }

    public function testCheckValidInput(){
        $this->drawStartingHand();
        $this->currentPlayer = $this->players[0];
        $result = $this->checkValidInput();

        return response()->json([
            'validInput' => $result
        ]);
    }

    public function testDrawCardIfNoValidInput(){
        $this->drawStartingHand();
        $this->currentPlayer = $this->players[0];

        $this->hands[$this->currentPlayer->id] = [];

        $before = count($this->hands[$this->currentPlayer->id]);
        $this->drawCardIfNoValidInput();
        $after = count($this->hands[$this->currentPlayer->id]);
        return response()->json([
            'before' => $before,
            'after' => $after,
            'drawnCard' => $after - $before,
        ]);
    }

    public function testCheckUnoCall(){
        $this->drawStartingHand();
        $this->currentPlayer = $this->players[0];
        $this->hands[$this->currentPlayer->id] = [$this->drawCard()];

        return response()->json([
            'unoCall' => $this->checkUnoCall()
        ]);
    }

    public function testApplyPenalty(){
        $this->drawStartingHand();
        $this->currentPlayer = $this->players[0];
        $before = count($this->hands[$this->currentPlayer->id]);
        $this->applyPenalty();
        $after = count($this->hands[$this->currentPlayer->id]);

        return response()->json([
            'before' => $before,
            'after' => $after,
            'penaltyCards' => $after - $before,
        ]);
    }

    public function testCheckWinner(){
        $this->drawStartingHand();
        $this->hands[$this->players[0]->id] = [];
        $winner = $this->checkWinner();

        return response()->json([
            'winner' => $winner
        ]);
    }

    public function testEndGame(){
        $this->drawStartingHand();
        $this->hands[$this->players[0]->id] = [];

        return $this->endGame();
    }

    public function testGetGameState(){
        return $this->getGameState();

    }
}
