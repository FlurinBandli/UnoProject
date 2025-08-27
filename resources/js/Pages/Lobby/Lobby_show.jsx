// resources/js/Pages/Lobby/Lobby_show.jsx
import { useEffect } from 'react';

export default function LobbyShow({ auth, game: initialGame }) {
  useEffect(() => {
    if (!initialGame?.game_code) return;

    const echo = window.Echo;
    if (!echo) {
      console.error('Echo nicht initialisiert – prüfe resources/js/bootstrap.js & app.jsx-Import');
      return;
    }

    const channelName = `lobby.${initialGame.game_code}`;
    const channel = echo.join(channelName)
      .subscribed(() => console.log('[Lobby_show] subscribed', channelName))
      .error((e) => console.error('[Lobby_show] channel error', e))
      .here(() => { /* no-op: nur neue anzeigen */ })
      .joining((user) => {
        if (!user || (auth?.user && user.id === auth.user.id)) return;
        window.dispatchEvent(new CustomEvent('lobby:new-join', { detail: { user } }));
      })
      .leaving((user) => {
        window.dispatchEvent(new CustomEvent('lobby:user-leave', { detail: { user } }));
      });

    return () => { try { echo.leave(channelName); } catch {} };
  }, [auth?.user?.id, initialGame?.game_code]);

  return null;
}
