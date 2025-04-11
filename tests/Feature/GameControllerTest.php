<?php

use App\Models\Card;
use App\Models\User;
use App\Http\Controllers\GameController;
use Tests\TestCase;


    test('drawStartingHand assigns top card and 7 cards per player', function () {
        $players = User::limit(4)->get();

        $response = $this->postJson('/api/game/test-draw-starting-hand');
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

    test('nextPlayer checks the direction and whose turn it is', function() {
        $response = $this->postJson('/api/game/test-next-player');
        $response->assertStatus(200);

        $startingPlayer = $response->json('startingPlayer');
        expect($startingPlayer)->not->toBeNull();

        $clockwiseNext = $response->json('clockwiseNext');
        expect($clockwiseNext)->not->toBeNull();
        expect($clockwiseNext)->not->toEqual($startingPlayer);
    });

    test('draws a card', function () {

        $response = $this->postJson('/api/game/test-draw-card');
        $response->assertStatus(200);

        $drawnCard = $response->json('drawnCard');
        expect($drawnCard)->not->toBeNull();
    });

    test('endTurn sets the next player and increments the turn', function () {
        $response = $this->postJson('/api/game/test-end-turn');
        $response->assertStatus(200);

        $currentPlayer = $response->json('currentPlayer');
        expect($currentPlayer)->not->toBeNull();

        $nextPlayer = $response->json('nextPlayer');
        expect($nextPlayer)->not->toBeNull();
        expect($nextPlayer)->not->toEqual($currentPlayer);
    });

    test('get game state', function () {
        $response = $this->getJson('/api/game/state');
        $response->assertStatus(200);

        $gameState = $response->json();
        expect($gameState)->toHaveKey('topCard');
        expect($gameState)->toHaveKey('direction');
        expect($gameState)->toHaveKey('players');
        expect($gameState)->toHaveKey('currentPlayer');
    });

    test('cannot draw if it is not your turn', function () {
        $this->postJson('/api/game/test-start-game');

        $gameState = $this->getJson('/api/game/state');
        $notCurrentPlayerId = $gameState->json('currentPlayer') + 1;

        $response = $this->postJson('/api/game/draw-card', [
            'player_id' => $notCurrentPlayerId,
            'card_id' => 1
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'message' => 'It is not your turn.'
        ]);
    });
