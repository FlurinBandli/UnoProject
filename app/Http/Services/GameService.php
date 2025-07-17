<?php

namespace App\Http\Services;

use App\Models\Card;
use App\Models\User;
use App\Models\Color;
use App\Models\GameSession;
use App\Http\States\GameState;

class GameService
{
    public GameState $state;
    private ActionService $action;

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

    public function createActionService()
    {
        $this->action = new ActionService($this->state->players);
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
            'storedEffects' => $this->state->storedEffects ?? [],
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
        return collect($this->state->hands)->filter(fn($hand) => count($hand) > 0)->count() <= 1;
    }

    public function getFinalRanking(): array
    {
        $lastPlace = collect($this->state->hands)
            ->filter(fn($hand) => count($hand) > 0)
            ->keys()
            ->first();
        $this->state->ranking[] = $lastPlace;

        return array_map(function ($playerId) {
            $player = $this->state->players->firstWhere('id', $playerId);
            return $player ? $player->name : 'Unbekannt';
        }, $this->state->ranking);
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
        $this->createActionService();

        $this->state->hands = [];
        foreach ($state['hands'] as $playerId => $cards) {
            $this->state->hands[$playerId] = collect($cards)->map(fn($c) => Card::with('action')->find($c['id']))->filter()->all();
        }

        $this->state->topCard = Card::with('action')->find($state['topCard']['id'] ?? null);
        $this->state->hasDrawnCard = $state['hasDrawnCard'] ?? false;
        $this->state->waitingForUno = $state['waitingForUno'] ?? false;
        $this->state->unoTimer = $state['unoTimer'] ?? null;
        $this->state->storedEffects = $state['storedEffects'] ?? [];
    }

    public function nextPlayer(): void
    {
        $this->state->currentTurn++;
        $nextId = $this->action->getNextPlayerId($this->state->currentPlayer->id, $this->state->direction, $this->state->hands);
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

        $effects = $this->state->storedEffects ?? [];
        $this->applyCardEffects($effects, $playerId);

        $this->state->storedEffects = [];
        $this->state->hasDrawnCard = false;
        $this->state->waitingForUno = false;
        $this->state->unoTimer = null;

        return [
            'message' => $missed ? 'Uno vergessen, zwei Karten gezogen' : 'Uno aufgerufen',
            'currentPlayer' => $this->state->currentPlayer,
            'hands' => $this->getFormattedHands(),
        ];
    }

    public function playCard(int $playerId, int $cardId): array
    {
        $played = $this->validatePlay($playerId, $cardId);
        if (isset($played['error'])) return $played;

        $this->removeCardFromHand($playerId, $cardId);
        $this->state->topCard = $played;

        $effects = $this->action->handleActions($played);
        $isWild = $effects['wild'] ?? false;

        if (count($this->state->hands[$playerId]) === 0 && !in_array($playerId, $this->state->ranking)) {
            $this->state->ranking[] = $playerId;
        }

        if ($this->checkIfGameOver()) {
            $this->state->isGameOver = true;
            return [
                'isGameOver' => true,
                'ranking' => $this->getFinalRanking(),
                'hands' => $this->getFormattedHands(),
                'topCard' => $this->formatCard($this->state->topCard),
                'currentPlayer' => $this->state->currentPlayer,
            ];
        }

        if (count($this->state->hands[$playerId]) === 1) {
            $this->state->waitingForUno = true;
            $this->state->unoTimer = time();
            $this->state->storedEffects = $effects;

            return  [
                'message' => 'UNO! Bitte klicken',
                'unoCallRequired' => true,
                'currentPlayer' => $this->state->currentPlayer,
                'playedCard' => $this->formatCard($played),
                'hands' => $this->getFormattedHands(),
                'availableColors' => $isWild ? Color::where('color', '!=', 'black')->get() : [],
            ];
        }

        $this->applyCardEffects($effects, $playerId);
        $this->state->hasDrawnCard = false;

        return [
            'success' => true,
            'playedCard' => $this->formatCard($played),
            'currentPlayer' => $this->state->currentPlayer,
            'hands' => $this->getFormattedHands(),
            'availableColors' => $isWild ? Color::where('color', '!=', 'black')->get() : [],
        ];
    }

    public function validatePlay(int $playerId, int $cardId)
    {
        if ($playerId != $this->state->currentPlayer->id) {
            return ['error' => 'Du bist nicht am Zug'];
        }

        $hand = $this->state->hands[$playerId] ?? [];
        $played = collect($hand)->firstWhere('id', $cardId);

        if (!$played || !$this->isCardPlayable($played)) {
            return ['error' => 'Ungültiger Zug'];
        }

        return $played;
    }

    public function removeCardFromHand(int $playerId, int $cardId): void
    {
        $this->state->hands[$playerId] = array_values(array_filter(
            $this->state->hands[$playerId],
            fn($card) => $card->id !== $cardId
        ));
    }

    public function applyCardEffects(array $effects, int $playerId)
    {
        if ($effects['reverse']) {
            $this->state->direction = !$this->state->direction;
        }
        if ($effects['draw']) {
            $targetId = $this->action->getNextPlayerId($playerId, $this->state->direction, $this->state->hands);
            $this->drawMultipleCards($targetId, $effects['draw']);
        }
        if ($effects['wild']) {
            return [
                'message' => 'Farbe auswählen',
                'availableColors' => Color::where('color', '!=', 'black')->get(),
            ];
        }
        if ($effects['skip']) {
            $this->nextPlayer();
            $this->nextPlayer();
        } else {
            $this->nextPlayer();
        }
    }

    public function applyColorChoice(int $colorId): void
    {
        $topCardActions = $this->state->topCard->action->pluck('action_name')->sort()->values()->all();

        $this->state->topCard = Card::with('action')
            ->where('color_id', $colorId)
            ->get()
            ->first(function ($card) use ($topCardActions) {
                $matchingCardActions = $card->action->pluck('action_name')->sort()->values()->all();
                return $topCardActions === $matchingCardActions;
            });
    }
}
