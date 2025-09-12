import { router } from "@inertiajs/react";

export default function Navbar({ title, isHost, showBack = true, variant, hideIcons = false }) {
    const handleBack = () => {
        window.history.back();
    };

    const handleProfile = () => {
        router.visit('/profile/avatar/index');
    };

    const handleInfo = () => {
        router.visit("/info");
    };

    const handleSettings = () => {
        router.visit("/settings");
    };

    const isWelcome = variant === "welcome";
    const titleClass = isWelcome
        ? "text-5xl text-white ml-[100px] font-extrabold font-[Bricolage Grotesque Condensed]"
        : "text-5xl text-white font-bold font-[Bricolage Grotesque Condensed]";


    return (
        <div className="absolute top-0 left-0 w-full h-[11.5%] px-6 flex items-center justify-between z-40 backdrop-blur-[20px] bg-black/30 shadow-md transition-all">
            {/* Zurück-Button (nicht auf Welcome page)*/}
            {!isWelcome && showBack && (
                <button
                    onClick={handleBack}
                    className="absolute left-6 text-[18px] font-[Object Sans]"
                >
                    <img
                        src="/images/leave-lobby.png"
                        alt="Zurück"
                    />
                </button>
            )}

            {/* Titel */}
            <div className={isWelcome ? "" : "absolute left-1/2 transform -translate-x-1/2"}>
                <h1 className={titleClass}>{title}</h1>
            </div>

            {/* Icons rechts */}
            <div className="absolute flex items-center gap-6 right-6">
                {isHost
                    ? (
                        <>
                            <button
                                onClick={handleProfile}
                            >
                                <img
                                    src="/images/avatar.png"
                                    alt="Profil"
                                    className="w-[22px] h-[22px]"
                                />
                            </button>
                            <button
                                onClick={handleSettings}
                            >
                                <img
                                    src="/images/settings.png"
                                    alt="Einstellungen"
                                    className="w-[22px] h-[22px]"
                                />
                            </button>
                        </>
                    ) : (
                        <>
                            <button
                                onClick={handleProfile}
                            >
                                <img
                                    src="/images/avatar.png"
                                    alt="Profil"
                                    className="w-[22px] h-[22px]"
                                />
                            </button>
                            <button
                                onClick={handleInfo}
                            >
                                <img
                                    src="/images/info.png"
                                    alt="Info"
                                    className="w-[22px] h-[22px]"
                                />
                            </button>
                        </>
                    )
                }
            </div>
            {!hideIcons && (
                <div className="absolute flex items-center gap-6 right-6">
                    {isHost
                        ? (
                            <>
                                <button
                                    onClick={handleProfile}
                                >
                                    <img
                                        src="/images/avatar.png"
                                        alt="Profil"
                                        className="w-[22px] h-[22px]"
                                    />
                                </button>
                                <button
                                    onClick={handleSettings}
                                >
                                    <img
                                        src="/images/settings.png"
                                        alt="Einstellungen"
                                        className="w-[22px] h-[22px]"
                                    />
                                </button>
                            </>
                        ) : (
                            <>
                                <button
                                    onClick={handleProfile}
                                >
                                    <img
                                        src="/images/avatar.png"
                                        alt="Profil"
                                        className="w-[22px] h-[22px]"
                                    />
                                </button>
                                <button
                                    onClick={handleInfo}
                                >
                                    <img
                                        src="/images/info.png"
                                        alt="Info"
                                        className="w-[22px] h-[22px]"
                                    />
                                </button>
                            </>
                        )
                    }
                </div>
            )}
        </div>
    );
}