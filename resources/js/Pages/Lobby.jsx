import { useEffect, useState } from "react";
import { router } from "@inertiajs/react";
import Navbar from "@/Components/Navbar";

export default function Lobby({ game, auth }) {
    const isHost = auth.user?.id === game.host_id;
    const [players, setPlayers] = useState(game.users);
    const [testPlayerAdded, setTestPlayerAdded] = useState(false);
    const maxPlayers = 4;

    useEffect(() => {
        const interval = setInterval(() => {
            router.reload({ only: ['lobby'], preserveScroll: true });
        }, 3000);
        return () => clearInterval(interval);
    }, []);

    const handleLeave = () => {
        router.post(route('lobby.leave', { game: game.id }), {}, {
            onSuccess: () => router.visit('/Welcome')
        });
    };

   const handleContinue = () => {
    router.post(route('loadingscreen'), {
        players,
        rules: [],
        isHost,
        hostId: auth.user?.id,
        currentPlayerId:auth.user?.id,
        gameCode: game.game_code,
    });
};

    const handleRules = () => {
        router.visit("/rules")
    };

    const handleInfo = () => {
        router.visit("/info")
    };

    const handleProfile = () => {
        router.visit("/profile")
    };

    const copyCode = () => {
        navigator.clipboard.writeText(game.game_code);
    };

    const toggleTestPlayer = () => {
        if (testPlayerAdded) {
            setPlayers(game.users);
            setTestPlayerAdded(false);
        } else {
            setPlayers([
                ...game.users,
                { id: 999, name: "Testspieler", avatar: "/images/avatar.png" }
            ]);
            setTestPlayerAdded(true);
        }
    };

    return (
        <>
            <Navbar title="Lobby" isHost={isHost} variant="default" />

            <div className="relative w-screen h-screen font-[Object Sans] text-white overflow-hidden">
                {/* Background */}
                <img
                    src="/images/BG_dark.png"
                    alt="Background"
                    className="absolute inset-0 z-0 object-cover w-full h-full"
                />

                {/* Lobby Code */}
                <div className="absolute top-[15%] w-full flex flex-col items-center z-30">
                    <div className="flex items-center gap-2 font-[Bricolage Grotesque Condensed] text-[30px] font-bold">
                        <span>Code für Freunde: </span>
                        <span className="text-[#FBE122] ml-10 tracking-widest">{game.game_code}</span>
                        <img
                            src="/images/copy.png"
                            alt="Copy"
                            onClick={copyCode}
                            className="w-[20px] h-[20px] cursor-pointer hover:scale-110 transition-transform"
                        />
                    </div>

                    {/* Top Line */}
                    <div className="absolute top-[60px] left-[40px] right-[40px] h-[1px] bg-[#FBE122] opacity-20 z-20" />
                </div>

                {/* Spielerliste */}
                <div className="absolute z-30 flex flex-col items-start gap-6 -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2">
                    {[0, 1, 2, 3].map((i) => {
                        const player = players[i];
                        return (
                            <div key={i} className="flex items-center gap-4">
                                <div className="w-[65px] h-[65px] rounded-full overflow-hidden bg-gray-300 border-2 border-white">
                                    <img
                                        src={player?.avatar_url || "/images/avatar.png"}
                                        alt={player?.name || "Spieler"}
                                        className="object-cover w-full h-full"
                                    />
                                </div>
                                <span className="text-[20px] font-bold text-white">
                                    {player ? player.name : "-"}
                                </span>
                            </div>
                        );
                    })}
                </div>

                {/* Bottom Line */}
                <div className="absolute top-[600px] left-[40px] right-[40px] h-[1px] bg-[#FBE122] opacity-20 z-20" />

                {/* Hinweis / Weiter-Button */}
                {isHost && (
                    players.length < 2 ? (
                        <div className="absolute bottom-6 right-6 text-[14px] text-white z-30 flex items-center gap-2">
                            <span>Du benötigst mindestens zwei Spieler</span>
                            <div className="w-4 h-4 border-2 border-white rounded-full border-t-transparent animate-spin" />
                        </div>
                    ) : (
                        <button
                            onClick={handleContinue}
                            className="absolute z-30 transition-transform bottom-6 right-6 mr-7 hover:scale-105"
                        >
                            <img
                                src="/images/continue-button.png"
                                alt="Weiter"
                                className="w-[140px]"
                            />
                        </button>
                    )
                )}

                {/* Testspieler-Button für Host */}
                {isHost && (
                    <div className="absolute top-[550px] right-6 z-30">
                        <button
                            onClick={toggleTestPlayer}
                            className="px-3 py-1 text-xs text-black bg-white rounded"
                        >
                            {testPlayerAdded ? "Testspieler entfernen" : "Testspieler hinzufügen"}
                        </button>
                    </div>
                )}
            </div>
        </>
    );
}
