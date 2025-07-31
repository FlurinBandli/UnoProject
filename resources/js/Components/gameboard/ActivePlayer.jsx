export default function ActivePlayer({ name, cards, playCardHandler }) {
  return (
    <div className="relative w-[500px] h-[200px]">
      {/* Name und Avatar */}
      <div className="absolute bottom-[3rem] left-[-15rem] text-center">
        <p className="text-xl font-semibold rounded-md bg-gray-200 px-2 whitespace-nowrap">
          {name}
        </p>
        <div className="w-12 h-12 rounded-full bg-blue-500 mt-2 mx-auto">
          <div className="absolute bottom-[2px] right-[6px] w-7 h-7 bg-pink-500 [clip-path:polygon(50%_100%,_100%_62%,_82%_0%,_18%_0%,_0%_62%)]" />
        </div>
      </div>

      {/* Karten */}
      <div className="absolute -bottom-5 left-1/2 -translate-x-1/2 flex flex-row">
        {cards.map((card, index) => (
          <button
            key={`${card}-${index}`}
            className="w-24 h-36 bg-yellow-400 rounded-lg border-[4px] border-white shadow -mx-5 hover:scale-[115%] hover:-translate-y-5 transition-transform duration-200"
            onClick={() => playCardHandler(card.id)}
          />
        ))}
      </div>
    </div>
  );
}
