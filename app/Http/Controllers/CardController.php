<?php

namespace App\Http\Controllers;
use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    // Gibt die Karte als Array mit IDs von Bild, Farbe und Aktionen zurück
    public function formatCard($card) {
        return [
            'id' => $card->id,
            'image_id' => $card->image_id,
            'color_id' => $card->color_id,
            'action_id' => $card->action->pluck('id')
        ];
    }

    // Alle Karten abrufen
    public function index() {
        $cards = Card::with('action')->get();
        return $cards->map([$this, 'formatCard']);
    }

    // Eine spezifische Karte abrufen
    public function show($id) {
        $card = Card::with('action')->find($id);
        if (!$card) {
            return response()->json(['message' => 'Karte nicht gefunden'], 404);
        }
        return response()->json($this->formatCard($card));
    }

    // Neue Karte erstellen
    public function store(Request $request) {
        // placeholder, wird später in Requests sein
        $request->validate([
            'color_id' => 'required|integer',
            'image_id' => 'required|integer',
            'action_id' => 'required|array',
            'action_id.*' => 'integer|exists:actions,id',
        ]);
        $card = Card::with('action')->create([
            'color_id' => $request->color_id,
            'image_id' => $request->image_id,
        ]);
        $card->action()->attach($request->action_id);

        if(!$card) {
            return response()->json(['message' => 'Karte nicht erstellt'], 500);
        }

        return response()->json([
            'message' => 'Karte erfolgreich erstellt',
            'card' => $this->formatCard($card),
        ]);
    }

    // Vorhandene Karte akutalisieren
    public function update(Request $request, $id) {
        // placeholder,  wird später in Requests sein
        $request->validate([
            'color_id' => 'required|integer',
            'image_id' => 'required|integer',
            'action_id' => 'required|array',
            'action_id.*' => 'integer|exists:actions,id',
        ]);

        $card = Card::with('action')->find($id);
        if (!$card) {
            return response()->json(['message' => 'Karte nicht gefunden'], 404);
        }

        $card->update([
            'color_id' => $request->color_id,
            'image_id' => $request->image_id,
        ]);
        $card->action()->sync($request->action_id);

        $card->load('action');

        return response()->json([
            'message' => 'Karte erfolgreich aktualisiert',
            'card' => $this->formatCard($card),
        ]);
    }

    // Karte löschen
    public function destroy($id) {
        $card = Card::with('action')->find($id);
        if (!$card) {
            return response()->json(['message' => 'Karte nicht gefunden'], 404);
        }

        $card->delete();

        return response()->json([
            'message' => 'Karte erfolgreich gelöscht',
            'card' => $this->formatCard($card),
        ]);
    }
}
