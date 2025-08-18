import { set } from 'lodash';
import { useState, useEffect } from 'react';

export default function HouseRules() {
  const [rules, setRules] = useState([]);
  const [searchTerm, setSearchTerm] = useState('');
  const [markedSearch, setMarkedSearch] = useState(false);
  const [searchResultsText, setSearchResultsText] = useState('test');
  const [searchResults, setSearchResults] = useState(0);

  useEffect(() => {
    async function fetchHouseRules() {
      const response = await fetch('/api/house-rules');
      const data = await response.json();
      setRules(data);
    }
    fetchHouseRules();
  }, []);

  const handleSearch = (e) => {
    setSearchTerm(e.target.value);
    // setSearchResults(prevResults => prevResults + (parts.length - 1) / 2);
    // handleSearchResults();
  };

  const handleFilter = () => {
    setMarkedSearch(true);
  };

  const disableFilter = () => {
    setMarkedSearch(false);
  };

  // const handleSearchResults = () => {
  //     setSearchResultsText(searchResults);
  // };

  function highlightSearch(text, searchTerm) {
    if (!searchTerm || searchTerm.trim() === '') return text;

    const regex = new RegExp(`(${searchTerm})`, 'gi');
    const parts = text.split(regex);
    // console.log(searchResults);

    const highlightedParts = parts.map((part, i) =>
      part.toLowerCase() === searchTerm.toLowerCase() ? (
        <mark
          id={`searchresult-${(i + 1) / 2}`}
          className="marked-text"
          key={i}
        >
          {part}
        </mark>
      ) : (
        part
      )
    );
    return highlightedParts;
  }

  const filteredRules = rules.filter(
    (rule) =>
      rule.name_de.toLowerCase().includes(searchTerm.toLowerCase()) ||
      rule.description_de.toLowerCase().includes(searchTerm.toLowerCase())
  );
  if (markedSearch == false) {
    return (
      <div className="house-rules">
        <div className="search-bar">
          <input
            type="text"
            placeholder="Suchen...."
            className="search-input"
            value={searchTerm}
            onChange={handleSearch}
          />
          <button className="search-button" onClick={handleFilter}>
            <img
              className="magnifier"
              src="./images/magnifier.svg"
              alt="Search"
            />
          </button>
        </div>
        <h1 className="house-rules-title">House Rules</h1>
        <ul>
          {rules.length > 0 ? (
            rules.map((rule) => {
              const result1 = highlightSearch(rule.name_de, searchTerm);
              const result2 = highlightSearch(rule.description_de, searchTerm);
              return (
                <div className="rule-grid" key={rule.id}>
                  <div className="card">
                    <p className="rule-name">{result1}</p>
                  </div>
                  <p className="rule-description" key={rule.id}>
                    {result2}
                  </p>
                </div>
              );
            })
          ) : (
            <h2 className="no-results">No rules found.</h2>
          )}
        </ul>
      </div>
    );
  } else {
      return (
          <div className="house-rules">
              <div className="search-bar">
                  <input type="text" placeholder="Suchen...." className="search-input" value={searchTerm} onChange={handleSearch}></input>
                  <button className="return-button" onClick={disableFilter}><span className="material-symbols-outlined">close</span></button>
              </div>
              <h1 className="house-rules-title">House Rules</h1>
              <ul>
                  {filteredRules.length > 0 ? (
                    filteredRules.map((rule) => (
                      <div className="rule-grid" key={rule.id}>
                        <div className="card">
                          <p className="rule-name">
                            {highlightSearch(rule.name_de, searchTerm)}
                          </p>
                        </div>
                        <p className="rule-description" key={rule.id}>
                          {highlightSearch(rule.description_de, searchTerm)}
                        </p>
                      </div>
                    ))
                  ) : (
                      <h2 className="no-results">No rules found.</h2>
                  )}
              </ul>
          </div>
      );
  }
}
