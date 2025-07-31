import { useEffect, useState } from "react";
import { router } from "@inertiajs/react";

export default function Lobby({ lobby, auth }) {
    const isHost = auth.user?.id === lobby.host_id;
    const [players, setPlayers] = useState(lobby.players);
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

    const handleStartGame = () => {
        router.post('/lobby/start', { code: lobby.code }, {
            onSuccess: () => router.visit('/game')
        });
    };

    return (
        <div className="relative w-screen h-screen bg-[#545454] overflow-hidden font-[Object Sans]">
            {/* Background */}
            <div className="absolute w-full h-full bg-gradient-to-r from-[#585011] to-[#332F21] z-0" />

            {/* Placeholder */}
            <div className="absolute w-full h-full upacity-30 z-10 pointer-events-none">
                {/* <div className="bg-[url('')]...." /> */}
            </div>

            {/* Blur overlay */}
            <div className="absolute w-full h-full bg-black bg-opacity-30 backdrop-blur-sm z-20" />

            {/* Navbar */}
            <div className="absolute top-0 left-0 w-full h-[89px] flex items-center justify-between px-8 z-30">
                <div className="flex items-center gap-5">
                    <div className="w-6 h-6 bg-white rounded-sm" />
                    <span className="text-white text-[30px]">Zurück</span>
                </div>
                <h2 className="text-white font-bold text-[50px]">Lobby</h2>
                <div className="flex gap-4">
                    <div className="w-9 h-9 bg-white rounded-full" />
                    <div className="w-9 h-9 bg-white rounded-full" />
                </div>
            </div>

            {/* Code */}
            <div className="absolute top-[110px] w-full flex justify-center z-30">
                <div className="flex items-center gap-[50px]">
                    <h3 className="text-white font-[Bricolage Grotesque Condensed] text-[42px] font-semibold">Code:</h3>
                    <div className="flex items-center gap-3">
                        <span className="text-[#FBE122] text-[42px] font-bold font-[Bricolage Grotesque Condensed]">{lobby.code}</span>
                        <div className="w-[21px] h-[21px] bg-white rounded-sm" />
                    </div>
                </div>
            </div>

            {/* Spielerliste */}
            <div className="absolute top-[267px] left-1/2 -translate-x-1/2 w-[332px] flex flex-col gap-[30px] z-30">
                {[0, 1, 2, 3].map((slot, index) => {
                    const player = lobby.players[index];
                    return (
                        <div key={index} className="relative flex items-center gap-4">
                            <div className="w-[80px] h-[80px] bg-[#D9D9D9] rounded-full overflow-hidden">
                                {/* Avater Placeholder */}
                                <div className="w-full h-full bg-[url('/avatars/placeholder.png')] bg-cover bg-center" />
                            </div>
                            <span className="text-white text-[42px] font-[Bricolage Grotesque Condensed] font-semibold">
                                {player ? player.name : "-"}
                            </span>
                        </div>
                    );
                })}
            </div>

            {/* Host actions */}
            <div className="absolute bottom-[40px] right-[100px] z-30 flex items-center gap-10">
                {isHost ? (
                    <button
                        onClick={handleStartGame}
                        disabled={lobby.players.length < 2}
                        className={`px-6 py-4 text-[30px] rounded font-semibold ${lobby.players.length < 2 ? "bg-gray-400 cursor-not-allowed" : "bg-[#FBE122] text-[#332F21]"}`}
                    >
                        Weiter
                    </button>
                ) : (
                    <div className="flex items-center gap-3">
                        <p className="text-white text-[20px]">Warten auf Host...</p>
                        <div className="w-[36px] h-[36px] border-4 border-white border-t-transparent rounded-full animate-spin" />
                    </div>
                )}
                <button
                    onClick={handleLeave}
                    className="px-6 py-4 text-[30px] rounded text-white bg-red-500 font-semibold"
                >
                    Lobby verlassen
                </button>
            </div>

            {/* Regeln bearbeiten für Host */}
            {isHost && (
                <button
                    onClick={() => router.visit("/rules")}
                    className="absolute top-[27px] right-[80px] w-[36px] h-[36px] bg-white rounded z-30"
                >
                    {/* Icon-Playeholder */}
                </button>
            )}
        </div>
    );
}