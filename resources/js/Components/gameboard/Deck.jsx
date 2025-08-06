import ActionButton from './ActionButton';
export default function Deck({ topCard, topCardStack, drawCardHandler }) {
  return (
    <div className="relative w-60 h-40">
      {/* Top Karte */}
      {topCard?.image_url && (
        <img
          src={topCard.image_url}
          alt={`Card ${topCard.id}`}
          className="absolute left-1/2 top-0 -translate-x-1/2 w-[125px] h-[195px] scale-75 z-10"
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
            className={`absolute left-1/2 top-0 -translate-x-1/2  w-[125px] h-[195px] scale-75 ${cardLayer}`}
          ></div>
        );
      })}

      {/* Kartenstapel */}
      <ActionButton
        onClick={drawCardHandler}
        disabled={!drawCardHandler}
        className="absolute left-[calc(50%-15rem)] top-0"
      >
        <div className="relative w-[125px] h-[195px] scale-75">
          <img
            src="/images/cards/backside.png"
            alt="Card Backside"
            className=" w-[125px] h-[195px] absolute left-2 top-2 "
          />
          <img
            src="/images/cards/backside.png"
            alt="Card Backside"
            className=" w-[125px] h-[195px] absolute left-1 top-1"
          />
          <img
            src="/images/cards/backside.png"
            alt="Card Backside"
            className=" w-[125px] h-[195px] absolute"
          />
        </div>
      </ActionButton>
    </div>
  );
}
