import { useState, useEffect } from 'react';

export default function useLoadingIndex({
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

  const toId = (v) => (v == null ? '' : String(v));
  
  const gameCode = gameCodeProp ?? game?.game_code ?? '';
  const chName = channelName ?? (gameCode ? `lobby.${gameCode}` : null);

  const incomingPlayers = (Array.isArray(playersProp) && playersProp.length > 0)
    ? playersProp
    : (Array.isArray(game?.users) ? game.users : []);

    const hostIdFromGame = game?.host_id ?? game?.host?.id ?? null;
    const effectiveIsHost = (typeof isHost === "boolean")
      ? isHost
      : (currentPlayerId != null && hostIdFromGame != null && toId(currentPlayerId) === toId(hostIdFromGame));

  // Host & Players are ready
  const [readyIds, setReadyIds] = useState(
    () => new Set(incomingPlayers.map((p) => toId(p.id)))
  );

  const [removedIds, setRemovedIds] = useState(() => new Set());

  useEffect(() => {
    if (!Array.isArray(incomingPlayers)) return;
    setReadyIds((prev) => {
      const next = new Set(prev);
      let changed = false;
      for (const p of incomingPlayers) {
        const pid = toId(p.id);
        if (!next.has(pid)) {
          next.add(pid);
          changed = true;
        }
      }
      return changed ? next : prev;
    });
  }, [incomingPlayers]);

  const players = (Array.isArray(incomingPlayers) ? incomingPlayers : [])
    .filter((p) => !removedIds.has(toId(p.id)))
    .map((p) => ({
    ...p,
    isReady: readyIds.has(toId(p.id)),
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
      })
      .listen('.UserKickedFromLoading', (e) => {
        const kickedId = toId(e?.kicked_user_id);
        if (!kickedId) return;

        const meId = toId(currentPlayerId);
        if (meId && kickedId === meId) {
          alert('Du wurdest vom Host aus der Lobby entfernt.');
          window.location.assign('/welcome');
          return;
        }

        setRemovedIds((prev) => {
          const next = new Set(prev);
          next.add(kickedId);
          return next;
        });
        setReadyIds((prev) => {
          const next = new Set(prev);
          next.delete(kickedId);
          return next;
        });
      });

    return () => {
      try {
        channel.stopListening('.game-started');
      } catch {}
      try {
        channel.stopListening('.UserKickedFromLoading');
      } catch {}
      try {
        window.Echo.leave(chName);
      } catch {}
    };
  }, [chName, targetUrl, gameCode, currentPlayerId]);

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
    const meId = toId(currentPlayerId);
    setReadyIds((prev) => {
      const next = new Set(prev);
      if (next.has(meId)) next.delete(meId);
      else next.add(meId);
      return next;
    });
  }

  const handleKick = async (playerIdRaw) => {
    if (!effectiveIsHost) return;
    const playerId = toId(playerIdRaw);
    
    const ok = window.confirm('Diesen Spieler wirklich kicken?');
    if (!ok) return;

    try {
      const res = await fetch(`/loading/${encodeURIComponent(gameCode)}/kick`, {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
        },
        credentials: 'include',
        body: JSON.stringify({ playerId }),
      });

      if (!res.ok) {
        const text = await res.text();
        throw new Error(text || 'Kick fehlgeschlagen');
      }

      setRemovedIds((prev) => {
        const next = new Set(prev);
        next.add(playerId);
        return next;
      });
      setReadyIds((prev) => {
        const next = new Set(prev);
        next.delete(playerId);
        return next;
      });
    } catch (e) {
      console.error(e);
      alert('Kicken fehlgeschlagen.');
    }
  };

  return {
    players,
    allReady,
    effectiveIsHost,
    rules,
    tips,
    gameCode,
    handleStart,
    handleToggleReady,
    handleKick,
  };
}
