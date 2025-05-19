<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlayerUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class PlayerController extends Controller
{
    /*
    *list of cards
    *play card
    *draw card
    *return cards to stack
    *call uno
    */
    private $cards = null;

    public function __construct($cardsAsParam=null) {
        $this->$cards =$cardsAsParam;
    }

    public function playCard($card_id)
    {
        $card = $this->cards->where('id', $card_id)->first();
        if ($card) {
            // Logic to play the card
            // For example, remove the card from the player's hand
            $this->cards = $this->cards->where('id', '!=', $card_id);
            return Redirect::back()->with('message', 'Card played successfully!');
        }
        return Redirect::back()->with('error', 'Card not found!');
    }
    public function takeCard($card_stack)
    {
        // Logic to draw a card
        // For example, add a new card to the player's hand
        $newCard = $card_stack->pop(); // Assuming $card_stack is a collection of cards
        $this->cards->push($newCard);
        $card_stack->removeOne($newCard); // Remove the drawn card from the stack
        return Redirect::back()->with('message', 'Card drawn successfully!');
    }
    public function deletUser($card_stack, $cards)
    {
        // Logic to return cards to the stack
        // For example, add the player's cards back to the stack
        foreach ($cards as $card) {
            $card_stack->push($card);
        }
        $this->cards = collect(); // Clear the player's hand
        return Redirect::back()->with('message', 'Cards returned to the stack successfully!');
    }
    public function callUno()
    {
        // Logic to call Uno
        // For example, check if the player has only one card left
        if ($this->cards->count() == 1) {
            return Redirect::back()->with('message', 'Uno called!');
        }
        return Redirect::back()->with('error', 'You must have only one card to call Uno!');
    }

}
