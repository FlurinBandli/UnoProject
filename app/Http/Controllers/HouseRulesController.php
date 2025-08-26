<?php

namespace App\Http\Controllers;

use App\Models\HouseRule;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HouseRulesController extends Controller
{

    // Helferfunktion zum Überprüfen, ob eine Hausregel aktiviert ist
    public function isRuleEnabled(string $identifier): bool
    {
        // Überprüfen, ob die Hausregel existiert und aktiviert ist
        return HouseRule::where('identifier', $identifier)
            ->where('enabled', true)
            ->exists();
    }

    // Alle Hausregeln abrufen
    public function index()
    {
        return response()->json(HouseRule::all());
    }

    // Hausregel aktivieren/deaktivieren
    public function toggle($id): JsonResponse
    {
        $houseRule = HouseRule::find($id);

        // Überprüfen, ob die Hausregel existiert
        if (!$houseRule) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel nicht gefunden',
            ], 404);
        }

        // Aktivieren oder Deaktivieren der Hausregel
        $houseRule->enabled = !$houseRule->enabled;
        $houseRule->save();

        // Rückgabe der aktualisierten Hausregel
        return response()->json([
            'success' => true,
            'message' => $houseRule->enabled ? 'Hausregel aktiviert' : 'Hausregel deaktiviert',
            'house_rule' => $houseRule,
        ], 200);
    }

    // Eine spezifische Hausregel abrufen
    public function show($id)
    {
        $houseRule = HouseRule::find($id);
        if ($houseRule) {
            return response()->json($houseRule);
        } else {
            return response()->json(['message' => 'Hausregel nicht gefunden'], 404);
        }
    }

    // Neue Hausregel erstellen
    public function store(Request $request)
    {
        // Eingabe validieren
        $validated = $request->validate([
            'identifier' => 'required|string|max:255|unique:house_rules',
            'name_en' => 'required|string|max:255',
            'name_de' => 'required|string|max:255',
            'description_en' => 'required|string|max:255',
            'description_de' => 'required|string|max:255',
            'enabled' => 'required|boolean',
        ]);

        $houseRule = HouseRule::create($validated);

        if (!$houseRule) {
            return response()->json(['message' => 'Hausregel konnte nicht erstellt werden']);
        }

        return response()->json([
            'message' => 'Hausregel erfolgreich erstellt',
            'house_rule' => $houseRule,
        ]);
    }
}
