export default function ActivePlayer() {
  const playerName = 'Spieler 1';
  const cards = [1, 2, 3, 4, 5];

  return (
    <div className="flex flex-row items-center">
      {/* Name und Avatar */}
      <div className="flex flex-col items-center mb-4">
        <p className="text-xl font-semibold rounded-md bg-gray-200 whitespace-nowrap">
          {playerName}
        </p>
        <div className="w-12 h-12 rounded-full bg-blue-500 m-2"></div>
      </div>

      {/* Karten */}
      <div className="flex justify-center m-80">
        {cards.map((card) => (
          <span
            key={card}
            className="w-24 h-36 bg-yellow-400 rounded shadow -mx-5"
          >
            {card}
          </span>
        ))}
      </div>
    </div>
  );
}
