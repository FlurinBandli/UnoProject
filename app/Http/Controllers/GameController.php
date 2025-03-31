<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\User;
use Illuminate\Http\Request;

class GameController extends Controller{
    public $players= [];
    public $hands= [];
    public $currentPlayer;
    public $currentPlayerIndex = 0;
    public $currentTurn= 0;
    public $direction= true;  // true = clockwise, false = counter-clockwise
    public $topCard;
    public $currentPenalty = 0;
    public $isGameOver = false;



    public function __construct(){
        $this->players = User::limit(4)->get();
        $this->topCard = $this->drawCard();
        foreach($this->players as $player) {
        $this->hands[$player->id] = $this->drawStartingHand();
        }

    }

    public function drawCard(){
        return Card::inRandomOrder()->first();
    }

    public function drawStartingHand() {
        $hand = [];
        for ($i=0; $i<7; $i++) {
            $hand[] = $this->drawCard();
        }
        return $hand;
    }

    public function startGame() {
        $startPlayer = array_rand($this->players);
        $this->currentPlayer = $this->players[$startPlayer];
        $this->direction = true;

        return response()->json(['currentPlayer' => $this->currentPlayer, 'direction' => $this->direction, 'topCard' => $this->topCard]);
    }

    public function startTurn(){
        $this->currentPlayer = $this->endTurn();
        $this->currentTurn++;
    }

    public function dealCards(){
        foreach ($this->players as $player) {
            $player->hand = $this->hands[$player->id];
        }
    }
    public function setDirection($card){
        if ($card->action == 'reverse') {
            $this->direction = !$this->direction;
        }
    }

    public function checkValidInput(){
        foreach ($this->hands[$this->currentPlayer->id] as $card) {
            if ($card->action == $this->topCard->action) {
                return true;
            }
            else {
                return false;
            }
        }
    }

    public function drawCardIfNoValidInput(){
        if (!$this->checkValidInput()){
            $this->hands[$this->currentPlayer->id][] = $this->drawCard();
        }
    }

    public function checkUnoCall(){
        return (count($this->hands[$this->currentPlayer->id]) == 1);

    }

    public function applyPenalty(){
        for ($i = 0; $i < 2; $i++) {
            $this->hands[$this->currentPlayer->id] [] = $this->drawCard();
        }
    }

    public function checkWinner(){
        foreach ($this->players as $player) {
            if (count($this->hands[$player->id]) == 0) {
                $this->isGameOver = true;
                return $player;
            }
        }
        return null;
    }

    public function getGameState(){
        return response()->json([
            'players' =>$this->players,
            'currentPlayer' => $this->currentPlayer,
            'direction' => $this->direction,
            'topCard' => $this->topCard,
            'gameOver' => $this->isGameOver,
        ]);
    }

    public function endTurn(){
        if ($this->checkWinner()){
            $this->isGameOver = true;
            return $this->endGame();
        }
        else {
            return $this->nextPlayer();
        }
    }

    public function nextPlayer(){
        if ($this->direction){
            $this->currentPlayerIndex = ($this->currentPlayerIndex + 1) % count($this->players);
        } else {
            $this->currentPlayerIndex = ($this->currentPlayerIndex - 1 + count($this->players)) % count($this->players);
        }
        return $this->players[$this->currentPlayerIndex];
    }

    public function applyHouseRules($rules){
        foreach ($rules as $rule){
            // input game rules
        }
    }

    public function endGame(){
        $winner = $this->checkWinner();
        if ($winner) {
            return response()->json(['message' => 'Game Over', 'winner' => $winner]);
        }
    }

}
