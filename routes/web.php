<?php
use App\Models\Game;

use App\Models\Game;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Profile\AvatarController;
use App\Http\Controllers\LobbyController;
use App\Http\Controllers\LoadingScreenController;
use App\Http\Controllers\GameController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/lobby/create', [LobbyController::class, 'create'])->name('lobby.create');
Route::post('/lobby/join', [LobbyController::class, 'join'])->name('lobby.join');

// Landing Page
Route::get('/', function () {
    return Inertia::render('Home', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/welcome', function () {
    $user = Auth::user();
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
        'user' => $user ? [
            'id' => $user->id,
            'name' => $user->name,
            'avatar_id' => $user->avatar_id,
        ] : null,
        'avatar' => $user && $user->avatarImage ? [
            'id' => $user->avatarImage->id,
            'name' => $user->avatarImage->name,
            'path' => $user->avatarImage->path,
        ] : null,
    ]);
})->middleware(['auth'])->name('welcome');


// Gameboard
Route::get('/gameboard', function (Request $request) {
    return Inertia::render('Gameboard', [
        'gameCode' => $request->query('gameCode'), //  kommt aus der URL
    ]);
})->middleware('auth')->name('gameboard');

// Dashboard
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Testing Routes
Route::view('/action-simulator', 'action_simulator');
Route::view('/house-rules-simulator', 'house_rules_simulator');
Route::view('/house-rules', 'house-rules');

//Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Avatar Routes
    Route::post('/profile/image', [ProfileController::class, 'createImage'])->name('profile.image.store');
    Route::delete('/profile/image', [ProfileController::class, 'deleteImage'])->name('profile.image.delete');
    Route::get('/profile/avatar/index', [AvatarController::class, 'index'])->name('profile.avatar.index');
    Route::post('/profile/avatar/choose', [AvatarController::class, 'choose'])->name('profile.avatar.choose');
});

//Lobby routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/lobby', [LobbyController::class, 'store'])->name('lobby.store');
    Route::post('/lobby/join', [LobbyController::class, 'join'])->name('lobby.join');
    Route::get('/lobby/{game:game_code}', [LobbyController::class, 'show'])->name('lobby.show');
    Route::post('/lobby/leave', [LobbyController::class, 'leave'])->name('lobby.leave');
    Route::delete('/lobby/{lobby}', [LobbyController::class, 'destroy'])->name('lobby.destroy');
    Route::post('/lobby/{game:game_code}/start', [LobbyController::class, 'start'])->name('lobby.start');
    Route::post('/lobby/{game:game_code}/kick/{user}', [LobbyController::class, 'kick'])->name('lobby.kick');
});

// Loadingscreen
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/loading/{code}', [LoadingScreenController::class, 'store'])->name('loadingscreen');
    Route::get('/loading/{code}', [LoadingScreenController::class, 'show'])->name('loadingscreen.show');
    Route::post('/loading/{game:game_code}/ready', [LoadingScreenController::class, 'ready'])->name('loadingscreen.ready');
    Route::post('/loading/{code}/start', [LoadingScreenController::class, 'start'])->name('loadingscreen.start');
    Route::post('/loading/{game:game_code}/kick', [LoadingScreenController::class, 'kick'])->name('loading.kick');
});

Route::view('/action-simulator', 'action_simulator');

Route::view('/house-rules-simulator', 'house_rules_simulator');
Route::view('/house-rules', 'house-rules');

require __DIR__ . '/auth.php';