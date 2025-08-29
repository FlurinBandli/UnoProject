<?php

namespace App\Http\Controllers;

use App\Events\GameStarted;
use App\Models\Game;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class LoadingScreenController extends Controller
{
    // Host "Weiter"
    public function store(Request $request)
    {
        $data = $request->validate([
            'gameCode' => 'required|string|size:6|alpha_num',
        ]);

        $game = Game::with(['users:id,name,email', 'host:id,name,email'])
            ->where('game_code', strtoupper($data['gameCode']))
            ->firstOrFail();

        // Host only + at least 2 players
        abort_unless($game->host_id === $request->user()->id, 403);
        if ($game->users()->count() < 2) {
            return back()->with('error', 'Du benötigst mindestens zwei Spieler.');
        }

        // URL
        $url = route('loadingscreen.show', ['code' => $game->game_code]);

        // Testing
        $game->update(['status' => 'loading']);
        broadcast(new GameStarted($game, $url));

        // Broadcast to rest of lobby
        broadcast(new GameStarted($game, $url))->toOthers();

        // Host Redirect to loadingscreen
        return redirect()->route('loadingscreen.show', ['code' => $game->game_code]);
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
            'players' => $game->users,
            'currentPlayerId' => auth()->id(),
            'isHost' => auth()->id() === $game->host_id,
            'rules' => [],
            'tips' => '',
        ]);
    }
}