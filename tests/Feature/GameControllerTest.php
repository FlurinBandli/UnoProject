<?php

use App\Models\Card;
use App\Models\User;
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;


    test('drawStartingHand assigns top card and 7 cards per player', function () {
        $players = User::limit(4)->get();

        $response = $this->postJson('/api/game/draw-starting-hand');
        $response->assertStatus(200);

        $topCard = $response->json('topCard');
        expect($topCard)->not->toBeNull();

        $hands = $response->json('hands');
        foreach ($hands as $hand) {
            expect($hand)->toHaveCount(7);
        }
    });

    test('startGame sets current player, top card and direction', function () {
        $response = $this->postJson('/api/game/start-game');
        $response->assertStatus(200);

        $currentPlayer = $response->json('currentPlayer');
        expect($currentPlayer)->not->toBeNull();

        $direction = $response->json('direction');
        expect($direction)->toBeTrue();

        $topCard = $response->json('topCard');
        expect($topCard)->not->toBeNull();
    });

    //doesnt work
    test('nextPlayer checks the direction and whose turn it is', function() {
        $response = $this->postJson('/api/game/next-player');
        $response->assertStatus(200);

        $currentPlayer = $response->json('currentPlayer');
        expect($currentPlayer)->not->toBeNull();

        $nextPlayer = $response->json('nextPlayer');
        expect($nextPlayer)->not->toBeNull();
        expect($nextPlayer)->not->toEqual($currentPlayer);
    });

    test('draws a card', function () {

        expect(1+1)->toBe(2);
    });

    test('can connect to the database', function () {
        // Run a simple query to check the database connection
        $result = DB::select('SELECT 1 AS test');

        // Assert that the result is as expected
        expect($result[0]->test)->toBe(1);
    });
