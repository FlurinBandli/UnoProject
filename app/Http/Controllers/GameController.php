<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\User;
use Illuminate\Http\Request;

class GameController extends Controller{
    // Eigenschaften des Spiels
    public $players= [];
    public $hands= [];
    public $currentPlayer;
    public $currentPlayerIndex = 0;
    public $currentTurn = 0;
    public $direction= true;  // true = Uhrzeigersinn, false = gegen den Uhrzeigersinn
    public $topCard;
    public $isGameOver = false;

    public function formatCard($card) {

        if (is_array($card)) {
            return $card;
        }

        return [
            'id' => $card->id,
            'image_id' => $card->image_id,
            'color_id' => $card->color_id,
            'actions' => $card->action->pluck('action_name')
        ];
    }

    // Konstruktor, der die Spieler und die oberste Karte initialisiert
    public function __construct() {
        $this->players = User::limit(4)->get();
        $this->drawStartingHand();
        }

    // zufälligen Spieler auswählen, der das Spiel beginnt und die Richtung festlegen
    public function startGame() {
        $this->currentPlayer = $this->players->random();
        $this->direction = true;

        return response()->json([
            'currentPlayer' => $this->currentPlayer,
            'direction' => $this->direction,
            'topCard' => $this->formatCard($this->topCard),
            ]);
        }

    // Speichert alle Karten der Spieler in der Datenbank
    public function storePlayerCards() {
        foreach ($this->players as $player) {
            $cards = collect($this->hands[$player->id]);

            $player->update([
                'hand' => $cards->toJson()
            ]);
        }
    }

    // Wählt den nächsten Spieler aus, der an der Reihe ist und erhöht die Runde um eins
    public function startTurn() {
        $this->currentPlayer = $this->endTurn();
        $this->currentTurn++;
    }

    // Wenn das Spiel vorbei ist, den Gewinner zurückgeben, sonst den nächsten Spieler
    public function endTurn() {
        if ($this->checkWinner()){
            $this->isGameOver = true;
            return $this->endGame();
        }
        else {
            return $this->nextPlayer();
        }
    }

    // Den nächsten Spieler auswählen, durch Modulo-Operator bleibt die Index-Nummer zwischen null und drei
    // Wenn die Richtung Uhrzeigersinn ist, den nächsten Spieler auswählen, sonst den vorherigen
    public function nextPlayer() {
        if ($this->direction){
            $this->currentPlayerIndex = ($this->currentPlayerIndex + 1) % count($this->players);
        } else {
            $this->currentPlayerIndex = ($this->currentPlayerIndex - 1 + count($this->players)) % count($this->players);
        }
        return $this->players[$this->currentPlayerIndex];
    }

    // von allen Karten eine zufällige Karte ziehen
    public function drawCard() {
        $card = Card::with('action')->inRandomOrder()->first();

        return $this->formatCard($card);
    }

    // Überprüft, ob der Spieler an der Reihe ist
    // Wenn ja, eine Karte ziehen und die Hand des Spielers aktualisieren
    // Wenn nicht, eine Fehlermeldung zurückgeben
    public function handleDrawRequest(Request $request) {
        $playerId = $request->input('player_id');

        if($playerId != $this->currentPlayer->id) {
            return response()->json(['error' => 'It is not your turn'], 400);
        }

        $card = $this->drawCard();
        $this->hands[$playerId][] = $card;

        return response()->json([
            'success' => true,
            'drawnCard' => $card,
        ]);
    }


    // solange Karten ziehen, bis es sieben Karten sind
    // Getestet: Gibt 7 Karten und 1 topCard aus. Funktioniert nur bis max 8 Spieler momentan
    public function drawStartingHand() {

        //foreach loop mit formatCard

        $cards = Card::with('action')
        ->inRandomOrder()
        ->take(count($this->players) * 7 + 1)
        ->get();

        foreach ($cards as $index => $card) {
        $cards[$index] = $this->formatCard($card);
    }

        $this->topCard = $cards->pop();

        foreach ($this->players as $player) {
            $this->hands[$player->id] = $cards->pop(7);
        }
    }

    // Wenn Uno reverse gespielt wird, die Richtung ändern
    public function setDirection($card) {
        if ($card->action == 'reverse') {
            $this->direction = !$this->direction;
        }
    }

    // Überprüfen, ob es eine gültige Eingabe gibt
    public function checkValidInput() {
        foreach ($this->hands[$this->currentPlayer->id] as $card) {
            if ($card->action == $this->topCard->action || $card->color_id == $this->topCard->color_id) {
                return true;
            }
        }
        return false;
    }

    // Falls es keine gültige Eingabe gibt, eine Karte ziehen
    public function drawCardIfNoValidInput() {
        if (!$this->checkValidInput()){
            $this->hands[$this->currentPlayer->id][] = $this->drawCard();
        }
    }

    // Überprüfen, ob Spieler genau eine Karte hat
    public function checkUnoCall() {
        return (count($this->hands[$this->currentPlayer->id]) == 1);

    }

    // Wenn Spieler vergisst Uno Button zu klicken, muss er zwei Karten ziehen
    public function applyPenalty() {
        for ($i = 0; $i < 2; $i++) {
            $this->hands[$this->currentPlayer->id][] = $this->drawCard();
        }
    }

    // Überprüfen, ob der Spieler keine Karten mehr hat und gewonnen hat
    public function checkWinner() {
        foreach ($this->players as $player) {
            if (count($this->hands[$player->id]) == 0) {
                $this->isGameOver = true;
                return $player;
            }
        }
        return null;
    }

    // Wenn das Spiel vorbei ist, den Gewinner zurückgeben
    public function endGame() {
        $winner = $this->checkWinner();
        if ($winner) {
            return response()->json(['message' => 'Game Over', 'winner' => $winner]);
        }
    }

    // Anzeigen des Spielstatus
    public function getGameState() {
        return response()->json([
            'players' =>$this->players,
            'currentPlayer' => $this->currentPlayer,
            'direction' => $this->direction,
            'topCard' => $this->formatCard($this->topCard),
            'gameOver' => $this->isGameOver,
        ]);
    }
}
