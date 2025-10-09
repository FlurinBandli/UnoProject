<?php

namespace App\Http\Services;

use App\Models\Card;
use App\Models\User;
use App\Models\Color;
use App\Models\GameSession;
use App\Http\States\GameState;

/**
 * GameService
 *
 * Diese Klasse enthält die Kernlogik für das Spiel,
 * inklusive Verwaltung von Spielzuständen, Karteneffekten, Spielerinteraktionen und Spielfluss.
 * Wird vom GameController verwendet, um API-Anfragen aus dem Frontend zu verarbeiten.
 */
class GameService
{
    // Initialisiert den GameState und den ActionService
    public GameState $state;
    private ActionService $action;

    public function __construct()
    {
        $this->state = new GameState();
    }

    // Helferfunktion, um eine Karte zu formatieren
    public function formatCard($card): array
    {
        return [
            'id' => $card->id,
            'image_id' => $card->image_id,
            'color_id' => $card->color_id,
            'actions' => $card->action->pluck('action_name'),
            'image_url' => $card->image ? asset('images/cards/' . $card->image->bild_value . '.png') : null,
        ];
    }

    // Helferfunktion, um die Hände der Spieler zu formatieren
    public function getFormattedHands(): array
    {
        return array_map(fn($cards) => array_map(fn($card) => $this->formatCard($card), $cards), $this->state->hands);
    }

    // ActionService wird erstellt, um die Aktionen der Karten zu verwalten
    public function createActionService()
    {
        $this->action = new ActionService($this->state->players);
    }

    // Spieler werden formatiert, um nur relevante Informationen zurückzugeben
    public function getFormattedPlayers(): array
    {
        return $this->state->players->map(function ($player) {
            return [
                'id' => $player->id,
                'name' => $player->name,
                'avatar_id' => $player->avatar_id,
                'avatar_url' => $player->avatar_url,
            ];
        })->toArray();
    }

    // Eine zufällige Karte wird gezogen
    public function drawRandomCard(): Card
    {
        return Card::with(['action', 'image'])->inRandomOrder()->first();
    }

    // Eine Karte wird für den aktuellen Spieler gezogen und zur Hand hinzugefügt
    public function drawCardForPlayer($playerId): Card
    {
        $card = $this->drawRandomCard();
        $this->state->hands[$playerId][] = $card;
        return $card;
    }

    // Mehrere Karten werden für einen Spieler gezogen
    public function drawMultipleCards(int $playerId, int $count): void
    {
        for ($i = 0; $i < $count; $i++) {
            $this->drawCardForPlayer($playerId);
        }
    }

    // Das Spiel wird initialisiert, indem die Spieler und ihre Hände gesetzt werden
    public function generateGameState(): array
    {
        return [
            'players' => $this->getFormattedPlayers(),
            'hands' => $this->getFormattedHands(),
            'topCard' => $this->formatCard($this->state->topCard),
            'topCardHistory' => array_map(fn($card) => $this->formatCard($card), $this->state->topCardHistory) ?? [],
            'hasDrawnCard' => $this->state->hasDrawnCard,
            'waitingForUno' => $this->state->waitingForUno,
            'unoTimer' => $this->state->unoTimer,
            'storedEffects' => $this->state->storedEffects ?? [],
            'houseRules' => $this->state->houseRules,
            'penaltyCount' => $this->state->penaltyCount,
            'direction' => $this->state->direction,
            'ranking' => $this->state->ranking ?? [],
        ];
    }

    // Überprüft, ob eine Karte gespielt werden kann
    public function isCardPlayable(Card $card)
    {
        $cardActions = $card->action->pluck('action_name')->toArray();
        $topCardActions = $this->state->topCard->action->pluck('action_name')->toArray();

        // Wenn Hausregel +2 stacken aktiv ist, können nur +2 Karten gespielt werden
        if ($this->state->houseRules[3] === true && $this->state->penaltyCount > 0) {
            if ($topCardActions == '+2') {
                return array_intersect($cardActions, $topCardActions);
            }
        }

        // Vergleichen, ob Farbe oder Aktionen gleich sind, oder ob es eine Wild Karte ist
        return $card->color_id === $this->state->topCard->color_id ||
            array_intersect($cardActions, $topCardActions) ||
            in_array('wild', $cardActions);
    }

    // Überprüft, ob das Spiel vorbei ist, indem die Anzahl der Spieler mit Karten gezählt wird
    public function checkIfGameOver(): bool
    {
        return collect($this->state->hands)->filter(fn($hand) => count($hand) > 0)->count() <= 1;
    }

    // Gibt die Rangliste der Spieler zurück
    public function getFinalRanking(): array
    {
        $remainingPlayers = collect($this->state->hands)
            ->filter(fn($hand) => count($hand) > 0)
            ->keys()
            ->filter(fn($playerId) => !in_array($playerId, $this->state->ranking));

        foreach ($remainingPlayers as $playerId) {
            $this->state->ranking[] = $playerId;
        }

        return array_map(function ($playerId) {
            $player = $this->state->players->firstWhere('id', $playerId);
            return $player;
        }, $this->state->ranking);
    }

    // Spielzustand wird gespeichert in der Datenbank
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

    // Spielzustand wird geladen aus der Datenbank
    public function loadGameState($gameSessionId): void
    {
        $session = GameSession::findOrFail($gameSessionId);
        $state = $session->state;

        $this->state->direction = $session->direction;
        $this->state->currentTurn = $session->current_turn;
        $this->state->currentPlayer = User::with('avatarImage')->find($session->current_player_id);
        $playerIds = collect($state['players'])->pluck('id');
        $this->state->players = User::with('avatarImage')->whereIn('id', $playerIds)->get();
        $this->createActionService();

        $this->state->hands = [];
        foreach ($state['hands'] as $playerId => $cards) {
            $this->state->hands[$playerId] = collect($cards)->map(fn($c) => Card::with(['action', 'image'])->find($c['id']))->filter()->all();
        }

        $this->state->topCard = Card::with(['action', 'image'])->find($state['topCard']['id'] ?? null);
        $this->state->topCardHistory = [];
        if (isset($state['topCardHistory'])) {
            foreach ($state['topCardHistory'] as $cardData) {
                if (isset($cardData['id']) && $card = Card::with(['action', 'image'])->find($cardData['id'])) {
                    $this->state->topCardHistory[] = $card;
                }
            }
        }

        $this->state->hasDrawnCard = $state['hasDrawnCard'] ?? false;
        $this->state->waitingForUno = $state['waitingForUno'] ?? false;
        $this->state->unoTimer = $state['unoTimer'] ?? null;
        $this->state->storedEffects = $state['storedEffects'] ?? [];
        $this->state->houseRules = $state['houseRules'] ?? [];
        $this->state->ranking = $state['ranking'] ?? [];
    }

    // Der nächste Spieler wird bestimmt und der aktuelle Zug wird erhöht
    public function nextPlayer(): void
    {
        $this->state->currentTurn++;
        $nextId = $this->action->getNextPlayerId($this->state->currentPlayer->id, $this->state->direction, $this->state->hands);
        $this->state->currentPlayer = $this->state->players->firstWhere('id', $nextId);
    }

    // Die Startkarten und die Top-Karte werden gezogen und gesetzt
    public function drawStartingHand(): void
    {
        $cards = Card::with(['action', 'image'])->inRandomOrder()->take(count($this->state->players) * 7)->get();

        $specialActions = ['reverse', 'skip', '+2', '+4', 'wild'];

        $this->state->topCard = Card::with(['action', 'image'])
            ->whereHas('action', function ($query) use ($specialActions) {
                $query->whereNotIn('action_name', $specialActions);
            })
            ->inRandomOrder()->first();

        foreach ($this->state->players as $player) {
            $this->state->hands[$player->id] = $cards->splice(0, 7)->all();
        }
    }

    // Überprüft, ob ein Spieler einen Uno-Ruf vergessen hat und zieht gegebenenfalls Karten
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

    // Eine Karte wird gespielt, die Hand des Spielers wird aktualisiert und die Effekte der Karte werden angewendet
    public function playCard(int $playerId, int $cardId): array
    {
        // Validieren, ob der Spieler am Zug ist und die Karte gespielt werden kann
        $played = $this->validatePlay($playerId, $cardId);
        if (isset($played['error'])) return $played;

        // Karte aus der Hand entfernen und als Top Karte setzen
        $this->removeCardFromHand($playerId, $cardId);
        $this->state->topCard = $played;

        // Effekte der Karte anwenden
        $effects = $this->action->handleActions($played);
        $isWild = $effects['wild'] ?? false;

        // Top Karten Historie aktualisieren (max 3 Karten speichern)
        array_unshift($this->state->topCardHistory, $played);
        $this->state->topCardHistory = array_slice($this->state->topCardHistory, 0, 3);

        // Wenn Spieler keine Karten mehr hat, zur Rangliste hinzufügen
        if (count($this->state->hands[$playerId]) === 0 && !in_array($playerId, $this->state->ranking)) {
            $this->state->ranking[] = $playerId;
        }

        // Wenn Spiel vorbei ist, Spiel beenden
        if ($this->checkIfGameOver()) {
            $this->state->isGameOver = true;
            $payload = [
                'message' => 'Spiel beendet',
                'isGameOver' => true,
                'ranking' => $this->getFinalRanking(),
                'hands' => $this->getFormattedHands(),
                'topCard' => $this->formatCard($this->state->topCard),
                'topCardHistory' => array_map(fn($card) => $this->formatCard($card), $this->state->topCardHistory),
                'currentTurn' => $this->state->currentTurn,
                'currentPlayer' => $this->state->currentPlayer,
                'direction' => $this->state->direction,
            ];
            return $payload;
        }

        // Wenn Spieler nur noch eine Karte hat, UNO aufrufen
        if (count($this->state->hands[$playerId]) === 1) {
            $this->state->waitingForUno = true;
            $this->state->unoTimer = time();

            if (!empty($effects['draw'])) {
                $effects['targetId'] = $this->action->getNextPlayerId(
                    $playerId,
                    $this->state->direction,
                    $this->state->hands
                );
            }

            $this->state->storedEffects = $effects;

            $payload = [
                'message' => 'UNO! Bitte klicken',
                'isGameOver' => false,
                'unoCallRequired' => true,
                'currentTurn' => $this->state->currentTurn,
                'currentPlayer' => $this->state->currentPlayer,
                'playedCard' => $this->formatCard($played),
                'hands' => $this->getFormattedHands(),
                'topCard' => $this->formatCard($this->state->topCard),
                'topCardHistory' => array_map(fn($card) => $this->formatCard($card), $this->state->topCardHistory),
                'availableColors' => $isWild ? Color::all() : [],
                'direction' => $this->state->direction,
            ];
            return  $payload;
        }

        // Karteneffekte anwenden
        $this->applyCardEffects($effects, $playerId);
        $this->state->hasDrawnCard = false;

        // Hand und Toppkarte updaten
        $payload = [
            'success' => true,
            'isGameOver' => false,
            'playedCard' => $this->formatCard($played),
            'currentTurn' => $this->state->currentTurn,
            'currentPlayer' => $this->state->currentPlayer,
            'hands' => $this->getFormattedHands(),
            'topCard' => $this->formatCard($this->state->topCard),
            'topCardHistory' => array_map(fn($card) => $this->formatCard($card), $this->state->topCardHistory),
            'availableColors' => $isWild ? Color::all() : [],
            'direction' => $this->state->direction,
        ];
        return $payload;
    }

    // Validiert, ob eine Karte gespielt werden kann und ob der Spieler am Zug ist
    public function validatePlay(int $playerId, int $cardId)
    {
        $hand = $this->state->hands[$playerId] ?? [];
        $played = collect($hand)->firstWhere('id', $cardId);

        if ($playerId === $this->state->currentPlayer->id) {
            if (!$played || !$this->isCardPlayable($played)) {
                return ['error' => 'Ungültiger Zug'];
            }
            return $played;
        }

        // Überprüfen, ob die Hausregel "Reinwerfen" aktiviert ist
        // Wenn ja, überprüfen ob die Karte die gleichen Aktionen und gleiche Farbe hat, dann ist sie spielbar
        if (($this->state->houseRules[1] ?? false) === true) {
            $cardActions = $played->action->pluck('action_name')->toArray();
            $topCardActions = $this->state->topCard->action->pluck('action_name')->toArray();
            $sameColor =  $played->color_id === $this->state->topCard->color_id;
            $sameActions = $cardActions === $topCardActions;
            if ($sameColor && $sameActions) {
                return $played;
            }
        }
        return ['error' => 'Du bist nicht am Zug'];
    }

    // Entfernt eine Karte aus der Hand des Spielers
    public function removeCardFromHand(int $playerId, int $cardId): void
    {
        $hand = $this->state->hands[$playerId];

        foreach ($hand as $index => $card) {
            if ($card->id === $cardId) {
                unset($this->state->hands[$playerId][$index]);
                $this->state->hands[$playerId] = array_values($this->state->hands[$playerId]);
                break;
            }
        }
    }

    // Wendet die Effekte der Karte an und aktualisiert den Spielzustand entsprechend
    public function applyCardEffects(array $effects, int $playerId)
    {
        if ($effects['reverse']) {
            $this->state->direction = !$this->state->direction;
        }

        if ($effects['draw']) {

            $targetId = $effects['targetId'] ?? $this->action->getNextPlayerId($playerId, $this->state->direction, $this->state->hands);

            // Wenn Hausregel +2 stacken aktiv ist, den penaltyCount erhöhen und keine Karten ziehen
            if ($this->state->houseRules[3] === true) {
                $this->state->penaltyCount += 2;
            } else {
                $this->drawMultipleCards($targetId, $effects['draw']);
            }
        }

        if ($effects['wild']) {
            return [
                'message' => 'Farbe auswählen',
                'availableColors' => Color::all(),
            ];
        }

        if ($effects['skip']) {
            $this->nextPlayer();
            $this->nextPlayer();
        } else {
            $this->nextPlayer();
        }
    }

    // Sucht in der Datenbank nach einer Karte mit der gewählten Farbe und den gleichen Aktionen
    public function applyColorChoice(int $colorId): void
    {
        $topCardActions = $this->state->topCard->action->pluck('action_name')->sort()->values()->all();

        $this->state->topCard = Card::with(['action', 'image'])
            ->where('color_id', $colorId)
            ->get()
            ->first(function ($card) use ($topCardActions) {
                $matchingCardActions = $card->action->pluck('action_name')->sort()->values()->all();
                return $topCardActions === $matchingCardActions;
            });
    }
}
