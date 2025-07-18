<?php

namespace App\Http\Services;

use App\Models\Card;

/**
 * Diese Klasse verarbeitet Karteneffekte (Skip, Reverse, +2, +4, Wild)
 * und berechnet den nächsten Spieler auf Basis der Spielrichtung und aktiver Spieler.
 * Wird vom GameService verwendet, um Aktionen zu interpretieren und Spielverlauf zu steuern.
 */

class ActionService
{
    // Initialisiert die Spieler, die für die Aktionen verwendet werden
    private  $players;

    public function __construct($players)
    {
        $this->players = $players;
    }
    // Ändert die Id des nächsten Spielers basierend auf der Richtung des Spiels und ob die Hände der Spieler leer sind
    // Gibt die Id an den GameService zurück, um den nächsten Spieler festzulegen
    public function getNextPlayerId($id, $direction, $hands): int
    {
        $currentIndex = $this->players->search(fn($obj) => $obj->id == $id);
        $count = $this->players->count();

        do {
            $currentIndex = $direction
                ? ($currentIndex + 1) % $count           // clockwise
                : ($currentIndex - 1 + $count) % $count; // counter-clockwise wrap

            $nextPlayerId = $this->players->values()[$currentIndex]->id;
        } while (count($hands[$nextPlayerId]) === 0);

        return $nextPlayerId;
    }

    // Verarbeitet die Aktionen der Karte und gibt die Effekte zurück
    // Diese Effekte werden dann im GameService verwendet
    public function handleActions(Card $card): array
    {
        $effects = [
            'skip' => false,
            'reverse' => false,
            'draw' => false,
            'wild' => false,
        ];

        foreach ($card->action as $action) {
            switch ($action->action_name) {
                case 'skip':
                    $effects['skip'] = true;
                    break;
                case 'reverse':
                    $effects['reverse'] = true;
                    break;
                case '+2':
                    $effects['draw'] = 2;
                    break;
                case '+4':
                    $effects['draw'] = 4;
                    $effects['wild'] = true;
                    break;
                case 'wild':
                    $effects['wild'] = true;
                    break;
            }
        }
        return $effects;
    }
}
