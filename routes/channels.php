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

Broadcast::channel('lobby.{code}', function ($user, $code) {
    $game = Game::where('game_code', $code)->first();

    // Check if user is logged in
    if (!$game) {
        return false;
    }

    return [
        'id' => $user->id,
        'name' => $user->name,
        'profile_image' => method_exists($user, 'getProfilePhotoUrlAttribute') ? $user->profile_photo_url : '/images/avatar.png',
    ];
});
