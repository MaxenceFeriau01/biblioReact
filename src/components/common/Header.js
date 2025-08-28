import React from 'react';
import { Link } from 'react-router-dom';
import SearchBar from './SearchBar';
import LoadingSpinner from './LoadingSpinner';
import './Header.css';

const Header = ({
    searchValue = '',
    onSearchChange = () => {},
    searchPlaceholder = "Rechercher...",
    isLoading = false,
    showSearch = true
}) => {
    console.log('Header props:', { 
        searchValue, 
        onSearchChange: typeof onSearchChange, 
        showSearch 
    });

    return (
        <header className="header">
            <nav className="navbar">
                <div className="nav-brand">
                    <Link to="/" className="brand-link">
                        <h1 className="brand-title">📚 BiblioReact</h1>
                    </Link>
                </div>
                <div className="nav-center">
                    {showSearch && (
                        <SearchBar
                            value={searchValue}
                            onChange={onSearchChange}
                            placeholder={searchPlaceholder}
                        />
                    )}
                </div>
                <div className="nav-links">
                    <Link to="/" className="nav-link">
                        Accueil
                    </Link>
                    <Link to="/editeurs">Éditeurs</Link>
                    <Link to="/books" className="nav-link">
                        Livres
                    </Link>
                    <Link to="/authors" className="nav-link">
                        Auteurs
                    </Link>
                </div>
            </nav>
            {isLoading && (
                <div className="header-loading">
                    <LoadingSpinner message="Chargement..." />
                </div>
            )}
        </header>
    );
};

export default Header;