<?php

namespace App\Http\Controllers;

use App\Events\GameStarted;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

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
    public function show(string $code)
    {
        $game = Game::with(['users:id,name,profile_image', 'host:id,name,profile_image'])
            ->where('game_code', strtoupper($code))
            ->firstOrFail();

        return Inertia::render('LoadingScreen/Loading_index', [
            'game' => [
                'id' => $game->id,
                'game_code' => $game->game_code,
                'host_id' => $game->host_id,
            ],
            'gameCode' => $game->game_code,
            'channelName' => 'lobby.' . $game->game_code,
            'targetUrl' => route('gameboard', ['gameCode' => $game->game_code]),
            'players' => $game->users,
            'currentPlayerId' => auth()->id(),
            'isHost' => auth()->id() === $game->host_id,
            'rules' => [],
            'tips' => '',
        ]);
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
            'channel' => 'lobby.' . $game->game_code,
            'event' => 'game-started',
            'game_code' => $game->game_code,
            'url' => $url,
        ]);

        broadcast(new GameStarted($game, $url))->toOthers();

        return response()->json(['url' => $url]);
    }
}