<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\User;
use App\Models\GameSession;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    // Eigenschaften des Spiels
    public $players;
    public $hands = [];
    public $currentPlayer;
    public $currentTurn = 0;
    public $direction = true; // true = Uhrzeigersinn, false = Gegenuhrzeigersinn
    public $topCard;
    public $isGameOver = false;
    public $hasDrawnCard = false;
    public $waitingForUno = false;
    public $unoTimer = null;

    //Helferfunktion, um die Karten zu formatieren
    public function formatCard($card)
    {
        return [
            'id' => $card->id,
            'image_id' => $card->image_id,
            'color_id' => $card->color_id,
            'actions' => $card->action->pluck('action_name')
        ];
    }

    // Helferfunktion, um eine zufällige Karte zu ziehen
    public function drawRandomCard()
    {
        return Card::with('action')->inRandomOrder()->first();
    }

    // Lädt den aktuellen Spielstand aus der Datenbank
    public function loadGameState($gameSessionId)
    {
        $gameSession = GameSession::findOrFail($gameSessionId);
        $state = $gameSession->state;

        $this->direction = $gameSession->direction;
        $this->currentTurn = $gameSession->current_turn;
        $this->currentPlayer = User::find($gameSession->current_player_id);

        $this->hands = [];
        foreach ($state['hands'] as $playerId => $cards) {
            $this->hands[$playerId] = collect($cards)->map(function ($cardData) {
                return Card::with('action')->find($cardData['id']);
            })->filter();
        }
        $this->players = collect($state['players'])->map(function ($p) {
            $user = new User((array) $p);
            $user->id = $p['id'] ?? null;
            return $user;
        });
        $this->topCard = Card::with('action')->find($state['topCard']['id'] ?? null);
        $this->hasDrawnCard = $state['hasDrawnCard'] ?? false;
        $this->waitingForUno = $state['waitingForUno'] ?? false;
        $this->unoTimer = $state['unoTimer'] ?? null;
    }

    // Startet ein neues Spiel, erstellt in der Datenbank einen neuen Spielstand und zieht die Startkarten
    public function startGame()
    {
        // Dummy-Daten für Host und Spiel
        $host = User::first();

        $game = Game::create([
            'game_code' => rand(100000, 999999),
            'host_id' => $host->id,
            'name' => 'Testspiel',
            'max_players' => 4,
        ]);

        // Lädt die Spieler und initialisiert das Spiel
        $this->players = User::limit(4)->get();
        $this->drawStartingHand();
        $this->currentPlayer = $this->players->random();
        $this->currentTurn = 0;
        $this->direction = true;

        $state = [
            'players' => $this->players->map(fn($p) => $p->only(['id', 'name']))->toArray(),
            'hands' => collect($this->hands)->map(
                fn($cards) =>
                $cards->map(fn($card) => $this->formatCard($card))->toArray()
            )->toArray(),
            'topCard' => $this->formatCard($this->topCard),
            'hasDrawnCard' => $this->hasDrawnCard,
        ];

        // Erstellt eine neue Spielsession in der Datenbank
        $gameSession = GameSession::create([
            'game_id' => $game->id,
            'current_player_id' => $this->currentPlayer->id,
            'direction' => $this->direction,
            'current_turn' => $this->currentTurn,
            'state' => $state,
        ]);

        return response()->json([
            'message' => 'Neues Spiel gestartet',
            'gameSessionId' => $gameSession->id,
            'players' => $state['players'],
            'currentPlayer' => $this->currentPlayer,
            'direction' => $this->direction,
            'topCard' => $state['topCard'],
            'hands' => $state['hands'],
            'currentTurn' => $this->currentTurn,
        ]);
    }

    // Wenn das Spiel vorbei ist, den Gewinner zurückgeben, sonst den nächsten Spieler
    public function advanceTurn(Request $request)
    {
        $gameSessionId = $request->input('game_session_id');
        $this->loadGameState($gameSessionId);

        if (!$this->hasDrawnCard && !$this->waitingForUno) {
            return response()->json([
                'error' => 'Du musst zuerst eine Karte ziehen',
            ], 200);
        }

        $this->nextPlayer();
        $this->hasDrawnCard = false;
        $this->saveGameState($gameSessionId);

        return response()->json([
            'currentPlayer' => $this->currentPlayer,
        ]);
    }

    // Wechselt abhängig von der Richtung zum nächsten Spieler
    // Wenn der aktuelle Spieler keine Karten mehr hat, wird der nächste Spieler übersprungen
    public function nextPlayer()
    {
        $this->currentTurn++;

        $playerIds = $this->players->pluck('id')->values();
        $playerCount = $playerIds->count();
        $currentIndex = $playerIds->search($this->currentPlayer->id);

        do {
            if ($this->direction) {
                $currentIndex = ($currentIndex + 1) % $playerCount;
            } else {
                $currentIndex = ($currentIndex - 1 + $playerCount) % $playerCount;
            }

            $nextPlayerId = $playerIds[$currentIndex];
        } while (count($this->hands[$nextPlayerId]) === 0);

        $this->currentPlayer = $this->players->firstWhere('id', $nextPlayerId);
    }

    // Überprüft, ob der Spieler an der Reihe ist
    // Wenn ja, eine Karte ziehen und die Hand des Spielers aktualisieren
    // Wenn nicht, eine Fehlermeldung zurückgeben
    public function drawCard(Request $request)
    {
        $gameSessionId = $request->input('game_session_id');
        $this->loadGameState($gameSessionId);

        $playerId = $request->input('player_id');
        if ($playerId != $this->currentPlayer->id) {
            return response()->json(['error' => 'Du bist nicht am Zug'], 200);
        }

        if ($this->hasDrawnCard) {
            return response()->json(['error' => 'Du hast bereits eine Karte gezogen'], 200);
        }

        $card = $this->drawRandomCard();
        $this->hands[$playerId][] = $card;
        $this->hasDrawnCard = true;

        $cardPlayable = $this->isCardPlayable($card);

        $this->saveGameState($gameSessionId);

        return response()->json([
            'success' => true,
            'drawnCard' => $this->formatCard($card),
            'cardPlayable' => $cardPlayable,
            'currentPlayer' => $this->currentPlayer,
            'hands' => collect($this->hands)->map(
                fn($cards) =>
                $cards->map(fn($card) => $this->formatCard($card))->toArray()
            )->toArray(),
            'hasDrawnCard' => $this->hasDrawnCard,
        ]);
    }

    // Solange Karten ziehen, bis es sieben Karten sind pro Spieler und eine topCard
    public function drawStartingHand()
    {
        $playerCards = Card::with('action')->inRandomOrder()->take(count($this->players) * 7 + 1)->get();
        $this->topCard = $playerCards->pop();

        foreach ($this->players as $player) {
            $cards = $playerCards->pop(7);
            $this->hands[$player->id] = $cards;
        }
    }

    // Überprüfen, ob es eine gültige Eingabe gibt
    public function checkValidInput()
    {
        foreach ($this->hands[$this->currentPlayer->id] as $card) {
            if ($this->isCardPlayable($card)) {
                return true;
            }
        }
        return false;
    }

    // Überprüfen, ob eine Karte spielbar ist
    public function isCardPlayable($card)
    {
        $cardActions = $card->action->pluck('action_name')->toArray();
        $topCardActions = $this->topCard->action->pluck('action_name')->toArray();

        return $card->id === $this->topCard->id ||
            $card->color_id === $this->topCard->color_id ||
            array_intersect($cardActions, $topCardActions) ||
            in_array('wild', $cardActions);
    }

    // Spieler ruft Uno, wenn er nur noch eine Karte hat
    // Wenn der Timer abgelaufen ist, zieht der Spieler zwei Karten
    // und der nächste Spieler ist an der Reihe
    public function callUno(Request $request)
    {
        $gameSessionId = $request->input('game_session_id');
        $playerId = $request->input('player_id');
        $this->loadGameState($gameSessionId);

        $missedTimer = time() - $this->unoTimer > 10;
        if ($missedTimer) {
            for ($i = 0; $i < 2; $i++) {
                $card = $this->drawRandomCard();
                $this->hands[$playerId][] = $card;
            }
        }

        $this->hasDrawnCard = false;
        $this->waitingForUno = false;
        $this->unoTimer = null;
        $this->nextPlayer();
        $this->saveGameState($gameSessionId);

        return response()->json([
            'message' => $missedTimer ? 'Uno vergessen, zwei Karten gezogen' : 'Uno aufgerufen',
            'currentPlayer' => $this->currentPlayer,
            'hands' => collect($this->hands)->map(
                fn($cards) =>
                collect($cards)->map(fn($card) => $this->formatCard($card))->toArray()
            )->toArray(),
        ]);
    }

    // Überprüfen, ob der Spieler keine Karten mehr hat und gewonnen hat
    public function checkWinner()
    {
        $playersWithCards = collect($this->hands)->filter(function ($hand) {
            return count($hand) > 0;
        });
        if ($playersWithCards->count() === 1) {
            $this->isGameOver = true;
            return $playersWithCards->keys()->first();
        }
        return null;
    }

    // Wenn das Spiel vorbei ist, den Gewinner zurückgeben
    public function endGame()
    {
        $winner = $this->checkWinner();

        if ($this->isGameOver && $winner) {
            return response()->json([
                'message' => 'Spiel beendet',
            ]);
        }
    }

    // Speichert den aktuellen Spielstand in der Datenbank
    public function saveGameState($gameSessionId)
    {
        $gameSession = GameSession::findOrFail($gameSessionId);

        $gameSession->update([
            'current_player_id' => $this->currentPlayer->id,
            'direction' => $this->direction,
            'current_turn' => $this->currentTurn,
            'state' => [
                'players' => collect($this->players)->map(fn($p) => $p->only(['id', 'name']))->toArray(),
                'hands' => collect($this->hands)->map(
                    fn($cards) =>
                    $cards->map(fn($card) => $this->formatCard($card))->toArray()
                )->toArray(),
                'topCard' => $this->formatCard($this->topCard),
                'hasDrawnCard' => $this->hasDrawnCard,
                'waitingForUno' => $this->waitingForUno,
                'unoTimer' => $this->unoTimer,
            ]
        ]);
    }

    // Spieler spielt eine Karte
    public function playCard(Request $request)
    {
        $gameSessionId = $request->input('game_session_id');
        $this->loadGameState($gameSessionId);

        $playerId = $request->input('player_id');
        $cardId = $request->input('card_id');

        // Spieler darf nur eigene Karten spielen
        if ($playerId != $this->currentPlayer->id) {
            return response()->json(['error' => 'Du bist nicht am Zug'], 200);
        }

        // Hole aktuelle Kartenhand
        $hand = $this->hands[$playerId] ?? collect();

        // Spieler spielt Karte
        $playedCard = $hand->firstWhere('id', $cardId);

        if (!$playedCard) {
            return response()->json(['error' => 'Karte nicht in der Hand gefunden'], 200);
        }

        if (!$this->isCardPlayable($playedCard)) {
            return response()->json(['error' => 'Ungültiger Zug. Diese Karte ist nicht spielbar'], 200);
        }

        // Update Spielfeld
        $this->hands[$playerId] = $hand->reject(fn($card) => $card->id == $cardId)->values();
        $this->topCard = $playedCard;
        if (count($this->hands[$this->currentPlayer->id]) === 1) {
            $this->waitingForUno = true;
            $this->unoTimer = time();
            $this->saveGameState($gameSessionId);
            return response()->json([
                'message' => 'Du musst Uno button klicken',
                'unoCallRequired' => true,
                'currentPlayer' => $this->currentPlayer,
                'playedCard' => $this->formatCard($playedCard),
                'hands' => collect($this->hands)->map(
                    fn($cards) =>
                    collect($cards)->map(fn($card) => $this->formatCard($card))->toArray()
                )->toArray(),
            ]);
        }

        $this->nextPlayer();
        $this->hasDrawnCard = false;
        $this->saveGameState($gameSessionId); // wichtig: Zustand speichern
        if ($this->checkWinner()) {
            return response()->json([
                'message' => 'Spiel beendet',
                'isGameOver' => $this->isGameOver,
                'hands' => collect($this->hands)->map(
                    fn($cards) =>
                    collect($cards)->map(fn($card) => $this->formatCard($card))->toArray()
                )->toArray(),
            ]);
        }

        return response()->json([
            'success' => true,
            'playedCard' => $this->formatCard($playedCard),
            'currentPlayer' => $this->currentPlayer,
            'hands' => collect($this->hands)->map(
                fn($cards) =>
                collect($cards)->map(fn($card) => $this->formatCard($card))->toArray()
            )->toArray(),
        ]);
    }
}
