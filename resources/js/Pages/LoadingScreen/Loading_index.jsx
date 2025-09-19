import { useState, useEffect } from "react";
import Navbar from "@/Components/Navbar";
import { router } from '@inertiajs/react';

export default function LoadingIndex({
  channelName,
  targetUrl,
  game,
  players,
  rules,
  tips,
  isHost,
  currentPlayerId,
  gameCode: gameCodeProp,
}) {
    const gameCode = gameCodeProp ?? game?.game_code;
    const chName = channelName ?? `lobby.{$gameCode}`;

  // Host & Players are ready // TODO: real logic
  const [readyPlayers, setReadyPlayers] = useState(() =>
    (players || []).map((p) => ({ ...p, isReady: true }))
  );

  const allReady = readyPlayers.every((p) => p.isReady);

  useEffect(() => {
    if (!chName) return;
    const channel = window.Echo
      .join(chName)
      .subscribed(() => console.log('subscribed to', chName))
      .here(m => console.log('here', m))
      .joining((m) => console.log('joining', m))
      .leaving((m) => console.log('leaving', m))
      .listen('.game-started', (e) => {
        console.log('game-started received', e);
        const url = e?.url || targetUrl;
        if (url) window.location.assign(url);
      });
    return () => {
      try {
        channel.stopListening('.game-started');
      } catch {}
      try {
        window.Echo.leave(chName);
      } catch {}
    };
  }, [chName, targetUrl]);

  async function handleStart() {
    try {
      const res = await fetch(
        `/loading/${encodeURIComponent(gameCode)}/start`,
        {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN':
              document.querySelector('meta[name="csrf-token"]')?.content ?? '',
          },
          credentials: 'include',
          body: JSON.stringify({}),
        }
      );

      if (res.ok) {
        const { url } = await res.json();
        if (url) window.location.assign(url);
      } else {
        console.error('Start failed', await res.text());
      }
    } catch (err) {
      console.error(err);
    }
  }

  const toggleReady = () => {
    setReadyPlayers((prev) =>
      prev.map((p) =>
        p.id === currentPlayerId ? { ...p, isReady: !p.isReady } : p
      )
    );
  };

  return (
    <>
      <Navbar title="Loadingscreen" isHost={isHost} showBack={true} />

      <div className="relative w-screen h-screen text-white font-[Object Sans] overflow-hidden">
        <img
          src="/images/BG_dark.png"
          alt="Hintergrund"
          className="absolute inset-0 z-0 object-cover w-full h-full"
        />

        <div className="absolute inset-0 px-10 pt-[100px] flex mt-[8%]">
          {/* Rules + Tips */}
          <div className="w-1/2 pr-10">
            <h3 className="text-2xl font-bold text-[#FBE122] border-b border-[#FBE122] mb-4">
              Aktive Regeln
            </h3>
            {(rules || []).map((rule, i) => (
              <div key={i} className="mb-4">
                <h4 className="text-lg font-bold">{rule.title}</h4>
                <p className="text-sm whitespace-pre-line">
                  {rule.description}
                </p>
              </div>
            ))}
            <h3 className="mt-6 mb-2 text-lg font-bold">Spieletipps</h3>
            <p className="text-sm whitespace-pre-line">{tips}</p>
          </div>

          {/* Player-Status */}
          <div className="flex flex-col w-1/2 gap-4 pl-10">
            {readyPlayers.map((player, index) => (
              <div
                key={player.id ?? index}
                className="flex items-center justify-between rounded-[30px] px-6 py-3"
              >
                <div className="flex items-center gap-4">
                  <img
                    src={player.profile_image || '/images/avatar.png'}
                    alt="Avatar"
                    className="w-[64px] h-[64px] rounded-full object-cover border-[2px] border-white"
                  />
                  <span className="text-xl font-bold text-white truncate max-w-[220px] font-[Bricolage Grotesque Condensed]">
                    {player.name}
                    {player.id === currentPlayerId ? ' (Du)' : ''}
                  </span>
                </div>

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
          <div className="fixed z-40 flex flex-col items-end gap-2 bottom-8 right-8">
            <div className="flex items-center gap-2 text-sm">
              <span className="text-white">
                {allReady
                  ? isHost
                    ? ''
                    : 'Warte auf Host...'
                  : isHost
                  ? 'Warte bis all Spieler bereit sind...'
                  : 'Nur der Host kann das Spiel starten!'}
              </span>
              {!allReady && (
                <div className="w-[16px] h-[16px] border-2 border-white border-t-transparent rounded-full animate-spin" />
              )}
            </div>

            {isHost && allReady ? (
              <button
                onClick={handleStart}
                className="w-[150px] h-[45px] bg-transparent border-none"
              >
                <img
                  src="/images/start-game-button.png"
                  alt="Spiel starten"
                  className="object-contain w-full h-full"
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
                  className="object-contain w-full h-full"
                />
              </button>
            )}
          </div>
        </div>
      </div>
    </>
  );
}