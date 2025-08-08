import ActionButton from './ActionButton';
export default function ActivePlayer({
  name,
  cards,
  playCard,
  isCurrentPlayer,
}) {
  return (
    <div className="relative w-[30%] h-[25%] min-w-[300px] min-h-[200px] ">
      {/* Karten */}
      <div className="absolute -bottom-11 left-1/2 -translate-x-1/2 flex flex-row items-end justify-center">
        {cards
          .toSorted((a, b) => a.id - b.id)
          .map((card, index) => {
            const total = cards.length;
            const fanRange = isCurrentPlayer ? 90 : 0;
            const step = total > 1 ? fanRange / (total - 1) : 0;
            const rotate = -fanRange / 2 + step * index;

            const centerIndex = (total - 1) / 2;
            const distanceFromCenter = index - centerIndex;
            const maxLift = 30;
            const translateY = isCurrentPlayer
              ? index > centerIndex
                ? -maxLift + distanceFromCenter * 15
                : -maxLift - distanceFromCenter * 15
              : 0;

            const scale = isCurrentPlayer ? 1.25 : 1;

            return (
              <ActionButton
                key={`${card}-${index}`}
                className={`relative w-[125px] h-[195px] -ml-[60px] hover:scale-[115%] hover:-translate-y-5 transition-transform duration-200`}
                style={{
                  transform: `rotate(${rotate}deg) scale(${scale}) translateY(${translateY}px)`,
                  zIndex: index,
                }}
                onClick={() => playCard(card.id)}
              >
                <img
                  src={card.image_url}
                  alt={`Card ${card.id}`}
                  className="w-full h-full object-cover rounded-lg"
                />
              </ActionButton>
            );
          })}
      </div>
    </div>
  );
}
