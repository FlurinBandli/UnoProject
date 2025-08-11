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
            const maxVisible = 7;
            const visibleCount = Math.min(total, maxVisible);
            const openSpacing = -60;
            const closedSpacing = -105;
            const fanRange = isCurrentPlayer ? 90 : 0;
            const step = visibleCount > 1 ? fanRange / (visibleCount - 1) : 0;
            const isStacked = total > maxVisible && index >= maxVisible;
            const rotate =
              isStacked && isCurrentPlayer
                ? 45
                : isStacked && !isCurrentPlayer
                ? 0
                : -fanRange / 2 + step * index;

            const centerIndex = (visibleCount - 1) / 2;
            const distanceFromCenter = index - centerIndex;
            const maxLift = 30;
            const translateY = isCurrentPlayer
              ? index > centerIndex
                ? -maxLift + distanceFromCenter * 15
                : -maxLift - distanceFromCenter * 15
              : 0;

            const scale = isCurrentPlayer ? 1.25 : 1;

            const marginLeft = isStacked ? closedSpacing : openSpacing;
            return (
              <ActionButton
                key={`${card}-${index}`}
                className={`relative w-[125px] h-[195px] hover:scale-[115%] hover:-translate-y-5 transition-transform duration-200`}
                style={{
                  marginLeft: `${marginLeft}px`,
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
