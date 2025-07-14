<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\GameSession;
use App\Models\Game;
use Illuminate\Http\Request;
use App\Http\Services\ActionService;

class GameController extends Controller
{
    protected actionService $action;

    public function __construct()
    {
        $this->action = new actionService();
    }

    public function startGame()
    {
        $host = User::first();

        $game = Game::create([
            'game_code' => rand(100000, 999999),
            'host_id' => $host->id,
            'name' => 'Testspiel',
            'max_players' => 4,
        ]);

        $this->action->game->state->players = User::limit(4)->get();
        $this->action->game->drawStartingHand();
        $this->action->game->state->currentPlayer = $this->action->game->state->players->random();

        $session = GameSession::create([
            'game_id' => $game->id,
            'current_player_id' => $this->action->game->state->currentPlayer->id,
            'direction' => $this->action->game->state->direction,
            'current_turn' => $this->action->game->state->currentTurn,
            'state' => $this->action->game->generateGameState(),
        ]);

        return response()->json([
            'message' => 'Neues Spiel gestartet',
            'gameSessionId' => $session->id,
            'players' => $this->action->game->getFormattedPlayers(),
            'currentPlayer' => $this->action->game->state->currentPlayer,
            'direction' => $this->action->game->state->direction,
            'topCard' => $this->action->game->formatCard($this->action->game->state->topCard),
            'hands' => $this->action->game->getFormattedHands(),
            'currentTurn' => $this->action->game->state->currentTurn,
        ]);
    }

    public function drawCard(Request $request)
    {
        $this->action->game->loadGameState($request->input('game_session_id'));
        $playerId = $request->input('player_id');

        if ($playerId != $this->action->game->state->currentPlayer->id) {
            return response()->json(['error' => 'Du bist nicht am Zug']);
        }

        if ($this->action->game->state->hasDrawnCard) {
            return response()->json(['error' => 'Du hast bereits gezogen']);
        }

        $card = $this->action->game->drawCardForPlayer($playerId);
        $playable = $this->action->game->isCardPlayable($card);
        $this->action->game->state->hasDrawnCard = true;
        $this->action->game->saveGameState($request->input('game_session_id'));

        return response()->json([
            'success' => true,
            'drawnCard' => $this->action->game->formatCard($card),
            'cardPlayable' => $playable,
            'currentPlayer' => $this->action->game->state->currentPlayer,
            'hands' => $this->action->game->getFormattedHands(),
            'hasDrawnCard' => $this->action->game->state->hasDrawnCard,
        ]);
    }

    public function advanceTurn(Request $request)
    {
        $this->action->game->loadGameState($request->input('game_session_id'));

        if (!$this->action->game->state->hasDrawnCard && !$this->action->game->state->waitingForUno) {
            return response()->json(['error' => 'Du musst eine Karte ziehen']);
        }

        $this->action->game->nextPlayer();
        $this->action->game->state->hasDrawnCard = false;
        $this->action->game->saveGameState($request->input('game_session_id'));

        return response()->json([
            'currentPlayer' => $this->action->game->state->currentPlayer,
        ]);
    }

    public function callUno(Request $request)
    {
        $this->action->game->loadGameState($request->input('game_session_id'));
        $result = $this->action->game->handleUnoCall($request->input('player_id'));
        $this->action->game->saveGameState($request->input('game_session_id'));
        return response()->json($result);
    }

    public function playCard(Request $request)
    {
        $this->action->game->loadGameState($request->input('game_session_id'));
        $result = $this->action->game->playCard(
            $request->input('player_id'),
            $request->input('card_id'),
            $this->action,
        );

        if (!empty($result['error'])) {
            return response()->json($result);
        }

        if ($this->action->game->checkIfGameOver()) {
            $this->action->game->state->isGameOver = true;
            return response()->json([
                'message' => 'Spiel beendet',
                'isGameOver' => true,
                'winner' => $this->action->game->getWinnerId(),
                'hands' => $this->action->game->getFormattedHands(),
            ]);
        }

        $this->action->game->saveGameState($request->input('game_session_id'));
        return response()->json($result);
    }

    public function endGame(Request $request)
    {
        $this->action->game->loadGameState($request->input('game_session_id'));

        if ($this->action->game->checkIfGameOver()) {
            return response()->json([
                'message' => 'Spiel beendet',
                'winner' => $this->action->game->getWinnerId(),
            ]);
        }

        return response()->json(['message' => 'Spiel läuft noch']);
    }

    public function chooseColor(Request $request)
    {
        $this->action->game->loadGameState(($request->input('game_session_id')));

        $result = $this->action->chooseColor($request->input('color_id'));

        if (!empty($result['error'])) {
            return response()->json($result);
        }

        $this->action->game->saveGameState($request->input('game_session_id'));
        return response()->json($result);
    }
}
