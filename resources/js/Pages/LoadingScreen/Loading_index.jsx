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
    const hostId = toId(hostIdFromGame);
    const effectiveIsHost = (typeof isHost === "boolean")
      ? isHost
      : (currentPlayerId != null && hostIdFromGame != null && toId(currentPlayerId) === toId(hostIdFromGame));

  // Host & Players are ready
  const [readyIds, setReadyIds] = useState(() => {
    const s = new Set();
    if (hostId) s.add(hostId);
    return s;
  });

  const [removedIds, setRemovedIds] = useState(() => new Set());

  useEffect(() => {
    if (!hostId) return;
    setReadyIds((prev => {
      if (prev.has(hostId)) return prev;
      const next = new Set(prev);
      next.add(hostId);
      return next;
    }));
  }, [hostId]);

  useEffect(() => {
    if (!Array.isArray(incomingPlayers)) return;
    const allowed = new Set((incomingPlayers || []).map((p) => toId(p.id)));
    if (hostId) allowed.add(hostId);
    setReadyIds((prev) => {
      const next = new Set(prev);
      let changed = false;
      for (const id of Array.from(next)) {
        if (!allowed.has(id)) { next.delete(id); changed = true; }
      }
      return changed ? next : prev;
    });
  }, [incomingPlayers, hostId]);

  const players = (Array.isArray(incomingPlayers) ? incomingPlayers : [])
    .filter((p) => !removedIds.has(toId(p.id)))
    .map((p) => {
      const pid = toId(p.id);
      return {
        ...p,
        isReady: pid === hostId || readyIds.has(pid),
      };
  });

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
          if (kickedId !== hostId) next.delete(kickedId);
          return next;
        });
      })
      .listen('.PlayerReadyChanged', (e) => {
        const pid = toId(e?.player_id);
        const isReady = !!e?.is_ready;
        if (!pid) return;
        if (pid === hostId) return;
        setReadyIds(prev => {
          const next = new Set(prev);
          if (isReady) next.add(pid); else next.delete(pid);
          return next;
        });
      })
      .listenForWhisper('ready-changed', (e) => {
        const pid = toId(e?.player_id);
        const isReady = !!e?.is_ready;
        if (!pid) return;
        if (pid === hostId) return;
        setReadyIds(prev => {
          const next = new Set(prev);
          if (isReady) next.add(pid); else next.delete(pid);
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
        channel.stopListening('.PlayerReadyChanged');
      } catch {}
      try {
        window.Echo.leave(chName);
      } catch {}
    };
  }, [chName, targetUrl, gameCode, currentPlayerId]);

  async function handleStart() {
    try {
      const res = await fetch(`/loading/${encodeURIComponent(gameCode)}/start`, {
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

    if (meId === hostId) return;

    const willBeReady = !readyIds.has(meId);

    setReadyIds(prev => {
      const next = new Set(prev);
      if (willBeReady) next.add(meId); else next.delete(meId);
      return next;
    });

    try {
      window?.Echo?.join?.(chName)?.whisper?.('ready-changed', { player_id: meId, is_ready: willBeReady });
    } catch {}

    const socketId = window?.Echo?.socketId?.() ?? null;
    fetch(`/loading/${encodeURIComponent(gameCode)}/ready`, {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
        ...(socketId ? { 'X-Socket-Id': socketId } : {}),
      },
      credentials: 'include',
      body: JSON.stringify({ isReady: willBeReady }),
    }).catch((e) => {
      console.error(e);
      setReadyIds(prev => {
        const next = new Set(prev);
        if (willBeReady) next.delete(meId); else next.add(meId);
        return next;
      });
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
