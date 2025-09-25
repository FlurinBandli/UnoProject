// Komponente, die die Karten des aktiven Spielers anzeigt
import { useState, useEffect } from 'react';
import ActionButton from './ActionButton';

export default function ActivePlayer({ cards, playCard, isCurrentPlayer }) {
  // Zustand für die Startposition des Fensters
  const [windowStart, setWindowStart] = useState(0);
  // Zustand für den Hover-Zustand der Karten
  const [hovered, setHovered] = useState(null);

  // Maximale Anzahl sichtbarer Karten
  const maxVisible = 7;

  // Kartendimensionen abhängig davon, ob der Spieler der aktuelle Spieler ist oder nicht
  const dims = isCurrentPlayer
    ? { w: 137.5, h: 214.5, midOverlap: 66, sideOverlap: 130, edgePeek: 6 }
    : { w: 125, h: 195, midOverlap: 60, sideOverlap: 119, edgePeek: 6 };
  const { w, h, midOverlap, sideOverlap, edgePeek } = dims;

  // Kartenfächerung
  const fanRange = isCurrentPlayer ? 45 : 0;
  const sideStep = w - sideOverlap;

  // Karten sortieren
  const sorted = cards.toSorted((a, b) => {
    const aIsWild = a.actions.includes('wild');
    const bIsWild = b.actions.includes('wild');

    if (aIsWild && !bIsWild) return 1;
    if (!aIsWild && bIsWild) return -1;

    return a.id - b.id;
  });
  const total = sorted.length;

  // Fensterstart anpassen, um zu verhindern, dass es über die maximale Anzahl der Karten hinausgeht
  useEffect(() => {
    const maxStart = Math.max(0, total - maxVisible);
    if (windowStart > maxStart) setWindowStart(maxStart);
  }, [total]);

  // Berechnungen für Fenster Logik
  const maxStart = Math.max(0, total - maxVisible);
  const start = Math.min(windowStart, maxStart);

  // Karten in drei Teile aufteilen
  const middle = sorted.slice(start, start + maxVisible);
  const leftStack = sorted.slice(0, start);
  const rightStack = sorted.slice(start + maxVisible);

  const canLeft = leftStack.length > 0;
  const canRight = rightStack.length > 0;

  // Funktionen für das Verschieben der Karten
  const pageLeft = () =>
    canLeft && setWindowStart(Math.max(0, windowStart - maxVisible));
  const pageRight = () =>
    canRight && setWindowStart(Math.min(maxStart, windowStart + maxVisible));

  // Berechnungen für das Fächern der Karten
  const step = middle.length > 1 ? fanRange / (middle.length - 1) : 0;
  const middleWidth =
    middle.length > 0 ? w + (middle.length - 1) * (w - midOverlap) : 0;

  // Drehung der mittleren Karten
  const lastX = (middle.length - 1) * (w - midOverlap);
  const leftEdgeRotate = middle.length ? -fanRange / 2 : 0;
  const rightEdgeRotate = middle.length
    ? -fanRange / 2 + step * (middle.length - 1)
    : 0;

  // Links und Rechts maximal drei Karten anzeigen um Platz zu sparen
  const leftFull = leftStack.slice(-3);
  const rightFull = rightStack.slice(0, 3);
  const leftWidth = leftFull.length ? w + (leftFull.length - 1) * sideStep : 0;
  const rightWidth = rightFull.length
    ? w + (rightFull.length - 1) * sideStep
    : 0;

  return (
    <div className="relative w-full h-[25%] min-h-[200px] ">
      {/* Kartenbereich */}
      <div
        className="absolute -translate-x-1/2 -bottom-11 left-1/2 "
        style={{ height: h }}
      >
        <div className="relative" style={{ width: middleWidth, height: h }}>
          {/* Linke Karten */}
          {leftFull.length > 0 && (
            <div
              className="absolute bottom-0"
              style={{
                left: -(leftWidth - w) - edgePeek,
                width: leftWidth,
                height: h,
              }}
            >
              {/* linke Karten rendern */}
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
                      bottom: isCurrentPlayer ? 60 : 0,
                      left: isCurrentPlayer ? x - 25 : x,
                      width: w,
                      height: h,
                      transform: `rotate(${leftEdgeRotate}deg)`,
                      zIndex: z - 20,
                    }}
                  />
                );
              })}
              {/* Zähler und Button für zusätzliche Karten */}
              {canLeft && (
                <>
                  <div
                    className="absolute -top-12 left-[10px] text-black text-2xl font-semibold"
                    style={{
                      transform: isCurrentPlayer
                        ? `translateX(50%) rotate(${leftEdgeRotate}deg) translateY(-60px)`
                        : `translateX(50%) rotate(0deg) translateY(0px)`,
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
          <div className="relative" style={{ width: middleWidth, height: h }}>
            {middle.map((card, i) => {
              const rotate = -fanRange / 2 + step * i;
              const x = i * (w - midOverlap);
              const centerIndex = (middle.length - 1) / 2;
              const lift = isCurrentPlayer
                ? -70 - (centerIndex - Math.abs(i - centerIndex)) * 15
                : 0;
              const hoverLift = hovered === i ? -15 : 0;
              return (
                <ActionButton
                  key={`M-${card.id}-${i}`}
                  className={`absolute bottom-0 rounded-lg shadow ${
                    isCurrentPlayer ? 'cursor-pointer' : 'cursor-not-allowed'
                  }`}
                  style={{
                    left: x,
                    width: `${w}px`,
                    height: `${h}px`,
                    transform: `rotate(${rotate}deg) translateY(${
                      lift + hoverLift
                    }px)`,
                    zIndex: i + 50,
                  }}
                  onClick={
                    isCurrentPlayer ? () => playCard(card.id) : undefined
                  }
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
                    className="object-cover w-full h-full rounded-lg"
                  />
                </ActionButton>
              );
            })}
          </div>
          {/* Rechte Karten */}
          {rightFull.length > 0 && (
            <div
              className="absolute bottom-0"
              style={{
                left: lastX + edgePeek,
                width: rightWidth,
                height: h,
              }}
            >
              {/* rechte Karten rendern */}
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
                      bottom: isCurrentPlayer ? 60 : 0,
                      left: isCurrentPlayer ? x + 25 : x,
                      width: w,
                      height: h,
                      transform: `rotate(${rightEdgeRotate}deg)`,
                      zIndex: -z,
                    }}
                  />
                );
              })}
              {/* Zähler für zusätzliche Karten */}
              {canRight && (
                <>
                  <div
                    className="absolute -top-12 right-[20px] text-black text-2xl font-semibold"
                    style={{
                      transform: isCurrentPlayer
                        ? `translateX(50%) rotate(${rightEdgeRotate}deg) translateY(-60px)`
                        : `translateX(50%) rotate(0deg) translateY(0px)`,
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
