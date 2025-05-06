<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Action;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ActionController extends Controller
{
    public $players= [
        [
            'id' => 1,
            'name' => 'Player 1',
        ],
        [
            'id' => 2,
            'name' => 'Player 2',
        ],
        [
            'id' => 3,
            'name' => 'Player 3',
        ],
        [
            'id' => 4,
            'name' => 'Player 4',
        ],
    ];
    public $currentPlayerIndex = 0;
    public $direction= true;

    public function skip(Request $request): JsonResponse
    {
        // 1. Eingabe validieren
        $validated = $request->validate([
            'card_id' => 'required|integer|exists:cards,id',
            'action_id' => 'required|integer|exists:actions,id',
        ]);

        // 2. Karte aus der Datenbank holen
        $card = Card::where('id', $validated['card_id'])
            ->whereHas('action', function ($query) use ($validated) {
                $query->where('actions.id', $validated['action_id']);
            })

            ->first();

        // 3. Test ob gültige Karte und Aktion
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => "Karte #{$validated['card']} mit Aktion nicht gefunden oder ungültige Kombination.",
            ], 404);
        }

        // 4. Aktion durchführen
        if ($this->direction){
            $this->currentPlayerIndex = ($this->currentPlayerIndex + 2) % count($this->players);
        } else {
            $this->currentPlayerIndex = ($this->currentPlayerIndex - 2 + count($this->players)) % count($this->players);
        }

        return response()->json([
            'success' => true,
            'message' => "Aktion '{$card->action->first()->action_name}' erfolgreich validiert."
        ], 200);
    }

    public function reverse(Request $request): JsonResponse
    {
        // 1. Eingabe validieren
        $validated = $request->validate([
            'card_id' => 'required|integer|exists:cards,id',
            'action_id' => 'required|integer|exists:actions,id'
        ]);

        // 2. Karte aus der Datenbank holen
        $card = Card::where('id', $validated['card_id'])
        ->whereHas('action', function ($query) use ($validated) {
            $query->where('actions.id', $validated['action_id']);
        })

        ->first();

        // 3. Test ob gültige Karte und Aktion
        if (!$card) {
            return response()->json([
                'message' => 'Karte nicht gefunden oder Aktion nicht zugeordnet.'
            ], 404);
        }

        // 4. Aktion durchführen
        if ($this->direction){
            $this->currentPlayerIndex = ($this->currentPlayerIndex + 1) % count($this->players);
        } else {
            $this->currentPlayerIndex = ($this->currentPlayerIndex - 1 + count($this->players)) % count($this->players);
        }

        // 5. Ergebnis zurückgeben
        return response()->json([
            'success' => true,
            'message' => "Aktion '{$card->action->first()->action_name}' erfolgreich validiert.",
        ], 200);
    }

    public function wild(Request $request): JsonResponse
    {
        // 1. Eingabe validieren
        $validated = $request->validate([
            'card_id' => 'required|integer|exists:cards,id',
            'action_id' => 'required|integer|exists:actions,id',
            'color_id' => 'required|integer|exists:colors,id'
        ]);

        // 2. Karte aus der Datenbank holen
        $card = Card::where('id', $validated['card_id'])
        ->whereHas('action', function ($query) use ($validated) {
            $query->where('actions.id', $validated['action_id']);
        })
        ->first();

        // 3. Test ob gültige Karte und Aktion
        if (!$card) {
            return response()->json([
                'message' => 'Karte nicht gefunden oder Aktion nicht zugeordnet.'
            ], 404);
        }

        // 4. Aktion durchführen
        $color = Color::where('id', $validated['color_id'])->first();

        // 5. Ergebnis zurückgeben
        return response()->json([
            'success' => true,
            'message' => "Aktion '{$validated['action_id']}' erfolgreich durchgeführt. Farbe auf {$color->color} geändert.",
            'color' => $color->color,
        ]);
    }

    public function plusTwo(Request $request): JsonResponse
    {
        // 1. Eingabe validieren
        $validated = $request->validate([
            'card_id' => 'required|integer|exists:cards,id',
            'action_id' => 'required|integer|exists:actions,id'
        ]);

        // 2. Karte aus der Datenbank holen
        $card = Card::where('id', $validated['card_id'])
        ->whereHas('action', function ($query) use ($validated) {
            $query->where('actions.id', $validated['action_id']);
        })
        ->first();

        // 3. Test ob gültige Karte und Aktion
        if (!$card) {
            return response()->json([
                'message' => 'Karte nicht gefunden oder Aktion nicht zugeordnet.'
            ], 404);
        }

        // 4. Aktion durchführen
        $drawnCards = [];

        for( $i = 0; $i < 2; $i++) {
            $card = Card::with('action')->inRandomOrder()->first();
            $drawnCards[] = $card;
        }

        // 5. Ergebnis zurückgeben
        return response()->json([
            'success' => true,
            'message' => "Aktion '{$card->action->first()->action_name}' erfolgreich validiert."
        ], 200);
    }

    public function plusFour(Request $request): JsonResponse
    {
        // 1. Eingabe validieren
        $validated = $request->validate([
            'card_id' => 'required|integer|exists:cards,id',
            'action_id' => 'required|integer|exists:actions,id',
            'color_id' => 'required|integer|exists:colors,id'
        ]);

        // 2. Karte aus der Datenbank holen
        $card = Card::where('id', $validated['card_id'])
        ->whereHas('action', function ($query) use ($validated) {
            $query->where('actions.id', $validated['action_id']);
        })
        ->first();

        // 3. Test ob gültige Karte und Aktion
        if (!$card) {
            return response()->json([
                'message' => 'Karte nicht gefunden oder Aktion nicht zugeordnet.'
            ], 404);
        }

        // 4. Aktion durchführen
        $drawnCards = [];

        for( $i = 0; $i < 4; $i++) {
            $card = Card::with('action')->inRandomOrder()->first();
            $drawnCards[] = $card;
        }

        $color = Color::where('id', $validated['color_id'])->first();

        // 5. Ergebnis zurückgeben
        return response()->json([
            'success' => true,
            'message' => "Aktion '{$validated['action_id']}' erfolgreich durchgeführt. Farbe auf {$color->color} geändert.",
        ]);
    }

    public function numberedCard(Request $request): JsonResponse
    {
        // 1. Eingabe validieren
        $validated = $request->validate([
            'card_id' => 'required|integer|exists:cards,id',
            'action_id' => 'required|integer|exists:actions,id'
        ]);

        // 2. Karte aus der Datenbank holen
        $card = Card::with('action')
        ->where('id', $validated['card_id'])
        ->whereHas('action', function ($query) use ($validated) {
            $query->where('actions.id', $validated['action_id']);
        })
        ->first();

        // 3. Fehlerfall, wenn ungültig
        if (!$card) {
            return response()->json([
                'message' => 'Karte nicht gefunden oder Aktion nicht zugeordnet.'
            ], 404);
        }

        // 4. Aktion durchführen
        if ($this->direction){
            $this->currentPlayerIndex = ($this->currentPlayerIndex + 1) % count($this->players);
        } else {
            $this->currentPlayerIndex = ($this->currentPlayerIndex - 1 + count($this->players)) % count($this->players);
        }

        // 5. Ergebnis zurückgeben
        return response()->json([
            'success' => true,
            'message' => "Aktion '{$card->action->first()->action_name}' erfolgreich validiert."
        ], 200);
    }
}
