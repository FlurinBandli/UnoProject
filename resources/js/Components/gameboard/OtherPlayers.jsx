export default function OtherPlayers({ name, cards, position }) {
  // Rotation anhand der Position
  const rotation =
    position === 'right'
      ? '-rotate-90'
      : position === 'top'
      ? 'rotate-180'
      : 'rotate-90';
  // Richtung und Überlappung der Karten
  const overlap = position === 'top' ? '-mx-5' : '-my-10';
  const cardStackDirection =
    position === 'top' ? 'flex-row-reverse' : 'flex-col';
  const positionStyles = {
    right: {
      namePos: 'bottom-[-10rem] right-[5rem] -translate-x-1/2',
      stackPos: 'top-0 -right-2',
    },
    top: {
      namePos: 'top-[4rem] right-[-30rem]',
      stackPos: 'left-1/2 -translate-x-1/2 -top-5',
    },

    left: {
      namePos: 'top-[-10rem] left-[9rem] -translate-x-1/2',
      stackPos: 'top-0 -left-2',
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
          <div className="w-12 h-12 rounded-full bg-blue-500 mt-2 mx-auto ">
            <div
              className="absolute bottom-[0px] right-[10px] w-7 h-7 bg-pink-500
               [clip-path:polygon(50%_100%,_100%_62%,_82%_0%,_18%_0%,_0%_62%)]"
            ></div>
          </div>
        </div>

        {/* Card Stack */}
        <div
          className={`absolute ${positionStyles[position].stackPos} flex ${cardStackDirection} items-center`}
        >
          {cards.map((card) => (
            <span
              key={card}
              className={`w-24 h-36 bg-yellow-400 rounded-lg shadow border-[4px] border-white ${rotation} ${overlap}`}
            />
          ))}
        </div>
      </div>
    </div>
  );
}
