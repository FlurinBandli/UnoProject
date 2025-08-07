import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import GameBoard from './Components/Gameboard';
import '../css/app.css';

createRoot(document.getElementById('gameboard')).render(
  <StrictMode>
    <div className="relative h-screen w-screen overflow-hidden">
      <GameBoard />
    </div>
  </StrictMode>
);
