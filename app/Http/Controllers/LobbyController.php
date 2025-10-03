<?php

namespace App\Http\Controllers;

use App\Events\UserJoinedLobby;
use App\Events\UserKickedFromLobby;
use App\Events\UserLeftLobby;
use App\Events\MoveToLoadingScreen;
use App\Models\Game;
use App\Models\User;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Lobby;
use Illuminate\Http\JsonResponse;


class LobbyController extends Controller
{
    public function __construct()
    {
        //$this->middleware('auth');
        $this->middleware('auth')->except(['players']);
    }
    /**
     * Zeigt eine Liste aller verfügbaren Lobbys an.
     * (Kann später für eine Lobby-Übersichtsseite verwendet werden)
     *
     * @return \Illuminate\View\View
     */
    public function index(): Response
    {
        // Alle Lobbys mit Host & Users für Anzeige auflisten
        $lobbies = Game::with(['host:id,name', 'users:id'])
            ->get()
            ->map(function (Game $lobby) {
                return [
                    'id'              => $lobby->id,
                    'game_code'       => $lobby->game_code,
                    'name'            => $lobby->name,
                    'max_players'     => $lobby->max_players,
                    'game_host'       => optional($lobby->host)->name,
                    'current_players' => $lobby->users->count(),
                ];
            });

        // Passe den Component-Namen an dein Frontend an (z. B. 'Lobby/Index')
        return Inertia::render('Lobby/Index', [
            'lobbies' => $lobbies,
            'auth'    => ['user' => Auth::user()],
        ]);
    }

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
    public function store(Request $request): RedirectResponse
    {

        $request->validate([
            'lobbyName'  => ['required', 'string', 'max:255'],
            'maxPlayers' => ['required', 'integer', 'min:2', 'max:16'],
        ]);

        // Erstelle Lobby Code
        do {
            $code = random_int(100000, 999999); // 6-stellig, nur Ziffern
        } while (Game::where('game_code', $code)->exists());

        $hostId = Auth::id();
        try {
            $game = Game::create([
                'game_code'   => $code,
                'host_id'     => $hostId,
                'name'        => $request->lobbyName,
                'max_players' => $request->maxPlayers,
            ]);
        } catch (Exception $e) {
            echo 'Message: ' . $e->getMessage();
        }




        // Host als ersten Spieler hinzufügen
        $game->users()->attach($hostId);
        $game->load('users');

        // Route nutzt game_code als Parameter
        return redirect()->route('lobby.show', $game->game_code);
    }
    /**
     * Zeigt die Details einer bestimmten Lobby an.
     *
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\View\View
     */
    public function show(Game $game): Response
    {
          $game->load([
            'users:id,name,avatar_id',
            'users.avatarImage:id,path,name',
            'host:id,name,avatar_id',
            'host.avatarImage:id,path,name',
        ]);

        $payload = [
            'id' => $game->id,
            'game_code' => $game->game_code,
            'name' => $game->name,
            'max_players' => $game->max_players,
            'host' => $game->host ? [
                'id' => $game->host->id,
                'name' => $game->host->name,
                'avatar_id' => $game->host->avatar_id,
                'avatar_url' => $game->host->avatar_url,
            ] : null,
            'users' => $game->users->map(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'avatar_id' => $user->avatar_id,
                'avatar_url' => $user->avatar_url,
            ])->values(),
        ];

        return Inertia::render('Lobby', [
            'game' => $payload,
            'auth' => ['user' => Auth::user()],
        ]);
    }
    /**
     * Zeigt das Formular zum Bearbeiten einer vorhandenen Lobby an.
     * (Wahrscheinlich nicht direkt für das Spiel erforderlich, könnte aber für Admin-Funktionen nützlich sein)
     *
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\View\View
     */
    public function edit(Game $game)
    {
        return view('lobby.edit', compact('game'));
    }
    /**
     * Aktualisiert eine vorhandene Lobby in der Datenbank.
     * (Wahrscheinlich nicht direkt für das Spiel erforderlich, könnte aber für Admin-Funktionen nützlich sein)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Game $game): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $game->update([
            'name' => $request->input('name'),
        ]);

        return redirect()->route('lobby.show', $game->game_code)
            ->with('success', 'Lobby erfolgreich aktualisiert!');
    }

    /**
     * Lässt einen Benutzer einer bestehenden Lobby beitreten.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\Http\RedirectResponse
     */
    public function join(Request $request)
    {
        $request->validate([
            'game_code' => ['required', 'string', 'size:6', 'exists:games,game_code'],
        ], [
            'game_code.required' => 'The game code is required.'
        ]);

        /** @var Game $game */
        $game = Game::where('game_code', Str::upper($request->input('game_code')))
            ->with('users:id')
            ->firstOrFail();

        $user = Auth::user();

        // Schon drin?
        if ($game->users->contains($user->id)) {
            return $request->expectsJson()
                ? response()->json([
                    'message'  => 'Du bist bereits in der Lobby.',
                    'redirect' => route('lobby.show', $game->game_code),
                ], 200)
                : redirect()->route('lobby.show', $game->game_code);
        }

        // Voll?
        if ($game->users->count() >= $game->max_players) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Sorry, this lobby is full!'], 409)
                : back()->with('error', 'Sorry, this lobby is full!');
        }

        $game->users()->attach($user->id);
        event(new UserJoinedLobby($game, $user));

        return $request->expectsJson()
            ? response()->json([
                'message'  => 'Beigetreten.',
                'redirect' => route('lobby.show', $game->game_code),
            ], 200)
            : redirect()->route('lobby.show', $game->game_code);
    }

    /**
     * Lässt einen Benutzer eine Lobby verlassen.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\Http\RedirectResponse
     */
    public function leave(Request $request, Game $game): RedirectResponse
    {
        $user = Auth::user();

        if (!$game->users->contains($user->id)) {
            return redirect()->route('welcome')->with('error', 'You are not in this lobby.');
        }

        $game->users()->detach($user->id);

        // Wenn Host verlässt: Lobby schließen
        if ($user->id === $game->host_id) {
            $game->delete();
            return redirect('/welcome')->with('success', 'Lobby closed.');
        }

        $game->load('users', 'host');
        event(new UserLeftLobby($game, $user));

        return redirect('/welcome')->with('success', 'Lobby closed.');
    }

    /**
     * Löscht eine vorhandene Lobby. (Kann für den Ersteller oder Admin-Funktionen implementiert werden)
     *
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Game $game): RedirectResponse
    {
        if ($game->host_id !== Auth::id()) {
            return redirect()->route('lobby.index')->with('error', 'Du bist nicht berechtigt, diese Lobby zu löschen.');
        }

        $game->delete();

        return redirect()->route('lobby.index')->with('success', 'Lobby erfolgreich gelöscht.');
    }

    /**
     * Startet das Spiel der Lobby
     *
     * @param \Illuminate\Http\Request $request
     */
    public function kick(Request $request, Game $game, User $userToKick): RedirectResponse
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

        return back()->with('success', $userToKick->name . ' has been kicked from the lobby.');
    }
    public function players(Game $game): JsonResponse
    {
        // Nutzer der Lobby als {id, name, avatar} liefern
        $game->loadMissing([
            'users:id,name,avatar_id',
            'users.avatarImage:id,path,name',
        ]);

        return response()->json([
            //Hole die Spieler Werte
            'players'  => $game->users->map(fn ($user) => [
                'id'   => $user->id,
                'name' => $user->name,
                'avatar_id' => $user->avatar_id,
                'avatar_url' => $user->avatar_url,
            ])->values(),
            'hostId'   => $game->host_id, //Hole den Host
            'gameCode' => $game->game_code, // Hole den Game Code
        ]);
    }
    
    public function start(Request $request, Game $game)
    {
        abort_unless($game->host_id === $request->user()->id, 403);

        if ($game->users()->count() < 2) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Du benötigst mindestens zwei Spieler.'], 409)
                : back()->with('error', 'Du benötigst mindestens zwei Spieler.');
        }

        $url = route('loadingscreen.show', ['code' => $game->game_code]);

        broadcast(new MoveToLoadingScreen($game->game_code, $url));

        if ($request->expectsJson()) {
            return Inertia::location($url);
        }

        return response()->noContent();
    }
}
