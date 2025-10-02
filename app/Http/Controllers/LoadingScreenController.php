<?php

namespace App\Http\Controllers;

use App\Events\GameStarted;
use App\Events\UserKickedFromLoading;
use App\Events\PlayerReadyChanged;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class LoadingScreenController extends Controller
{
    // Host "Weiter"
    public function store(Request $request, string $code)
    {
        $game = Game::with(['users:id,name,email', 'host:id,name,email'])
            ->where('game_code', strtoupper($code))
            ->firstOrFail();

        // Host only + at least 2 players
        abort_unless($game->host_id === $request->user()->id, 403);
        if ($game->users()->count() < 2) {
            return back()->with('error', 'Du benötigst mindestens zwei Spieler.');
        }

        // URL
        $url = route('loading.show', ['code' => $game->game_code]);

        // Host Redirect to loadingscreen
        return redirect()->to($url, 303);
    }

    // Get-Loadingscreen (all)
    public function show(Request $request, string $code)
    {
        $game = Game::with(['users:id,name,profile_image', 'host:id,name,profile_image'])
            ->where('game_code', strtoupper($code))
            ->firstOrFail();

        return Inertia::render('LoadingScreen', [
            'game' => [
                'id' => $game->id,
                'game_code' => $game->game_code,
                'host_id' => $game->host_id,
            ],
            'gameCode' => $game->game_code,
            'channelName' => 'lobby.' . $game->game_code,
            'targetUrl' => route('gameboard', ['gameCode' => $game->game_code]),
            'players' => $game->users,
            'currentPlayerId' => optional($request->user())->id,
            'isHost' => optional($request->user())->id === $game->host_id,
            'rules' => [],
            'tips' => '',
        ]);
    }

    public function ready(Request $request, Game $game)
    {
        $data = $request->validate([
            'isReady' => ['required','boolean'],
        ]);

        $userId = (int)$request->User()->id;
        $isMember = $game->users()->where('users.id', $userId)->exists();
        abort_unless($isMember, 403);


        broadcast(new PlayerReadyChanged($game, $userId, $data['isReady']))->toOthers();

        return response()->json(['ok' => true]);
    }

    // Redirect to Gameboard
    public function start(Request $request, string $code)
    {
        // Find Lobby
        $game = Game::withCount('users')
            ->where('game_code', strtoupper($code))
            ->firstOrFail();

        // Only Host can start + at least 2 players
        abort_unless($game->host_id === $request->user()->id, 403);
        if ($game->users()->count() < 2) {
            return back()->with('error', 'Du benötigst mindestens zwei Spieler.');
        }

        $url = route('gameboard', ['gameCode' => $game->game_code]);

        Log::info('Broadcasting GameStarted', [
            'channel' => 'loading.' . $game->game_code,
            'event' => 'game-started',
            'game_code' => $game->game_code,
            'url' => $url,
        ]);

        broadcast(new GameStarted($game, $url))->toOthers();

        return response()->json(['url' => $url]);
    }

    public function kick(Request $request, Game $game)
    {
        $data = $request->validate([
            'playerId' => ['required','integer','exists:users,id'],
        ]);

        abort_unless((int)$request->user()->id === (int)$game->host_id, 403, 'Nur der Host darf Spieler kicken.');

        abort_if((int)$data['playerId'] === (int)$game->host_id, 422, 'Host kann sich nicht selbst kicken.');

        $isMember = $game->users()->where('users.id', $data['playerId'])->exists();
        if (!$isMember) {
            return response()->json(['ok' => true, 'message' => 'Spieler bereits nicht mehr in der Lobby.']);
        }

        $game->users()->detach($data['playerId']);

        $kickedUser = User::findOrFail((int)$data['playerId']);
        broadcast(new UserKickedFromLoading($game, $kickedUser, (int)$request->user()->id))->toOthers();

        return response()->json(['ok' => true]);
    }

    public function players(Game $game): JsonResponse
    {
        // Nutzer des LoadingScreen als {id, name, avatar} liefern
        $game->loadMissing([
            'users:id,name,avatar_id',
            'users.avatarImage:id,path,name',
        ]);

        return response()->json([
            //Hole die Spieler Werte
            'players'  => $game->users->map(fn($user) => [
                'id'   => $user->id,
                'name' => $user->name,
                'avatar_id' => $user->avatar_id,
                'avatar_url' => $user->avatar_url,
            ])->values(),
            'hostId'   => $game->host_id,
            'gameCode' => $game->game_code,
        ]);
    }
}