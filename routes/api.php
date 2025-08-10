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



// Action Routes
Route::post('/action/skip', [ActionController::class, 'skip']);
Route::post('/action/reverse', [ActionController::class, 'reverse']);
Route::post('/action/plusFour', [ActionController::class, 'plusFour']);
Route::post('/action/plusTwo', [ActionController::class, 'plusTwo']);
Route::post('/action/wild', [ActionController::class, 'wild']);
Route::post('/action/numberedCard', [ActionController::class, 'numberedCard']);
