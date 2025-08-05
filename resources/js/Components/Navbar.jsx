export default function Navbar({ hide, title, isHost }) {
    if (hide) return null;

    return (
        <div className="fixed top-0 left-0 w-full h-[89px] px-6 flex items-center justify-center z-50 backdrop-blur-[6px] bg-[#0000004D]">
            {/* Titel */}
            <h2 className="text-3xl font-bold font-[Bricolage Grotesque Condensed] text-white">{title}</h2>

            {/* Icons rechts */}
            <div className="absolute right-6 top-1/2 -translate-y-1/2 flex gap-4 items-center">
                {!isHost && (
                    <img
                        src="/images/info.png"
                        alt="Info"
                        className="w-6 h-6 cursor-pointer"
                    />
                )}
                <img
                    src="/images/avatar.png"
                    alt="Profil"
                    className="w-6 h-6 cursor-pointer"
                />
                {isHost && (
                    <img
                        src="/images/settings.png"
                        alt="Settings"
                        className="w-6 h-6 cursor-pointer"
                    />
                )}
            </div>
        </div>
    )
}