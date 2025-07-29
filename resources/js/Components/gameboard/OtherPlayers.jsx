export default function OtherPlayers({ position }) {
  const players = [
    { name: 'Spieler 4', cards: [1, 3, 5], position: 'left' },
    { name: 'Spieler 3', cards: [2, 4, 5, 7, 3], position: 'top' },
    { name: 'Spieler 2', cards: [4, 5, 9, 1], position: 'right' },
  ];

  const filtered = players.filter((p) => p.position === position);

  // Rotation anhand der Position
  const rotation =
    position === 'left'
      ? 'rotate-90'
      : position === 'top'
      ? 'rotate-180'
      : position === 'right'
      ? '-rotate-90'
      : '';

  // Richtung und Überlappung der Karten
  const overlap = position === 'top' ? '-mx-5' : '-my-10';
  const cardStackDirection =
    position === 'top' ? 'flex-row-reverse' : 'flex-col';

  return (
    <div className="relative w-52 h-60">
      {filtered.map((player) => (
        <div key={player.name} className="relative w-full h-full">
          {/* Avatar + Name */}
          <div
            className={`absolute ${
              position === 'left'
                ? 'top-[-10rem] left-[12rem] -translate-x-1/2'
                : position === 'top'
                ? 'top-[5rem] right-[-20rem]'
                : position === 'right'
                ? 'bottom-[-10rem] right-[10rem] -translate-x-1/2'
                : ''
            } text-center`}
          >
            <p className="text-xl font-semibold bg-gray-200 rounded px-2 whitespace-nowrap">
              {player.name}
            </p>
            <div className="w-12 h-12 rounded-full bg-blue-500 mt-2 mx-auto ">
              <div
                className="absolute bottom-[0px] right-[10px] w-7 h-7 bg-pink-500
               [clip-path:polygon(50%_100%,_100%_62%,_82%_0%,_18%_0%,_0%_62%)]"
              ></div>
            </div>
          </div>

          {/* Card Stack */}
          <div
            className={`absolute ${
              position === 'left'
                ? 'top-0 -left-2'
                : position === 'top'
                ? 'left-1/2 -translate-x-1/2 -top-5'
                : position === 'right'
                ? 'top-0 -right-2'
                : ''
            } flex ${cardStackDirection} items-center`}
          >
            {player.cards.map((card) => (
              <span
                key={card}
                className={`w-24 h-36 bg-yellow-400 rounded-lg shadow border-[3px] border-white ${rotation} ${overlap}`}
              ></span>
            ))}
          </div>
        </div>
      ))}
    </div>
  );
}
