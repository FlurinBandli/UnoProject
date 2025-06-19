<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\User;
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
    public $cardStack = [];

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
    public function initGameFromSession()
    {
        if (session()->has('game')) {
            $game = session('game');
            Log::info(message: 'Continuing with old session' . 'Session ID: ' . session()->getId());

            $this->players = collect($game['players'])->map(function ($p) {
                $user = new User((array) $p);
                $user->id = $p['id'] ?? null; // <-- explizit setzen
                return $user;
            });
            $this->hands = $game['hands'];
            // TODO check if currentPlayer is set properly
            $this->currentPlayer = new User((array) $game['currentPlayer']);
            $this->currentPlayer->id = $game['currentPlayer']['id'] ?? null;
            $this->currentPlayerIndex = $game['currentPlayerIndex'];
            $this->currentTurn = $game['currentTurn'];
            $this->direction = $game['direction'];
            $this->topCard = new Card((array)$game['topCard']);
            $this->isGameOver = $game['isGameOver'];
            $this->cardStack = $game['cardStack'];

        } else {
            Log::info('New session started' . 'Session ID: ' . session()->getId());
            $this->players = User::limit(4)->get();
            $this->drawStartingHand();
            $this->currentPlayer = $this->players->random();
            $this->saveGame();
        }
         Log::info('Session saved', session()->get('game'));
    }

    // zufälligen Spieler auswählen, der das Spiel beginnt und die Richtung festlegen
    public function startGame()
    {
        $this->initGameFromSession();

        return response()->json([
            'currentPlayer' => $this->currentPlayer->toArray(),
            'direction' => $this->direction,
            'topCard' => $this->formatCard($this->topCard),
            ]);
    }

    // Speichert alle Karten der Spieler in der Datenbank
    public function storePlayerCards()
    {
        $this->initGameFromSession();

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
        $this->initGameFromSession();

        $this->currentPlayer = $this->endTurn();
        $this->currentTurn++;
    }

    // Wenn das Spiel vorbei ist, den Gewinner zurückgeben, sonst den nächsten Spieler
    public function endTurn()
    {
        $this->initGameFromSession();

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
        $this->initGameFromSession();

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
        $this->initGameFromSession();
        // TODO remove after testing
       Log::info('Draw request', [
        'raw_body' => $request->getContent(),
        'all_input' => $request->all(),
        'player_id' => $request->json('player_id'),
        'input_player_id' => $request->input('player_id'),
        'current_player_id' => $this->currentPlayer->id,
]);

        $playerId = $request->input('player_id');
        $test = $request->getContent();
        if($playerId != $this->currentPlayer->id) {
            return response()->json(['error' => 'It is not your turn'], 400);
        }
        Log::info('Hand before draw', [
            'hand' => $this->hands[$playerId],
        ]);

        $card = $this->drawCard();
        $this->hands[$playerId][] = $card;

        $this->saveGame();
        // TODO remove after testing
        Log::info('Hand after draw', [
        'hand' => $this->hands[$playerId]
        ]);
        Log::info('Session saved', session()->get('game'));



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
            $player= New PlayerController($cards);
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
        $this->initGameFromSession();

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
        $this->initGameFromSession();

        if (!$this->checkValidInput()){
            $this->hands[$this->currentPlayer->id][] = $this->drawCard();
        }
    }

    // Überprüfen, ob Spieler genau eine Karte hat
    public function checkUnoCall()
    {
        $this->initGameFromSession();

        return (count($this->hands[$this->currentPlayer->id]) == 1);
    }

    // Wenn Spieler vergisst Uno Button zu klicken, muss er zwei Karten ziehen
    public function applyPenalty()
    {
        $this->initGameFromSession();

        for ($i = 0; $i < 2; $i++) {
            $this->hands[$this->currentPlayer->id][] = $this->drawCard();
        }
    }

    // Überprüfen, ob der Spieler keine Karten mehr hat und gewonnen hat
    public function checkWinner()
    {
        $this->initGameFromSession();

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
        $this->initGameFromSession();

        $winner = $this->checkWinner();
        if ($winner) {
            return response()->json(['message' => 'Game Over', 'winner' => $winner]);
        }
    }

    // Anzeigen des Spielstatus
    public function getGameState()
    {
        $this->initGameFromSession();

        return response()->json([
            'players' =>$this->players,
            'currentPlayer' => $this->currentPlayer,
            'direction' => $this->direction,
            'topCard' => $this->formatCard($this->topCard),
            'gameOver' => $this->isGameOver,
            'hand' => ($this->hands[$this->currentPlayer->id] ?? collect())->map(fn($card) => $this->formatCard($card))->values(),
        ]);
         Log::info('Session saved', session()->get('game'));
    }

    public function saveGame()
    {
        if (empty($this->players) || count($this->players) === 0) {
            Log::warning('saveGame() abgebrochen: $this->players ist leer.');
            return;
        }

        session([
            'game' => [
                'players' => $this->players->map(fn($player) => $player->only([
                    'id',
                    'name',
                    'email',
                    'avatar', // falls vorhanden
                    'is_ready', // falls du z. B. Spielstatus speicherst
                ]))->toArray(),
                'hands' => $this->hands,
                'currentPlayer' => $this->currentPlayer->toArray(),
                'currentPlayerIndex' => $this->currentPlayerIndex,
                'currentTurn' => $this->currentTurn,
                'direction' => $this->direction,
                'topCard' => $this->topCard->toArray(),
                'isGameOver' => $this->isGameOver,
                'cardStack' => $this->cardStack,
            ]
        ]);
    }

    public function playCard(Request $request)
    {
        $this->initGameFromSession();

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
            'cardId' => $cardId
        ]);

        $player = new PlayerController($hand);

        // Spieler spielt Karte
        $playedCard = $player->playCard($cardId);
        if (!$playedCard) {
            return response()->json(['error' => 'Card not found in hand'], 404);
        }

        // Update Spielfeld
        $this->hands[$playerId] = $player->cards;
        $this->topCard = $playedCard;
        $this->startTurn();
        $this->saveGame(); // wichtig: Zustand speichern

        return response()->json([
            'success' => true,
            'playedCard' => $this->formatCard($playedCard),
            'newTopCard' => $this->formatCard($this->topCard),
        ]);
    }
}
