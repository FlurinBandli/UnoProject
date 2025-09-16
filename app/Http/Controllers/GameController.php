<?php

namespace App\Http\Controllers;

use App\Models\GameSession;
use App\Models\Game;
use Illuminate\Http\Request;
use App\Http\Services\GameService;
use App\Models\HouseRule;
use Illuminate\Support\Facades\Schema;
use App\Events\GameStateUpdated;

/**use Illuminate\Support\Facades\Log;
 * GameController
 *
 * Diese Controller-Methoden werden direkt von der Frontend-App über API-Routen aufgerufen.
 * Sie verwalten Spiellogik, Spielerinteraktionen und den Spielstatus.
 * Dabei greifen sie auf den GameService zu, der die Kernlogik des Spiels enthält.
 */
class GameController extends Controller
{
    // Initialisiert den GameService
    private GameService $game;

    public function __construct()
    {
        $this->game = new GameService();
    }

    // In der Datenbank wird ein neues Spiel erstellt und die Spieler werden hinzugefügt
    public function startGame(Request $request)
    {

        $data = $request->validate([
            'game_code' => ['required', 'string', 'size:6', 'alpha_num'],
        ]);

        $game = Game::with(['users:id,name'])
            ->where('game_code', strtoupper($data['game_code']))
            ->firstOrFail();

        if ($game->users->count() < 2) {
            return response()->json(['error' => 'Es werden mindestens zwei Spieler benötigt.'], 422);
        }

        if ($session = GameSession::where('game_id', $game->id)->latest()->first()) {
            $this->game->loadGameState($session->id);

            return response()->json([
                'message' => 'Spielzustand geladen',
                'gameSessionId' => $session->id,
                'players' => $this->game->getFormattedPlayers(),
                'playerOrder' => $this->game->state->playerOrder,
                'currentPlayer' => $this->game->state->currentPlayer,
                'direction' => $this->game->state->direction,
                'topCard' => $this->game->formatCard($this->game->state->topCard),
                'hands' => $this->game->getFormattedHands(),
                'currentTurn' => $this->game->state->currentTurn,
                'houseRules' => $this->game->state->houseRules,
            ]);
        }

        if (!Schema::hasTable('game_sessions')) {
            return response()->json(['error' => 'Table game_sessions not found. Bitte Migration ausführen.'], 500);
        }

        $this->game->state->players = $game->users;
        $this->game->state->playerOrder = $game->users->sortBy('id')->pluck('id')->toArray();
        $this->game->drawStartingHand();
        $this->game->state->currentPlayer = $this->game->state->players->random();
        $this->game->createActionService();

        $houseRules = [1 => false, 2 => false, 3 => false, 4 => false, 5 => false];
        if (Schema::hasTable('house_rules')) {
            $fromDB = HouseRule::query()->get(['id', 'enabled'])
                ->pluck('enabled', 'id')->map(fn($v) => (bool)$v)->toArray();
            if (!empty($fromDB)) $houseRules = $fromDB;
        }
        $this->game->state->houseRules = $houseRules;

        $session = GameSession::create([
            'game_id' => $game->id,
            'current_player_id' => $this->game->state->currentPlayer->id,
            'direction' => $this->game->state->direction,
            'current_turn' => $this->game->state->currentTurn,
            'state' => $this->game->generateGameState(),
        ]);

        return response()->json([
            'message'       => 'Neues Spiel initialisiert',
            'gameSessionId' => $session->id,
            'players'       => $this->game->getFormattedPlayers(),
            'playerOrder'   => $this->game->state->playerOrder,
            'currentPlayer' => $this->game->state->currentPlayer,
            'direction'     => $this->game->state->direction,
            'topCard'       => $this->game->formatCard($this->game->state->topCard),
            'hands'         => $this->game->getFormattedHands(),
            'currentTurn'   => $this->game->state->currentTurn,
            'houseRules'    => $this->game->state->houseRules,
        ]);
    }

    // Für den akutuellen Spieler wird eine Karte gezogen
    public function drawCard(Request $request)
    {
        $gameSessionId = $request->input('game_session_id');
        $this->game->loadGameState($gameSessionId);
        $playerId = $request->input('player_id');

        $gameSession = GameSession::with('game')->findOrFail($gameSessionId);
        $gameCode = $gameSession->game->game_code;

        if ($playerId != $this->game->state->currentPlayer->id) {
            return response()->json(['error' => 'Du bist nicht am Zug']);
        }

        if ($this->game->state->hasDrawnCard) {
            return response()->json(['error' => 'Du hast bereits gezogen']);
        }

        // Hausregel für stacken von +2 Karten
        if ($this->game->state->houseRules[3] ?? false === true && $this->game->state->penaltyCount > 0) {
            for ($i = 1; $i < $this->game->state->penaltyCount; $i++) {
                $this->game->drawCardForPlayer($playerId);
            }
            $this->game->state->penaltyCount = 0;
        }
        $card = $this->game->drawCardForPlayer($playerId);
        // Hausregel Ziehen bis spielbar
        if ($this->game->state->houseRules[2] ?? false === true) {
            $this->game->state->hasDrawnCard = false;
        } else {
            $this->game->state->hasDrawnCard = true;
        }

        // Karte wird der Hand des Spielers hinzugefügt und abgelegt
        $this->game->saveGameState($gameSessionId);

        $payload = [
            'success' => true,
            'drawnCard' => $this->game->formatCard($card),
            'currentPlayer' => $this->game->state->currentPlayer,
            'hands' => $this->game->getFormattedHands(),
            'hasDrawnCard' => $this->game->state->hasDrawnCard,
            'penaltyCount' => $this->game->state->penaltyCount,
        ];

        broadcast(new GameStateUpdated($gameCode, $payload))->toOthers();

        return response()->json($payload);
    }

    // Der aktuelle Spieler wird gewechselt und die Spielzustände werden aktualisiert
    public function advanceTurn(Request $request)
    {
        $this->game->loadGameState($request->input('game_session_id'));

        if (!$this->game->state->hasDrawnCard && !$this->game->state->waitingForUno) {
            return response()->json(['error' => 'Du musst eine Karte ziehen']);
        }

        $this->game->nextPlayer();
        $this->game->state->hasDrawnCard = false;
        $this->game->saveGameState($request->input('game_session_id'));

        $gameSession = GameSession::with('game')->findOrFail($request->input('game_session_id'));
        $gameCode = $gameSession->game->game_code;

        $payload = [
            'currentPlayer' => $this->game->state->currentPlayer,
        ];

        broadcast(new GameStateUpdated($gameCode, $payload))->toOthers();

        return response()->json($payload);
    }

    // Der Uno-Ruf wird verarbeitet, wenn ein Spieler nur noch eine Karte hat
    public function callUno(Request $request)
    {
        $this->game->loadGameState($request->input('game_session_id'));
        $result = $this->game->handleUnoCall($request->input('player_id'));
        $this->game->saveGameState($request->input('game_session_id'));


        $gameSession = GameSession::with('game')->findOrFail($request->input('game_session_id'));
        $gameCode = $gameSession->game->game_code;
        broadcast(new GameStateUpdated($gameCode, $result))->toOthers();

        return response()->json($result);
    }

    // Eine Karte wird gespielt und die Effekte der Karte werden angewendet
    public function playCard(Request $request)
    {
        $this->game->loadGameState($request->input('game_session_id'));
        $result = $this->game->playCard(
            $request->input('player_id'),
            $request->input('card_id')
        );

        if (!empty($result['error'])) {
            return response()->json($result);
        }

        $this->game->saveGameState($request->input('game_session_id'));

        $gameSession = GameSession::with('game')->findOrFail($request->input('game_session_id'));
        $gameCode = $gameSession->game->game_code;

        broadcast(new GameStateUpdated($gameCode, $result))->toOthers();

        return response()->json($result);
    }

    // Das Spiel wird beendet und die Endergebnisse werden zurückgegeben
    public function endGame(Request $request)
    {
        $this->game->loadGameState($request->input('game_session_id'));

        if ($this->game->checkIfGameOver()) {
            return response()->json([
                'message' => 'Spiel beendet',
                'ranking' => $this->game->getFinalRanking(),
            ]);
        }

        return response()->json(['message' => 'Spiel läuft noch']);
    }

    // Eine Farbe wird gewählt, wenn eine Wild-Karte gespielt wird
    public function chooseColor(Request $request)
    {
        $this->game->loadGameState(($request->input('game_session_id')));

        $this->game->applyColorChoice($request->input('color_id'));
        $this->game->nextPlayer();

        $this->game->saveGameState($request->input('game_session_id'));

        $gameSession = GameSession::with('game')->findOrFail($request->input('game_session_id'));
        $gameCode = $gameSession->game->game_code;

        $payload = [
            'success' => true,
            'message' => 'Farbe gewählt',
            'currentPlayer' => $this->game->state->currentPlayer,
            'topCard' => $this->game->formatCard($this->game->state->topCard),
            'hands' => $this->game->getFormattedHands(),
        ];

        broadcast(new GameStateUpdated($gameCode, $payload))->toOthers();

        return response()->json($payload);
    }
}
