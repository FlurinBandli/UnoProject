export default function CreateLobbyButton({ onClick }) {
    return (
        <button
            onClick={onClick}
            className="relative w-[282px] h-[257px] bg-[#FBE122] text-[#322F21] font-object text-[30px] leading-[31px] rounded-none"
        >
            {/* Rand (evtl. Bild/SVG) */}
            <div className="absolute inset-0 z-0 bg-[#FBE122] rounded-none" />

            {/* Schwarzes Icon mit weissem Plus */}
            <div className="absolute top-[42px]left-1/2 transform -translate-x-1/2 z-10">
                <div className="flex gap-[4px]">
                    {/* Drei schwarze Balken (Karten) */}
                    <div className="w-[30px] h-[108px] bg-[#322F21] rotate-[3deg]" />
                    <div className="w-[60px] h-[108px] bg-[#332F21]" />
                    <div className="w-[30px] h-[108px] bg-[#332F21] rotate-[-3deg]" />
                </div>

                {/* Weisses Plus */}
                <div className="absolute top-[35px] left-1/2 transform -translate-x-1/2 text-white text-[60px] font-bold leading-none select-none">
                    +
                </div>
            </div>

            {/* Text */}
            <div className="absolute bottom-[30px] w-full text-center z-10">
                Spiel erstellen
            </div>
        </button>
    );
}