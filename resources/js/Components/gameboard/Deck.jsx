import ActionButton from './ActionButton';
// Komponente, die die oberste Karte und den Kartenstapel anzeigt
export default function Deck({ topCard, topCardStack, drawCard }) {
  return (
    <div className="relative w-[12.5vw] h-[17.6vh] min-w-[125px] min-h-[190px]">
      {/* Top Karte, zeigt die aktuelle Karte an*/}
      {topCard?.image_url && (
        <img
          src={topCard.image_url}
          alt={`Card ${topCard.id}`}
          className="absolute left-1/2 top-[-4rem] -translate-x-1/2 w-[125px] h-[195px] z-10"
        />
      )}
      {/* Vorherige Karten */}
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
            className={`absolute left-1/2 top-[-4rem] -translate-x-1/2  w-[125px] h-[195px] ${cardLayer}`}
          />
        );
      })}

      {/* Kartenstapel, zeigt immer drei Karten an */}
      <ActionButton
        onClick={drawCard}
        disabled={!drawCard}
        className="absolute left-[calc(50%-15rem)] top-[-4rem]"
      >
        <div className="relative w-[125px] h-[195px]">
          <img
            src="/images/cards/backside.svg"
            alt="Card Backside"
            className=" w-[125px] h-[195px] absolute left-2 top-2 "
          />
          <img
            src="/images/cards/backside.svg"
            alt="Card Backside"
            className=" w-[125px] h-[195px] absolute left-1 top-1"
          />
          <img
            src="/images/cards/backside.svg"
            alt="Card Backside"
            className=" w-[125px] h-[195px] absolute"
          />
        </div>
      </ActionButton>
    </div>
  );
}
