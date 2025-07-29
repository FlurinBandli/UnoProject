import ActivePlayer from './activePlayer';
import Deck from './deck';
import OtherPlayers from './otherPlayers';
import Arrows from './Arrows';
import Navbar from './Navbar';

export default function GameBoard() {
  return (
    <div className="relative h-screen w-screen bg-gray-600 overflow-hidden">
      {/* Linker Spieler */}
      <div className="absolute top-1/2 left-0 -translate-y-1/2">
        <OtherPlayers position="left" />
      </div>
      {/* Oberer Spieler */}
      <div className="absolute top-0 left-1/2 -translate-x-1/2">
        <OtherPlayers position="top" />
      </div>
      {/* Rechter Spieler */}
      <div className="absolute top-1/2 right-0 -translate-y-1/2">
        <OtherPlayers position="right" />
      </div>
      {/* Unterer Spieler */}
      <div className="absolute bottom-0 left-1/2 -translate-x-1/2">
        <ActivePlayer />
      </div>
      {/* Kartenstapel */}
      <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
        <Deck />
      </div>
      <div>
        <Navbar />
      </div>
      <div>
        <Arrows />
      </div>
    </div>
  );
}
