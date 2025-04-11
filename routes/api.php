<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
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

//Game Routes
Route::post('/game/start-game', [GameController::class, 'startGame']);
Route::post('/game/draw-starting-hand', [GameController::class, 'drawStartingHand']);
Route::post('/game/next-player', [GameController::class, 'nextPlayer']);
Route::post('/game/end-turn', [GameController::class, 'endTurn']);
Route::post('/game/draw-card', [GameController::class, 'handleDrawRequest']);
Route::get('/game/state', [GameController::class, 'getGameState']);

// Test Game Routes
Route::post('/game/test-draw-starting-hand', [GameTestController::class, 'testDrawStartingHand']);
Route::post('/game/test-start-game', [GameTestController::class, 'testStartGame']);
Route::post('/game/test-next-player', [GameTestController::class, 'testNextPlayer']);
Route::post('/game/test-end-turn', [GameTestController::class, 'testEndTurn']);
Route::post('/game/test-draw-card', [GameTestController::class, 'testDrawCard']);
