<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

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

// Test Routes
Route::post('/game/draw-starting-hand', [GameController::class, 'testDrawStartingHand']);
Route::post('/game/start-game', [GameController::class, 'testStartGame']);
Route::post('game/next-player', [GameController::class, 'testNextPlayer']);
Route::post('game/end-turn', [GameController::class, 'testEndTurn']);
Route::post('game/draw-card', [GameController::class, 'testDrawCard']);
