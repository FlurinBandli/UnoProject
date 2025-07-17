<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\GameSession;
use App\Models\Game;
use Illuminate\Http\Request;
use App\Http\Services\GameService;

class GameController extends Controller
{
    private gameService $game;

    public function __construct()
    {
        $this->game = new gameService();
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

        $this->game->state->players = User::limit(4)->get();
        $this->game->drawStartingHand();
        $this->game->state->currentPlayer = $this->game->state->players->random();

        $session = GameSession::create([
            'game_id' => $game->id,
            'current_player_id' => $this->game->state->currentPlayer->id,
            'direction' => $this->game->state->direction,
            'current_turn' => $this->game->state->currentTurn,
            'state' => $this->game->generateGameState(),
        ]);

        $this->game->createActionService();

        return response()->json([
            'message' => 'Neues Spiel gestartet',
            'gameSessionId' => $session->id,
            'players' => $this->game->getFormattedPlayers(),
            'currentPlayer' => $this->game->state->currentPlayer,
            'direction' => $this->game->state->direction,
            'topCard' => $this->game->formatCard($this->game->state->topCard),
            'hands' => $this->game->getFormattedHands(),
            'currentTurn' => $this->game->state->currentTurn,
        ]);
    }

    public function drawCard(Request $request)
    {
        $this->game->loadGameState($request->input('game_session_id'));
        $playerId = $request->input('player_id');

        if ($playerId != $this->game->state->currentPlayer->id) {
            return response()->json(['error' => 'Du bist nicht am Zug']);
        }

        if ($this->game->state->hasDrawnCard) {
            return response()->json(['error' => 'Du hast bereits gezogen']);
        }

        $card = $this->game->drawCardForPlayer($playerId);
        $playable = $this->game->isCardPlayable($card);
        $this->game->state->hasDrawnCard = true;
        $this->game->saveGameState($request->input('game_session_id'));

        return response()->json([
            'success' => true,
            'drawnCard' => $this->game->formatCard($card),
            'cardPlayable' => $playable,
            'currentPlayer' => $this->game->state->currentPlayer,
            'hands' => $this->game->getFormattedHands(),
            'hasDrawnCard' => $this->game->state->hasDrawnCard,
        ]);
    }

    public function advanceTurn(Request $request)
    {
        $this->game->loadGameState($request->input('game_session_id'));

        if (!$this->game->state->hasDrawnCard && !$this->game->state->waitingForUno) {
            return response()->json(['error' => 'Du musst eine Karte ziehen']);
        }

        $this->game->nextPlayer();
        $this->game->state->hasDrawnCard = false;
        $this->game->saveGameState($request->input('game_session_id'));

        return response()->json([
            'currentPlayer' => $this->game->state->currentPlayer,
        ]);
    }

    public function callUno(Request $request)
    {
        $this->game->loadGameState($request->input('game_session_id'));
        $result = $this->game->handleUnoCall($request->input('player_id'));
        $this->game->saveGameState($request->input('game_session_id'));
        return response()->json($result);
    }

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

        if ($this->game->checkIfGameOver()) {
            $this->game->state->isGameOver = true;
            return response()->json([
                'message' => 'Spiel beendet',
                'isGameOver' => true,
                'ranking' => $this->game->getFinalRanking(),
                'hands' => $this->game->getFormattedHands(),
                'topCard' => $this->game->formatCard($this->game->state->topCard),
                'currentPlayer' => $this->game->state->currentPlayer,
            ]);
        }

        $this->game->saveGameState($request->input('game_session_id'));
        return response()->json($result);
    }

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

    public function chooseColor(Request $request)
    {
        $this->game->loadGameState(($request->input('game_session_id')));

        $this->game->applyColorChoice($request->input('color_id'));
        $this->game->nextPlayer();

        $this->game->saveGameState($request->input('game_session_id'));

        return response()->json([
            'message' => 'Farbe gewählt',
            'currentPlayer' => $this->game->state->currentPlayer,
            'topCard' => $this->game->formatCard($this->game->state->topCard),
            'hands' => $this->game->getFormattedHands(),
        ]);
    }
}
