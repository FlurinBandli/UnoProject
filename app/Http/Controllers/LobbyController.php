<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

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
        // Logik, um alle offenen Lobbys aus der Datenbank abzurufen
        $lobbies = Lobby::all(); // Beispiel: Holt alle Lobbys
        return view('lobby.index', compact('lobbies'));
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

        do {
            $gameCode = mt_rand(100000, 999999);
        } while (Game::where('game_code', $gameCode)->exists()); // Keep generating until unique

        // 2. Get the authenticated user's ID
        $hostId = Auth::id();

        // 3. Create the game entry in the database
        $game = Game::create([
            'game_code' => $gameCode,
            'host_id' => $hostId,
            'name' => 'lobby_name',
        ]);

        // 4. Redirect to the lobby page, passing the newly created game data
        return Inertia::location(route('lobby.show', $game->game_code));


        // // Validierung der eingegebenen Daten (z.B. Name der Lobby)
        // $request->validate([
        //     'name' => 'required|string|max:255',
        //     // Weitere Validierungsregeln hinzufügen, falls erforderlich
        // ]);

        // // Erstellen einer neuen Lobby-Instanz
        // $lobby = new Lobby();
        // $lobby->name = $request->input('name');
        // $lobby->creator_id = Auth::id(); // Setzt den Ersteller der Lobby auf den aktuell angemeldeten Benutzer
        // // Initialisiere die Spielerliste (der Ersteller ist der erste Spieler)
        // $lobby->players()->attach(Auth::id());
        // $lobby->save();

        // // Weiterleitung des Benutzers zur Lobby-Seite oder einer Übersichtsseite
        // return redirect()->route('lobby.show', $lobby->id)->with('success', 'Lobby erfolgreich erstellt!');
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
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\Http\RedirectResponse
     */
    public function join(Request $request, Lobby $lobby)
    {
        // Überprüfen, ob der Benutzer bereits in der Lobby ist
        if ($lobby->players()->where('user_id', Auth::id())->exists()) {
            return redirect()->route('lobby.show', $lobby->id)->with('warning', 'Du bist bereits dieser Lobby beigetreten.');
        }

        // Hinzufügen des aktuell angemeldeten Benutzers zur Lobby
        $lobby->players()->attach(Auth::id());

        // Optional: Broadcasten eines Ereignisses, um andere Spieler in der Lobby zu benachrichtigen
        // broadcast(new UserJoinedLobby($lobby, Auth::user()));

        return redirect()->route('lobby.show', $lobby->id)->with('success', 'Erfolgreich der Lobby beigetreten!');
    }

    /**
     * Lässt einen Benutzer eine Lobby verlassen.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lobby  $lobby
     * @return \Illuminate\Http\RedirectResponse
     */
    public function leave(Request $request, Lobby $lobby)
    {
        // Entfernen des aktuell angemeldeten Benutzers aus der Lobby
        $lobby->players()->detach(Auth::id());

        // Optional: Broadcasten eines Ereignisses, um andere Spieler in der Lobby zu benachrichtigen
        // broadcast(new UserLeftLobby($lobby, Auth::user()));

        // Wenn der Benutzer der Ersteller war und die Lobby leer ist, kann die Lobby gelöscht werden
        if ($lobby->creator_id === Auth::id() && $lobby->players()->count() === 0) {
            $lobby->delete();
            return redirect()->route('lobby.index')->with('info', 'Lobby verlassen und gelöscht, da sie leer war.');
        }

        return redirect()->route('lobby.index')->with('success', 'Lobby erfolgreich verlassen.');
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

    // Weitere Methoden für die Lobby-Logik können hier hinzugefügt werden,
    // z.B. zum Starten des Spiels, Verwalten der Spieler in der Lobby, etc.
}
