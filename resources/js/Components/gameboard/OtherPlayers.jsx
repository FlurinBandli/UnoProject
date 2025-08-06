export default function OtherPlayers({
  name,
  cards,
  position,
  isCurrentPlayer,
}) {
  // Rotation anhand der Position
  const rotationMap = {
    left: 'rotate-90',
    top: 'rotate-180',
    right: '-rotate-90',
  };
  const rotation = rotationMap[position];
  // Richtung der Karten
  const cardStackDirection =
    position === 'top' ? 'flex-row-reverse' : 'flex-col';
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
        {/* Card Stack */}
        <div
          className={`absolute ${positionStyles[position].stackPos} flex ${cardStackDirection} items-center justify-center`}
          style={{
            width: position === 'top' ? '600px' : '200px',
            height: position === 'top' ? '200px' : '600px',
          }}
        >
          <div className="relative w-full h-full">
            {cards.map((card, index) => (
              <img
                key={`${card}-${index}`}
                src="/images/cards/backside.png"
                alt="Card Backside"
                className={`w-[125px] h-[195px] ${
                  isCurrentPlayer ? 'scale-125' : 'scale-75'
                } ${rotation} absolute`}
                style={{ [offsetAxis]: `${index * 60}px` }}
              />
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}
