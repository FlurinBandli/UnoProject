// resources/js/Pages/Lobby/Lobby_show.jsx
import { useEffect } from 'react';
import { router } from '@inertiajs/react';

export default function LobbyShow({ auth, game: initialGame }) {
  useEffect(() => {
    if (!initialGame?.game_code) return;
    const echo = window.Echo;
    if (!echo) return;

    const norm = (member) => ({
      id: member?.id ?? member?.user_id ?? member?.info?.id,
      name: member?.name ?? member?.info?.name ?? `User ${member?.id ?? ''}`,
      avatar: member?.profile_image ?? member?.info?.profile_image ?? '/images/avatar.png',
    });

    const channelName = `lobby.${initialGame.game_code}`;
    const channel = echo
      .join(channelName)
      .subscribed(() => console.log('[Lobby_show] subscribed', channelName))
      .error((err) => console.error('[Lobby_show] channel error', err))
      .here((members) => {
        const normalized = (members || [])
          .map(norm)
          .filter((user) => user.id != null);
        window.dispatchEvent(
          new CustomEvent('lobby:members-hydrate', {
            detail: { members: normalized },
          })
        );
      })

      // New User
      .joining((member) => {
        const user = norm(member);
        if (!user?.id) return;
        if (auth?.user && user.id === auth.user.id) return;
        window.dispatchEvent(
          new CustomEvent('lobby:new-join', { detail: { user } })
        );
      })

      // User leaves
      .leaving((member) => {
        const user = norm(member);
        if (!user?.id) return;
        window.dispatchEvent(
          new CustomEvent('lobby:user-leave', { detail: { user } })
        );
      })

      // Fill DB-list
      .listen('.user-joined', (e) => {
        const users = (e?.game?.users || []).map(norm);
        window.dispatchEvent(
          new CustomEvent('lobby:game-sync', { detail: { users } })
        );
      })

      // Move to Loadingscreen
      .listen('.move.to.loading', (e) => {
        if (e?.url) {
          router.visit(e.url, {
            onError: () => window.location.assign(e.url),
            onCancelToken: () => window.location.assign(e.url),
          });
        }
      });

    return () => {
      try {
        window.Echo.leave(`presence-${channelName}`);
      } catch {}
    };
  }, [auth?.user?.id, initialGame?.game_code]);

  return null;
}
