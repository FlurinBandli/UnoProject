import ActivePlayer from './activePlayer';
import Deck from './deck';
import OtherPlayers from './otherPlayers';

export default function GameBoard() {
  return (
    <div
      className="flex flex-col items-center justify-center h-screen"
      style={{ backgroundColor: '#545454' }}
    >
      <OtherPlayers />
      <Deck />
      <ActivePlayer />
    </div>
  );
}
