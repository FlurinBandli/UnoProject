import ActivePlayer from './activePlayer';
import Deck from './deck';
import OtherPlayers from './otherPlayers';
import Arrows from './Arrows';
import Navbar from './Navbar';
import { useState } from 'react';

export default function GameBoard() {
  const [activePlayer, setActivePlayer] = useState({
    name: 'Spieler 1',
    cards: [1, 2, 3, 4, 5, 6],
  });

  const [otherPlayers, setOtherPlayers] = useState([
    { name: 'Spieler 2', cards: [4, 5, 9, 1], position: 'right' },
    { name: 'Spieler 3', cards: [2, 4, 5, 7, 3], position: 'top' },
    { name: 'Spieler 4', cards: [1, 3, 5], position: 'left' },
  ]);

  const [topCard, setTopCard] = useState([1]);

  const handlePlayCard = (index) => {
    setActivePlayer((prev) => {
      const card = prev.cards[index];
      const newCards = [...prev.cards];
      newCards.splice(index, 1);
      setTopCard((prevTop) => [card, ...prevTop].slice(0, 3));
      return { ...prev, cards: newCards };
    });
  };

  const handleDrawCard = () => {
    const drawnCard = '';
    setActivePlayer((player) => ({
      ...player,
      cards: [...player.cards, drawnCard],
    }));
  };

  return (
    <div className="relative h-screen w-screen bg-gray-600 overflow-hidden">
      {/* Andere Spieler */}
      {otherPlayers.map((player) => (
        <div
          key={player.name}
          className={`absolute ${
            player.position === 'right'
              ? 'top-1/2 right-0 -translate-y-1/2'
              : player.position === 'top'
              ? 'top-0 left-1/2 -translate-x-1/2'
              : player.position === 'left'
              ? 'top-1/2 left-0 -translate-y-1/2'
              : ''
          }`}
        >
          <OtherPlayers
            name={player.name}
            cards={player.cards}
            position={player.position}
          />
        </div>
      ))}
      {/* Unterer Spieler */}
      <div className="absolute bottom-0 left-1/2 -translate-x-1/2">
        <ActivePlayer
          name={activePlayer.name}
          cards={activePlayer.cards}
          onPlayCard={handlePlayCard}
        />
      </div>
      {/* Kartenstapel */}
      <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
        <Deck topCard={topCard} onDrawCard={handleDrawCard} />
      </div>
      {/* Menüleiste */}
      <div>
        <Navbar />
      </div>
      {/* Pfeile der Spielrichtung */}
      <div>
        <Arrows />
      </div>
    </div>
  );
}
