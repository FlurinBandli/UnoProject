import { useEffect, useState } from "react";
import { router } from "@inertiajs/react";
import Navbar from "@/Components/Navbar";

export default function Lobby({ lobby, auth }) {
    const isHost = auth.user?.id === lobby.host_id;
    const [players, setPlayers] = useState(lobby.players);
    const [testPlayerAdded, setTestPlayerAdded] = useState(false);
    const maxPlayers = 4;

    useEffect(() => {
        const interval = setInterval(() => {
            router.reload({ only: ['lobby'], preserveScroll: true });
        }, 3000);

        return () => clearInterval(interval);
    }, []);

    const handleLeave = () => {
        router.post(route('lobby.leave', { lobby: lobby.id }), {}, {
            onSuccess: () => router.visit('/')
        });
    };

    const handleContinue = () => {
        router.visit(route('loadingscreen', {
            data: {
                players,
                rules: [],
                isHost: isHost,
                hostId: auth.user?.id,
            }
        }));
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
        navigator.clipboard.writeText(lobby.code);
    };

    const toggleTestPlayer = () => {
        if (testPlayerAdded) {
            setPlayers(lobby.players);
            setTestPlayerAdded(false);
        } else {
            setPlayers([
                ...lobby.players,
                { id: 999, name: "Testspieler", avatar: "/images/avatar.png" }
            ]);
            setTestPlayerAdded(true);
        }
    };

    return (
        <>
            <Navbar title="Lobby" isHost={isHost} />
            
            <div className="relative w-screen h-screen font-[Object Sans] text-white overflow-hidden">
                {/* Background */}
                <img
                    src="/images/BG_dark.png"
                    alt="Background"
                    className="absolute inset-0 w-full h-full object-cover z-0"
                />

                {/* Lobby Code */}
                <div className="absolute top-[100px] w-full flex justify-center items-center gap-3 z-30">
                    <span className="text-xl font-semibold font-[Bricolage Grotesque Condensed]">
                        Code für Freunde: 
                    </span>
                    <span className="text-[#FBE122] text-xl font-bold tracking-widest">
                        {lobby.code}
                    </span>
                    <img
                        src="/images/copy.png"
                        alt="Copy Code"
                        onClick={copyCode}
                        className="w-5 h-5 cursor-pointer hover:scale-110 transition-transform"
                    />
                </div>

                {/* Steuerleiste für Host */}
                <div className="absolute top-[160px] left-6 z-30 flex gap-3 items-center">
                    {isHost && (
                        <>
                            {/* Testing */}
                            <button
                                onClick={toggleTestPlayer}
                                className="px-2 py-1 bg-white text-black text-xs rounded"
                            >
                                {testPlayerAdded ? "Testspieler entfernen" : "Testspieler hinzufügen"}
                            </button>
                        </>
                    )}
                </div>

                {/* Spielerliste */}
                <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-[20%] w-[350px] flex flex-col gap-4 z-30">
                    {[0, 1, 2, 3].map((i) => {
                        const player = players[i];
                        return (
                            <div key={i} className="flex items-center gap-4">
                                <div className="w-[55px] h-[55px] rounded-full overflow-hidden">
                                    {/* Avatar */}
                                    <img
                                        src="/images/avatar.png"
                                        alt="Avatar"
                                        className="w-full h-full object-cover"
                                    />
                                </div>
                                <span className=" text-lg font-semibold">
                                    {player ? player.name : "-"}
                                </span>
                            </div>
                        );
                    })}
                </div>

                {/* Hinweis : Weiter-Button */}
                {isHost && (
                    players.length < 2 ? (
                        <div className="absolute bottom-4 right-6 text-sm text-white opacity-90 z-30 flex items-center gap-2">
                            <span>Du benötigst zwei Spieler</span>
                            <div className="w-[16px]h-[16px] border-2 border-white border-t-transparent rounded-full animate-spin" />
                        </div>
                    ) : (
                        <button
                            onClick={handleContinue}
                            className="absolute bottom-6 right-6 px-6 py-3 rounded bg-[#FBE122] text-black text-xl font-bold z-30 hover:scale-105 transition-transform"
                        >
                            Weiter
                        </button>
                    )
                )}
            </div>
        </>
    );
}