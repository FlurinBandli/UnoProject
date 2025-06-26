<?php

use App\Models\Card;
use App\Models\User;
use App\Http\Controllers\GameController;
use Tests\TestCase;
use Illuminate\Foundaton\Testing\RefreshDatabase;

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

    test('drawCard returns valid card and status', function () {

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
        $controller = new GameController();
        $controller->startGame();

        $currentPlayerId = $controller->currentPlayer->id;

        $notCurrentPlayer = $controller->players->firstWhere('id', '!=', $currentPlayerId);

        $request = Request::create('/api/game/draw-card', 'POST', [
            'player_id' => $notCurrentPlayer->id
        ]);

        $response = $controller->handleDrawRequest($request);

        $this->assertEquals(400, $response->status());
        $this->assertEquals('It is not your turn', $response->getData()->error);
    });

    test('player wins if they have no cards left', function () {
        $controller = new GameController();
        $controller->startGame();
        $currentPlayerId = $controller->currentPlayer->id;

        $controller->hands[$currentPlayerId] = [];
        $winner = $controller->checkWinner();

        $this->assertEquals($currentPlayerId, $winner->id);
        $this->assertNotNull($winner);
    });

    test('card can be played if it matches the top card color', function () {
        $controller = new GameController();

        $player = User::find(1);
        $topCard = Card::with('action')->find(5);
        $matchingCard = Card::with('action')->find(8);

        $controller->currentPlayer = $player;
        $controller->topCard = $topCard;
        $controller->hands[$player->id] = collect([$matchingCard]);

        $result = $controller->checkValidInput();

        expect($result)->toBeTrue();
    });

    test('card can be played if it matches the top card action', function () {
        $controller = new GameController();

        $player = User::find(1);
        $topCard = Card::with('action')->find(1);
        $matchingCard = Card::with('action')->find(16);

        $controller->currentPlayer = $player;
        $controller->topCard = $topCard;
        $controller->hands[$player->id] = collect([$matchingCard]);

        $result = $controller->checkValidInput();

        expect($result)->toBeTrue();
    });

    test('card can be played if it matches the top card id', function () {
        $controller = new GameController();

        $player = User::find(1);
        $topCard = Card::with('action')->find(3);
        $matchingCard = Card::with('action')->find(3);

        $controller->currentPlayer = $player;
        $controller->topCard = $topCard;
        $controller->hands[$player->id] = collect([$matchingCard]);

        $result = $controller->checkValidInput();

        expect($result)->toBeTrue();
    });

    test('card can be played if it has color 5(wild)', function () {
        $controller = new GameController();

        $player = User::find(1);
        $topCard = Card::with('action')->find(7);
        $matchingCard = Card::with('action')->find(61);

        $controller->currentPlayer = $player;
        $controller->topCard = $topCard;
        $controller->hands[$player->id] = collect([$matchingCard]);

        $result = $controller->checkValidInput();

        expect($result)->toBeTrue();
    });

    test('card cannot be played if it does not match the top card color', function() {
        $controller = new GameController();

        $player = User::find(1);
        $topCard = Card::with('action')->find(7);
        $matchingCard = Card::with('action')->find(51);

        $controller->currentPlayer = $player;
        $controller->topCard = $topCard;
        $controller->hands[$player->id] = collect([$matchingCard]);

        $result = $controller->checkValidInput();

        expect($result)->toBeFalse();
    });

    test('card cannot be played if it does not match the top card action', function(){
        $controller = new GameController();

        $player = User::find(1);
        $topCard = Card::with('action')->find(7);
        $matchingCard = Card::with('action')->find(51);

        $controller->currentPlayer = $player;
        $controller->topCard = $topCard;
        $controller->hands[$player->id] = collect([$matchingCard]);

        $result = $controller->checkValidInput();

        expect($result)->toBeFalse();
    });

    test('card cannot be played if it does not match the top card id', function() {
        $controller = new GameController();

        $player = User::find(1);
        $topCard = Card::with('action')->find(7);
        $matchingCard = Card::with('action')->find(51);

        $controller->currentPlayer = $player;
        $controller->topCard = $topCard;
        $controller->hands[$player->id] = collect([$matchingCard]);

        $result = $controller->checkValidInput();

        expect($result)->toBeFalse();
    });

    test('card cannot be played if it is not a wild card', function() {
        $controller = new GameController();

        $player = User::find(1);
        $topCard = Card::with('action')->find(7);
        $matchingCard = Card::with('action')->find(51);

        $controller->currentPlayer = $player;
        $controller->topCard = $topCard;
        $controller->hands[$player->id] = collect([$matchingCard]);

        $result = $controller->checkValidInput();

        expect($result)->toBeFalse();
    });
