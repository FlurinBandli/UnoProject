import { useState, useEffect } from 'react';
function ActionButton({
  children,
  disabled = false,
  onClickHandler = () => {},
  buttonType = 'primary',
}) {
  return (
    <button
      className={`${
        buttonType === 'secondary' ? 'bg-green-600' : 'bg-blue-600'
      } text-white px-4 py-2 rounded mr-2`}
      disabled={disabled}
      onClick={onClickHandler}
    >
      {children}
    </button>
  );
}
export default function ActionSimulator() {
  const [isLoading, setIsLoading] = useState(false);
  const [currentPlayer, setCurrentPlayer] = useState(null);
  const [hand, setHand] = useState([]);
  const [direction, setDirection] = useState('Uhrzeigersinn');
  const [topCard, setTopCard] = useState(null);
  const [players, setPlayers] = useState([]);
  async function getGameState() {
    setIsLoading(true);
    try {
      const response = await fetch('/api/game/state');
      if (!response.ok) {
        throw new Error('Network response was not ok');
      }
      const data = await response.json();
      setCurrentPlayer(data.currentPlayer);
      setHand(data.hand);
      setDirection(data.direction);
      setTopCard(data.topCard);
      setPlayers(data.players);
      console.log(data);
    } catch (error) {
      console.error('Error fetching game state:', error);
    } finally {
      setIsLoading(false);
    }
  }
  function startButtonHandler() {
    getGameState();
  }
  useEffect(() => {
    getGameState();
  }, []);
  function drawCardHandler() {}
  return (
    <div className="max-w-3xl mx-auto bg-white p-6 rounded shadow">
      <h2 className="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-4">
        React Version des Simulators
      </h2>
      <ActionButton disabled={isLoading} onClickHandler={startButtonHandler}>
        Spiel starten!
      </ActionButton>

      <ActionButton onClickHandler={drawCardHandler} buttonType="secondary">
        Karte ziehen
      </ActionButton>
      <p className="font-bold text-gray-700 dark:text-gray-300 mt-3">
        Aktueller Spieler:{' '}
        <span className="text-black-700">{currentPlayer?.name}</span>
      </p>
      <p className="font-bold text-gray-700 dark:text-gray-300 mt-3">
        Richtung:
        <span className="text-black-700">{direction}</span>
      </p>
      <p className="font-bold text-gray-700 dark:text-gray-300 mt-3">
        Oberste Karte:
      </p>
      <p className="font-bold text-gray-700 dark:text-gray-300 mt-3">
        Spieler:
      </p>
      <div className="font-bold text-gray-700 dark:text-gray-300 mt-3 mb-3">
        <p>Handkarten des aktuellen Spielers: </p>
        {hand.length && (
          <ul>
            {hand.map((h) => (
              <li key={h.id}>{`Karte #${h.id} Farbe ${
                h.color_id
              }, Aktion: ${h.actions.join(', ')}`}</li>
            ))}
          </ul>
        )}
      </div>
    </div>
  );
}
