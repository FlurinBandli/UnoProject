export default function Deck({ topCard, topCardStack, drawCardHandler }) {
  return (
    <div className="relative w-60 h-40">
      {/* Top Karte */}
      {topCard && topCard.image_url && (
        <img
          src={topCard.image_url}
          alt={`Card ${topCard.id}`}
          className="absolute left-1/2 top-0 -translate-x-1/2 w-[125px] h-[195px] bg-red-400 rounded-lg shadow border-[4px] border-white z-10 text-sm"
        />
      )}
      {topCardStack.slice(0, 2).map((card, index) => {
        let cardLayer = '';
        if (index === 1) {
          cardLayer = 'z-9 opacity-50 rotate-[20deg] left-1 top-1';
        } else if (index === 2) {
          cardLayer = 'z-8 opacity-30 rotate-[-20deg] right-1 bottom-1';
        }
        return (
          <div
            key={`${card}-${index}`}
            className={`absolute left-1/2 top-0 -translate-x-1/2  w-[125px] h-[195px] bg-red-400 rounded-lg shadow border-[4px] border-white ${cardLayer}`}
          >
            <div>Karte #{card?.id}</div>
            <div>Farbe: {card?.color_id}</div>
            <div>Aktionen: {card?.actions?.join(', ')}</div>
          </div>
        );
      })}

      {/* Kartenstapel */}
      <button
        onClick={drawCardHandler}
        className="absolute left-[calc(50%-15rem)] top-0"
      >
        <div className="relative w-[125px] h-[195px]">
          <div className=" w-[125px] h-[195px] bg-green-400 rounded-lg shadow absolute left-2 top-2 border-[4px] border-white" />
          <div className=" w-[125px] h-[195px] bg-green-400 rounded-lg shadow absolute left-1 top-1 border-[4px] border-white" />
          <div className=" w-[125px] h-[195px] bg-green-400 rounded-lg shadow absolute border-[4px] border-white" />
        </div>
      </button>
    </div>
  );
}
