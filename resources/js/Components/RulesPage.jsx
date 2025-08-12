import { useState, useEffect } from "react";

export default function HouseRules() {
    const [rules, setRules] = useState([]);
    async function fetchHouseRules() {
        const response = await fetch("/api/house-rules");
        const data = await response.json();
        console.log(typeof data, data[0]);
        return data;
    }
    useEffect(() => {
        fetchHouseRules().then((data) => setRules(data));
    }, []);

    return (
        <div className="house-rules">
            <div className="search-bar">
                <input type="text" placeholder="Suchen...." className="search-input"></input>
                <button className="search-button"><img className="magnifier" src="./images/magnifier.svg" alt="Search" /></button>
            </div>
            <h1 className="house-rules-title">House Rules</h1>
            <ul>
                {rules.length > 0 ? (
                    rules.map((rule) => <div className="rule-grid" key={rule.id}><div className="card"><p className="rule-name">{rule.name_de}</p></div><p className="rule-description" key={rule.id}>{rule.description_de}</p></div>)
                ) : (
                    <li>No house rules found.</li>
                )}
            </ul>
        </div>
    );
}
