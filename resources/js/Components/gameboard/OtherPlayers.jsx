// Komponente, die die Karten der anderen Spieler anzeigt
export default function OtherPlayers({ cards, position, isCurrentPlayer }) {
  // Definiert die Positionen der Spieler
  const offsetAxis = position === 'top' ? 'left' : 'top';

  // Positionierung der Karten je nach Spielerplatz
  const positionStyles = {
    left: {
      stackPos: 'top-1/2 -left-8 -translate-y-1/2',
    },
    top: {
      stackPos: 'left-1/2 -translate-x-1/2 -top-[70px]',
    },
    right: {
      stackPos: 'top-1/2 -right-[105px] -translate-y-1/2',
    },
  };

  // Definiert das Layout der Karten
  const total = cards.length;
  const maxVisible = 7;
  const stackedCount = Math.max(0, total - maxVisible);
  const visibleCount = Math.min(total, maxVisible);
  const stackLimit = 3;
  const stackedCards = Math.min(stackedCount, stackLimit);

  // Kartendimensionen abhängig davon, ob der Spieler der aktuelle Spieler ist oder nicht
  const dims = isCurrentPlayer
    ? { w: 137.5, h: 214.5, midOverlap: 66, sideOverlap: 130, edgePeek: 6 }
    : { w: 125, h: 195, midOverlap: 60, sideOverlap: 119, edgePeek: 6 };
  const { w, h, midOverlap, sideOverlap, edgePeek } = dims;

  // Fächerbereich und Abstände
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

  const visibleCards = cards.slice(0, visibleCount);
  const stackedCardsShown = cards.slice(
    visibleCount,
    visibleCount + stackedCards
  );

  // Positionierung des Zählers der gestapelten Karten
  const stackCounter =
    position === 'top'
      ? 'absolute top-[13rem] left-[8%] -translate-x-1/2'
      : position === 'left'
      ? 'absolute left-[11rem] bottom-[14%] -translate-y-1/2'
      : 'absolute right-[16rem] top-[12%] -translate-y-1/2';
  return (
    <div className="relative w-52 h-60">
      <div className="relative w-full h-full">
        {/* Kartenbereich */}
        <div
          className={`absolute ${positionStyles[position].stackPos} flex items-center justify-center`}
          style={{
            width:
              position === 'top'
                ? w + (visibleCount - 1) * (w - midOverlap)
                : h,
            height:
              position === 'top'
                ? h
                : w + (visibleCount - 1) * (w - midOverlap),
          }}
        >
          {' '}
          <div className="relative w-full h-full">
            {/* Zähler für zusätzliche Karten */}
            {stackedCount > 0 && (
              <div
                className={`${stackCounter} text-black text-2xl font-semibold z-[500]`}
              >
                +{stackedCount}
              </div>
            )}
            {/* Karten rendern */}
            {visibleCards.map((card, index) => {
              const rotate = flipped
                ? fanRange / 2 - step * index
                : -fanRange / 2 + step * index;

              // Positionierung im Fächer
              const centerIndex = (visibleCount - 1) / 2;
              const distanceFromCenter = index - centerIndex;
              const maxLift = 30;
              const translateY = isCurrentPlayer
                ? index > centerIndex
                  ? -maxLift + distanceFromCenter * 15
                  : -maxLift - distanceFromCenter * 15
                : 0;

              // Karten skalieren
              const scale = isCurrentPlayer ? 1.1 : 1;

              // Basisposition der Karten je nach Position
              const base = index * openSpacing;

              return (
                <img
                  key={`${card}-${index}`}
                  src="/images/cards/backside.svg"
                  alt="Card Backside"
                  className={`w-[125px] h-[195px] absolute`}
                  style={{
                    [offsetAxis]: `${base}px`,
                    zIndex: position === 'left' ? -index : index,
                    transform: `rotate(${
                      positionRotation + rotate
                    }deg) scale(${scale}) translateY(${translateY}px)`,
                  }}
                />
              );
            })}

            {stackedCardsShown.map((card, index) => {
              const rotate = isCurrentPlayer
                ? 22.5
                : !isCurrentPlayer
                ? 0
                : flipped
                ? fanRange / 2 - step * index
                : -fanRange / 2 + step * index;

              // Positionierung im Fächer
              const translateY = isCurrentPlayer ? 15 : 0;

              // Karten skalieren
              const scale = isCurrentPlayer ? 1.1 : 1;

              // Basisposition der Karten je nach Position
              const base =
                position === 'top' || position === 'right'
                  ? index * closedSpacing
                  : visibleCount * openSpacing + (index - maxVisible + 1) * 13;

              return (
                <img
                  key={`${card}-${index}`}
                  src="/images/cards/backside.svg"
                  alt="Card Backside"
                  className={`w-[125px] h-[195px] absolute`}
                  style={{
                    [offsetAxis]: `${base}px`,
                    zIndex: index - 10,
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
