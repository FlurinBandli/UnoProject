import { useState, useEffect } from 'react';

export default function LoadingIndex({
  channelName,
  targetUrl,
  game,
  players: playersProp = [],
  rules = [],
  tips = '',
  isHost = null,
  currentPlayerId = null,
  gameCode: gameCodeProp,
}) {
  const gameCode = gameCodeProp ?? game?.game_code ?? '';
  const chName = channelName ?? (gameCode ? `lobby.${gameCode}` : null);

  const incomingPlayers = (Array.isArray(playersProp) && playersProp.length > 0)
    ? playersProp
    : (Array.isArray(game?.users) ? game.users : []);

    const hostIdFromGame = game?.host_id ?? game?.host?.id ?? null;
    const effectiveIsHost = (typeof isHost === "boolean")
      ? isHost
      : (currentPlayerId != null && hostIdFromGame != null && currentPlayerId === hostIdFromGame);

  // Host & Players are ready
  const [readyIds, setReadyIds] = useState(
    () => new Set(incomingPlayers.map((p) => p.id))
  );

  useEffect(() => {
    if (!Array.isArray(incomingPlayers)) return;
    setReadyIds((prev) => {
      const next = new Set(prev);
      let changed = false;
      for (const p of incomingPlayers) {
        if (!next.has(p.id)) {
          next.add(p.id);
          changed = true;
        }
      }
      return changed ? next : prev;
    });
  }, [incomingPlayers]);

  const players = (Array.isArray(incomingPlayers) ? incomingPlayers : []).map((p) => ({
    ...p,
    isReady: readyIds.has(p.id),
  }));

  const allReady = players.length > 0 && players.every((p) => p.isReady);

  useEffect(() => {
    if (!chName || !window.Echo) return;

    const channel = window.Echo.join(chName)
      .subscribed(() => console.log('subscribed to', chName))
      .here((m) => console.log('here', m))
      .joining((m) => console.log('joining', m))
      .leaving((m) => console.log('leaving', m))
      .listen('.game-started', (e) => {
        console.log('game-started received', e);
        const url =
          e?.url ||
          targetUrl ||
          (gameCode ? `/loadingscreen/${encodeURIComponent(gameCode)}` : null);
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
  }, [chName, targetUrl, gameCode]);

  async function handleStart() {
    try {
      const res = await fetch(`/lobby/${encodeURIComponent(gameCode)}/start`, {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN':
            document.querySelector('meta[name="csrf-token"]')?.content ?? '',
        },
        credentials: 'include',
        body: JSON.stringify({}),
      });

      if (res.redirected) return window.location.assign(res.url);

      if (res.ok) {
        const data = await res.json().catch(() => ({}));
        const url =
          data?.url ||
          targetUrl ||
          (gameCode ? `/loadingscreen/${encodeURIComponent(gameCode)}` : null);
        if (url) window.location.assign(url);
      } else {
        console.error('Start failed', await res.text());
      }
    } catch (err) {
      console.error(err);
    }
  }

  function handleToggleReady() {
    if (currentPlayerId == null) return;
    setReadyIds((prev) => {
      const next = new Set(prev);
      if (next.has(currentPlayerId)) next.delete(currentPlayerId);
      else next.add(currentPlayerId);
      return next;
    });
  }

  return {
    players,
    allReady,
    effectiveIsHost,
    rules,
    tips,
    gameCode,
    handleStart,
    handleToggleReady,
  };
}
