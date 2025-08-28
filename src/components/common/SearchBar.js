import React from 'react';
import './SearchBar.css';

const SearchBar = ({ value = '', onChange = () => {}, placeholder = "Rechercher..." }) => {
    console.log('SearchBar props:', { value, onChange: typeof onChange, placeholder });
    
    const handleInputChange = (e) => {
        console.log('onChange fired:', e.target.value);
        if (onChange && typeof onChange === 'function') {
            onChange(e.target.value);
        }
    };

    const clearSearch = () => {
        if (onChange && typeof onChange === 'function') {
            onChange('');
        }
    };

    return (
        <div className="search-bar">
            <div className="search-input-container">
                <input
                    type="text"
                    value={value}
                    onChange={handleInputChange}
                    onFocus={() => console.log('Input focused')}
                    onKeyDown={() => console.log('Key pressed')}
                    placeholder={placeholder}
                    className="search-input"
                />
                {value && (
                    <button
                        onClick={clearSearch}
                        className="clear-search-btn"
                        type="button"
                        aria-label="Effacer la recherche"
                    >
                        ✕
                    </button>
                )}
            </div>
        </div>
    );
};

export default SearchBar;