<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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

Broadcast::routes([
    'middleware' => ['web', 'auth'],
]);

Broadcast::channel('lobby.{code}', function ($user, $code) {
    $normCode = strtoupper(trim($code));

    $game = Game::where('game_code', $normCode)->first();

    if (!$game) {
        Log::warning('Broadcast auth: game not found', ['input' => $code, 'norm' => $normCode]);
        return false;
    }

    $isMember = DB::table('game_user')
        ->where('game_id', $game->id)
        ->where('user_id', $user->id)
        ->exists();

    if (!$isMember) {
        Log::warning('Broadcast auth: not member', ['user_id' => $user->id, 'game_id' => $game->id]);
        return false;
    }

    return [
        'id' => $user->id,
        'name' => $user->name ?? ('User#' . $user->id),
        'avatar_id' => $user->avatar_id,
        'avatar_url' => $user->avatar_url,
    ];
});

Broadcast::channel('game.{code}', function ($user, $code) {
    $normCode = strtoupper(trim($code));

    $game = Game::where('game_code', $normCode)->first();

    if (!$game) {
        Log::warning('Broadcast auth: game not found', ['input' => $code, 'norm' => $normCode]);
        return false;
    }

    $isMember = DB::table('game_user')
        ->where('game_id', $game->id)
        ->where('user_id', $user->id)
        ->exists();

    if (!$isMember) {
        Log::warning('Broadcast auth: not member', ['user_id' => $user->id, 'game_id' => $game->id]);
        return false;
    }

    return [
        'id' => $user->id,
        'name' => $user->name ?? ('User#' . $user->id),
        'avatar_id' => $user->avatar_id,
        'avatar_url' => $user->avatar_url,
    ];
});

Broadcast::channel('user.{id}', function ($user, $id) {
    return (int)$user->id === (int)$id;
});

Broadcast::channel('loading.{code}', function ($user, $code) {
    return ['id' => $user->id, 'name' => $user->name];
});
