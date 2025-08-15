<?php

namespace App\Http\Controllers;

use App\Models\Card;
// use App\Http\Controllers\ActionController;
use App\Models\HouseRule;
use Illuminate\Http\Request;
use Illuminate\Http\jsonResponse;

class HouseRulesController extends Controller
{

    // private $actionController;

    // public function __construct(ActionController $actionController)
    // {
    //     $this->actionController = $actionController;
    // }

    // Helferfunktion zum Überprüfen, ob eine Hausregel aktiviert ist
    public function isRuleEnabled(string $identifier): bool
    {
        // Überprüfen, ob die Hausregel existiert und aktiviert ist
        return HouseRule::where('identifier', $identifier)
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

    // Vorhandene Hausregel aktualisieren
    public function update(Request $request, $id)
    {
        // Eingabe validieren
        $validated = $request->validate([
            'identifier' => 'required|string|max:255|unique:house_rules,identifier,' .$id,
            'name_en' => 'required|string|',
            'name_de' => 'required|string|',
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

    // Hausregeln für das Spiel

    // Spieler kann eine Karte werfen, die zur obersten Karte passt, ohne am Zug zu sein
    public function throwIn(Request $request) : JsonResponse
    {
        // $validated = $this->validateRule($request);

        // // Überprüfen, ob die Hausregel aktiviert ist
        // if (!$this->isRuleEnabled('throwIn')) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Hausregel nicht aktiviert',
        //     ]);
        // }

        // $playerId = $validated['player_id'];
        // $cardId = $validated['card_id'];

        // $hand = collect($this->actionController->hands[$playerId]);
        // $card = $hand->firstWhere('id', $cardId);

        // if (!$card) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Spieler hat diese Karte nicht.',
        //     ]);
        // }

        // // Überprüfen, ob die Karte zur obersten Karte passt
        // $topCard = $this->actionController->topCard;

        // $topCardActions = $topCard->action->pluck('action_name')->toArray();
        // $playerCardActions = $card->action->pluck('action_name')->toArray();

        // $sameColor = $card->color_id == $topCard->color_id;
        // $sharedAction = $topCardActions == $playerCardActions;

        // $isMatch = $sameColor && $sharedAction;

        // if(!$isMatch) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Karte passt nicht zur obersten Karte.',
        //     ]);
        // }

        // $this->actionController->storePlayerCards();

        // // Nachricht, nach erfolgreichem Ausführen der Funktion
         return response()->json([
           'success' => true,
            'message' => 'Karte erfolgreich gespielt.',
         ]);
    }

    public function drawUntilPlayable(Request $request) :JsonResponse
    {
        $foundPlayableCard = false;
        /*$validated = $this->validateRule($request);

        // Überprüfen, ob die Hausregel aktiviert ist
        if (!$this->isRuleEnabled('drawUntilPlayable')) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel nicht aktiviert',
            ]);
        }

        // Spieleranzahl überprüfen
        $playerId = $validated['player_id'];
        $currentPlayerCount = count($this->actionController->players);

        if($currentPlayerCount != 2) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel gilt nur für zwei Spieler.',
            ]);
        }

        // Überprüfen, ob der Spieler eine Karte spielen kann
        $hand = collect($this->actionController->hands[$playerId]);
        $topCard = $this->actionController->topCard;


        foreach ($this->actionController->hands[$this->actionController->currentPlayer->id] as $card) {
            if ($card->action == $topCard->action || $card->color_id == $topCard->color_id) {
                $foundPlayableCard = true;
                break;
            }
        }*/

        return response()->json([
            'success' => true,
            'message' => $foundPlayableCard ? 'Spielbare Karte gefunden.' : 'Keine spielbare Karte gefunden.',
        ]);
    }

    public function stackPlusTwo(Request $request) :JsonResponse
    {
        $validated = $this->validateRule($request);

        // Überprüfen, ob die Hausregel aktiviert ist
        if (!$this->isRuleEnabled('stackPlusTwo')) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel nicht aktiviert',
            ]);
        }

        $playerId = $validated['player_id'];
        $cardId = $validated['card_id'];
        $topCard=null;
        /*$topCard = $this->actionController->topCard;
        $topCardActions = $topCard->action->pluck('action_name')->toArray();

        // Überprüfen, ob sowohl die oberste Karte als auch die gespielte Karte eine +2 Karte ist
        if(!in_array('+2', $topCardActions)) {
            return response()->json([
                'success' => false,
                'message' => 'Die oberste Karte ist keine +2 Karte.',
            ]);
        }

        $playerCard = Card::with('action')->find($cardId);
        $playerCardActions = $playerCard->action->pluck('action_name')->toArray();

        //
        if(!in_array('+2', $playerCardActions)) {
            return response()->json([
                'success' => false,
                'message' => 'Diese Karte ist keine +2 Karte.',
            ]);
        }
        */
        return response()->json([
            'success' => true,
            'message' => '+2 Karte gestapelt. Nächster Spieler muss ziehen.',
            'topCard' => $topCard,
        ]);
    }

    public function stackPlusFour(Request $request) :JsonResponse
    {
        $validated = $this->validateRule($request);

        // Überprüfen, ob die Hausregel aktiviert ist
        if (!$this->isRuleEnabled('stackPlusFour')) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel nicht aktiviert',
            ]);
        }

        $playerId = $validated['player_id'];
        $cardId = $validated['card_id'];

        $topCard = null;
       /* $topCardActions = $topCard->action->pluck('action_name')->toArray();

        // Überprüfen, ob sowohl die oberste Karte als auch die gespielte Karte eine +4 Karte ist
        if(!in_array('+4', $topCardActions)) {
            return response()->json([
                'success' => false,
                'message' => 'Die oberste Karte ist keine +4 Karte.',
            ]);
        }

        $playerCard = Card::with('action')->find($cardId);
        $playerCardActions = $playerCard->action->pluck('action_name')->toArray();

        if(!in_array('+4', $playerCardActions)) {
            return response()->json([
                'success' => false,
                'message' => 'Diese Karte ist keine +4 Karte.',
            ]);
        }
*/
        return response()->json([
            'success' => true,
            'message' => '+4 Karte gestapelt. Nächster Spieler muss ziehen.',
            'topCard' => $topCard,
        ]);
    }

    public function stackTwoOnFourSameColor(Request $request) :JsonResponse
    {
        $validated = $this->validateRule($request);

        // Überprüfen, ob die Hausregel aktiviert ist
        if (!$this->isRuleEnabled('stackTwoOnFourSameColor')) {
            return response()->json([
                'success' => false,
                'message' => 'Hausregel nicht aktiviert',
            ]);
        }

        $playerId = $validated['player_id'];
        $cardId = $validated['card_id'];
        $topCard =null;
       /* $topCard = $this->actionController->topCard;
        $topCardActions = $topCard->action->pluck('action_name')->toArray();

        // Überprüfen, ob die oberste Karte eine +4 Karte ist
        if(!in_array('+4', $topCardActions)) {
            return response()->json([
                'success' => false,
                'message' => 'Die oberste Karte ist keine +4 Karte.',
            ]);
        }

        $playerCard = Card::with('action')->find($cardId);
        $playerCardActions = $playerCard->action->pluck('action_name')->toArray();

        // Überprüfen, ob die gespielte Karte eine +2 Karte ist und die gleiche Farbe wie die oberste Karte hat
        if(!in_array('+2', $playerCardActions) || $topCard->color_id == $playerCard->color_id) {
            return response()->json([
                'success' => false,
                'message' => 'Diese Karte ist keine +2 Karte oder hat die falsche Farbe.',
            ]);
        }*/

        return response()->json([
            'success' => true,
            'message' => 'Hausregel aktiviert',
            'topCard' => $topCard,
            'playerId' => $playerId,
        ]);
    }
}
