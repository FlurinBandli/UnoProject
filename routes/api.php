<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActionController;
use App\Http\Controllers\CardController;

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

Route::post('/action/skip', [ActionController::class, 'skip']);
Route::post('/action/reverse', [ActionController::class, 'reverse']);
Route::post('/action/wild', [ActionController::class, 'wild']);
Route::post('/action/plusTwo', [ActionController::class, 'plusTwo']);
Route::post('/action/plusFour', [ActionController::class, 'plusFour']);
Route::post('/action/numberedCard', [ActionController::class, 'numberedCard']);
Route::ApiResource('cards', CardController::class);

