import { useEffect, useState } from "react";
import { router } from "@inertiajs/react";
import Navbar from "@/Components/Navbar";
import LobbyShow from "./Lobby/Lobby_show"; // Events-only Component

export default function Lobby({ game, auth }) {
    const uniqueById = (list) => {
        const map = {};
        for (const u of list || []) {
            if (u && u.id != null) map[u.id] = u;
        }
        return Object.values(map);
    };
    const toStr = (v) => (v == null ? "" : String(v));
    const norm = (s) => toStr(s).trim().toLowerCase();
    const isHostById = toStr(auth?.user?.id) === toStr(game?.host_id);
    const isHostByName = game?.game_host && auth?.user?.name
        ? norm(game.game_host) === norm(auth.user.name)
        : false;
    const isHost = isHostById || isHostByName;
    const [players, setPlayers] = useState(Array.isArray(game?.users) ? game.users : []);
    const playersCount = Array.isArray(players) ? players.filter(Boolean).length : 0;
    const maxPlayers = 4;


    useEffect(() => {
        if (game?.status === 'loading') {
            router.visit(route('loadingscreen.show', { code: game.game_code }));
        }
    }, [game?.status]);

    // Polling alle 3 Sekunden (Fallback, falls WS ausfällt)
    useEffect(() => {
        const interval = setInterval(() => {
            router.reload({ only: ["game"], preserveScroll: true });
        }, 3000);
        return () => clearInterval(interval);
    }, []);

    useEffect(() => {
        if (Array.isArray(game?.users)) {
            setPlayers((prev) => {
                const keep = prev.filter(p => p?.id === 999);
                return uniqueById([...game.users, ...keep]);
            });
        }
    }, [game?.users?.length]);

    useEffect(() => {
        const dedupePush = (list, u) => {
            if (!u?.id) return list;
            return list.some(p => p?.id === u.id) ? list : [...list, u]; 
        };

        const onHydrate = (e) => {
            const members = e.detail?.members || [];
            setPlayers((prev) => uniqueById([...members, ...prev]));
        };

        const onJoin = (e) => {
            const user = e.detail?.user;
            if (!user) return;
            if (auth?.user && user.id === auth.user.id) return;
            setPlayers(prev => dedupePush(prev, user));
        };

        const onLeave = (e) => {
            const user = e.detail?.user;
            setPlayers((prev) => {
                const byId = {};
                [...users, ...prev].forEach(u => { if (u?.id != null) byId[u.id] = u; });
                return Object.values(byId);
            });
        };

        const onGameSync = (e) => {
            const users = e.detail?.users || [];
            setPlayers((prev) => uniqueById([...users, ...prev]));
        };

        window.addEventListener('lobby:members-hydrate', onHydrate);
        window.addEventListener('lobby:new-join', onJoin);
        window.addEventListener('lobby:user-leave', onLeave);
        window.addEventListener('lobby:game-sync', onGameSync);

        return () => {
            window.removeEventListener('lobby:members-hydrate', onHydrate);
            window.removeEventListener('lobby:new-join', onJoin);
            window.removeEventListener('lobby:user-leave', onLeave);
            window.removeEventListener('lobby:game-sync', onGameSync);
        }
    }, [auth?.user?.id]);

    const handleContinue = () => {
        router.post(route('lobby.start', { game: game.game_code }), {}, {
            onSuccess: (page) => {
                const url = page?.props?.url || route('loadingscreen.show', { code: game.game_code });
                router.visit(url);
            },
            onError: (err) => console.error('Start failed', err),
        });
    };

    const handleRules = () => {
        router.visit("/rules")
    };

    const handleInfo = () => {
        router.visit("/info")
    };

    const handleProfile = () => {
        router.visit('/profile/avatar/index');
    };

    const copyCode = () => {
        navigator.clipboard.writeText(game.game_code);
    };

/*     const toggleTestPlayer = () => {
        if (testPlayerAdded) {
            setPlayers(prev => prev.filter(p => p?.id !== 999));
            setTestPlayerAdded(false);
        } else {
            setPlayers(prev => [
                ...prev,
                { id: 999, name: "Testspieler", avatar: "/images/avatar.png" }
            ]);
            setTestPlayerAdded(true);
        }
    };
 */
    return (
        <>
            {/* Mount: kümmert sich NUR um WebSocket-Events, rendert nichts */}
            <LobbyShow auth={auth} game={game} />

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
                <div className="absolute top-[900px] left-[40px] right-[40px] h-[1px] bg-[#FBE122] opacity-20 z-20" />

                {/* Hinweis / Weiter-Button */}
                {isHost && (
                    playersCount < 2 ? (
                        <div className="absolute bottom-6 right-6 text-[14px] text-white z-30 flex items-center gap-2">
                            <span>Du benötigst mindestens zwei Spieler</span>
                            <div className="w-4 h-4 border-2 border-white rounded-full border-t-transparent animate-spin" />
                        </div>
                    ) : 
                        <button
                            onClick={handleContinue}
                            className="absolute z-30 transition-transform bottom-6 right-6 mr-7 hover:scale-105"
                        >
                            <img
                                src="/images/continue-button.png"
                                alt="Weiter"
                                className="w-[140px]"
                                onError={(e) => {
                                    e.currentTarget.style.display = "none";
                                    const next = e.currentTarget.nextElementSibling;
                                    if (next) next.classList.remove("hidden");
                                }}
                            />
                            <span className="inline-block px-4 py-2 bg-[#FBE122] text-black font-bold rounded-md">
                                Weiter
                            </span>
                        </button>
                    
                )}

                {/* Testspieler-Button für Host */}
                {/* {isHost && (
                    <div className="absolute top-[550px] right-6 z-30">
                        <button
                            onClick={toggleTestPlayer}
                            className="px-3 py-1 text-xs text-black bg-white rounded"
                        >
                            {testPlayerAdded ? "Testspieler entfernen" : "Testspieler hinzufügen"}
                        </button>
                    </div>
                )} */}
            </div>
        </>
    );
}
