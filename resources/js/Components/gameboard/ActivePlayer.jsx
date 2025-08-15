import { useState, useEffect } from 'react';
import ActionButton from './ActionButton';

export default function ActivePlayer({
  name,
  cards,
  playCard,
  isCurrentPlayer,
}) {
  const [windowStart, setWindowStart] = useState(0);
  const [hovered, setHovered] = useState(null);

  const maxVisible = 7;

  const dims = isCurrentPlayer
    ? { w: 137.5, h: 214.5, midOverlap: 66, sideOverlap: 130, edgePeek: 6 }
    : { w: 125, h: 195, midOverlap: 60, sideOverlap: 119, edgePeek: 6 };
  const { w: midW, h: midH, midOverlap, sideOverlap, edgePeek } = dims;

  const fanRange = isCurrentPlayer ? 45 : 0;
  const sideStep = Math.max(1, midW - sideOverlap);

  const sorted = cards.toSorted((a, b) => a.id - b.id);
  const total = sorted.length;

  useEffect(() => {
    const maxStart = Math.max(0, total - maxVisible);
    if (windowStart > maxStart) setWindowStart(maxStart);
  }, [total]);

  const maxStart = Math.max(0, total - maxVisible);
  const start = Math.min(windowStart, maxStart);

  const middle = sorted.slice(start, start + maxVisible);
  const leftStack = sorted.slice(0, start);
  const rightStack = sorted.slice(start + maxVisible);

  const canLeft = leftStack.length > 0;
  const canRight = rightStack.length > 0;

  const pageLeft = () =>
    canLeft && setWindowStart(Math.max(0, windowStart - maxVisible));
  const pageRight = () =>
    canRight && setWindowStart(Math.min(maxStart, windowStart + maxVisible));

  const step = middle.length > 1 ? fanRange / (middle.length - 1) : 0;
  const middleWidth =
    middle.length > 0 ? midW + (middle.length - 1) * (midW - midOverlap) : 0;

  const lastX = (middle.length - 1) * (midW - midOverlap);
  const leftEdgeRotate = middle.length ? -fanRange / 2 + step * 0 : 0;
  const rightEdgeRotate = middle.length
    ? -fanRange / 2 + step * (middle.length - 1)
    : 0;

  const leftFull = leftStack.slice(-3);
  const rightFull = rightStack.slice(0, 3);
  const leftWidth = leftFull.length
    ? midW + (leftFull.length - 1) * sideStep
    : 0;
  const rightWidth = rightFull.length
    ? midW + (rightFull.length - 1) * sideStep
    : 0;

  return (
    <div className="relative w-full h-[25%] min-h-[200px] ">
      {/* Karten */}
      <div
        className="absolute -bottom-11 left-1/2 -translate-x-1/2 "
        style={{ height: midH }}
      >
        <div className="relative" style={{ width: middleWidth, height: midH }}>
          {leftFull.length > 0 && (
            <div
              className="absolute bottom-0"
              style={{
                left: -(leftWidth - midW) - edgePeek,
                width: leftWidth,
                height: midH,
              }}
            >
              {leftFull.map((card, i) => {
                const x = i * sideStep;
                const z = i;
                return (
                  <img
                    key={`L-${card.id}-${i}`}
                    src={card.image_url}
                    alt={`Card ${card.id}`}
                    className="absolute bottom-0 rounded-lg shadow"
                    style={{
                      left: x,
                      width: midW,
                      height: midH,
                      transform: `rotate(${leftEdgeRotate}deg)`,
                      zIndex: z - 20,
                    }}
                  />
                );
              })}
              {canLeft && (
                <>
                  <div
                    className="absolute -top-12 left-[10px] translate-x-1/2 text-black text-2xl font-semibold"
                    style={{
                      transform: isCurrentPlayer
                        ? `rotate(${leftEdgeRotate}deg)`
                        : {},
                    }}
                  >
                    +{leftStack.length}
                  </div>
                  <button
                    onClick={pageLeft}
                    className="absolute -top-3 -ml-4 w-full h-full object-cover rotate-[-50deg] scale-[0.5] scale-x-[-0.5]"
                    style={{ left: -130 }}
                  >
                    <img
                      src="/images/icons/direction_arrow.svg"
                      alt="Show left cards"
                    />
                  </button>
                </>
              )}
            </div>
          )}
          <div
            className="relative"
            style={{ width: middleWidth, height: midH }}
          >
            {middle.map((card, i) => {
              const rotate = -fanRange / 2 + step * i;
              const x = i * (midW - midOverlap);
              const centerIndex = (middle.length - 1) / 2;
              const lift = isCurrentPlayer
                ? -10 - (centerIndex - Math.abs(i - centerIndex)) * 15
                : 0;
              const hoverLift = hovered === i ? -20 : 0;
              return (
                <ActionButton
                  key={`M-${card.id}-${i}`}
                  className="absolute bottom-0 rounded-lg shadow"
                  style={{
                    left: x,
                    width: `${midW}px`,
                    height: `${midH}px`,
                    transform: `rotate(${rotate}deg) translateY(${
                      lift + hoverLift
                    }px)`,
                    zIndex: i + 50,
                  }}
                  onClick={() => playCard(card.id)}
                  onMouseEnter={() => {
                    setHovered(i);
                  }}
                  onMouseLeave={() => {
                    setHovered(null);
                  }}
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

          {rightFull.length > 0 && (
            <div
              className="absolute bottom-0"
              style={{
                left: lastX + edgePeek,
                width: rightWidth,
                height: midH,
              }}
            >
              {rightFull.map((card, i) => {
                const x = i * sideStep;
                const z = i;
                return (
                  <img
                    key={`R-${card.id}-${i}`}
                    src={card.image_url}
                    alt={`Card ${card.id}`}
                    className="absolute bottom-0 rounded-lg shadow"
                    style={{
                      left: x,
                      width: midW,
                      height: midH,
                      transform: `rotate(${rightEdgeRotate}deg)`,
                      zIndex: -z,
                    }}
                  />
                );
              })}
              {canRight && (
                <>
                  <div
                    className="absolute -top-12 right-[20px] translate-x-1/2 text-black text-2xl font-semibold"
                    style={{
                      transform: isCurrentPlayer
                        ? `rotate(${rightEdgeRotate}deg)`
                        : {},
                    }}
                  >
                    +{rightStack.length}
                  </div>
                  <button
                    onClick={pageRight}
                    className="absolute -top-3 w-full h-full object-cover rotate-[40deg] scale-[0.5]"
                    style={{ left: rightWidth + 8 }}
                  >
                    <img
                      src="/images/icons/direction_arrow.svg"
                      alt="Show right cards"
                    />
                  </button>
                </>
              )}
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
