import ActivePlayer from './activePlayer';
import Deck from './deck';
import OtherPlayers from './otherPlayers';
import Arrows from './Arrows';
import Navbar from './Navbar';
import PlayerBadge from './PlayerBadge';
import ActionButton from './ActionButton';
import { useState, useEffect } from 'react';

export default function GameBoard() {
  const [errorMessage, setErrorMessage] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const [currentPlayer, setCurrentPlayer] = useState(null);
  const [hands, setHands] = useState([]);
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
  const [availableColors, setAvailableColors] = useState([]);
  const [ranking, setRanking] = useState([]);

  useEffect(() => {
    startGame();
  }, []);
  // Funktion zum Starten des Spiels
  // Muss später durch Lobby-Host aufgerufen werden
  async function startGame() {
    setIsLoading(true);
    setErrorMessage('');
    try {
      const response = await fetch('/api/game/start-game', {
        credentials: 'include',
      });
      if (!response.ok) {
        throw new Error('Network response was not ok');
      }
      const data = await response.json();

      setGameSessionId(data.gameSessionId);
      setCurrentPlayer(data.currentPlayer);
      setHands(data.hands);
      setDirection(data.direction);
      setTopCard(data.topCard);
      setPlayers(data.players);
      setUpdateMessage('Spiel gestartet');
      console.log(data);
    } catch (error) {
      console.error('Error fetching game state: ', error);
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
        setHands((prev) => ({
          ...prev,
          [currentPlayer.id]: [...prev[currentPlayer.id], data.drawnCard],
        }));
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
        setTopCardStack((prev) => [data.playedCard, ...prev].slice(0, 2));
        console.log('Updated top card:', data.playedCard);
        setHasDrawnCard(false);
        setHands(data.hands);
        setCurrentPlayer(data.currentPlayer);
        if (data.unoCallRequired) {
          startUnoCallTimer();
          setUnoCallRequired(true);
        }
        if (data.playedCard?.actions?.includes('wild')) {
          setColorChoice(true);
          setAvailableColors(data.availableColors);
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

  // Ruft die API auf, um den Zug zu beenden und aktualisiert den Zustand des Spiels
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

  // Sendet einen Uno-Ruf an die API, um zu überprüfen, ob der aktuelle Spieler
  // tatsächlich nur noch eine Karte hat, und aktualisiert den Zustand des Spiels.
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

  async function startUnoCallTimer() {
    const timer = setTimeout(async () => {
      setUnoCallRequired(false);
      setUnoCallTimer(null);
      callUno();
    }, 10000);
    setUnoCallRequired(true);
    setUnoCallTimer(timer);
  }

  async function chooseColor(colorId) {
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
      setColorChoice(false);
      setAvailableColors([]);
    } catch (error) {
      setErrorMessage('Fehler beim Auswählen der Farbe: ' + error.message);
    } finally {
      setIsLoading(false);
    }
  }
  // Handler-Funktionen für die verschiedenen Aktionen

  function drawCardHandler(playerId) {
    console.log('karte gezogen');
    drawCard(playerId);
  }

  function playCardHandler(cardId) {
    console.log('karte gespielt');
    playCard(cardId);
  }

  function advanceTurnHandler() {
    console.log('skip geklickt');
    advanceTurn();
  }

  function callUnoHandler() {
    callUno();
  }

  function chooseColorHandler(colorId) {
    chooseColor(colorId);
  }

  const activePlayer =
    players.length > 0
      ? {
          id: players[0].id,
          name: players[0].name,
          cards: hands[1],
        }
      : { id: 0, name: '', cards: [] };

  const positionsByCount = {
    2: ['top'],
    3: ['left', 'right'],
    4: ['left', 'top', 'right'],
  };

  const usedPositions = positionsByCount[players.length] || [];

  const otherPlayers = players.slice(1).map((player, index) => ({
    id: player?.id || 0,
    name: player?.name || '',
    cards: hands[player?.id] || [],
    position: usedPositions[index],
  }));

  return (
    <div>
      <img
        src="/images/backgrounds/BG_light.png"
        alt="Background"
        className="w-full h-full object-cover"
      />
      {/* Andere Spieler */}
      {otherPlayers.map((player) => (
        <div
          key={player.name}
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
      {/* Unterer Spieler */}
      <div className="absolute bottom-0 left-1/2 -translate-x-1/2">
        <ActivePlayer
          cards={activePlayer.cards}
          playCardHandler={playCardHandler}
          isCurrentPlayer={activePlayer.id === currentPlayer?.id}
        />
        <PlayerBadge name={activePlayer.name} position="bottom" />
      </div>
      {/* Kartenstapel */}
      <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
        <Deck
          topCardStack={topCardStack}
          topCard={topCard}
          drawCardHandler={
            activePlayer?.id === currentPlayer?.id
              ? () => drawCardHandler(currentPlayer?.id)
              : null
          }
        />
      </div>
      {/* Menüleiste */}
      <div>
        <Navbar />
      </div>
      {/* Pfeile der Spielrichtung */}
      <div>
        <Arrows direction={direction} />
      </div>

      <ActionButton
        className="absolute bottom-[40px] right-[340px]"
        disabled={isLoading}
        onClick={advanceTurnHandler}
        opacityLevel={hasDrawnCard ? 'opacity-100' : 'opacity-25'}
      >
        <img
          src="/images/icons/end_turn.svg"
          alt="End Turn"
          className=" scale-75"
        />
      </ActionButton>

      {unoCallRequired && (
        <ActionButton
          className="absolute bottom-[100px] right-[270px]"
          onClick={callUnoHandler}
          disabled={isLoading}
        >
          <img
            src="/images/icons/call_uno.svg"
            alt="Call Uno"
            className="scale-[0.6]"
          />
        </ActionButton>
      )}
    </div>
  );
}
