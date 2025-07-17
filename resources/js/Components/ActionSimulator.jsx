import { has, set } from 'lodash';
import { useState } from 'react';
function ActionButton({
  children,
  disabled = false,
  onClickHandler = () => {},
  buttonType = 'primary',
  size = 'medium',
  opacityLevel = '',
}) {
  // Hintergrundfarbe basierend auf dem Button-Typ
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
  // Wenn der Button nicht geklickt werden kann, wird die Opacity angepasst
  return (
    <button
      className={`${backgroundColor} ${
        size === 'small' ? 'px-2 py-1 ml-2 mb-1' : 'px-4 py-2'
      } text-white rounded mr-2 ${opacityLevel}`}
      disabled={disabled}
      onClick={onClickHandler}
    >
      {children}
    </button>
  );
}

// useStates um den Zustand des Spiels zu verwalten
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
  const [unoCallRequired, setUnoCallRequired] = useState(false);
  const [unoCallTimer, setUnoCallTimer] = useState(null);
  const [colorChoice, setColorChoice] = useState(null);
  const [availableColors, setAvailableColors] = useState([]);
  const [ranking, setRanking] = useState([]);

  // Startet das Spiel, indem es die API aufruft und den Spielstatus aktualisiert
  // und die Spieler, Karten und andere relevante Informationen setzt.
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

  function callUnoHandler() {
    callUno();
  }

  function chooseColorHandler(colorId) {
    chooseColor(colorId);
  }

  // Stile für die Textabschnitte
  const textHeader = 'font-bold text-gray-700 dark:text-gray-300 mt-3 mb-3';
  const textSubtitle = 'font-semibold text-gray-700 dark:text-gray-300 mb-3';
  const textBody = 'font-normal text-gray-700 dark:text-gray-300 mb-3';

  // Anzeige der aktuellen Spielinformationen
  return (
    <div className="max-w-3xl mx-auto bg-white p-6 rounded shadow">
      <h2 className="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">
        React Version des Simulators
      </h2>

      {/* Button zum Starten des Spiels */}
      <ActionButton disabled={isLoading} onClickHandler={startButtonHandler}>
        Spiel starten!
      </ActionButton>
      {colorChoice && (
        <div className="mt-4">
          <p className={textHeader}>Wähle eine Farbe:</p>
          {availableColors.map((color) => (
            <ActionButton
              key={color.id}
              onClickHandler={() => chooseColorHandler(color.id)}
              disabled={isLoading}
            >
              {color.id}
            </ActionButton>
          ))}
        </div>
      )}
      {/* Anzeige von Fehlermeldungen und Statusaktualisierungen */}
      {errorMessage.length > 0 && (
        <p className="text-red-500 mb-4">{errorMessage}</p>
      )}

      {updateMessage && (
        <p className="text-red-500 mb-3 mt-3">{updateMessage}</p>
      )}
      {/* Anzeige der Rangliste, wenn sie vorhanden ist */}
      {ranking.length > 0 && (
        <div className="ranking">
          <h3>🏆 Endstand:</h3>
          <ol>
            {ranking.map((name, index) => (
              <li key={index}>
                {index + 1}. {name}
              </li>
            ))}
          </ol>
        </div>
      )}

      {/* Anzeige der aktuellen Spielinformationen */}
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
                    opacityLevel={hasDrawnCard ? 'opacity-25' : 'opacity-100'}
                  >
                    Karte ziehen
                  </ActionButton>
                }
              </li>
            ))}
          </ul>
        )}
      </div>

      {/* Anzeige der Handkarten des aktuellen Spielers */}
      <div className={textBody}>
        <p className={textSubtitle}>Handkarten von {currentPlayer?.name}: </p>
        {hands[currentPlayer?.id]?.length && (
          <ul>
            {hands[currentPlayer?.id]
              ?.toSorted((a, b) => a.id - b.id)
              .map((h, i) => (
                <li key={`${h.id}_${i}`}>
                  {`Karte # ${h.id} , Farbe: ${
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

        {/* Button zum Beenden des Zuges */}
        <ActionButton
          onClickHandler={advanceTurnHandler}
          buttonType="quaternary"
          disabled={isLoading}
          opacityLevel={hasDrawnCard ? 'opacity-100' : 'opacity-25'}
        >
          Zug beenden
        </ActionButton>

        {/* Uno Button der gedrückt werden muss, wenn ein Spieler noch eine Karte hat */}
        {unoCallRequired && (
          <ActionButton
            onClickHandler={callUnoHandler}
            buttonType="quaternary"
            disabled={isLoading}
          >
            Uno!
          </ActionButton>
        )}
      </div>
    </div>
  );
}
