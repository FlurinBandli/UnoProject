import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import ActionSimulator from './Components/ActionSimulator.jsx';

createRoot(document.getElementById('actionSimulator')).render(
  <StrictMode>
    <ActionSimulator />
  </StrictMode>
);
