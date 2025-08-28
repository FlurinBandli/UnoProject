<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Game;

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

Broadcast::channel('lobby.{gameCode}', function ($user, $gameCode) {
    $game = Game::where('game_code', $gameCode)->first();

    // Check if user is logged in
    if (!$game) {
        return false;
    }

    if ($game->users->contains($user->id)) {
        return ['id' => $user->id, 'name' => $user->name, 'avatar' => $user->avatar ?? null];
    }

    return false;
});
