import ActivePlayer from './activePlayer';
import Deck from './deck';
import OtherPlayers from './otherPlayers';
import Arrows from './Arrows';
import PlayerBadge from './PlayerBadge';
import { useState, useEffect } from 'react';
import { ensureCsrf, fetchJson } from '@/utils/api';
import { usePage } from '@inertiajs/react';

export default function GameBoard({ gameCode }) {
  const { auth } = usePage().props;
  const authUserId = auth?.user?.id;
  const [errorMessage, setErrorMessage] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const [currentPlayer, setCurrentPlayer] = useState(null);
  const [currentTurn, setCurrentTurn] = useState(null);
  const [hands, setHands] = useState({});
  const [direction, setDirection] = useState(true);
  const [topCard, setTopCard] = useState(null);
  const [topCardStack, setTopCardStack] = useState([]);
  const [players, setPlayers] = useState([]);
  const [updateMessage, setUpdateMessage] = useState('');
  const [gameSessionId, setGameSessionId] = useState(null);
  const [hasDrawnCard, setHasDrawnCard] = useState(false);
  const [unoCallRequired, setUnoCallRequired] = useState(false);
  const [unoCallTimer, setUnoCallTimer] = useState(null);
  const [colorChoice, setColorChoice] = useState(null);
  const [popupColor, setPopupColor] = useState(null);
  const [ranking, setRanking] = useState([]);
  const [houseRules, setHouseRules] = useState([]);
  const [isGameOver, setIsGameOver] = useState(false);
  const [gamePlayerOrder, setGamePlayerOrder] = useState([]);

  /* CSRF ist ein Sicherheitsmechanismus um sicherzustellen,
     dass die Webseite nicht gefälscht wurde*/
  useEffect(() => {
    (async () => {
      try {
        await ensureCsrf();
      } catch (e) {
        console.error('Fehler beim Laden', e);
      }
    })();
  }, []);

  // zuerst einmal Spieler laden
  useEffect(() => {
    if (!gameCode) return;
    (async () => {
      try {
        const data = await fetchJson(
          `/api/lobby/${encodeURIComponent(gameCode)}/players`
        );
        setPlayers(data.players ?? []);
      } catch (err) {
        console.error('Spieler laden fehlgeschlagen:', err);
      }
    })();
  }, [gameCode]);

  //  Immer wieder aktualisieren der Spieler
  useEffect(() => {
    if (!gameCode || !window.Echo) return;
    const name = `lobby.${gameCode}`;
    const ch = window.Echo.join(name)
      .here((users) => {
        setPlayers(
          users.map((user) => ({
            id: user.id,
            name: user.name,
            avatar_id: user.avatar_id,
            avatar_url: user.avatar_url || '/images/avatar.png',
          }))
        );
      })
      .joining((user) => {
        setPlayers((prev) =>
          prev.find((p) => p.id === user.id)
            ? prev
            : [
                ...prev,
                {
                  id: user.id,
                  name: user.name,
                  avatar_id: user.avatar_id,
                  avatar_url: user.avatar_url || '/images/avatar.png',
                },
              ]
        );
      })
      .leaving((user) => {
        setPlayers((prev) => prev.filter((p) => p.id !== user.id));
      })
      .error((e) => console.error('[presence error]', e));

    return () => {
      try {
        window.Echo.leave(name);
      } catch {}
    };
  }, [gameCode]);

  // WebSocket Verbindung um den Spielstand zu aktualisieren
  useEffect(() => {
    if (!gameCode || !window.Echo) return;
    const name = `game.${gameCode}`;
    const ch = window.Echo.join(name).listen('.game.state.updated', (e) => {
      console.log('event:', e);
      const gameState = e.gameState;
      if (gameState.currentPlayer) setCurrentPlayer(gameState.currentPlayer);
      if (gameState.currentTurn) setCurrentTurn(gameState.currentTurn);
      if (gameState.hands) setHands(gameState.hands);
      if (gameState.hasDrawnCard !== undefined) {
        if (gameState.currentPlayer.id === authUserId) {
          setHasDrawnCard(gameState.hasDrawnCard);
        } else {
          setHasDrawnCard(false);
        }
      }

      if (gameState.direction !== undefined) setDirection(gameState.direction);
      if (gameState.topCard) setTopCard(gameState.topCard);
      if (gameState.topCardHistory)
        setTopCardStack((prev) => [gameState.topCard, ...prev].slice(0, 3));
      if (gameState.isGameOver) {
        setIsGameOver(true);
        setRanking(gameState.ranking || []);
      }

      if (gameState.message === 'Farbe gewählt') {
        const colorId = gameState.topCard?.color_id;
        if (colorId) {
          setPopupColor(colorId);
          setTimeout(() => {
            setPopupColor(null);
          }, 2000);
        }
      }
    });

    return () => {
      try {
        window.Echo.leave(name);
      } catch {}
    };
  }, [gameCode]);

  // Spiel starten wenn ein Spielcode vorhanden ist
  useEffect(() => {
    if (!gameCode) return;
    startGame();
  }, [gameCode]);

  // Ruft die API auf, um ein neues Spiel zu starten und den Zustand des Spiels zu initialisieren
  async function startGame() {
    setIsLoading(true);
    setErrorMessage('');
    try {
      const response = await fetch('/api/game/start-game', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        credentials: 'include',
        body: JSON.stringify({ game_code: gameCode }),
      });

      const data = await response.json().catch(() => null);
      if (!response.ok)
        throw new Error(data?.error || `HTTP ${response.status}`);

      setGameSessionId(data.gameSessionId);
      setCurrentPlayer(data.currentPlayer);
      setCurrentTurn(data.currentTurn);
      setHands(data.hands);
      setDirection(data.direction);
      setTopCard(data.topCard);
      setPlayers(data.players);
      setGamePlayerOrder(data.players);
      setHouseRules(data.houseRules);
      setUpdateMessage('Spiel gestartet');
    } catch (error) {
      console.error(error);
      setErrorMessage('Fehler beim Abrufen des Spielstands: ' + error.message);
    } finally {
      setIsLoading(false);
    }
  }
  // Ruft die API auf, um eine Karte zu ziehen, und aktualisiert den Zustand des Spiels
  async function drawCard(playerId) {
    setIsLoading(true);
    setErrorMessage('');
    console.log('Drawing card for:', currentPlayer?.name, currentPlayer?.id);
    try {
      const response = await fetch('/api/game/draw-card', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },

        body: JSON.stringify({
          _token: document.querySelector('meta[name="csrf-token"]')?.content,
          player_id: playerId,
          game_session_id: gameSessionId,
          game_code: gameCode,
        }),
      });
      if (!response.ok) {
        console.log(response);
        const errorData = await response.json();
        throw new Error(
          errorData.error || 'Unbekannter Fehler beim Ziehen der Karte'
        );
      }

      const data = await response.json();

      // Updatet den Zustand nur, wenn kein Fehler aufgetreten ist
      if (!data.error) {
        setHands(data.hands);
        setCurrentPlayer(data.currentPlayer);
        setUpdateMessage('Karte erfolgreich gezogen');
        setErrorMessage('');
        setHasDrawnCard(true);
      } else {
        setErrorMessage('Fehler beim Ziehen der Karte: ' + data.error);
        setUpdateMessage('');
      }
    } catch (error) {
      setErrorMessage('Fehler beim Ziehen der Karte: ' + error.message);
      setUpdateMessage('');
    } finally {
      setIsLoading(false);
    }
  }

  // Ruft die API auf, um eine Karte zu spielen und aktualisiert den Zustand des Spiels
  async function playCard(cardId) {
    setIsLoading(true);
    setErrorMessage('');
    console.log(
      'Playing card for:',
      currentPlayer?.name,
      currentPlayer?.id,
      cardId
    );
    try {
      const response = await fetch('/api/game/play-card', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },

        body: JSON.stringify({
          _token: document.querySelector('meta[name="csrf-token"]')?.content,
          card_id: cardId,
          player_id: currentPlayer?.id,
          game_session_id: gameSessionId,
          game_code: gameCode,
        }),
      });
      if (!response.ok) {
        const errorData = await response.json();
        throw new Error(
          errorData.error || 'Unbekannter Fehler beim Spielen der Karte'
        );
      }
      const data = await response.json();

      if (data.isGameOver) {
        setRanking(data.ranking);
      }

      // Updatet den Zustand nur, wenn kein Fehler aufgetreten ist
      if (!data.error) {
        setUpdateMessage('Karte erfolgreich gespielt');
        setTopCard(data.playedCard);
        console.log('Updated top card:', data.playedCard);
        setHasDrawnCard(false);
        setHands(data.hands);
        setCurrentPlayer(data.currentPlayer);
        setCurrentTurn(data.currentTurn);
        setDirection(data.direction);
        if (data.unoCallRequired) {
          startUnoCallTimer();
          setUnoCallRequired(true);
        }
        if (data.playedCard?.actions?.includes('wild')) {
          setColorChoice(true);
          return;
        }
      } else {
        setErrorMessage('Fehler beim Spielen der Karte: ' + data.error);
        setUpdateMessage('');
      }
    } catch (error) {
      setErrorMessage('Fehler beim Spielen der Karte: ' + error.message);
      setUpdateMessage('');
    } finally {
      setIsLoading(false);
    }
  }

  // Ruft die API auf, um den Zug zu beenden, den Zustand des Spiels aktualisiert
  // und wechselt zum nächsten Spieler.
  async function advanceTurn() {
    setIsLoading(true);
    setErrorMessage('');
    try {
      const response = await fetch('/api/game/advance-turn', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          _token: document.querySelector('meta[name="csrf-token"]')?.content,
          current_player_id: currentPlayer?.id,
          game_session_id: gameSessionId,
          game_code: gameCode,
        }),
      });

      if (!response.ok) {
        const errorData = await response.json();
        throw new Error(
          errorData.error || 'Unbekannter Fehler beim Beenden des Zuges'
        );
      }

      const data = await response.json();

      // Updatet den Zustand nur, wenn kein Fehler aufgetreten ist
      if (!data.error) {
        setUpdateMessage('Zug erfolgreich beendet');
        setCurrentPlayer(data.currentPlayer);
        setHasDrawnCard(false);
      } else {
        setErrorMessage('Fehler beim Beenden des Zuges: ' + data.error);
        setUpdateMessage('');
      }
    } catch (error) {
      setErrorMessage('Fehler beim Beenden des Zuges: ' + error.message);
      setUpdateMessage('');
    } finally {
      setIsLoading(false);
    }
  }

  // Sendet einen Uno Ruf an die API, um zu überprüfen, ob der aktuelle Spieler
  // tatsächlich nur noch eine Karte hat und aktualisiert den Zustand des Spiels.
  async function callUno() {
    if (unoCallTimer) {
      clearTimeout(unoCallTimer);
      setUnoCallTimer(null);
    }
    setUnoCallRequired(false);
    setIsLoading(true);
    setErrorMessage('');

    try {
      const response = await fetch('/api/game/call-uno', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          _token: document.querySelector('meta[name="csrf-token"]')?.content,
          player_id: currentPlayer?.id,
          game_session_id: gameSessionId,
          game_code: gameCode,
        }),
      });

      const data = await response.json();
      if (!response.ok) {
        const errorData = await response.json();
        throw new Error(
          errorData.error || 'Unbekannter Fehler beim Überprüfen des Unos'
        );
      }
      setHands(data.hands);
      setCurrentPlayer(data.currentPlayer);
      setUpdateMessage(data.message);
    } catch (error) {
      setErrorMessage('Fehler beim Überprüfen des Unos: ' + error.message);
    } finally {
      setIsLoading(false);
    }
  }

  // Timer um den Uno Ruf zu überprüfen
  async function startUnoCallTimer() {
    const timer = setTimeout(async () => {
      setUnoCallRequired(false);
      setUnoCallTimer(null);
      callUno();
    }, 10000);
    setUnoCallRequired(true);
    setUnoCallTimer(timer);
  }

  // Funktion für die Farbauswahl. Wird aufgerufen, wenn der Spieler eine Farbe auswählt
  // und die ausgewählte Farbe wird an die API gesendet.
  async function chooseColor(colorId) {
    setPopupColor(colorId);
    setIsLoading(true);
    setErrorMessage('');
    try {
      const response = await fetch('/api/game/choose-color', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          _token: document.querySelector('meta[name="csrf-token"]')?.content,
          color_id: colorId,
          game_session_id: gameSessionId,
          game_code: gameCode,
        }),
      });
      if (!response.ok) {
        throw new Error('Fehler beim Auswählen der Farbe');
      }
      const data = await response.json();
      setUpdateMessage(data.message);
      setTopCard(data.topCard);
      setHands(data.hands);
      setCurrentPlayer(data.currentPlayer);
    } catch (error) {
      setErrorMessage('Fehler beim Auswählen der Farbe: ' + error.message);
    } finally {
      setIsLoading(false);
    }
    setTimeout(() => {
      setPopupColor(null);
      setColorChoice(false);
    }, 2000);
  }

  // Aktueller Spieler definieren
  const userPlayer = authUserId
    ? players.find((p) => p.id === authUserId)
    : null;

  const activePlayer = userPlayer
    ? {
        id: userPlayer.id,
        name: userPlayer.name,
        cards: hands[userPlayer.id] || [],
        avatar_url: userPlayer.avatar_url,
        avatar_id: userPlayer.avatar_id,
      }
    : { id: 0, name: '', cards: [], avatar_url: null };

  // Definiert die Positionen der anderen Spieler abhängig von der Spieleranzahl
  const positionsByCount = {
    2: ['top'],
    3: ['left', 'right'],
    4: ['left', 'top', 'right'],
  };

  // Definiert die anderen Spieler und ihre Positionen basierend auf der Spieleranzahl
  // und der Position des aktuellen Spielers
  const otherPlayers = (() => {
    const userIndex = gamePlayerOrder.findIndex((p) => p.id === authUserId);
    const totalPlayers = gamePlayerOrder.length;
    const positions = positionsByCount[totalPlayers] || [];

    let indexes = [];
    if (totalPlayers === 2) {
      indexes = [gamePlayerOrder.findIndex((p) => p.id !== authUserId)];
    } else if (totalPlayers === 3) {
      indexes = [
        (userIndex + 1) % totalPlayers,
        (userIndex - 1 + totalPlayers) % totalPlayers,
      ];
    } else if (totalPlayers === 4) {
      indexes = [
        (userIndex + 1) % totalPlayers,
        (userIndex + 2) % totalPlayers,
        (userIndex - 1 + totalPlayers) % totalPlayers,
      ];
    }

    return indexes.map((i, index) => {
      const gamePlayer = gamePlayerOrder[i];
      return {
        id: gamePlayer.id,
        name: gamePlayer.name,
        cards: hands[gamePlayer.id] || [],
        avatar_url: gamePlayer.avatar_url,
        avatar_id: gamePlayer.avatar_id,
        position: positions[index],
      };
    });
  })();
  // Funktion für die Farbauswahl
  function popupColorName(colorId) {
    const colorMap = {
      1: 'blue',
      2: 'red',
      3: 'yellow',
      4: 'green',
    };
    return colorMap[colorId] || 'unknown';
  }
  console.log('auth:', auth);

  return (
    <div className="relative w-screen h-screen overflow-hidden">
      <img
        src="/images/backgrounds/BG_light.png"
        alt="Background"
        className="object-cover w-full h-full"
      />
      {/* Andere Spieler */}
      {otherPlayers.map((player) => (
        <div
          key={player.id}
          className={`absolute ${
            player.position === 'left'
              ? 'top-1/2 left-0 -translate-y-1/2'
              : player.position === 'top'
              ? 'top-0 left-1/2 -translate-x-1/2'
              : player.position === 'right'
              ? 'top-1/2 right-0 -translate-y-1/2'
              : ''
          }`}
        >
          <OtherPlayers
            cards={player.cards}
            position={player.position}
            isCurrentPlayer={player.id === currentPlayer?.id}
          />
          <PlayerBadge
            name={player.name}
            position={player.position}
            player={player}
          />
        </div>
      ))}
      {/* Aktiver Spieler */}
      <div className="absolute bottom-0 -translate-x-1/2 left-1/2">
        <ActivePlayer
          cards={activePlayer.cards}
          playCard={playCard}
          isCurrentPlayer={activePlayer.id === currentPlayer?.id}
        />
        <PlayerBadge
          name={activePlayer.name}
          player={activePlayer}
          position="bottom"
        />
      </div>
      {/* Kartenstapel */}
      <div className="absolute -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2">
        <Deck
          topCardStack={topCardStack}
          topCard={topCard}
          drawCard={
            activePlayer?.id === currentPlayer?.id
              ? () => drawCard(currentPlayer?.id)
              : null
          }
        />
      </div>
      {/* Pfeile der Spielrichtung */}
      <div>
        <Arrows direction={direction} />
      </div>
      {/* Button um den Zug zu beenden */}
      {!houseRules[2] && activePlayer?.id === currentPlayer?.id && (
        <button
          className={`absolute bottom-[20%] right-[18%] ${
            hasDrawnCard ? 'opacity-100' : 'opacity-25'
          }`}
          disabled={isLoading}
          onClick={advanceTurn}
        >
          <img
            src="/images/icons/end_turn.svg"
            alt="End Turn"
            className="scale-75"
          />
        </button>
      )}
      {/* Endstand Popup */}
      {isGameOver && (
        <div className="fixed inset-0 z-50 bg-[#545454] w-full h-full flex flex-col justify-between">
          <div className="flex items-end pt-[10px] pb-[50px] pl-[120px] h-full">
            {ranking.map((player, index) => (
              <div key={player.id ?? index} className="mr-[15px] ">
                <p className="m-0 font-semibold text-[50px] text-white font-bricolage">
                  {player.name}
                </p>
                <div
                  className={[
                    'flex items-center justify-center w-[190px] bg-white',
                    index === 0 && 'h-[500px] mt-[10px]',
                    index === 1 && 'h-[375px] mt-[10px]',
                    index === 2 && 'h-[250px] mt-[10px]',
                    index === 3 && 'h-[125px] mt-[10px]',
                  ]
                    .filter(Boolean)
                    .join(' ')}
                >
                  <p className=" cursor-pointer m-0 text-center font-semibold text-[100px] text-[#545454] font-bricolage">
                    #{index + 1}
                  </p>
                </div>
              </div>
            ))}
            <div className="flex justify-end right-[20px] absolute bottom-[50px] h-full flex flex-col justify-between">
          <div className="grid [grid-template-columns:250px_150px] gap-y-[25px] mt-[50px] justify-end text-[30px] font-normal text-[#D9D9D9] pr-[50px] pt-[50px] font-object">
            <p className="m-0">Spielzeit</p>
            <p className="m-0">Placeholder</p>
            <p className="m-0">Runden</p>
            <p className="m-0">
              {Math.floor(currentTurn / gamePlayerOrder.length)}
            </p>
            <p className="m-0">Karten gespielt</p>
            <p className="m-0">{currentTurn}</p>
          </div>
              <button
                className=" text-[30px] font-normal text-[#545454] h-[73px] w-[282px] rounded-[50px] px-[25px] py-[15px] bg-white mx-[60px] font-object"
                onClick={() => (window.location.href = '/welcome')}
              >
                Spiel verlassen
              </button>
            </div>
          </div>
        </div>
      )}
      {/* Button um Uno zu rufen */}
      {unoCallRequired && (
        <button
          className="absolute bottom-[10%] right-[10%]"
          onClick={callUno}
          disabled={isLoading}
        >
          <img
            src="/images/icons/call_uno.svg"
            alt="Call Uno"
            className="scale-[0.8]"
          />
        </button>
      )}
      {/* Farbwahl-Popup */}
      {colorChoice && (
        <div className="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-6">
          <div className="absolute -translate-x-1/2 -translate-y-1/2 w-[550px] top-1/2 left-1/2 z-7">
            <svg
              viewBox="0 0 550 400"
              className="w-full h-auto"
              preserveAspectRatio="xMidYMid meet"
            >
              <image
                href="/images/color_selection/color_selection.svg"
                x="0"
                y="0"
                width="100%"
                height="100%"
                preserveAspectRatio="xMidYMid meet"
              />
              {/* Rot */}
              <g
                role="button"
                className="focus:outline-none"
                tabIndex={0}
                onClick={() => chooseColor(2)}
              >
                <rect
                  x="55"
                  y="140"
                  width="210"
                  height="95"
                  fill="transparent"
                />
              </g>

              {/* Grün */}
              <g
                role="button"
                className="focus:outline-none"
                tabIndex={0}
                onClick={() => chooseColor(4)}
              >
                <rect
                  x="280"
                  y="140"
                  width="210"
                  height="95"
                  fill="transparent"
                />
              </g>

              {/* Blau */}
              <g
                role="button"
                className="focus:outline-none"
                tabIndex={0}
                onClick={() => chooseColor(1)}
              >
                <rect
                  x="57"
                  y="250"
                  width="210"
                  height="95"
                  fill="transparent"
                />
              </g>

              {/* Gelb */}
              <g
                role="button"
                className="focus:outline-none"
                tabIndex={0}
                onClick={() => chooseColor(3)}
              >
                <rect
                  x="282"
                  y="250"
                  width="210"
                  height="95"
                  fill="transparent"
                />
              </g>
            </svg>
          </div>
        </div>
      )}
      {/* Farbwahl-Popup */}
      {popupColor && (
        <div className="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-8">
          <div className="absolute -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 z-9">
            <img
              src={`/images/color_selection/color_selection_${popupColorName(
                popupColor
              )}.svg`}
              alt="Color Selection"
            />
          </div>{' '}
        </div>
      )}
    </div>
  );
}
