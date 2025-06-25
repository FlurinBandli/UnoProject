<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\User;
use App\Models\GameSession;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
class GameController extends Controller
{
    // Eigenschaften des Spiels
    public $players= [];
    public $hands= [];
    public $currentPlayer;
    public $currentPlayerIndex = 0;
    public $currentTurn = 0;
    public $direction= true;  // true = Uhrzeigersinn, false = Gegenuhrzeigersinn
    public $topCard;
    public $isGameOver = false;

    public function formatCard($card)
    {
        return [
            'id' => $card->id,
            'image_id' => $card->image_id,
            'color_id' => $card->color_id,
            'actions' => $card->action->pluck('action_name')
        ];
    }

    // Konstruktor, der die Spieler und die oberste Karte initialisiert
    public function __construct()
    {
        Log::info(' Session ID at the start of constructor: ' . session()->getId());
    }

    public function loadGameState($gameSessionId)
    {
        $gameSession = GameSession::findOrFail($gameSessionId);
        $state = $gameSession->state;

        $this->direction = $gameSession->direction;
        $this->currentTurn = $gameSession->current_turn;
        $this->currentPlayer = User::find($gameSession->current_player_id);

        $this->hands = [];
        foreach ($state['hands'] as $playerId => $cards) {
            $this->hands[$playerId] = collect($cards)->map(function ($card) {
                return new Card((array) $card);
            });
        }
        $this->players = collect($state['players'])->map(function ($p) {
            $user = new User((array) $p);
            $user->id = $p['id'] ?? null;
            return $user;
        });
        $this->topCard = new Card((array) ($state['topCard'] ?? []));
    }

    public function startGame(Request $request)
    {
        // Dummy-Daten für Host und Spiel
        $host = User::first();

        $game = Game::create([
            'game_code' => rand(100000, 999999),
            'host_id' => $host->id,
            'name' => 'Testspiel',
            'max_players' => 4,
        ]);

        $this->players = User::limit(4)->get();
        $this->drawStartingHand();
        $this->currentPlayer = $this->players->random();
        $this->currentTurn = 0;
        $this->direction = true;

        $state = [
            'players' => $this->players->map(fn($p) => $p->only(['id', 'name']))->toArray(),
            'hands' => $this->hands,
            'topCard' => $this->topCard,
        ];

        $gameSession = GameSession::create([
            'game_id' => $game->id,
            'current_player_id' => $this->currentPlayer->id,
            'direction' => $this->direction,
            'current_turn' => $this->currentTurn,
            'state' => $state,
        ]);
        Log::info('Game session created', [
            'game_session_id' => $gameSession->id,
            'current_player' => $this->currentPlayer,
            'direction' => $this->direction,
            'state' => $state,
        ]);
        return response()->json([
            'message' => 'Neues Spiel gestartet',
            'gameSessionId' => $gameSession->id,
            'players' =>$this->players,
            'currentPlayer' => $this->currentPlayer,
            'direction' => $this->direction,
            'topCard' => $this->formatCard($this->topCard),
            'hand' => ($this->hands[$this->currentPlayer->id] ?? collect())->map(fn($card) => $this->formatCard($card))->values(),
        ]);
    }

    // Speichert alle Karten der Spieler in der Datenbank
    public function storePlayerCards()
    {
        $this->loadGameState($gameSessionId);

        foreach ($this->players as $player) {
            $cards = array_map(fn($card) => $this->formatCard($card), $this->hands[$player->id]);

            $player->update([
                'hand' => json_encode ($this->hands[$player->id])
            ]);
        }
    }

    // Wählt den nächsten Spieler aus, der an der Reihe ist und erhöht die Runde um eins
    public function startTurn()
    {
        $this->loadGameState($gameSessionId);

        $this->currentPlayer = $this->endTurn();
        $this->currentTurn++;
    }

    // Wenn das Spiel vorbei ist, den Gewinner zurückgeben, sonst den nächsten Spieler
    public function endTurn()
    {
        $this->loadGameState($gameSessionId);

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
    public function nextPlayer()
    {
        $this->loadGameState($gameSessionId);

        if ($this->direction){
            $this->currentPlayerIndex = ($this->currentPlayerIndex + 1) % count($this->players);
        } else {
            $this->currentPlayerIndex = ($this->currentPlayerIndex - 1 + count($this->players)) % count($this->players);
        }
        return $this->players[$this->currentPlayerIndex];
    }

    // von allen Karten eine zufällige Karte ziehen
    public function drawCard()
    {
        $card = Card::with('action')->inRandomOrder()->first();

        return $this->formatCard($card);
    }

    // Überprüft, ob der Spieler an der Reihe ist
    // Wenn ja, eine Karte ziehen und die Hand des Spielers aktualisieren
    // Wenn nicht, eine Fehlermeldung zurückgeben
    public function handleDrawRequest(Request $request)
    {
        $gameSessionId = $request->input('game_session_id');
        $this->loadGameState($gameSessionId);
        // TODO remove after testing
        Log::info('Draw request', [
        'raw_body' => $request->getContent(),
        'all_input' => $request->all(),
        'player_id' => $request->json('player_id'),
        'input_player_id' => $request->input('player_id'),
        'current_player_id' => $this->currentPlayer->id,
        ]);

        $playerId = $request->input('player_id');
        if($playerId != $this->currentPlayer->id) {
            return response()->json(['error' => 'It is not your turn'], 400);
        }

        Log::info('Draw request received', [
        'gameSessionId' => $request->input('gameSessionId'),
        'player_id' => $request->input('player_id'),
]);
        Log::info('Hand before draw', [
            'hand' => $this->hands[$playerId],
        ]);

        $card = $this->drawCard();
        $this->hands[$playerId][] = $card;

        $this->saveGameState($gameSessionId);
        // TODO remove after testing
        Log::info('Hand after draw', [
        'hand' => $this->hands[$playerId]
        ]);

        return response()->json([
            'success' => true,
            'drawnCard' => $card,
        ]);
    }

    // solange Karten ziehen, bis es sieben Karten sind
    // Getestet: Gibt 7 Karten und 1 topCard aus. Funktioniert nur bis max 8 Spieler momentan
    public function drawStartingHand()
    {
        $playerCards = Card::with('action')->inRandomOrder()->take(count($this->players) * 7 + 1)->get();
        $this->topCard = $playerCards->pop();

        foreach ($this->players as $player) {
            $cards = $playerCards->pop(7);
            $this->hands[$player->id] = $cards;
        }
    }

    // Wenn Uno reverse gespielt wird, die Richtung ändern
    public function setDirection($card)
    {
        if ($card->action == 'reverse') {
            $this->direction = !$this->direction;
        }
    }

    // Überprüfen, ob es eine gültige Eingabe gibt
    public function checkValidInput()
    {
        $this->loadGameState($gameSessionId);

        foreach ($this->hands[$this->currentPlayer->id] as $card) {
            if ($card->action == $this->topCard->action || $card->color_id == $this->topCard->color_id) {
                return true;
            }
        }
        return false;
    }

    // Falls es keine gültige Eingabe gibt, eine Karte ziehen
    public function drawCardIfNoValidInput()
    {
        $this->loadGameState($gameSessionId);

        if (!$this->checkValidInput()){
            $this->hands[$this->currentPlayer->id][] = $this->drawCard();
        }
    }

    // Überprüfen, ob Spieler genau eine Karte hat
    public function checkUnoCall()
    {
        $this->loadGameState($gameSessionId);

        return (count($this->hands[$this->currentPlayer->id]) == 1);
    }

    // Wenn Spieler vergisst Uno Button zu klicken, muss er zwei Karten ziehen
    public function applyPenalty()
    {
        $this->loadGameState($gameSessionId);

        for ($i = 0; $i < 2; $i++) {
            $this->hands[$this->currentPlayer->id][] = $this->drawCard();
        }
    }

    // Überprüfen, ob der Spieler keine Karten mehr hat und gewonnen hat
    public function checkWinner()
    {
        $this->loadGameState($gameSessionId);

        foreach ($this->players as $player) {
            if (count($this->hands[$player->id]) == 0) {
                $this->isGameOver = true;
                return $player;
            }
        }
        return null;
    }

    // Wenn das Spiel vorbei ist, den Gewinner zurückgeben
    public function endGame()
    {
        $this->loadGameState($gameSessionId);

        $winner = $this->checkWinner();
        if ($winner) {
            return response()->json(['message' => 'Game Over', 'winner' => $winner]);
        }
    }

    // Anzeigen des Spielstatus
    public function getGameState()
    {
        $gameSessionId = request()->input('game_session_id');
        $this->loadGameState($gameSessionId);

        return response()->json([
            'players' =>$this->players,
            'currentPlayer' => $this->currentPlayer,
            'direction' => $this->direction,
            'topCard' => $this->formatCard($this->topCard),
            'gameOver' => $this->isGameOver,
            'hand' => ($this->hands[$this->currentPlayer->id] ?? collect())->map(fn($card) => $this->formatCard($card))->values(),
        ]);
    }

    public function saveGameState($gameSessionId)
    {
        $gameSession = GameSession::findOrFail($gameSessionId);

        $gameSession->update([
            'current_player_id' => $this->currentPlayer->id,
            'direction' => $this->direction,
            'current_turn' => $this->currentTurn,
            'state' => [
                'players' => collect($this->players)->map(fn($p) => $p->only(['id', 'name']))->toArray(),
                'hands' => $this->hands,
                'topCard' => $this->formatCard($this->topCard),
            ]
        ]);
    }

    public function playCard(Request $request)
    {
        $gameSessionId = $request->input('game_session_id');
        $this->loadGameState($gameSessionId);

        $playerId = $request->input('player_id');
        $cardId = $request->input('card_id');

        // Spieler darf nur eigene Karten spielen
        if ($playerId != $this->currentPlayer->id) {
            return response()->json(['error' => 'It is not your turn'], 400);
        }

        // Hole aktuelle Kartenhand
        $hand = $this->hands[$playerId] ?? collect();

        // TODO remove after testing
        Log::info('Play request', [
            'player_id_from_request' => $request->input('player_id'),
            'current_player_id' => $this->currentPlayer->id,
        ]);
        Log::info('Hand before play', [
            'hand' => $hand,
        ]);

        // Spieler spielt Karte
        $playedCard = $hand->firstWhere('id', $cardId);
        if (!$playedCard) {
            return response()->json(['error' => 'Card not found in hand'], 404);
        }

        // Update Spielfeld
        $this->hands[$playerId] = $hand->reject(fn($card) => $card->id == $cardId)->values();
        $this->topCard = $playedCard;
        $this->startTurn();
        $this->saveGameState($gameSessionId); // wichtig: Zustand speichern

        return response()->json([
            'success' => true,
            'playedCard' => $this->formatCard($playedCard),
            'newTopCard' => $this->formatCard($this->topCard),
        ]);
        Log::info('Hand after play', [
            'hand' =>$hand,
        ]);
    }
}
