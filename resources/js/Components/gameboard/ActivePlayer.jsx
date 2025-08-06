import ActionButton from './ActionButton';
export default function ActivePlayer({
  name,
  cards,
  playCardHandler,
  isCurrentPlayer,
}) {
  return (
    <div className="relative w-[30%] h-[25%] min-w-[300px] min-h-[200px]">
      {/* Karten */}
      <div className="absolute -bottom-11 left-1/2 -translate-x-1/2 flex flex-row items-end justify-centeroverflow-visible">
        {cards.map((card, index) => (
          <ActionButton
            key={`${card}-${index}`}
            className={`relative w-[125px] h-[195px] ${
              isCurrentPlayer ? 'scale-125' : 'scale-75'
            } -mx-[30px] hover:scale-[115%] hover:-translate-y-5 transition-transform duration-200`}
            onClick={() => playCardHandler(card.id)}
          >
            <img
              src={card.image_url}
              alt={`Card ${card.id}`}
              className="w-full h-full object-cover rounded-lg"
            />
          </ActionButton>
        ))}
      </div>
    </div>
  );
}
