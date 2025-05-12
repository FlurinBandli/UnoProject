<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Action;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ActionController extends Controller
{

    private $gameController;

    public function __construct()
    {
        $this->gameController = app(GameController::class);
    }

    public function validateAndFetchCard(Request $request, bool $needsColor = false)
    {
        // 1. Eingabe validieren
        $validated = $request->validate([
            'card_id' => 'required|integer|exists:cards,id',
            'action_id' => 'required|integer|exists:actions,id'
        ]);
        if ($needsColor) {
            $request->validate([
                'color_id' => 'required|integer|exists:colors,id',
            ]);
        }

        // 2. Karte aus der Datenbank holen
        return Card::where('id', $validated['card_id'])
            ->whereHas('action', function ($query) use ($validated) {
                $query->where('actions.id', $validated['action_id']);
            })
            ->first();
    }

    public function skip(Request $request): JsonResponse
    {

        // 1. Helferfunktion aufrufen
        $card = $this->validateAndFetchCard($request);

        // 2. Test ob gültige Karte und Aktion
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => "Karte nicht gefunden oder Aktion nicht zugeordnet.",
            ], 404);
        }

        // 3. Aktion durchführen
        if ($this->gameController->direction) {
            $this->gameController->currentPlayerIndex = ($this->gameController->currentPlayerIndex + 2) % count(
                $this->gameController->players);
        } else {
            $this->gameController->currentPlayerIndex = ($this->gameController->currentPlayerIndex - 2 + count(
                $this->gameController->players)) % count($this->gameController->players);
        }

        // 4. Ergebnis zurückgeben
        return response()->json([
            'success' => true,
            'message' => "Aktion '{$card->action->first()->action_name}' erfolgreich validiert."
        ], 200);
    }

    public function reverse(Request $request): JsonResponse
    {
        // 1. Helferfunktion aufrufen
        $card = $this->validateAndFetchCard($request);

        // 2. Test ob gültige Karte und Aktion
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Karte nicht gefunden oder Aktion nicht zugeordnet.'
            ], 404);
        }

        // 3. Aktion durchführen
        $this->gameController->direction = !$this->gameController->direction;

        if (count($this->gameController->players) === 2) {
            return $this->skip($request);
        }

        if ($this->gameController->direction) {
            $this->gameController->currentPlayerIndex = ($this->gameController->currentPlayerIndex + 1) % count(
                $this->gameController->players);
        } else {
            $this->gameController->currentPlayerIndex = ($this->gameController->currentPlayerIndex - 1 + count(
                $this->gameController->players)) % count($this->gameController->players);
        }

        // 4. Ergebnis zurückgeben
        return response()->json([
            'success' => true,
            'message' => "Aktion '{$card->action->first()->action_name}' erfolgreich validiert.",
        ], 200);
    }

    public function numberedCard(Request $request): JsonResponse
    {
        // 1. Helferfunktion aufrufen
        $card = $this->validateAndFetchCard($request);

        // 2. Fehlerfall, wenn ungültig
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Karte nicht gefunden oder Aktion nicht zugeordnet.'
            ], 404);
        }

        // 3. Aktion durchführen
        if ($this->gameController->direction) {
            $this->gameController->currentPlayerIndex = ($this->gameController->currentPlayerIndex + 1) % count(
                $this->gameController->players);
        } else {
            $this->gameController->currentPlayerIndex = ($this->gameController->currentPlayerIndex - 1 + count(
                $this->gameController->players)) % count($this->gameController->players);
        }

        // 4. Ergebnis zurückgeben
        return response()->json([
            'success' => true,
            'message' => "Aktion '{$card->action->first()->action_name}' erfolgreich validiert."
        ], 200);
    }

    public function plusTwo(Request $request): JsonResponse
    {
        // 1. Helferfunktion aufrufen
        $card = $this->validateAndFetchCard($request);

        // 2. Test ob gültige Karte und Aktion
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Karte nicht gefunden oder Aktion nicht zugeordnet.'
            ], 404);
        }

        // 3. Aktion durchführen
        $drawnCards = collect();

        for ($i = 0 ; $i < 2; $i++) {
           $drawnCards->push($this->gameController->drawCard());
        }

        // startGame ist nur zum Testen
        $this->gameController->startGame();

        $currentPlayerId = $this->gameController->currentPlayer->id;
        $currentPlayerHand = collect($this->gameController->hands[$currentPlayerId]);

        $this->gameController->hands[$currentPlayerId] = $currentPlayerHand->merge($drawnCards);



        // 4. Ergebnis zurückgeben
        return response()->json([
            'success' => true,
            'message' => "Aktion '{$card->action->first()->action_name}' erfolgreich validiert.",
            'drawnCards' => $drawnCards,
            'currentPlayerHand' => $this->gameController->hands[$currentPlayerId],
        ], 200);
    }

    public function wild(Request $request): JsonResponse
    {
        // 1. Helferfunktion aufrufen
        $card = $this->validateAndFetchCard($request, true);

        // 2. Test ob gültige Karte und Aktion
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Karte nicht gefunden oder Aktion nicht zugeordnet.'
            ], 404);
        }

        // 3. Aktion durchführen
        $color = Color::find($request->input('color_id'));

        // 4. Ergebnis zurückgeben
        return response()->json([
            'success' => true,
            'message' => "Aktion '{$card->action->first()->action_name}' erfolgreich validiert. Farbe auf {$color->color} geändert.",
            'color' => $color->color,
        ]);
    }

    public function plusFour(Request $request): JsonResponse
    {
        // 1. Helferfunktion aufrufen
        $card = $this->validateAndFetchCard($request, true);

        // 2. Test ob gültige Karte und Aktion
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Karte nicht gefunden oder Aktion nicht zugeordnet.'
            ], 404);
        }

        // 3. Aktion durchführen

        $drawnCards = collect();

        for ($i = 0; $i < 4; $i++) {
            $drawnCards->push($this->gameController->drawCard());
        }

        // startGame ist nur zum Testen
        $this->gameController->startGame();

        $currentPlayerId = $this->gameController->currentPlayer->id;
        $currentPlayerHand = collect($this->gameController->hands[$currentPlayerId]);

        $this->gameController->hands[$currentPlayerId] = $currentPlayerHand->merge($drawnCards);

        $color = Color::find($request->input('color_id'));



        // 4. Ergebnis zurückgeben
        return response()->json([
            'success' => true,
            'message' => "Aktion '{$card->action->first()->action_name}' erfolgreich validiert. Farbe auf {$color->color} geändert.",
            'color' => $color->color,
            'drawnCards' => $drawnCards,
            'currentPlayerHand' => $this->gameController->hands[$currentPlayerId],
        ]);
    }
}
