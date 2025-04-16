<?php

namespace App\Http\Controllers;
use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public $id = 0;
    public $image_id = 0;
    public $color_id = 0;
    public $action_id = 0;

    public function formatCard($card) {
        return [
            'id' => $card->id,
            'image_id' => $card->image_id,
            'color_id' => $card->color_id,
            'actions' => $card->action->pluck('action_name')
        ];
    }

    public function index() {
        $cards = Card::with('action')->get();
        return $cards->map([$this, 'formatCard']);
    }

    public function show($id) {
        $card = Card::with('action')->find($id);
        return response()->json([$this->formatCard($card)]);
    }

    public function store(Request $request) {
        // placeholder, will be in requests later
        $request->validate([
            'color_id' => 'required|integer',
            'image_id' => 'required|integer',
            'action_id' => 'required|array',
            'action_id.*' => 'integer|exists:actions,id',
        ]);
        $card = Card::create([
            'color_id' => $request->color_id,
            'image_id' => $request->image_id,
        ]);
        $card->action()->attach($request->action_id);

        return response()->json([
            'message' => 'Card created successfully',
            'card' => $card->load('color', 'picture', 'action')
        ]);
    }

    public function update(Request $request, $id) {
        // placeholder, will be in requests later
        $request->validate([
            'color_id' => 'required|integer',
            'image_id' => 'required|integer',
            'action_id' => 'required|array',
            'action_id.*' => 'integer|exists:actions,id',
        ]);
        $card = Card::find($id);
        $card->update([
            'color_id' => $request->color_id,
            'image_id' => $request->image_id,
        ]);
        $card->action()->sync($request->action_id);
        return response()->json([
            'message' => 'Card updated successfully',
            'card' => $card->load('color', 'picture', 'action')
        ]);
    }

    public function destroy($id) {
        $card = Card::find($id);
        if (!$card) {
            return response()->json(['message' => 'Card not found'], 404);
        }
        $card->delete();
        return response()->json(['message' => 'Card deleted successfully']);
    }
}
