import ActivePlayer from './activePlayer';
import Deck from './deck';
import OtherPlayers from './otherPlayers';
import Arrows from './Arrows';
import PlayerBadge from './PlayerBadge';
import ActionButton from './ActionButton';
import { useState, useEffect } from 'react';
import { ensureCsrf, fetchJson } from '@/utils/api';
import { usePage } from '@inertiajs/react';
import '../../../css/gameboard.css';

export default function GameBoard({ gameCode }) {
  const { auth } = usePage().props;
  const authUserId = auth?.user?.id;
  const [errorMessage, setErrorMessage] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const [currentPlayer, setCurrentPlayer] = useState(null);
  const [hands, setHands] = useState({});
  const [direction, setDirection] = useState(true);
  const [topCard, setTopCard] = useState(null);
  const [topCardStack, setTopCardStack] = useState([]);
  const [players, setPlayers] = useState([]);
  const [playerOrder, setPlayerOrder] = useState([]);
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

  /****
   *
   *
   * Beide Funktionen einfügen
   *  um die aktuellen Spieler welche eingeloggt sind zu laden
   *
   */

  /* CSRF ist ein Sicherheitsmechanismus um sicherzustellen
das die Webseite nicht gefälscht wurde*/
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
            avatar: user.avatar || '/images/avatar.png',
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
                  avatar: user.avatar || '/images/avatar.png',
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
      if (gameState.hands) setHands(gameState.hands);
      if (gameState.playerOrder) setPlayerOrder(gameState.playerOrder);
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
      setHands(data.hands);
      setDirection(data.direction);
      setTopCard(data.topCard);
      setPlayers(data.players);
      setPlayerOrder(data.playerOrder);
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
      }
    : { id: 0, name: '', cards: [] };

  const getOrderedOtherPlayers = () => {
    console.log('getOrderedOtherPlayers called with:', {
      authUserId,
      playerOrder,
      direction,
      playerOrderLength: playerOrder.length,
    });

    const sortedPlayerIds = [...playerOrder].sort((a, b) => a - b);
    console.log('sortedPlayerIds:', sortedPlayerIds);

    const userIndex = sortedPlayerIds.indexOf(authUserId);

    const getNextHigherId = () => {
      return sortedPlayerIds[(userIndex + 1) % sortedPlayerIds.length];
    };

    const getNextLowerId = () => {
      return sortedPlayerIds[
        (userIndex - 1 + sortedPlayerIds.length) % sortedPlayerIds.length
      ];
    };

    let otherPlayerIds = [];

    if (sortedPlayerIds.length === 2) {
      otherPlayerIds = [getNextHigherId()];
    } else if (sortedPlayerIds.length === 3) {
      otherPlayerIds = [getNextHigherId(), getNextLowerId()];
    } else if (sortedPlayerIds.length === 4) {
      const nextHigher = getNextHigherId();
      const nextLower = getNextLowerId();
      const topPlayer = sortedPlayerIds.find(
        (id) => id !== authUserId && id !== nextHigher && id !== nextLower
      );

      otherPlayerIds = [nextHigher, topPlayer, nextLower];
    }

    // Definiert die Positionen der Spieler abhängig von der Spieleranzahl
    const positionsByCount = {
      2: ['top'],
      3: ['left', 'right'],
      4: ['left', 'top', 'right'],
    };
    const positions = positionsByCount[sortedPlayerIds.length] || [];

    return otherPlayerIds
      .slice(0, 3)
      .map((playerId, index) => {
        const player = players.find((p) => p.id === playerId);
        return {
          id: playerId,
          name: player?.name || '',
          cards: hands[playerId] || [],
          position: positions[index],
        };
      })
      .filter((p) => p.position);
  };
  const otherPlayers = getOrderedOtherPlayers();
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
          <PlayerBadge name={player.name} position={player.position} />
        </div>
      ))}
      {/* Aktiver Spieler */}
      <div className="absolute bottom-0 -translate-x-1/2 left-1/2">
        <ActivePlayer
          cards={activePlayer.cards}
          playCard={playCard}
          isCurrentPlayer={activePlayer.id === currentPlayer?.id}
        />
        <PlayerBadge name={activePlayer.name} position="bottom" />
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
        <ActionButton
          className="absolute bottom-[20%] right-[15%]"
          disabled={isLoading}
          onClick={advanceTurn}
          opacityLevel={hasDrawnCard ? 'opacity-100' : 'opacity-25'}
        >
          <img
            src="/images/icons/end_turn.svg"
            alt="End Turn"
            className="scale-75 "
          />
        </ActionButton>
      )}
      {/* Endstand Popup */}
      {isGameOver && (
        <div className="absolute inset-0 z-10 bg-black bg-opacity-50 backdrop-blur-sm">
          <div className="absolute pl-3 text-2xl -translate-x-1/2 -translate-y-1/2 bg-white w-60 h-60 top-1/2 left-1/2 z-11">
            Game Over {ranking[0]} ist Sieger!
            <br />
            {ranking[1]} ist Zweiter!
            <br />
            {ranking[2]} ist Dritter!
            <br />
            {ranking[3]} ist Vierter!
          </div>
        </div>
      )}
      {/* Button um Uno zu rufen */}
      {unoCallRequired && (
        <ActionButton
          className="absolute bottom-[10%] right-[10%]"
          onClick={callUno}
          disabled={isLoading}
        >
          <img
            src="/images/icons/call_uno.svg"
            alt="Call Uno"
            className="scale-[0.8]"
          />
        </ActionButton>
      )}
      {/* Farbwahl-Popup */}
      {colorChoice && (
        <div className="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-6">
          <div className="absolute -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 z-7">
            <img
              src="/images/color_selection/color_selection.svg"
              alt="Color Selection"
              className="scale-[0.9]"
            />
          </div>{' '}
          {/* Vier Buttons für die vier Farben die ausgewählt werden können */}
          <div className="flex">
            <ActionButton
              className=" absolute left-[37.2%] top-[42.5%] scale-[0.9]"
              onClick={() => chooseColor(2)}
            >
              <img src="/images/color_selection/red_button.svg" />
            </ActionButton>
            <ActionButton
              className=" absolute left-[50.5%] top-[42.5%] scale-[0.9]"
              onClick={() => chooseColor(4)}
            >
              {' '}
              <img src="/images/color_selection/green_button.svg" />
            </ActionButton>
          </div>
          <ActionButton
            className=" absolute left-[37.2%] top-[56.5%] scale-[0.9]"
            onClick={() => chooseColor(1)}
          >
            <img src="/images/color_selection/blue_button.svg" />
          </ActionButton>
          <ActionButton
            className=" absolute left-[50.5%] top-[56.5%] scale-[0.9]"
            onClick={() => chooseColor(3)}
          >
            {' '}
            <img src="/images/color_selection/yellow_button.svg" />
          </ActionButton>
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
              className="scale-[0.9]"
            />
          </div>{' '}
        </div>
      )}
    </div>
  );
}
