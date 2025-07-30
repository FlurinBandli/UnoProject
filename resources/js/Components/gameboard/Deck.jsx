export default function Deck({ topCard, onDrawCard }) {
  return (
    <div className="relative w-60 h-40">
      {/* Top Karte */}
      {topCard.slice(0, 3).map((card, index) => {
        let cardLayer = '';
        if (index === 0) {
          cardLayer = 'z-10 opacity-100 rotate-0';
        } else if (index === 1) {
          cardLayer = 'z-9 opacity-50 rotate-[20deg] left-1 top-1';
        } else if (index === 2) {
          cardLayer = 'z-8 opacity-30 rotate-[-20deg] right-1 bottom-1';
        }
        return (
          <div
            key={`${card}-${index}`}
            className={`absolute left-1/2 top-0 -translate-x-1/2 w-24 h-36 bg-red-400 rounded-lg shadow border-[4px] border-white ${cardLayer}`}
          />
        );
      })}

      {/* Kartenstapel */}
      <button
        onClick={onDrawCard}
        className="absolute left-[calc(50%-15rem)] top-0"
      >
        <div className="relative w-24 h-36">
          <div className="w-24 h-36 bg-green-400 rounded-lg shadow absolute left-2 top-2 border-[4px] border-white" />
          <div className="w-24 h-36 bg-green-400 rounded-lg shadow absolute left-1 top-1 border-[4px] border-white" />
          <div className="w-24 h-36 bg-green-400 rounded-lg shadow absolute border-[4px] border-white" />
        </div>
      </button>
    </div>
  );
}
