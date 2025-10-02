import Navbar from '@/Components/Navbar';
import useLoadingIndex from './LoadingScreen/Loading_index';

export default function LoadingScreen(props) {
  const {
    players,
    allReady,
    effectiveIsHost,
    rules,
    tips,
    gameCode,
    handleStart,
    handleToggleReady,
    handleKick,
  } = useLoadingIndex(props);

  return (
    <>
      <Navbar title="Loadingscreen" isHost={effectiveIsHost} showBack={true} />

      <div className="relative z-0 w-screen h-screen text-white font-[Bricolage Grotesque Condensed] overflow-hidden">
        {/* Background */}
        <img
          src="/images/BG_dark.png"
          alt="Hintergrund"
          className="absolute inset-0 z-0 object-cover w-full h-full"
        />
        <div className="absolute inset-0 z-0 bg-black/30" />

        {/* Content */}
        <div className="relative z-10 pt-[88px] px-10 mt-[5%] flex">
          {/* Rules & Tips */}
          <div className="w-1/2 pr-10">
            <h3 className="text-2xl font-bold text-[#FBE122] border-b border-[#FBE122] mb-4">
              Aktive Regeln
            </h3>
            {rules.map((rule, i) => (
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

          {/* Player Status */}
          <div className="flex flex-col w-1/2 gap-4 pl-10">
            {players.map((player, idx) => {
              const isMe = String(player?.id) === String(props.currentPlayerId);
              
              return (
                <div
                  key={player.id ?? idx}
                  className="flex justify-between items-center rounded-[30px] px-6 py-3 bg-white/5 backdrop-blur"
                >
                  <div className="flex items-center gap-4">
                    <img
                      src={
                        player.profile_image ||
                        player.avatar_url ||
                        '/images/avatar.png'
                      }
                      alt="Avatar"
                      className="w-[64px] h-[64px] rounded-full object-cover border-[2px] border-white"
                    />
                    <span className="text-xl font-bold text-white truncate max-w-[220px]">
                      {player.name}
                      {isMe ? ' (Du)' : ''}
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
                    
                    {effectiveIsHost && !isMe && (
                      <button
                        onClick={() => handleKick(player.id)}
                        className="ml-1 rounded-full bg-white/10 hover:bg-white/20 active:bg-white/25 transition px-3 py-1 border border-white/20 focus:outline-none focus:ring-2 focus:ring-[#FBE122]/60"
                        aria-label={`Spieler ${player.name} kicken`}
                        title='Kick'
                      >
                        <img
                          src='/images/kick-player-button.png'
                          onError={(e) => { e.currentTarget.style.display = 'none'; }}
                          alt=''
                          className='w-[20px] h-[20px]'
                        />
                        <span className='sr-only'>Kicken</span>
                      </button>
                    )}
                  </div>
                </div>
              );
            })}
          </div>
        </div>

        {/* Status & Buttons */}
        <div className="fixed z-40 flex flex-col items-end gap-3 bottom-8 right-8">
          {!effectiveIsHost && (
            <>
              <div className="flex items-center gap-2 text-sm">
                <span className="text-white">
                  {allReady ? 'Alle bereit' : 'Warte auf Spieler...'}
                </span>
                {!allReady && (
                  <div className="w-[16px] h-[16px] border-2 border-white border-t-transparent rounded-full animate-spin" />
                )}
              </div>

              <button
                onClick={handleToggleReady}
                className='w-[150px] h-[45px] bg-transparent border-none'
              >
                <img
                  src='/images/ready-button.png'
                  alt='bereit'
                  className='object-contain w-full h-full'
                />
              </button>
            </>
          )}

          {effectiveIsHost && (
            allReady ? (
              <button
                onClick={handleStart}
                className='w-[150px] h-[45px] bg-transparent border-none'
              >
                <img
                  src='/images/start-game-button.png'
                  alt='Spiel starten'
                  className='object-contain w-full h-full'
                />
              </button>
            ) : (
              <div className='flex items-center gap-2 text-sm'>
                <span className='text-white'>Warte bis alle Spieler bereit sind...</span>
                <div className='w-[16px] h-[16px] border-2 border-white border-t-transparent rounded-full animate-spin' />
              </div>
            )
          )}
        </div>
      </div>
    </>
  );
}
