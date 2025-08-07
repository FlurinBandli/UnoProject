export default function OtherPlayers({
  name,
  cards,
  position,
  isCurrentPlayer,
}) {
  const offsetAxis = position === 'top' ? 'left' : 'top';

  const positionStyles = {
    left: {
      stackPos: 'top-0 -left-2 -translate-y-1/4',
    },
    top: {
      stackPos: 'left-1/2 -translate-x-1/2 -top-11',
    },
    right: {
      stackPos: 'top-0 -right-20 -translate-y-1/4',
    },
  };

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
          <div className="relative w-full h-full">
            {cards.map((card, index) => {
              const total = cards.length;
              const fanRange = isCurrentPlayer ? 60 : 0;
              const flipped = position === 'top' || position === 'right';
              const step = total > 1 ? fanRange / (total - 1) : 0;
              const rotate = flipped
                ? fanRange / 2 - step * index
                : -fanRange / 2 + step * index;

              const centerIndex = (total - 1) / 2;
              const distanceFromCenter = index - centerIndex;
              const maxLift = 30;
              const translateY = isCurrentPlayer
                ? index > centerIndex
                  ? -maxLift + distanceFromCenter * 15
                  : -maxLift - distanceFromCenter * 15
                : 0;

              const scale = isCurrentPlayer ? 1.25 : 1;

              const positionRotation =
                position === 'left'
                  ? 90
                  : position === 'top'
                  ? 180
                  : position === 'right'
                  ? -90
                  : 0;

              return (
                <img
                  key={`${card}-${index}`}
                  src="/images/cards/backside.svg"
                  alt="Card Backside"
                  className={`w-[125px] h-[195px] absolute`}
                  style={{
                    [offsetAxis]: `${index * 60}px`,
                    zIndex: position === 'left' ? cards.length - index : index,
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
