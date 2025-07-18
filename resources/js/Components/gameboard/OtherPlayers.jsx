export default function ActivePlayer() {
  const players = [
    { name: 'Spieler 2', cards: [1, 3, 5] },
    { name: 'Spieler 3', cards: [2, 4, 5] },
    { name: 'Spieler 4', cards: [4, 5, 9] },
  ];

  return (
    <div>
      {players.map((player) => (
        <div key={player.name}>
          <div className="rounded-md bg-gray-200">
            <p className="text-xl font-semibold">{player.name}</p>
          </div>
          <div className="w-12 h-12 rounded-full bg-blue-500 m-2"></div>
          <div>
            {player.cards.map((card) => (
              <span
                key={card}
                className="w-8 h-12 bg-yellow-400 rounded shadow inline-block mx-1"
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
