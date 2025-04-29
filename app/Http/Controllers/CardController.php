<?php

namespace App\Http\Controllers;
use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    // function to format the card data
    public function formatCard($card) {
        return [
            'id' => $card->id,
            'image_id' => $card->image_id,
            'color_id' => $card->color_id,
            'actions' => $card->action->pluck('action_name')
        ];
    }

    // function to get all cards
    public function index() {
        $cards = Card::with('action')->get();
        return $cards->map([$this, 'formatCard']);
    }

    // function to get a card by id
    public function show($id) {
        $card = Card::with('action')->find($id);
        if (!$card) {
            return response()->json(['message' => 'Card not found'], 404);
        }
        return response()->json($this->formatCard($card));
    }

    // function to add a new card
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
            'card' => $this->formatCard($card->load('action')),
        ]);
    }

    // function to update a card
    public function update(Request $request, $id) {
        // placeholder, will be in requests later
        $request->validate([
            'color_id' => 'required|integer',
            'image_id' => 'required|integer',
            'action_id' => 'required|array',
            'action_id.*' => 'integer|exists:actions,id',
        ]);

        $card = Card::find($id);
        if (!$card) {
            return response()->json(['message' => 'Card not found'], 404);
        }

        $card->update([
            'color_id' => $request->color_id,
            'image_id' => $request->image_id,
        ]);
        $card->action()->sync($request->action_id);

        return response()->json([
            'message' => 'Card updated successfully',
            'card' => $this->formatCard($card->load('action'))
        ]);
    }

    // function to delete a card
    public function destroy($id) {
        $card = Card::find($id);
        if (!$card) {
            return response()->json(['message' => 'Card not found'], 404);
        }

        $card->delete();

        return response()->json(['message' => 'Card deleted successfully']);
    }
}
