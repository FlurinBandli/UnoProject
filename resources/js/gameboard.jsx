import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import GameBoard from './Components/gameboard';

createRoot(document.getElementById('gameboard')).render(
  <StrictMode>
    <GameBoard />
  </StrictMode>
);
