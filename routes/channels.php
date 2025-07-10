<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Game;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('lobby.{gameCode}', function (User $user, $gameCode) {
    $game = Game::where('game_code', $gameCode)->first();

    // Check if user is logged in
    if (!$game || !$user) {
        return false;
    }

    if ($game->users->contains($user->id)) {
        return ['id' => $user->id, 'name' => $user->name];
    }

    return false;
});
