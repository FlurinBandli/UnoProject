import GameBoard from '../Components/Gameboard';

export default function Gameboard({ gameCode }) {
  return (
    <div className="relative h-screen w-screen overflow-hidden">
      <GameBoard gameCode={gameCode} />
    </div>
  );
}
