export default function ActivePlayer() {
  const playerName = 'Spieler 1';
  const cards = [1, 2, 3, 4, 5];

  return (
    <div>
      <div className="rounded-md bg-gray-200">
        <p className="text-xl font-semibold">{playerName}</p>
      </div>
      <div className="w-12 h-12 rounded-full bg-blue-500 m-2"></div>
      <div>
        {cards.map((card) => (
          <span
            key={card}
            className="w-8 h-12 bg-yellow-400 rounded shadow inline-block mx-1"
          >
            {card}
          </span>
        ))}
      </div>
    </div>
  );
}
