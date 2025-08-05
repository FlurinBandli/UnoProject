export default function OtherPlayers({ name, cards, position }) {
  // Rotation anhand der Position
  const rotationMap = {
    right: '-rotate-90',
    top: 'rotate-180',
    left: 'rotate-90',
  };
  const rotation = rotationMap[position];
  // Richtung der Karten
  const cardStackDirection =
    position === 'top' ? 'flex-row-reverse' : 'flex-col';
  const offsetAxis = position === 'top' ? 'left' : 'top';

  const positionStyles = {
    right: {
      namePos: 'bottom-[-10rem] right-7rem] -translate-x-1/2',
      stackPos: 'top-0 -right-20 -translate-y-1/3',
    },
    top: {
      namePos: 'top-[4rem] right-[-30rem]',
      stackPos: 'left-1/2 -translate-x-1/2 -top-11',
    },
    left: {
      namePos: 'top-[-10rem] left-[17rem] -translate-x-1/2',
      stackPos: 'top-0 -left-2 -translate-y-1/3',
    },
  };

  return (
    <div className="relative w-52 h-60">
      <div className="relative w-full h-full">
        {/* Avatar + Name */}
        <div
          className={`absolute ${positionStyles[position].namePos} text-center`}
        >
          <p className="text-xl font-semibold bg-gray-200 rounded px-2 whitespace-nowrap">
            {name}
          </p>
          <div className="w-12 h-12 rounded-full bg-blue-500 mt-2 mx-auto relative">
            <img
              src="/images/ranks/rank_silver.svg"
              alt="Silver Rank"
              className="absolute w-full h-full scale-75 bottom-[-15px] right-[-20px]"
            />
          </div>
        </div>

        {/* Card Stack */}
        <div
          className={`absolute ${positionStyles[position].stackPos} flex ${cardStackDirection} items-center justify-center`}
          style={{
            width: position === 'top' ? '400px' : '200px',
            height: position === 'top' ? '200px' : '400px',
          }}
        >
          <div className="relative w-full h-full">
            {cards.map((card, index) => (
              <img
                key={`${card}-${index}`}
                src="/images/cards/backside.png"
                alt="Card Backside"
                className={`w-[125px] h-[195px] scale-75 ${rotation} absolute`}
                style={{ [offsetAxis]: `${index * 60}px` }}
              />
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}
