export default function Deck() {
  return (
    <div className="relative w-60 h-40">
      {/* Top Karte */}
      <div className="absolute left-1/2 top-0 -translate-x-1/2">
        <div className="relative w-24 h-36">
          <div className="w-24 h-36 bg-red-400 rounded-lg shadow absolute z-10 border-[3px] border-white"></div>
          <div className="w-24 h-36 bg-red-400 rounded-lg shadow absolute rotate-[20deg] opacity-80 left-1 top-1 border-[3px] border-white"></div>
          <div className="w-24 h-36 bg-red-400 rounded-lg shadow absolute rotate-[-20deg] opacity-80 right-1 bottom-1 border-[3px] border-white"></div>
        </div>
      </div>
      {/* Kartenstapel */}
      <div className="absolute left-[calc(50%-12rem)] top-0 ">
        <div className="relative w-24 h-36 ">
          <div className="w-24 h-36 bg-green-400 rounded-lg shadow absolute left-2 top-2 border-[3px] border-white"></div>
          <div className="w-24 h-36 bg-green-400 rounded-lg shadow absolute left-1 top-1 border-[3px] border-white"></div>
          <div className="w-24 h-36 bg-green-400 rounded-lg shadow absolute border-[3px] border-white"></div>
        </div>
      </div>
    </div>
  );
}
