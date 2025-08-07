<?php

namespace App\Http\Controllers;

use App\Models\Lobby;
use App\Models\Game;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;

class LobbyController extends Controller
{
    /**
     * Zeigt eine Liste aller verfügbaren Lobbys an.
     * (Kann später für eine Lobby-Übersichtsseite verwendet werden)
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Logik, um Lobby aus der Datenbank abzurufen
        $lobbies = Lobby::with('players')->get();
        return Inertia::render('Lobby', [
            'lobbies' => $lobbies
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
        // Validierung der eingegebenen Daten (z.B. Name der Lobby)
        $request->validate([
            'name' => 'required|string|max:255',
            // Weitere Validierungsregeln hinzufügen, falls erforderlich
        ]);

        // Erstellen einer neuen Lobby-Instanz
        $lobby = Lobby::create([
            'name' => $request->input('name'),
            'code' => strtoupper(Str::random(6)), // generiere zufälligen Code
            'host_id' => Auth::id(),
        ]);

        // Initialisiere die Spielerliste (der Ersteller ist der erste Spieler)
        $lobby->players()->attach(Auth::id());

        // Weiterleitung des Benutzers zur Lobby-Seite oder einer Übersichtsseite
        return redirect()->route('lobby.show', $lobby->id)->with('success', 'Lobby erfolgreich erstellt!');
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
        $lobby->load('players:id,name');
        
        return Inertia::render('Lobby', [
            'lobby' => $lobby,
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
    public function join(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $lobby = Lobby::where('code', $request->input('code'))->first();

        if (!$lobby) {
            return response()->json(['error' => 'Lobby nicht gefunden.'], 404);
        }

        if ($lobby->players()->where('user_id', Auth::id())->exists()) {
            return response()->json([
                'message' => 'Du bist bereits in der Lobby.',
                'redirect' => route('lobby.show', $lobby->id)
            ], 200);
        }

        $lobby->players()->attach(Auth::id());

        return response()->json([
            'message' => 'Beigetreten.',
            'redirect' => route('lobby.show', $lobby-id)
        ], 200);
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
        if ($lobby->host_id === Auth::id() && $lobby->players()->count() === 0) {
            $lobby->delete();
            return redirect()->route('lobby.index')->with('info', 'Lobby verlassen und gelöscht, da sie leer war.');
        }

        return redirect('/')->with('success', 'Lobby erfolgreich verlassen.');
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

    /**
     * Startet das Spiel der Lobby
     * 
     * @param \Illuminate\Http\Request $request
     */

    public function start(Request $request)
    {
        $lobbyId = $request->input('lobby_id');

        // Spiel starten (Spiel erzeugen, Karten verteilen, etc)
        $lobby = Lobby::findOrFail($lobbyId);

        // TODO: Logik zum Starten des Spiels...

        return redirect()->route('game.show', ['lobby' => $lobbyId]);
    }

    // Weitere Methoden für die Lobby-Logik können hier hinzugefügt werden,
    // z.B. zum Starten des Spiels, Verwalten der Spieler in der Lobby, etc.
}