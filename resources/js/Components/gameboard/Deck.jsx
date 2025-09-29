import ActionButton from './ActionButton';
// Komponente, die die oberste Karte und den Kartenstapel anzeigt
export default function Deck({ topCard, topCardStack, drawCard }) {
  return (
    <div
      className="relative"
      style={{
        width: 'var(--card-w)',
        height: 'var(--card-h)',
      }}
    >
      {/* Top Karte, zeigt die aktuelle Karte an*/}
      {topCard?.image_url && (
        <img
          src={topCard.image_url}
          alt={`Card ${topCard.id}`}
          className="absolute left-1/2 top-[-23%] -translate-x-1/2 z-10"
          style={{
            width: 'var(--card-w)',
            height: 'var(--card-h)',
          }}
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
            className={`absolute left-1/2 top-[-23%] -translate-x-1/2 ${cardLayer}`}
            style={{
              width: 'var(--card-w)',
              height: 'var(--card-h)',
            }}
          />
        );
      })}

      {/* Kartenstapel, zeigt immer drei Karten an */}
      <ActionButton
        onClick={drawCard}
        disabled={!drawCard}
        className="absolute left-[-140%] top-[-23%]"
      >
        <div className="relative w-[var(--card-w)] h-[var(--card-h)]">
          <img
            src="/images/cards/backside.png"
            alt="Card Backside"
            className="absolute left-2 top-2"
            style={{
              width: 'var(--card-w)',
              height: 'var(--card-h)',
            }}
          />
          <img
            src="/images/cards/backside.png"
            alt="Card Backside"
            className="absolute left-1 top-1"
            style={{
              width: 'var(--card-w)',
              height: 'var(--card-h)',
            }}
          />
          <img
            src="/images/cards/backside.png"
            alt="Card Backside"
            className="absolute "
            style={{
              width: 'var(--card-w)',
              height: 'var(--card-h)',
            }}
          />
        </div>
      </ActionButton>
    </div>
  );
}
