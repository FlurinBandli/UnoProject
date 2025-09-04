<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HouseRulesController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\LobbyController;
use App\Models\Game;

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
Route::prefix('game')->group( function () {
    Route::post('start-game', [GameController::class, 'startGame'])->name('api.game.start');
    Route::post('draw-card', [GameController::class, 'drawCard']);
    Route::post('play-card', [GameController::class, 'playCard']);
    Route::post('advance-turn', [GameController::class, 'advanceTurn']);
    Route::post('call-uno', [GameController::class, 'callUno']);
    Route::post('choose-color', [GameController::class, 'chooseColor']);
});

//Image Routes
Route::post('/image/create', [ImageController::class, 'createImage']);
Route::get('/image/read/{id}', [ImageController::class, 'readImage']);
Route::post('/image/update/{id}', [ImageController::class, 'updateImage']);
Route::delete('/image/delete/{id}', [ImageController::class, 'deleteImage']);

// House Rules Routes
Route::ApiResource('/house-rules', HouseRulesController::class);
Route::post('/house-rules/throw-in', [HouseRulesController::class, 'throwIn']);
Route::post('/house-rules/draw-until-playable', [HouseRulesController::class, 'drawUntilPlayable']);
Route::post('/house-rules/stack-plus-two', [HouseRulesController::class, 'stackPlusTwo']);
Route::post('/house-rules/stack-plus-four', [HouseRulesController::class, 'stackPlusFour']);
Route::post('/house-rules/stack-two-on-four-same-color', [HouseRulesController::class, 'stackTwoOnFourSameColor']);
Route::post('/house-rules/{id}/toggle', [HouseRulesController::class, 'toggle']);

Route::apiResource('house-rules', HouseRulesController::class);

Route::get('/lobby/{game:game_code}/players', [LobbyController::class, 'players'])
    ->name('api.lobby.players');
