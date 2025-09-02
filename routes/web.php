<?php
use App\Models\Game;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Profile\AvatarController;
use App\Http\Controllers\LobbyController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Http\Request;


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

Route::get('/lobby/create', [LobbyController::class,'create'])->name('lobby.create');
Route::post('/lobby/join', [LobbyController::class, 'join'])->name('lobby.join');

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
        'user' => $user?->only(['id','name','avatar_id']),
        'avatar' => $user?->avatarImage?->only(['id','name','path']),
    ]);
})->middleware(['auth'])->name('welcome');


Route::get('/gameboard', function (Request $request) {
    return Inertia::render('Gameboard',[
        'gameCode' => $request->query('gameCode'), //  kommt aus der URL
    ]);
})->name('gameboard');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//Profil routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/image', [ProfileController::class, 'createImage'])->name('profile.createImage');
    Route::post('/profile/image/delete', [ProfileController::class, 'deleteImage'])->name('profile.deleteImage');
    Route::post('/profile/image', [ProfileController::class, 'index'])->name('profile.image');


});





// Avatar routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/avatar/index', [AvatarController::class, 'index'])->name('profile.avatar.index');
    Route::post('/profile/avatar/choose', [AvatarController::class, 'choose'])->name('profile.avatar.choose');
});

//Lobby routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/lobby', [LobbyController::class, 'store'])->name('lobby.store');
    Route::get('/lobby/{game:game_code}', [LobbyController::class, 'show'])->name('lobby.show');
    Route::post('/lobby/leave', [LobbyController::class, 'leave'])->name('lobby.leave');
    Route::delete('/lobby/{lobby}', [LobbyController::class, 'destroy'])->name('lobby.destroy');
    Route::post('/lobby/start', [LobbyController::class, 'start'])->name('lobby.start');
    //Route::post('/lobby', [LobbyController::class, 'start'])->name('lobby.index');

    Route::post('/lobby/join', [LobbyController::class, 'join'])->name('lobby.join');
    Route::post('/lobby/{game:game_code}/leave', [LobbyController::class, 'leave'])->name('lobby.leave');
    Route::post('/lobby/{game:game_code}/kick/{user}', [LobbyController::class, 'kick'])->name('lobby.kick');
    Route::delete('/lobby/{game:game_code}', [LobbyController::class, 'destroy'])->name('lobby.destroy');

    Route::post('/lobby/start', [LobbyController::class, 'start'])->name('lobby.start');

});
Route::view('/action-simulator', 'action_simulator');

Route::view('/house-rules-simulator', 'house_rules_simulator');
Route::view('/house-rules', 'house-rules');


Route::post('/loadingscreen', function (Request $request) {
    return Inertia::render('LoadingScreen', [
        'canLogin'       => Route::has('login'),
        'canRegister'    => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion'     => PHP_VERSION,

        // Daten aus dem POST-Body:
        'players' => $request->input('players', []),
        'rules'   => $request->input('rules', []),
        'isHost'  => $request->boolean('isHost'),
        'hostId'  => $request->input('hostId'),
        'gameCode' => $request->input('gameCode'),
    ]);
})->name('loadingscreen');

// Route::post('/join', function() {
//     return Inertia::render('JoinGame');
// })->name('join');

/* TODO : Delete unused routes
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
    ->name('lobby.index'); */










Route::view('/house-rules-simulator', 'house_rules_simulator');





require __DIR__ . '/auth.php';
