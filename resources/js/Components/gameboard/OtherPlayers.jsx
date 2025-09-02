// Komponente, die die Karten der anderen Spieler anzeigt
export default function OtherPlayers({ cards, position, isCurrentPlayer }) {
  // Definiert die Positionen der Spieler
  const offsetAxis = position === 'top' ? 'left' : 'top';

  // Positionierung der Karten je nach Spielerplatz
  const positionStyles = {
    left: {
      stackPos: 'top-1/2 -left-6 -translate-y-1/2',
    },
    top: {
      stackPos: 'left-1/2 -translate-x-1/2 -top-[60px]',
    },
    right: {
      stackPos: 'top-1/2 -right-[85px] -translate-y-1/2',
    },
  };

  // Definiert das Layout der Karten
  const total = cards.length;
  const maxVisible = 7;
  const stackedCards = Math.max(0, total - maxVisible);
  const visibleCount = Math.min(total, maxVisible);
  const openSpacing = 60;
  const closedSpacing = position === 'left' ? 5 : -5;
  const fanRange = isCurrentPlayer ? 45 : 0;
  const flipped = position === 'top' || position === 'right';
  const step = visibleCount > 1 ? fanRange / (visibleCount - 1) : 0;

  // Rotation der Karten je nach Position
  const positionRotation =
    position === 'left'
      ? 90
      : position === 'top'
      ? 180
      : position === 'right'
      ? -90
      : 0;

  // Positionierung des Zählers der gestapelten Karten
  const stackCounter =
    position === 'top'
      ? 'absolute top-[13rem] left-1/8 -translate-x-1/2'
      : position === 'left'
      ? 'absolute left-[11rem] bottom-[3rem] -translate-y-1/2'
      : 'absolute right-[16rem] top-[3rem] -translate-y-1/2';
  return (
    <div className="relative w-52 h-60">
      <div className="relative w-full h-full">
        {/* Kartenbereich */}
        <div
          className={`absolute ${positionStyles[position].stackPos} flex items-center justify-center`}
          style={{
            width: position === 'top' ? '600px' : '200px',
            height: position === 'top' ? '200px' : '600px',
          }}
        >
          {' '}
          <div className="relative w-full h-full">
            {/* Zähler für zusätzliche Karten */}
            {stackedCards > 0 && (
              <div
                className={`${stackCounter} text-black text-2xl font-semibold z-[500]`}
              >
                +{stackedCards}
              </div>
            )}
            {/* Karten rendern */}
            {cards.map((card, index) => {
              const isStacked = total > maxVisible && index >= maxVisible;
              const rotate =
                isStacked && isCurrentPlayer
                  ? 22.5
                  : isStacked && !isCurrentPlayer
                  ? 0
                  : flipped
                  ? fanRange / 2 - step * index
                  : -fanRange / 2 + step * index;

              // Positionierung im Fächer
              const centerIndex = (visibleCount - 1) / 2;
              const distanceFromCenter = index - centerIndex;
              const maxLift = 30;
              const translateY =
                isStacked && isCurrentPlayer
                  ? 12
                  : isCurrentPlayer && !isStacked
                  ? index > centerIndex
                    ? -maxLift + distanceFromCenter * 15
                    : -maxLift - distanceFromCenter * 15
                  : 0;

              // Karten skalieren
              const scale = isCurrentPlayer ? 1.1 : 1;

              // Basisposition der Karten je nach Position
              const base = isStacked
                ? position === 'top' || position === 'right'
                  ? (index - maxVisible + 1) * closedSpacing
                  : (visibleCount - 1) * openSpacing +
                    (index - maxVisible + 1) * closedSpacing
                : index * openSpacing;

              return (
                <img
                  key={`${card}-${index}`}
                  src="/images/cards/backside.svg"
                  alt="Card Backside"
                  className={`w-[125px] h-[195px] absolute`}
                  style={{
                    [offsetAxis]: `${base}px`,
                    zIndex:
                      position === 'left'
                        ? cards.length - index
                        : isStacked &&
                          (position === 'top' || position === 'right')
                        ? visibleCount - index - 1
                        : index,
                    transform: `rotate(${
                      positionRotation + rotate
                    }deg) scale(${scale}) translateY(${translateY}px)`,
                  }}
                />
              );
            })}
          </div>
        </div>
      </div>
    </div>
  );
}
