import "../css/rule.css";
import { StrictMode } from "react";
import { createRoot } from "react-dom/client";
import HouseRules from "./Components/RulesPage";
//LoadHouseRules
createRoot(document.getElementById("houseRules")).render(
    <StrictMode>
        <HouseRules />
    </StrictMode>
);
