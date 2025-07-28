export default function OtherPlayers({ position }) {
  const players = [
    { name: 'Spieler 4', cards: [1, 3, 5], position: 'left' },
    { name: 'Spieler 3', cards: [2, 4, 5], position: 'top' },
    { name: 'Spieler 2', cards: [4, 5, 9], position: 'right' },
  ];

  const filtered = players.filter((p) => p.position === position);
  const isVertical = position === 'left' || position === 'right';
  const layoutDirection =
    position === 'top'
      ? 'flex-row-reverse items-center'
      : position === 'left'
      ? 'flex-col items-center'
      : position === 'right'
      ? 'flex-col-reverse items-center'
      : '';
  const cardDirection = isVertical ? 'flex-col' : 'flex-row';
  const cardRotation =
    position === 'left'
      ? 'rotate-90'
      : position === 'top'
      ? 'rotate-180'
      : position === 'right'
      ? '-rotate-90'
      : '';

  return (
    <div>
      {filtered.map((player) => (
        <div key={player.name} className={`flex ${layoutDirection}`}>
          {/* Name und Avatar */}
          <div className="flex flex-col items-center w-fit">
            <p className="text-xl font-semibold rounded-md bg-gray-200 mb-2 whitespace-nowrap">
              {player.name}
            </p>
            <div className="w-12 h-12 rounded-full bg-blue-500"></div>
          </div>

          {/* Karten */}
          <div
            className={`flex ${cardDirection}  ${isVertical ? 'm-40' : 'm-80'}`}
          >
            {player.cards.map((card, i) => (
              <span
                key={card}
                className={`w-24 h-36 bg-yellow-400 rounded shadow transform ${cardRotation} ${
                  isVertical ? '-my-10' : '-mx-5'
                }`}
              >
                {card}
              </span>
            ))}
          </div>
        </div>
      ))}
    </div>
  );
}
