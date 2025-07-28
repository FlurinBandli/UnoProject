import ActivePlayer from './activePlayer';
import Deck from './deck';
import OtherPlayers from './otherPlayers';

export default function GameBoard() {
  return (
    <div className="h-screen w-screen bg-gray-600 grid grid-cols-5 grid-rows-5 gap-2 place-items-center">
      <div className="row-start-3 col-start-1 flex align-start items-start">
        <OtherPlayers position="left" />
      </div>
      <div className="row-start-1 col-start-3 flex justify-center items-end">
        <OtherPlayers position="top" />
      </div>
      <div className="row-start-3 col-start-5 flex justify-end items-center">
        <OtherPlayers position="right" />
      </div>
      <div className="row-start-3 col-start-3 flex flex-col items-center">
        <Deck />
      </div>
      <div className="row-start-5 col-start-3 flex justify-center items-start">
        <ActivePlayer />
      </div>
    </div>
  );
}
