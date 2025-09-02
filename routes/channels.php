<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;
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
    $inGame = Game::where('game_code', $code)->value('id');
    if (!$gameId) {
        return false;
    }
    
    $inGame = DB::table('game_user')
        ->where('game_id', $gameId)
        ->where('user_id', $user->id)
        ->exists();
    
    return $inGame ? ['id' => $user->id, 'name' => $user->name] : false;
});
