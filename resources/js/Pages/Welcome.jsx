import { Link, Head } from '@inertiajs/react';
import { useState, useEffect } from 'react';
import Navbar from '@/Components/Navbar';
import JoinLobbyModal from '@/Components/JoinLobbyModal';
import JoinLobbyButton from '@/Components/JoinLobbyButton';
import CreateLobbyModal from '@/Components/CreateLobbyModal';
import CreateLobbyButton from '@/Components/CreateLobbyButton';

export default function Welcome(home, props) {
  const [showCreate, setShowCreate] = useState(false);
  const [showJoin, setShowJoin] = useState(false);

  useEffect(() => {
    const flagKey = 'welcomeFirstVisitRefreshed';
    const alreadyRefreshed = sessionStorage.getItem(flagKey);

    const isFirstHistoryEntry =
      window.performance?.navigation?.type === 0 ||
      performance.getEntriesByType?.('navigation')?.[0]?.type === 'navigate';

    if (!alreadyRefreshed && isFirstHistoryEntry) {
      sessionStorage.setItem(flagKey, '1');
      window.location.reload();
    }
  }, []);

  return (
    <>
      <Navbar title="Home" variant="welcome" />

      <div
        className="relative w-screen h-screen bg-cover bg-center text-white font-[Object Sans] overflow-hidden"
        style={{ backgroundImage: 'url("/images/BG_dark.png")' }}
      >
        {/* Main Content */}
        <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-[40%] flex flex-col items-center gap-0 z-20">
          {/* Logo */}
          <div className="flex flex-col items-center mb-20">
            <img src="/images/logo.png" alt="Logo" className="w-24.6% h-26%" />
          </div>

          {/* Buttons */}
          <div className="flex gap-8">
            <button onClick={() => setShowCreate(true)}>
              <img
                src="/images/create-lobby.png"
                alt="Lobby erstellen"
                className="w-[130px] h-39% hover:scale-105 transition-transform"
              />
            </button>
            <button onClick={() => setShowJoin(true)}>
              <img
                src="/images/join-lobby.png"
                alt="Lobby beitreten"
                className="w-[130px] h-39% hover:scale-105 transition-transform"
              />
            </button>
            <button onClick={() => (window.location.href = '/info')}>
              <img
                src="/images/help-&-rules.png"
                alt="Hilfe & Spielregeln"
                className="w-[130px] h-39% hover:scale-105 transition-transform"
              />
            </button>
          </div>
        </div>

        {/* Modals */}
        <JoinLobbyModal isOpen={showJoin} onClose={() => setShowJoin(false)} />
        <CreateLobbyModal
          isOpen={showCreate}
          onClose={() => setShowCreate(false)}
        />
      </div>
    </>
  );
}
