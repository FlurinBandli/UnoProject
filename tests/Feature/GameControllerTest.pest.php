<?php

use App\Models\Card;
use App\Models\User;

//Testmethoden

    it('performs drawStartingHand', function () {
        $result = drawStartingHand();

        expect($result)->toBe(7);
    });


    it('draws a card', function () {

    });

