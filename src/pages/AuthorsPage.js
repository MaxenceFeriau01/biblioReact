import React, { useState, useEffect, useMemo } from 'react';
import AuthorCard from '../components/cards/AuthorCard';
import { authorService, bookService } from '../services/api';
import './AuthorsPage.css';

const AuthorsPage = () => {
  const [authors, setAuthors] = useState([]);
  const [books, setBooks] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [sortBy, setSortBy] = useState('lastName');
  const [filterByCountry, setFilterByCountry] = useState('');

  
  useEffect(() => {
    const fetchData = async () => {
      try {
        setLoading(true);
        const [authorsData, booksData] = await Promise.all([
          authorService.getAll(),
          bookService.getAll()
        ]);
        
        console.log('Réponse brute auteurs:', authorsData);
        console.log('Réponse brute livres:', booksData);
        
        
        const authorsArray = Array.isArray(authorsData) ? authorsData : [];
        const booksArray = Array.isArray(booksData) ? booksData : [];
        
        console.log('Auteurs traités:', authorsArray);
        console.log('Livres traités:', booksArray);
        
        setAuthors(authorsArray);
        setBooks(booksArray);
        setError(null);
      } catch (err) {
        console.error('Erreur lors du chargement:', err);
        setError(err.message);
      } finally {
        setLoading(false);
      }
    };

    fetchData();
  }, []);

  const countries = useMemo(() => {
    const uniqueCountries = [...new Set(authors.map(author => author.country))];
    return uniqueCountries.sort();
  }, [authors]);

  const getBookCountByAuthor = (authorId) => {
    return books.filter(book => {
      if (typeof book.author === 'object' && book.author.id) {
        return book.author.id === authorId;
      }
      if (typeof book.author === 'string') {
        return book.author.includes(`/authors/${authorId}`);
      }
      return false;
    }).length;
  };

  const sortedAndFilteredAuthors = useMemo(() => {
    let result = [...authors];

    if (filterByCountry) {
      result = result.filter(author => author.country === filterByCountry);
    }

    result.sort((a, b) => {
      switch (sortBy) {
        case 'firstName':
          return a.firstName.localeCompare(b.firstName);
        case 'lastName':
          return a.lastName.localeCompare(b.lastName);
        case 'country':
          return a.country.localeCompare(b.country);
        case 'age':
          return (a.age || 0) - (b.age || 0);
        default:
          return a.lastName.localeCompare(b.lastName);
      }
    });

    return result;
  }, [authors, sortBy, filterByCountry]);

  if (loading) {
    return (
      <div className="authors-page">
        <div className="loading">
          <p>Chargement des auteurs...</p>
        </div>
      </div>
    );
  }

  if (error) {
    return (
      <div className="authors-page">
        <div className="error">
          <p>Erreur lors du chargement des auteurs: {error}</p>
          <button onClick={() => window.location.reload()}>
            Réessayer
          </button>
        </div>
      </div>
    );
  }

  return (
    <div className="authors-page">
      <div className="page-header">
        <h1>Nos Auteurs</h1>
        <p>Découvrez les {authors.length} auteurs de notre collection</p>
      </div>

      <div className="controls-section">
        <div className="sort-container">
          <label htmlFor="sort-select">Trier par :</label>
          <select
            id="sort-select"
            value={sortBy}
            onChange={(e) => setSortBy(e.target.value)}
            className="sort-select"
          >
            <option value="lastName">Nom de famille</option>
            <option value="firstName">Prénom</option>
            <option value="country">Pays</option>
            <option value="age">Âge</option>
          </select>
        </div>

        <div className="filter-container">
          <label htmlFor="country-filter">Filtrer par pays :</label>
          <select
            id="country-filter"
            value={filterByCountry}
            onChange={(e) => setFilterByCountry(e.target.value)}
            className="country-filter"
          >
            <option value="">Tous les pays</option>
            {countries.map(country => (
              <option key={country} value={country}>
                {country}
              </option>
            ))}
          </select>
        </div>
      </div>

      <div className="authors-stats">
        <div className="stat">
          <span className="stat-number">{sortedAndFilteredAuthors.length}</span>
          <span className="stat-label">auteur(s) affiché(s)</span>
        </div>
        <div className="stat">
          <span className="stat-number">{countries.length}</span>
          <span className="stat-label">pays représentés</span>
        </div>
      </div>

      <div className="authors-grid">
        {sortedAndFilteredAuthors.map(author => {
          const bookCount = getBookCountByAuthor(author.id);
          
          return (
            <div key={author.id} className="author-card-container">
              <AuthorCard author={author} />
              <div className="author-book-count">
                {bookCount > 0 && (
                  <p className="book-count-info">
                    📖 {bookCount} livre(s) dans notre collection
                  </p>
                )}
              </div>
            </div>
          );
        })}
      </div>

      {sortedAndFilteredAuthors.length === 0 && (
        <div className="no-results">
          <p>Aucun auteur ne correspond à vos critères.</p>
          <button 
            onClick={() => setFilterByCountry('')}
            className="reset-filters"
          >
            Réinitialiser le filtre
          </button>
        </div>
      )}
    </div>
  );
};

export default AuthorsPage;