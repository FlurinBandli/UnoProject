export default function OtherPlayers({
  name,
  cards,
  position,
  isCurrentPlayer,
}) {
  const offsetAxis = position === 'top' ? 'left' : 'top';

  const positionStyles = {
    left: {
      stackPos: 'top-0 -left-6 -translate-y-1/4',
    },
    top: {
      stackPos: 'left-1/2 -translate-x-1/2 -top-[60px]',
    },
    right: {
      stackPos: 'top-0 -right-[85px] -translate-y-1/4',
    },
  };

  const total = cards.length;
  const maxVisible = 7;
  const stackedCards = Math.max(0, total - maxVisible);
  const visibleCount = Math.min(total, maxVisible);
  const openSpacing = 60;
  const closedSpacing = position === 'left' ? 5 : -5;
  const fanRange = isCurrentPlayer ? 90 : 0;
  const flipped = position === 'top' || position === 'right';
  const step = visibleCount > 1 ? fanRange / (visibleCount - 1) : 0;

  const positionRotation =
    position === 'left'
      ? 90
      : position === 'top'
      ? 180
      : position === 'right'
      ? -90
      : 0;

  const stackCounter =
    position === 'top'
      ? 'absolute top-[13rem] left-1/8 -translate-x-1/2'
      : position === 'left'
      ? 'absolute left-[11rem] bottom-[3rem] -translate-y-1/2'
      : 'absolute right-[16rem] top-[3rem] -translate-y-1/2';
  return (
    <div className="relative w-52 h-60">
      <div className="relative w-full h-full">
        {/* Karten */}
        <div
          className={`absolute ${positionStyles[position].stackPos} flex items-center justify-center`}
          style={{
            width: position === 'top' ? '600px' : '200px',
            height: position === 'top' ? '200px' : '600px',
          }}
        >
          {' '}
          <div className="relative w-full h-full">
            {stackedCards > 0 && (
              <div
                className={`${stackCounter} text-black text-2xl font-semibold z-[500]`}
              >
                +{stackedCards}
              </div>
            )}
            {cards.map((card, index) => {
              const isStacked = total > maxVisible && index >= maxVisible;
              const rotate =
                isStacked && isCurrentPlayer
                  ? 45
                  : isStacked && !isCurrentPlayer
                  ? 0
                  : flipped
                  ? fanRange / 2 - step * index
                  : -fanRange / 2 + step * index;

              const centerIndex = (visibleCount - 1) / 2;
              const distanceFromCenter = index - centerIndex;
              const maxLift = 30;
              const translateY =
                isStacked && isCurrentPlayer && position === 'left'
                  ? 12
                  : isStacked && isCurrentPlayer && position !== 'left'
                  ? 12
                  : isCurrentPlayer && !isStacked
                  ? index > centerIndex
                    ? -maxLift + distanceFromCenter * 15
                    : -maxLift - distanceFromCenter * 15
                  : 0;

              const scale = isCurrentPlayer ? 1.1 : 1;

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
