import { useState, useEffect } from "react";
import Navbar from "@/Components/Navbar";
import { router } from "@inertiajs/react";

export default function LoadingScreen({
    players,
    rules,
    tips,
    isHost,
    hostId,
    currentPlayerId,
    gameCode,
    props
}) {
    // Host und Testuser immer Ready
    const [readyPlayers, setReadyPlayers] = useState(() =>
        players.map(p => {

            // alle spieler für Testzwecke als Ready definieren
            //TODO anpssen nach dem Testen
            //if (p.id === hostId || p.id === 999) {
                return { ...p, isReady: true };
            //}
            return p;
        })
    );

    // Alle Spieler Ready?
    const allReady = readyPlayers.every(p => p.isReady);

    useEffect(() => {
        // Simuliere Lade-Status
        const interval = setInterval(() => {
            // TODO: DB connection
        }, 3000);
        return () => clearInterval(interval);
    }, []);


  const handleStart = () => {
  if (allReady && isHost) {
    if (!gameCode) { console.error('gameCode fehlt'); return; }
    router.visit(route('gameboard', { gameCode })); // Gibt gamecode weiter
  }
};

    const toggleReady = () => {
        setReadyPlayers(prev =>
            prev.map(p =>
                p.id === currentPlayerId ? { ...p, isReady: !p.isReady } : p
            )
        );
    };

    return (
        <>
            <Navbar title="Loadingscreen" isHost={isHost} showBack={true} />

            <div className="relative w-screen h-screen text-white font-[Object Sans] overflow-hidden">
                {/* Background */}
                <img
                    src="/images/BG_dark.png"
                    alt="Hintergrund"
                    className="absolute inset-0 w-full h-full object-cover z-0"
                />

                {/* Content */}
                <div className="absolute inset-0 px-10 pt-[100px] flex">
                    {/* Rules and tips */}
                    <div className="w-1/2 pr-10">
                    <h3 className="text-2xl font-bold text-[#FBE122] border-b border-[#FBE122] mb-4">Aktive Regeln</h3>
                    {rules.map((rule, index) => (
                        <div key={index} className="mb-4">
                            <h4 className="text-lg font-bold">{rule.title}</h4>
                            <p className="text-sm whitespace-pre-line">{rule.description}</p>
                        </div>
                    ))}

                    <h3 className="text-lg font-bold mt-6 mb-2">Spieletipps</h3>
                    <p className="text-sm whitespace-pre-line">{tips}</p>
                    </div>

                    {/* Spielerstatus */}
                    <div className="w-1/2 pl-10 flex flex-col gap-4">
                        {readyPlayers.map((player, index) => (
                            <div
                                key={index}
                                className="flex items-center justify-between rounded-[30px] px-6 py-3"
                            >
                                {/* Avatar + Name */}
                                <div className="flex items-center gap-4">
                                    <img
                                        src={player.avatar}
                                        alt="Avatar"
                                        className="w-[64px] h-[64px] rounded-full object-cover border-[2px] border-white"
                                    />
                                    <span className="text-xl font-bold text-white truncate max-w-[220px] font-[Bricolage Grotesque Condensed]">
                                        {player.name}
                                    </span>
                                </div>

                                {/* Status */}
                                <div className="flex items-center gap-2">
                                    {player.isReady ? (
                                        <img
                                            src="/images/ready.png"
                                            alt="Bereit"
                                            className="w-[24px] h-[24px]"
                                        />
                                    ) : (
                                        <>
                                            <div className="w-[22px] h-[22px] border-2 border-white border-t-transparent rounded-full animate-spin" />
                                            <img
                                                src="/images/not-ready.png"
                                                alt="Nicht bereit"
                                                className="w-[22px] h-[22px]"
                                            />
                                        </>
                                    )}
                                </div>
                            </div>
                        ))}
                    </div>

                    {/* Status + Buttons */}
                    <div className="fixed bottom-8 right-8 flex flex-col items-end gap-2 z-40">
                        <div className="flex items-center gap-2 text-sm">
                            <span className="text-white">
                                {allReady
                                    ? isHost
                                        ? ""
                                        : "Warte auf Host..."
                                    : isHost
                                    ? "Warte bis alle Spieler bereit sind..."
                                    : "Nur der Host kann das Spiel starten!"}
                            </span>
                            {!allReady && (
                                <div className="w-[16px] h-[16px] border-2 border-white border-t-transparent rounded-full animate-spin" />
                            )}
                        </div>

                        {/* Buttons */}
                        {isHost && allReady ? (
                            <button
                                onClick={handleStart}
                                className="w-[150px] h-[45px] bg-transparent border-none"
                            >
                                <img
                                    src="/images/start-game-button.png"
                                    alt="Spiel starten"
                                    className="w-full h-full object-contain"
                                />
                            </button>
                        ) : (
                            <button
                                onClick={toggleReady}
                                className="w-[150px] h-[45px] bg-transparent border-none"
                            >
                                <img
                                    src="/images/ready-button.png"
                                    alt="Bereit"
                                    className="w-full h-full object-contain"
                                />
                            </button>
                        )}
                        <button
                            onClick={() =>
                                router.post(
                                    route("lobby.leave", { game: gameCode })
                                )
                            }
                            className="w-[150px] h-[45px] bg-transparent border-none"
                        >
                            <img
                                src="/images/leave-button.png"
                                alt="Lobby verlassen"
                                className="w-full h-full object-contain"
                            />
                        </button>
                        {isHost && (
                            <button
                                onClick={() =>
                                    router.post(
                                        route("lobby.kick", {
                                            game: gameCode,
                                            user: 999, //TODO Spieler auswählen
                                        })
                                    )
                                }
                                className="w-[150px] h-[45px] bg-transparent border-none"
                            >
                                <img
                                    src="/images/kick-button.png"
                                    alt="Spieler kicken"
                                    className="w-full h-full object-contain"
                                />
                            </button>
                        )}

                    </div>
                </div>
            </div>
        </>
    );
}
