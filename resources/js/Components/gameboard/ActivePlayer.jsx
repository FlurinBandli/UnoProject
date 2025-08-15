import { useState, useRef } from 'react';
import ActionButton from './ActionButton';
export default function ActivePlayer({
  name,
  cards,
  playCard,
  isCurrentPlayer,
}) {
  const [windowStart, setWindowStart] = useState(0);
  const [hovered, setHovered] = useState(null);
  const hoverTimer = useRef(null);

  const maxVisible = 10;

  const total = cards.length;
  const visibleCount = total > 10 ? Math.ceil(total / 2) : total;
  const windowEnd = windowStart + visibleCount - 1;
  const openSpacing = 90;
  const closedSpacing = 115;
  const fanRange = isCurrentPlayer ? 45 : 0;
  const step = visibleCount > 1 ? fanRange / (visibleCount - 1) : 0;

  const handleMouseEnter = (index) => {
    if (hoverTimer.current) clearTimeout(hoverTimer.current);

    if (total > maxVisible) {
      if (index > windowEnd) {
        hoverTimer.current = setTimeout(() => {
          setWindowStart(Math.max(0, total - visibleCount));
        }, 1000);
      } else if (index < windowStart) {
        hoverTimer.current = setTimeout(() => {
          setWindowStart(0);
        }, 1000);
      }
    }
  };

  const handleMouseLeave = () => {
    if (hoverTimer.current) {
      clearTimeout(hoverTimer.current);
      hoverTimer.current = null;
    }
  };

  return (
    <div className="relative w-[30%] h-[25%] min-w-[300px] min-h-[200px] ">
      {/* Karten */}
      <div className="absolute -bottom-11 left-1/2 -translate-x-1/2 flex flex-row items-end justify-center">
        {cards
          .toSorted((a, b) => a.id - b.id)
          .map((card, index) => {
            const inWindow = index >= windowStart && index - 1 <= windowEnd;
            const isHoveredOpen = inWindow && hovered === index;
            const localIndex = Math.min(
              Math.max(index - windowStart, 0),
              visibleCount - 1
            );
            const angleBias = windowStart > 0 ? fanRange / 6 : 0;

            const rotate = inWindow
              ? -fanRange / 2 + step * localIndex + angleBias
              : isCurrentPlayer
              ? index < windowStart
                ? -fanRange / 2
                : fanRange / 2
              : 0;
            const extraLift = isHoveredOpen ? -20 : 0;
            const baseCenter = (visibleCount - 1) / 2;
            const centerBias = windowStart > 0 ? -1 : 0;
            const centerIndex = baseCenter + centerBias;
            const distanceFromCenter = localIndex - centerIndex;
            const maxLift = 30;
            const translateY = isCurrentPlayer
              ? localIndex > centerIndex
                ? -maxLift + distanceFromCenter * 15
                : -maxLift - distanceFromCenter * 15
              : 0;

            const scale = isCurrentPlayer ? 1.25 : 1;

            const marginLeft = inWindow ? openSpacing : closedSpacing;
            return (
              <ActionButton
                key={`${card.id}-${index}`}
                className={`relative w-[125px] h-[195px]`}
                style={{
                  marginLeft: `${-marginLeft}px`,
                  transform: `rotate(${rotate}deg) scale(${scale}) translateY(${
                    translateY + extraLift
                  }px)`,
                  zIndex: index,
                }}
                onMouseEnter={() => {
                  setHovered(index);
                  handleMouseEnter(index);
                }}
                onMouseLeave={() => {
                  setHovered(null);
                  handleMouseLeave();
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
