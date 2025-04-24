<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\User;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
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
        'card' => 'required|integer|exists:cards,id',
        'action' => 'required|string'
    ]);

    // 2. Karte aus der Datenbank holen
    $card = Card::find($validated['card']);

    // (Optional: Sollte nie passieren, da 'exists' schon prüft. Aber zur Sicherheit.)
    if (!$card) {
        return response()->json([
            'success' => false,
            'message' => "Karte #{$validated['card']} nicht gefunden.",
        ], 404);
    }

    // 3. Aktion prüfen – hier müsstest du je nach Anwendungsfall definieren,
    // was eine gültige Aktion ist. Beispiel:
    $validActions = [ 'reverse','skip', '+2', '+4', 'wild'];
    if (!in_array($validated['action'], $validActions)) {
        return response()->json([
            'success' => false,
            'message' => "Ungültige Aktion: {$validated['action']}.",
        ], 400);
    }

    // 4. Aktion durchführen
    if ($this->direction){
        $this->currentPlayerIndex = ($this->currentPlayerIndex + 1) % count($this->players);
    } else {
        $this->currentPlayerIndex = ($this->currentPlayerIndex - 1 + count($this->players)) % count($this->players);
    }
    // return $this->players[$this->currentPlayerIndex];

    return response()->json([
        'success' => true,
        'message' => "Aktion '{$validated['action']}' erfolgreich durchgeführt. Aktueller Spieler: {$this->players[$this->currentPlayerIndex]['name']}",
    ], 200);
}


    public function reverse(Request $request): JsonResponse
    {
        // 1. Eingabe validieren
        $validated = $request->validate([
            'card' => 'required|integer|exists:cards,id',
            'action' => 'required|string'
        ]);

        // 2. Karte aus der Datenbank holen
        $card = Card::find($validated['card']);

        // (Optional: Sollte nie passieren, da 'exists' schon prüft. Aber zur Sicherheit.)
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => "Karte #{$validated['card']} nicht gefunden.",
            ], 404);
        }

        // 3. Aktion prüfen – hier müsstest du je nach Anwendungsfall definieren,
        // was eine gültige Aktion ist. Beispiel:
        $validActions = ['reverse'];
        if (!in_array($validated['action'], $validActions)) {
            return response()->json([
                'success' => false,
                'message' => "Ungültige Aktion: {$validated['action']}.",
            ], 400);
        }

        // 4. Aktion durchführen

        // return !$this->direction;
        $card['direction'] =  $card['direction'] == 1 ? 0 : 1;
        return response()->json([
        'success' => true,
        'message' => "Aktion '{$validated['action']}' erfolgreich durchgeführt. neue richtung : { $card}",
        ], 200);
    }
}
