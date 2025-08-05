<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LobbyController;
use App\Http\Controllers\GameController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/lobby/create', [LobbyController::class, 'create'])->name('lobby.create');

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/image', [ProfileController::class, 'index'])->name('profile.image');
});

Route::view('/action-simulator', 'action_simulator');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/lobby', [LobbyController::class, 'store'])->name('lobby.store');
    Route::get('/lobby/{lobby}', [LobbyController::class, 'show'])->name('lobby.show');
    Route::post('/lobby/join', [LobbyController::class, 'joinByCode'])->name('lobby.join');
    Route::post('/lobby/leave', [LobbyController::class, 'leave'])->name('lobby.leave');
    Route::delete('/lobby/{lobby}', [LobbyController::class, 'destroy'])->name('lobby.destroy');
    Route::post('/lobby/start', [LobbyController::class, 'start'])->name('lobby.start');
});

Route::get('/join', function() {
    return Inertia::render('JoinGame');
})->name('join');

Route::get('/loadingscreen', function () {
    return Inertia::render('LoadingScreen', [
        'players' => [
            ['name' => 'Host', 'avatar' => '/images/avatar.png', 'isReady' => false],
            ['name' => 'Testspieler', 'avatar' => '/images/avatar.png', 'isReady' => false],
        ],
        'rules' => [
            ['title' => 'Regel 1', 'description' => 'Du darfst nur eine Karte legen.'],
            ['title' => 'Regel 2', 'description' => 'Ziehe 2 Karten bei Aussetzen.'],
        ],
        'tips' => 'Behalte deine Farben im Blick!',
        'isHost' => true, // Oder dynamisch prüfen
    ]);
})->name('loadingscreen');

Route::view('/house-rules-simulator', 'house_rules_simulator');

Route::view('/gameboard', 'gameboard');

Route::get('/home', function () {
    return Inertia::render('Home', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->middleware(['auth'])->name('home');

Route::post('/lobby', [LobbyController::class, 'store'])
    ->middleware(['auth'])
    ->name('lobby.store');

Route::get('/lobby/{gameCode}', function ($gameCode) {
    // Find the game by its unique code
    $game = \App\Models\Game::with('host', 'users')->where('game_code', $gameCode)->firstOrFail();

    return Inertia::render('Lobby/Lobby_show', [
        'game' => $game->toArray(),
    ]);
})->middleware(['auth'])
    ->name('lobby.show');

Route::post('/lobby/join', [LobbyController::class, 'join'])
    ->middleware(['auth'])
    ->name('lobby.join');

Route::post('/lobby/{game}/leave', [LobbyController::class, 'leave'])
    ->middleware(['auth'])
    ->name('lobby.leave');

Route::post('/lobby/{game}/kick/{userToKick}', [LobbyController::class, 'kick'])
    ->middleware(['auth'])
    ->name('lobby.kick');

Route::get('/lobbys', [LobbyController::class, 'index'])
    ->middleware(['auth'])
    ->name('lobby.index');

require __DIR__ . '/auth.php';
require __DIR__ . '/auth.php';
