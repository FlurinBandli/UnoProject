<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\User;
use App\Models\GameSession;
use App\Models\Game;
use Illuminate\Http\Request;


class GameState
{
    public array $hands = [];
    public ?Card $topCard = null;
    public ?User $currentPlayer = null;
    public int $currentTurn = 0;
    public bool $direction = true;
    public bool $isGameOver = false;
    public bool $hasDrawnCard = false;
    public bool $waitingForUno = false;
    public ?int $unoTimer = null;
    public $players;
}

class GameService
{
    public GameState $state;


    public function __construct()
    {
        $this->state = new GameState();
    }

    public function formatCard($card): array
    {
        return [
            'id' => $card->id,
            'image_id' => $card->image_id,
            'color_id' => $card->color_id,
            'actions' => $card->action->pluck('action_name')
        ];
    }

    public function getFormattedHands(): array
    {
        return array_map(fn($cards) => array_map(fn($card) => $this->formatCard($card), $cards), $this->state->hands);
    }

    public function getFormattedPlayers(): array
    {
        return $this->state->players->map(fn($p) => $p->only(['id', 'name']))->toArray();
    }

    public function drawRandomCard(): Card
    {
        return Card::with('action')->inRandomOrder()->first();
    }

    public function drawCardForPlayer($playerId): Card
    {
        $card = $this->drawRandomCard();
        $this->state->hands[$playerId][] = $card;
        return $card;
    }

    public function drawMultipleCards(int $playerId, int $count): void
    {
        for ($i = 0; $i < $count; $i++) {
            $this->drawCardForPlayer($playerId);
        }
    }

    public function generateGameState(): array
    {
        return [
            'players' => $this->getFormattedPlayers(),
            'hands' => $this->getFormattedHands(),
            'topCard' => $this->formatCard($this->state->topCard),
            'hasDrawnCard' => $this->state->hasDrawnCard,
            'waitingForUno' => $this->state->waitingForUno,
            'unoTimer' => $this->state->unoTimer,
        ];
    }

    public function isCardPlayable(Card $card): bool
    {
        $cardActions = $card->action->pluck('action_name')->toArray();
        $topCardActions = $this->state->topCard->action->pluck('action_name')->toArray();

        return $card->color_id === $this->state->topCard->color_id ||
            array_intersect($cardActions, $topCardActions) ||
            in_array('wild', $cardActions);
    }

    public function checkIfGameOver(): bool
    {
        return collect($this->state->hands)->filter(fn($hand) => count($hand) === 0)->count() >= 1;
    }

    public function getWinnerId(): ?int
    {
        return collect($this->state->hands)
            ->filter(fn($hand) => count($hand) === 0)
            ->keys()
            ->first();
    }

    public function saveGameState($gameSessionId): void
    {
        $gameSession = GameSession::findOrFail($gameSessionId);

        $gameSession->update([
            'current_player_id' => $this->state->currentPlayer->id,
            'direction' => $this->state->direction,
            'current_turn' => $this->state->currentTurn,
            'state' => $this->generateGameState(),
        ]);
    }

    public function loadGameState($gameSessionId): void
    {
        $session = GameSession::findOrFail($gameSessionId);
        $state = $session->state;

        $this->state->direction = $session->direction;
        $this->state->currentTurn = $session->current_turn;
        $this->state->currentPlayer = User::find($session->current_player_id);
        $this->state->players = collect($state['players'])->map(fn($p) => new User((array) $p));

        $this->state->hands = [];
        foreach ($state['hands'] as $playerId => $cards) {
            $this->state->hands[$playerId] = collect($cards)->map(fn($c) => Card::with('action')->find($c['id']))->filter()->all();
        }

        $this->state->topCard = Card::with('action')->find($state['topCard']['id'] ?? null);
        $this->state->hasDrawnCard = $state['hasDrawnCard'] ?? false;
        $this->state->waitingForUno = $state['waitingForUno'] ?? false;
        $this->state->unoTimer = $state['unoTimer'] ?? null;
    }

    public function nextPlayer(): void
    {
        $this->state->currentTurn++;
        $ids = $this->state->players->pluck('id')->values();
        $i = $ids->search($this->state->currentPlayer->id);
        $count = $ids->count();

        do {
            $i = $this->state->direction ? ($i + 1) % $count : ($i - 1 + $count) % $count;
            $nextId = $ids[$i];
        } while (count($this->state->hands[$nextId]) === 0);

        $this->state->currentPlayer = $this->state->players->firstWhere('id', $nextId);
    }

    public function drawStartingHand(): void
    {
        $cards = Card::with('action')->inRandomOrder()->take(count($this->state->players) * 7 + 1)->get();
        $this->state->topCard = $cards->pop();

        foreach ($this->state->players as $player) {
            $this->state->hands[$player->id] = $cards->splice(0, 7)->all();
        }
    }

    public function handleUnoCall(int $playerId): array
    {
        $missed = time() - $this->state->unoTimer > 10;
        if ($missed) {
            $this->drawMultipleCards($playerId, 2);
        }

        $this->state->hasDrawnCard = false;
        $this->state->waitingForUno = false;
        $this->state->unoTimer = null;
        $this->nextPlayer();

        return [
            'message' => $missed ? 'Uno vergessen, zwei Karten gezogen' : 'Uno aufgerufen',
            'currentPlayer' => $this->state->currentPlayer,
            'hands' => $this->getFormattedHands(),
        ];
    }

    public function playCard(int $playerId, int $cardId): array
    {
        if ($playerId != $this->state->currentPlayer->id) {
            return ['error' => 'Du bist nicht am Zug'];
        }

        $hand = $this->state->hands[$playerId] ?? [];
        $played = collect($hand)->firstWhere('id', $cardId);

        if (!$played || !$this->isCardPlayable($played)) {
            return ['error' => 'Ungültiger Zug'];
        }

        $this->state->hands[$playerId] = array_values(array_filter($hand, fn($card) => $card->id !== $cardId));
        $this->state->topCard = $played;

        if (count($this->state->hands[$playerId]) === 1) {
            $this->state->waitingForUno = true;
            $this->state->unoTimer = time();
            return [
                'message' => 'UNO! Bitte klicken',
                'unoCallRequired' => true,
                'currentPlayer' => $this->state->currentPlayer,
                'playedCard' => $this->formatCard($played),
                'hands' => $this->getFormattedHands(),
            ];
        }

        $this->nextPlayer();
        $this->state->hasDrawnCard = false;

        return [
            'success' => true,
            'playedCard' => $this->formatCard($played),
            'currentPlayer' => $this->state->currentPlayer,
            'hands' => $this->getFormattedHands(),
        ];
    }
}


class GameController extends Controller
{
    protected GameService $game;

    public function __construct()
    {
        $this->game = new GameService();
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
                'winner' => $this->game->getWinnerId(),
                'hands' => $this->game->getFormattedHands(),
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
                'winner' => $this->game->getWinnerId(),
            ]);
        }

        return response()->json(['message' => 'Spiel läuft noch']);
    }
}
