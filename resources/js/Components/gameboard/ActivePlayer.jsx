export default function ActivePlayer({ name, cards, playCardHandler }) {
  return (
    <div className="relative w-[30%] h-[25%] min-w-[300px] min-h-[200px]">
      {/* Name und Avatar */}
      <div className="absolute bottom-[3rem] left-[-20rem] text-center">
        <p className="text-xl font-semibold rounded-md bg-gray-200 px-2 whitespace-nowrap">
          {name}
        </p>
        <div className="w-12 h-12 rounded-full bg-blue-500 mt-2 mx-auto relative">
          <img
            src="/images/ranks/rank_gold.svg"
            alt="Gold Rank"
            className="absolute bottom-[-15px] right-[-20px] w-full h-full scale-75"
          />
        </div>
      </div>

      {/* Karten */}
      <div className="absolute -bottom-11 left-1/2 -translate-x-1/2 flex flex-row items-end justify-centeroverflow-visible">
        {cards.map((card, index) => (
          <button
            key={`${card}-${index}`}
            className="relative w-[125px] h-[195px] scale-75 -mx-[30px] hover:scale-[115%] hover:-translate-y-5 transition-transform duration-200"
            onClick={() => playCardHandler(card.id)}
          >
            <img
              src={card.image_url}
              alt={`Card ${card.id}`}
              className="w-full h-full object-cover rounded-lg"
            />
          </button>
        ))}
      </div>
    </div>
  );
}
