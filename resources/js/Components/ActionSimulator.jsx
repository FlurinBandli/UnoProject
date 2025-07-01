import { set } from 'lodash';
import { useState } from 'react';
function ActionButton({
  children,
  disabled = false,
  onClickHandler = () => {},
  buttonType = 'primary',
  size = 'medium',
}) {
  let backgroundColor = '';
  if (buttonType === 'secondary') {
    backgroundColor = 'bg-green-600';
  } else if (buttonType === 'tertiary') {
    backgroundColor = 'bg-red-600';
  } else if (buttonType === 'quaternary') {
    backgroundColor = 'bg-yellow-600';
  } else {
    backgroundColor = 'bg-blue-600';
  }
  return (
    <button
      className={`${backgroundColor} ${
        size === 'small' ? 'px-2 py-1 ml-2 mb-1' : 'px-4 py-2'
      } text-white rounded mr-2`}
      disabled={disabled}
      onClick={onClickHandler}
    >
      {children}
    </button>
  );
}
export default function ActionSimulator() {
  const [errorMessage, setErrorMessage] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const [currentPlayer, setCurrentPlayer] = useState(null);
  const [hands, setHands] = useState([]);
  const [direction, setDirection] = useState(true);
  const [topCard, setTopCard] = useState(null);
  const [players, setPlayers] = useState([]);
  const [updateMessage, setUpdateMessage] = useState('');
  const [gameSessionId, setGameSessionId] = useState(null);
  const [hasDrawnCard, setHasDrawnCard] = useState(false);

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

      if (!data.error) {
        setHands((prev) => ({
          ...prev,
          [currentPlayer.id]: [...prev[currentPlayer.id], data.drawnCard],
        }));
        setCurrentPlayer(data.currentPlayer);
        setUpdateMessage('Karte erfolgreich gezogen');
        setErrorMessage('');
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
      if (!data.error) {
        setUpdateMessage('Karte erfolgreich gespielt');
        setTopCard(data.newTopCard);
        setCurrentPlayer(data.currentPlayer);
        setHands((prev) => ({
          ...prev,
          [currentPlayer.id]: prev[currentPlayer.id].filter(
            (c) => c.id !== data.playedCard.id
          ),
        }));
      } else {
        setErrorMessage('Fehler beim Spielen der Karte: ' + data.error);
      }
    } catch (error) {
      setErrorMessage('Fehler beim Spielen der Karte: ' + error.message);
      setUpdateMessage('');
    } finally {
      setIsLoading(false);
    }
  }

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
      const data = await response.json();

      if (!response.ok) {
        const errorData = await response.json();
        throw new Error(
          errorData.error || 'Unbekannter Fehler beim Beenden des Zuges'
        );
      }

      if (!data.error) {
        setUpdateMessage('Zug erfolgreich beendet');
        setCurrentPlayer(data.currentPlayer);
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
  function startButtonHandler() {
    startGame();
  }

  function drawCardHandler(playerId) {
    drawCard(playerId);
  }

  function playCardHandler(cardId) {
    playCard(cardId);
  }

  function advanceTurnHandler() {
    advanceTurn();
  }

  const textHeader = 'font-bold text-gray-700 dark:text-gray-300 mt-3 mb-3';
  const textSubtitle = 'font-semibold text-gray-700 dark:text-gray-300 mb-3';
  const textBody = 'font-normal text-gray-700 dark:text-gray-300 mb-3';

  return (
    <div className="max-w-3xl mx-auto bg-white p-6 rounded shadow">
      <h2 className="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">
        React Version des Simulators
      </h2>

      <ActionButton disabled={isLoading} onClickHandler={startButtonHandler}>
        Spiel starten!
      </ActionButton>

      {errorMessage.length > 0 && (
        <p className="text-red-500 mb-4">{errorMessage}</p>
      )}

      {updateMessage && (
        <p className="text-red-500 mb-3 mt-3">{updateMessage}</p>
      )}
      <p className={textHeader}>
        Aktueller Spieler:{' '}
        <span className={textBody}>{currentPlayer?.name} </span>
      </p>
      <p className={textHeader}>
        Richtung:{' '}
        <span className={textBody}>
          {direction ? 'Uhrzeigersinn' : 'Gegenuhrzeigersinn'}
        </span>
      </p>
      <p className={textHeader}>
        Oberste Karte:{' '}
        <span className={textBody}>
          {'Karte #'} {topCard?.id} {', Farbe: '}
          {topCard?.color_id}
          {', Aktionen: '} {topCard?.actions.join(', ')}
        </span>
      </p>
      <div className={textBody}>
        <p className={textSubtitle}>Spieler: </p>
        {players.length > 0 && (
          <ul>
            {players.map((p) => (
              <li className="mt-2" key={p.id}>
                {' '}
                {`${p.name} (ID: ${p.id})`}{' '}
                {
                  <ActionButton
                    buttonType="secondary"
                    onClickHandler={() => drawCardHandler(p.id)}
                    disabled={isLoading}
                  >
                    Karte ziehen
                  </ActionButton>
                }
              </li>
            ))}
          </ul>
        )}
      </div>
      <div className={textBody}>
        <p className={textSubtitle}>Handkarten von {currentPlayer?.name}: </p>
        {hands[currentPlayer?.id]?.length && (
          <ul>
            {hands[currentPlayer?.id].map((h) => (
              <li key={h.id}>
                {`Karte #${h.id} , Farbe: ${
                  h.color_id
                }, Aktionen: ${h.actions.join(', ')}`}
                <ActionButton
                  onClickHandler={() => playCardHandler(h.id)}
                  buttonType="tertiary"
                  disabled={isLoading}
                  size="small"
                >
                  Spielen
                </ActionButton>
              </li>
            ))}
          </ul>
        )}

        <ActionButton
          onClickHandler={advanceTurnHandler}
          buttonType="quaternary"
          disabled={isLoading}
        >
          Zug beenden
        </ActionButton>
      </div>
    </div>
  );
}
