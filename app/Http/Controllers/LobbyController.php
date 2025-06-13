<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Events\UserJoinedLobby;
use App\Events\UserLeftLobby;
use App\Events\UserKickedFromLobby;

class LobbyController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Zeigt eine Liste aller verfügbaren Lobbys an.
     * (Kann später für eine Lobby-Übersichtsseite verwendet werden)
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $lobbies = Game::with('host', 'users')->get()->map(function ($lobby) {
            // Calculate current players
            $currentPlayers = $lobby->users->count();
            return [
                'id' => $lobby->id,
                'game_code' => $lobby->game_code,
                'name' => $lobby->name,
                'max_players' => $lobby->max_players,
                'game_host' => $lobby->host->name,
                'current_players' => $currentPlayers,
            ];
        });

        return Inertia::render('Lobby/Lobby_index', [
            'lobbies' => $lobbies,
        ]);
    }

    /**
     * Zeigt das Formular zum Erstellen einer neuen Lobby an.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('lobby.create');
    }

    /**
     * Speichert eine neu erstellte Lobby in der Datenbank.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'lobbyName' => ['required', 'string', 'max:255'],
            'maxPlayers' => ['required', 'integer', 'min:2', 'max:16'],
        ]);

        do {
            $gameCode = mt_rand(100000, 999999);
        } while (Game::where('game_code', $gameCode)->exists()); // Keep generating until unique

        $hostId = Auth::id();

        $game = Game::create([
            'game_code' => $gameCode,
            'host_id' => $hostId,
            'name' => $request->lobbyName,
            'max_players' => $request->maxPlayers,
        ]);

        $game->users()->attach($hostId);
        $game->load('users');

        return redirect()->route('lobby.show', $game->game_code);
    }

    /**
     * Zeigt die Details einer bestimmten Lobby an.
     *
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\View\View
     */
    public function show(Lobby $lobby)
    {
        // Laden der Spieler, die dieser Lobby beigetreten sind
        $lobby->load('players');
        return view('lobby.show', compact('lobby'));
    }

    /**
     * Zeigt das Formular zum Bearbeiten einer vorhandenen Lobby an.
     * (Wahrscheinlich nicht direkt für das Spiel erforderlich, könnte aber für Admin-Funktionen nützlich sein)
     *
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\View\View
     */
    public function edit(Lobby $lobby)
    {
        return view('lobby.edit', compact('lobby'));
    }

    /**
     * Aktualisiert eine vorhandene Lobby in der Datenbank.
     * (Wahrscheinlich nicht direkt für das Spiel erforderlich, könnte aber für Admin-Funktionen nützlich sein)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Lobby $lobby)
    {
        // Validierung der eingegebenen Daten
        $request->validate([
            'name' => 'required|string|max:255',
            // Weitere Validierungsregeln hinzufügen, falls erforderlich
        ]);

        $lobby->name = $request->input('name');
        $lobby->save();

        return redirect()->route('lobby.show', $lobby->id)->with('success', 'Lobby erfolgreich aktualisiert!');
    }

    /**
     * Lässt einen Benutzer einer bestehenden Lobby beitreten.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Game  $game
     * @return \Illuminate\Http\RedirectResponse
     */
    public function join(Request $request)
    {

        $request->validate([
            'game_code' => ['required', 'integer', 'digits:6', 'exists:games,game_code'],
        ], [
            'game_code.required' => 'The game code is required.',
            'game_code.integer' => 'The game code must be an integer.',
            'game_code.digits' => 'The game code must be exactly 6 characters long.',
            'game_code.exists' => 'The provided game code does not exist.'
        ]);

        $gameCode = $request->input('game_code');
        $game = Game::where('game_code', $gameCode)->first();
        $user = Auth::user();

        // Check if the user is already in this game
        if ($game->users->contains($user->id)) {
            return redirect()->route('lobby.show', $gameCode);
        }

        // Check if the lobby is full
        if ($game->users->count() >= $game->max_players) {
            return redirect()->back()->with('error', 'Sorry, this lobby is full!');
        }
        $game->users()->attach($user->id);

        event(new UserJoinedLobby($game, $user));

        return redirect()->route('lobby.show', $gameCode);
    }

    /**
     * Lässt einen Benutzer eine Lobby verlassen.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\Http\RedirectResponse
     */
    public function leave(Request $request, Game $game)
    {
        $user = Auth::user();

        // Check if the authenticated user is part of this game
        if (!$game->users->contains($user->id)) {
            return redirect()->route('home')->with('error', 'You are not in this lobby.');
        }

        $game->users()->detach($user->id);

        // Logic for closing the lobby if the host leaves
        if ($user->id === $game->host_id) {
            $game->delete();

            return redirect()->route('home')->with('success', 'Lobby closed.');
        } else {
            $game->load('users', 'host');
            event(new UserLeftLobby($game, $user));

            return redirect()->route('home')->with('success', 'You have left the lobby.');
        }
    }

    /**
     * Löscht eine vorhandene Lobby. (Kann für den Ersteller oder Admin-Funktionen implementiert werden)
     *
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Lobby $lobby)
    {
        // Überprüfen, ob der aktuell angemeldete Benutzer der Ersteller der Lobby ist
        if ($lobby->creator_id !== Auth::id()) {
            return redirect()->route('lobby.index')->with('error', 'Du bist nicht berechtigt, diese Lobby zu löschen.');
        }

        $lobby->delete();

        return redirect()->route('lobby.index')->with('success', 'Lobby erfolgreich gelöscht.');
    }

    public function kick(Request $request, Game $game, User $userToKick)
    {
        $host = Auth::user();
        if ($host->id !== $game->host_id) {
            return back()->with('error', 'You are not authorized to kick players from this lobby.');
        }
        if ($host->id === $userToKick->id) {
            return back()->with('error', 'You cannot kick yourself from the lobby.');
        }
        if (!$game->users->contains($userToKick->id)) {
            return back()->with('error', 'The selected user is not in this lobby.');
        }

        $game->users()->detach($userToKick->id);

        event(new UserKickedFromLobby($game, $userToKick));

        return back()->with('success', $userToKick->name . ' has been kicked from the lobby.');
    }

    // Weitere Methoden für die Lobby-Logik können hier hinzugefügt werden,
    // z.B. zum Starten des Spiels, Verwalten der Spieler in der Lobby, etc.
}
