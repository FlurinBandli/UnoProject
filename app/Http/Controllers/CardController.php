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

    public function store(Request $request) {}

    public function update(Request $request, $id) {}

    public function destroy($id) {}
}
