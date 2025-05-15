<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HouseRulesController extends Controller
{
    public function throwIn()
    {
        if ($this->topCard->color_id == $card->color_id && $this->topCard->action_id == $card->action_id) {}
    }

    public function drawUntilPlayable()
    {
        if ($playerCount == 2) {}
    }

    public function stackPlusTwo()
    {
        if ($this->topCard->action_id == 13) {}
    }

    public function stackPlusFour()
    {

    }

    public function stackPlusTwoPlusFourSameColor()
    {

    }
}
