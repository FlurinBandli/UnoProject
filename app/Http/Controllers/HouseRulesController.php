<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Http\Controllers\ActionController;
use App\Models\HouseRule;
use Illuminate\Http\Request;
use Illuminate\Http\jsonResponse;

class HouseRulesController extends Controller
{

    private $actionController;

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
        return $request->validate([
            'player_id' => 'required|integer|exists:users,id',
            'card_id' => 'required|integer|exists:cards,id',
        ]);
    }

    // Hausregel aktivieren/deaktivieren
    public function toggle($id) :JsonResponse
    {
        $houseRule = HouseRule::find($id);

        if (!$houseRule) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel nicht gefunden',
            ], 404);
        }

        $houseRule->enabled = !$houseRule->enabled;
        $houseRule->save();

        return response()->json([
            'success' => true,
            'message' => $houseRule->enabled ? 'Hausregel aktiviert' : 'Hausregel deaktiviert',
            'house_rule' => $houseRule,
        ], 200);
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

        $cardActions = isset($card['actions']) ? $card['actions'] :
            (is_object($card) && $card->action ? $card->action->pluck('action_name')->toArray() : []);

        $topCardActions = isset($topCard['actions']) ? $topCard['actions'] :
            (is_object($topCard) && $topCard->action ? $topCard->action->pluck('action_name')->toArray() : []);

        $sameColor = $card['color_id'] == $topCard['color_id'];
        $sharedAction = count(array_intersect($cardActions, $topCardActions)) > 0;

        $isMatch = $sameColor && $sharedAction;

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

        $this->actionController->storePlayerCards();

        return response()->json([
            'success' => true,
            'message' => 'Karte erfolgreich gespielt.',
            'topCard' => $this->actionController->formatCard($this->actionController->topCard),
            'playerHand' => $this->actionController->hands[$playerId],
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
        $drawnCards = [];
        $foundPlayableCard = false;

        foreach($hand as $card) {
            $cardActions = isset($card['actions']) ? $card['actions'] :
                (isset($card->action) ? $card->action->pluck('action_name')->toArray() : []);

            $topCardActions = isset($topCard['actions']) ? $topCard['actions'] :
                (isset($topCard->action) ? $topCard->action->pluck('action_name')->toArray() : []);

            if($card['color_id'] == $topCard['color_id'] ||
               count(array_intersect($cardActions, $topCardActions)) > 0) {
                $foundPlayableCard = true;
                break;
            }
        }

        while (!$foundPlayableCard) {
            $newCard = $this->actionController->drawCard();
            $drawnCards[] = $newCard;
            $hand->push($newCard);

            $this->actionController->hands[$playerId][] = $newCard;

            $newCardActions = isset($newCard['actions']) ? $newCard['actions'] : [];
            if ($newCard['color_id'] == $topCard['color_id'] ||
                count(array_intersect($newCardActions, $topCardActions)) > 0) {
                $foundPlayableCard = true;
            }
        }

        $this->actionController->storePlayerCards();

        return response()->json([
            'success' => true,
            'message' => $foundPlayableCard ? 'Spielbare Karte gefunden.' : 'Keine spielbare Karte gefunden.',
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

        $topCard = $this->actionController->topCard;
        $topCardActions = isset($topCard['actions']) ? $topCard['actions'] :
            (isset($topCard->action) ? $topCard->action->pluck('action_name')->toArray() : []);

        if(!in_array('+2', $topCardActions)) {
            return response()->json([
                'success' => false,
                'message' => 'Die oberste Karte ist keine +2 Karte.',
            ]);
        }

        $playerId = $validated['player_id'];
        $cardId = $validated['card_id'];

        $playerCard = Card::with('action')->find($cardId);
        $playerCardActions = $playerCard->action->pluck('action_name')->toArray();

        if(!in_array('+2', $playerCardActions)) {
            return response()->json([
                'success' => false,
                'message' => 'Diese Karte ist keine +2 Karte.',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => '+2 Karte gestapelt. Nächster Spieler muss ziehen.',
            'topCard' => $this->actionController->topCard,
        ]);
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
