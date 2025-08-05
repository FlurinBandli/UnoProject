<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ActionController;
use App\Http\Controllers\HouseRulesController;
use App\Http\Controllers\GameTestController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\LobbyController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

//Game Routes
Route::get('/game/start-game', [GameController::class, 'startGame']);
Route::post('/game/draw-card', [GameController::class, 'drawCard']);
Route::post('/game/play-card', [GameController::class, 'playCard']);
Route::post('/game/advance-turn', [Gamecontroller::class, 'advanceTurn']);
Route::post('/game/call-uno', [GameController::class, 'callUno']);
Route::post('/game/choose-color', [GameController::class, 'chooseColor']);
Route::post('/game/draw-starting-hand', [GameController::class, 'drawStartingHand']);
Route::post('/game/next-player', [GameController::class, 'nextPlayer']);
Route::post('/game/end-turn', [GameController::class, 'endTurn']);
Route::post('/game/draw-card', [GameController::class, 'handleDrawRequest']);
Route::get('/game/state', [GameController::class, 'getGameState']);
Route::get('game/play-card', [GameController::class, 'playCard']);
Route::post('/game/join', [LobbyController::class, 'join']);

// Test Game Routes
Route::post('/game/test-draw-starting-hand', [GameTestController::class, 'testDrawStartingHand']);
Route::post('/game/test-start-game', [GameTestController::class, 'testStartGame']);
Route::post('/game/test-next-player', [GameTestController::class, 'testNextPlayer']);
Route::post('/game/test-end-turn', [GameTestController::class, 'testEndTurn']);
Route::post('/game/test-draw-card', [GameTestController::class, 'testDrawCard']);
Route::get('/game/test-check-valid-input', [GameTestController::class, 'testCheckValidInput']);
Route::get('/game/test-set-direction', [GameTestController::class, 'testSetDirection']);
Route::get('/game/test-draw-card-if-no-valid-input', [GameTestController::class, 'testDrawCardIfNoValidInput']);
Route::get('/game/test-check-uno-call', [GameTestController::class, 'testCheckUnoCall']);
Route::post('/game/test-store-player-cards', [GameTestController::class, 'testStorePlayerCards']);
Route::post('/game/test-start-turn', [GameTestController::class, 'testStartTurn']);
Route::post('/game/test-apply-penalty', [GameTestController::class, 'testApplyPenalty']);
Route::post('/game/test-check-winner', [GameTestController::class, 'testCheckWinner']);
Route::post('/game/test-end-game', [GameTestController::class, 'testEndGame']);
Route::get('/game/test-get-game-state', [GameTestController::class, 'testGetGameState']);

//Image Routes
Route::post('/image/create', [ImageController::class, 'createImage']);
Route::get('/image/read/{id}', [ImageController::class, 'readImage']);
Route::post('/image/update/{id}', [ImageController::class, 'updateImage']);
Route::delete('/image/delete/{id}', [ImageController::class, 'deleteImage']);

// House Rules Routes
Route::post('/house-rules/throw-in', [HouseRulesController::class, 'throwIn']);
Route::post('/house-rules/draw-until-playable', [HouseRulesController::class, 'drawUntilPlayable']);
Route::post('/house-rules/stack-plus-two', [HouseRulesController::class, 'stackPlusTwo']);
Route::post('/house-rules/stack-plus-four', [HouseRulesController::class, 'stackPlusFour']);
Route::post('/house-rules/stack-two-on-four-same-color', [HouseRulesController::class, 'stackTwoOnFourSameColor']);
Route::post('/house-rules/{id}/toggle', [HouseRulesController::class, 'toggle']);

Route::ApiResource('house-rules', HouseRulesController::class);

// Action Routes
Route::post('/action/skip', [ActionController::class, 'skip']);
Route::post('/action/reverse', [ActionController::class, 'reverse']);
Route::post('/action/plusFour', [ActionController::class, 'plusFour']);
Route::post('/action/plusTwo', [ActionController::class, 'plusTwo']);
Route::post('/action/wild', [ActionController::class, 'wild']);
Route::post('/action/numberedCard', [ActionController::class, 'numberedCard']);
