// Komponente, die die oberste Karte und den Kartenstapel anzeigt
export default function Deck({ topCard, topCardStack, drawCard }) {
  return (
    <div className="relative w-[12.5vw] h-[19.5vw] max-w-[125px] max-h-[195px]">
      {/* Top Karte, zeigt die aktuelle Karte an*/}
      {topCard?.image_url && (
        <img
          src={topCard.image_url}
          alt={`Card ${topCard.id}`}
          className="absolute left-1/2 top-[-23%] -translate-x-1/2 w-[125px] h-[195px] z-10"
        />
      )}
      {/* Vorherige zwei Karten */}
      {topCardStack.slice(-2).map((card, index) => {
        let cardLayer = '';
        if (index === 0) {
          cardLayer = 'z-9 opacity-70 rotate-[20deg] left-1 top-1';
        } else if (index === 1) {
          cardLayer = 'z-8 opacity-60 rotate-[-20deg] right-1 bottom-1';
        }
        return (
          <img
            src={card.image_url}
            alt={`Card ${card.id}`}
            key={`${card}-${index}`}
            className={`absolute left-1/2 top-[-23%] -translate-x-1/2 w-[125px] h-[195px] ${cardLayer}`}
          />
        );
      })}

      {/* Kartenstapel, zeigt immer drei Karten an */}
      <button
        onClick={drawCard}
        disabled={!drawCard}
        className="absolute left-[-140%] top-[-23%]"
      >
        <div className="relative w-[125px] h-[125px]">
          <img
            src="/images/cards/backside.png"
            alt="Card Backside"
            className="absolute w-[125px] h-[195px] left-2 top-2"
          />
          <img
            src="/images/cards/backside.png"
            alt="Card Backside"
            className="absolute w-[125px] h-[195px] left-1 top-1"
          />
          <img
            src="/images/cards/backside.png"
            alt="Card Backside"
            className="absolute w-[125px] h-[195px] left-0 top-0"
          />
        </div>
      </button>
    </div>
  );
}
