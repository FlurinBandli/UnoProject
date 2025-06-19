<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ActionController;
use App\Http\Controllers\GameTestController;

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

Route::middleware('api-session')->group(function () {
    //Game Routes
    Log::info('Session ID in middleware: ' . session()->getId());
    Route::get('/game/start-game', [GameController::class, 'startGame']);
    Route::post('/game/draw-starting-hand', [GameController::class, 'drawStartingHand']);
    Route::post('/game/next-player', [GameController::class, 'nextPlayer']);
    Route::post('/game/end-turn', [GameController::class, 'endTurn']);
    Route::post('/game/draw-card', [GameController::class, 'handleDrawRequest']);
    Route::get('/game/state', [GameController::class, 'getGameState']);
    Route::post('/game/play-card', [GameController::class, 'playCard']);
});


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


// Action Routes
Route::post('/action/skip', [ActionController::class, 'skip']);
Route::post('/action/reverse', [ActionController::class, 'reverse']);
Route::post('/action/plusFour', [ActionController::class, 'plusFour']);
Route::post('/action/plusTwo', [ActionController::class, 'plusTwo']);
Route::post('/action/wild', [ActionController::class, 'wild']);
Route::post('/action/numberedCard', [ActionController::class, 'numberedCard']);
