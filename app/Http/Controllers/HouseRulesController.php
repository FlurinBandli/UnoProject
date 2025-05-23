<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Http\Controllers\ActionController;
use App\Models\HouseRule;
use Illuminate\Http\Request;
use Illuminate\Http\jsonResponse;

class HouseRulesController extends Controller
{

    private $gameController;

    public function __construct(ActionController $actionController)
    {
        $this->actionController = $actionController;
    }

    // Helferfunktion zum Überprüfen, ob eine Hausregel aktiviert ist
    public function isRuleEnabled(string $name): bool
    {
        // Überprüfen, ob die Hausregel existiert und aktiviert ist
        return HouseRule::where('name', $name)
            ->where('enabled', true)
            ->exists();
    }

    // Helferfunktion zum Validieren einer Hausregel
    public function validateRule(Request $request)
    {
        // Eingabe validieren
        $validated = $request->validate([
            'player_id' => 'required|integer|exists:players,id',
            'card_id' => 'required|integer|exists:cards,id',
        ]);
    }

    // Alle Hausregeln abrufen
    public function index()
    {
        $houseRules = HouseRule::all();
        return response()->json($houseRules);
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
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:house_rules',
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

    // Vorhandene Hausregel aktualisieren
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:house_rules,name,' .$id,
            'description_en' => 'required|string|max:255',
            'description_de' => 'required|string|max:255',
            'enabled' => 'required|boolean',
        ]);

        $houseRule = HouseRule::find($id);

        if (!$houseRule) {
            return response()->json(['message' => 'Hausregel nicht gefunden'], 404);
        }

        $houseRule->update($validated);

        return response()->json([
            'message' => 'Hausregel erfolgreich aktualisiert',
            'house_rule' => $houseRule,
        ]);
    }

    // Hausregel löschen
    public function destroy($id)
    {
        $houseRule = HouseRule::find($id);

        if (!$houseRule) {
            return response()->json(['message' => 'Hausregel nicht gefunden'], 404);
        }

        $houseRule->delete();

        return response()->json([
            'message' => 'Hausregel erfolgreich gelöscht',
            'deleted_rule' => $houseRule,
        ]);
    }

    public function throwIn(Request $request) : JsonResponse
    {
        $validated = $this->validateRule($request);

        if (!$this->isRuleEnabled('throwIn')) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel nicht aktiviert',
            ]);
        }

        $playerId = $validated['player_id'];
        $cardId = $validated['card_id'];

        $hand = collect($this->actionController->hands[$playerId] ?? []);
        $card = $hand->firstWhere('id', $cardId);

        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Spieler hat diese Karte nicht.',
            ]);
        }

        $topCard = $this->actionController->topCard;

        $isMatch = $card['color_id'] == $topCard['color_id'] && $card['action_id'] == $topCard['action_id'];

        if(!$isMatch) {
            return response()->json([
                'success' => false,
                'message' => 'Karte passt nicht zur obersten Karte.',
            ]);
        }

        $this->actionController->topCard = $card;
        $this->actionController->hands[$playerId] = $hand->reject(function ($c) use ($cardId) {
            return $c['id'] == $cardId;
         })->values()->all();

        return response()->json([
            'success' => true,
            'message' => 'Karte erfolgreich gespielt.',
            'topCard' => $this->actionController->topCard,
        ]);
    }

    public function drawUntilPlayable(Request $request) :JsonResponse
    {
        $validated = $this->validateRule($request);

        if (!$this->isRuleEnabled('drawUntilPlayable')) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel nicht aktiviert',
            ]);
        }

        $playerId = $validated['player_id'];
        $playerCount = count($this->actionController->players);

        if($playerCount != 2) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel gilt nur für zwei Spieler.',
            ]);
        }

        $hand = collect($this->actionController->hands[$playerId] ?? []);
        $topCard = $this->actionController->topCard;


        return response()->json([
            'success' => true,
            'message' => 'Hausregel aktiviert',
        ]);
    }

    public function stackPlusTwo(Request $request) :JsonResponse
    {
        $validated = $this->validateRule($request);

        if (!$this->isRuleEnabled('stackPlusTwo')) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel nicht aktiviert',
            ]);
        }

        if ($this->actionController->topCard->action_id == 13) {}
    }

    public function stackPlusFour(Request $request) :JsonResponse
    {
        $validated = $this->validateRule($request);

        if (!$this->isRuleEnabled('stackPlusFour')) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel nicht aktiviert',
            ]);
        }

        if($this->actionController->topCard->action_id == 14) {}
    }

    public function stackTwoOnFourSameColor(Request $request) :JsonResponse
    {
        $validated = $this->validateRule($request);

        if (!$this->isRuleEnabled('stackTwoOnFourSameColor')) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel nicht aktiviert',
            ]);
        }

        $playerId = $validated['player_id'];

        return response()->json([
            'success' => true,
            'message' => 'Hausregel aktiviert',
            'topCard' => $this->actionController->topCard,
            'playerId' => $playerId,
        ]);
    }
}
