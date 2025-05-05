<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Action;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ActionController extends Controller
{
    public array $validActions = [
        '0',
        '1',
        '2',
        '3',
        '4',
        '5',
        '6',
        '7',
        '8',
        '9',
        'reverse',
        'skip',
        '+2',
        '+4',
        'wild'
    ];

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
        'card' => 'required|integer|exists:cards,id',
        'action' => 'required|string',
    ]);

    // 2. Karte aus der Datenbank holen
    $card = Card::where('id', $validated['card'])
        ->whereHas('action', function ($query) use ($validated) {
            $query->where('action_name', $validated['action']);
        })
        ->first();

    // (Optional: Sollte nie passieren, da 'exists' schon prüft. Aber zur Sicherheit.)
    if (!$card) {
        return response()->json([
            'success' => false,
            'message' => "Karte #{$validated['card']} nicht gefunden.",
        ], 404);
    }

    // 3. Aktion prüfen – hier müsstest du je nach Anwendungsfall definieren,
    // was eine gültige Aktion ist. Beispiel:

    if (!in_array($validated['action'], $this->validActions)) {
        return response()->json([
            'success' => false,
            'message' => "Ungültige Aktion: {$validated['action']}.",
        ], 400);
    }

    // 4. Aktion durchführen
    if ($this->direction){
        $this->currentPlayerIndex = ($this->currentPlayerIndex + 2) % count($this->players);
    } else {
        $this->currentPlayerIndex = ($this->currentPlayerIndex - 2 + count($this->players)) % count($this->players);
    }
    // return $this->players[$this->currentPlayerIndex];

    return response()->json([
        'success' => true,
        'message' => "Aktion '{$validated['action']}' erfolgreich durchgeführt. Aktueller Spieler: {$this->players[$this->currentPlayerIndex]['name']}",
    ], 200);
}

    public function reverse(Request $request): JsonResponse
    {
        //dd($request->all());

        // 1. Eingabe validieren
        $validated = $request->validate([
            'card' => 'required|integer|exists:cards,id',
            'action' => 'required|string'
        ]);
        $card = Card::where('id', $validated['card'])
        ->whereHas('action', function ($query) use ($validated) {
            $query->where('action_name', $validated['action']);
        })
        ->first();
        if (!$card) {
            return response()->json([
                'message' => 'Karte nicht gefunden oder Aktion nicht zugeordnet.'
            ], 404);
        }

        if ($this->direction){
            $this->currentPlayerIndex = ($this->currentPlayerIndex + 1) % count($this->players);
        } else {
            $this->currentPlayerIndex = ($this->currentPlayerIndex - 1 + count($this->players)) % count($this->players);
        }

        return response()->json([
            'success' => true,
            'message' => "Aktion '{$validated['action']}' erfolgreich durchgeführt. Aktueller Spieler: {$this->players[$this->currentPlayerIndex]['name']}",
        ], 200);

    }

    public function wild(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'card' => 'required|integer|exists:cards,id',
            'action' => 'required|string'
        ]);
        $card = Card::where('id', $validated['card'])
        ->whereHas('action', function ($query) use ($validated) {
            $query->where('action_name', $validated['action']);
        })
        ->first();
        if (!$card) {
            return response()->json([
                'message' => 'Karte nicht gefunden oder Aktion nicht zugeordnet.'
            ], 404);
        }
    }

    public function plusTwo(Request $request): JsonResponse
    {
        $drawnCards = [];

        for( $i = 0; $i < 2; $i++) {
            $card = Card::with('action')->inRandomOrder()->first();
            $drawnCards[] = $card;
        }
    }

    public function plusFour(Request $request): JsonResponse
    {
        $drawnCards = [];

        for( $i = 0; $i < 4; $i++) {
            $card = Card::with('action')->inRandomOrder()->first();
            $drawnCards[] = $card;
        }
    }
}
