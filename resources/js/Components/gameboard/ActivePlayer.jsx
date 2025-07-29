export default function ActivePlayer() {
  const playerName = 'Spieler 1';
  const cards = [1, 2, 3, 4, 5, 6];

  return (
    <div className="relative w-[500px] h-[200px]">
      {/* Name und Avatar */}
      <div className="absolute bottom-[5rem] left-[-20rem] text-center">
        <p className="text-xl font-semibold rounded-md bg-gray-200 px-2 whitespace-nowrap">
          {playerName}
        </p>
        <div className="w-12 h-12 rounded-full bg-blue-500 mt-2 mx-auto">
          <div className="absolute bottom-[2px] right-[6px] w-7 h-7 bg-pink-500 [clip-path:polygon(50%_100%,_100%_62%,_82%_0%,_18%_0%,_0%_62%)]"></div>
        </div>
      </div>

      {/* Karten */}
      <div className="absolute -bottom-5 left-1/2 -translate-x-1/2 flex flex-row">
        {cards.map((card) => (
          <span
            key={card}
            className="w-24 h-36 bg-yellow-400 rounded-lg border-[3px] border-white shadow -mx-5"
          ></span>
        ))}
      </div>
    </div>
  );
}
