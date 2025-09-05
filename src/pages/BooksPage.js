import React, { useState, useMemo, useEffect } from 'react';
import BookCard from '../components/cards/BookCard';
import BookForm from './BookForm';
import { bookService, authorService } from '../services/api';
import './BooksPage.css';

const BooksPage = () => {
    const [books, setBooks] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [searchTerm, setSearchTerm] = useState('');
    const [selectedGenre, setSelectedGenre] = useState('');
    const [showForm, setShowForm] = useState(false);
    const [editingBook, setEditingBook] = useState(null);

    useEffect(() => {
        loadBooks();
    }, []);

    const handleBookSaved = (savedBook) => {
        if (editingBook) {
            setBooks(books.map(book => 
                book.id === savedBook.id ? {
                    ...savedBook,
                    author: savedBook.author,
                    authorName: `${savedBook.author.firstName} ${savedBook.author.lastName}`
                } : book
            ));
        } else {
            setBooks([...books, {
                ...savedBook,
                author: savedBook.author,
                authorName: `${savedBook.author.firstName} ${savedBook.author.lastName}`
            }]);
        }
        setShowForm(false);
        setEditingBook(null);
    };

    const handleEditBook = (book) => {
        setEditingBook(book);
        setShowForm(true);
    };

    const handleDeleteBook = async (bookId) => {
        if (window.confirm('Êtes-vous sûr de vouloir supprimer ce livre ?')) {
            try {
                await bookService.delete(bookId);
                setBooks(books.filter(book => book.id !== bookId));
            } catch (error) {
                console.error('Erreur lors de la suppression:', error);
                alert('Erreur lors de la suppression du livre');
            }
        }
    };

    const handleCancelForm = () => {
        setShowForm(false);
        setEditingBook(null);
    };

    const loadBooks = async () => {
        try {
            setLoading(true);
            const booksData = await bookService.getAll();
            
            const enrichedBooks = await Promise.all(
                booksData.map(async (book) => {
                    if (typeof book.author === 'string' && book.author.startsWith('/api/authors/')) {
                        const authorId = book.author.split('/').pop();
                        try {
                            const authorData = await authorService.getById(authorId);
                            return { 
                                ...book, 
                                author: authorData,
                                authorName: `${authorData.firstName} ${authorData.lastName}`
                            };
                        } catch (error) {
                            console.warn(`Impossible de charger l'auteur ${authorId}`);
                            return { ...book, authorName: 'Auteur inconnu' };
                        }
                    }
                    return book;
                })
            );
            
            setBooks(enrichedBooks);
            setError(null);
        } catch (error) {
            setError('Erreur lors du chargement des livres');
            console.error('Erreur:', error);
        } finally {
            setLoading(false);
        }
    };

    const genres = useMemo(() => {
        const uniqueGenres = [...new Set(books.map(book => book.genre).filter(Boolean))];
        return uniqueGenres.sort();
    }, [books]);

    const filteredBooks = useMemo(() => {
        return books.filter(book => {
            const matchesSearch =
                book.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
                (book.authorName && book.authorName.toLowerCase().includes(searchTerm.toLowerCase()));
            const matchesGenre = selectedGenre === '' || book.genre === selectedGenre;
            return matchesSearch && matchesGenre;
        });
    }, [books, searchTerm, selectedGenre]);

    const handleSearchChange = (e) => {
        setSearchTerm(e.target.value);
    };

    const handleGenreChange = (e) => {
        setSelectedGenre(e.target.value);
    };

    if (loading) {
        return (
            <div className="books-page">
                <div className="loading">
                    <p>Chargement des livres...</p>
                </div>
            </div>
        );
    }

    if (showForm) {
        return (
            <div className="books-page">
                <BookForm 
                    bookId={editingBook?.id || null}
                    onSave={handleBookSaved}
                    onCancel={handleCancelForm}
                />
            </div>
        );
    }

    if (error) {
        return (
            <div className="books-page">
                <div className="error">
                    <p>{error}</p>
                    <button onClick={loadBooks} className="retry-button">
                        Réessayer
                    </button>
                </div>
            </div>
        );
    }

    return (
        <div className="books-page">
            <div className="page-header">
                <div className="header-content">
                    <div className="header-text">
                        <h1>Notre Collection de Livres</h1>
                        <p>Découvrez {books.length} livres exceptionnels de notre bibliothèque</p>
                    </div>
                    <button 
                        className="btn btn-primary add-book-btn"
                        onClick={() => setShowForm(true)}
                    >
                        Ajouter un livre
                    </button>
                </div>
            </div>

            <div className="filters-section">
                <div className="search-container">
                    <input
                        type="text"
                        placeholder="Rechercher par titre ou auteur..."
                        value={searchTerm}
                        onChange={handleSearchChange}
                        className="search-input"
                    />
                </div>
                <div className="filter-container">
                    <select
                        value={selectedGenre}
                        onChange={handleGenreChange}
                        className="genre-filter"
                    >
                        <option value="">Tous les genres</option>
                        {genres.map(genre => (
                            <option key={genre} value={genre}>
                                {genre}
                            </option>
                        ))}
                    </select>
                </div>
            </div>

            <div className="results-info">
                <p>
                    {filteredBooks.length === books.length
                        ? `${books.length} livres affichés`
                        : `${filteredBooks.length} livre(s) trouvé(s) sur ${books.length}`
                    }
                </p>
            </div>

            <div className="books-grid">
                {filteredBooks.length > 0 ? (
                    filteredBooks.map(book => (
                        <div key={book.id} className="book-item">
                            <BookCard book={book} />
                            <div className="book-actions">
                                <button 
                                    className="btn btn-secondary"
                                    onClick={() => handleEditBook(book)}
                                >
                                    Modifier
                                </button>
                                <button 
                                    className="btn btn-danger"
                                    onClick={() => handleDeleteBook(book.id)}
                                >
                                    Supprimer
                                </button>
                            </div>
                        </div>
                    ))
                ) : (
                    <div className="no-results">
                        <p>Aucun livre ne correspond à vos critères de recherche.</p>
                        <button
                            onClick={() => {
                                setSearchTerm('');
                                setSelectedGenre('');
                            }}
                            className="reset-filters"
                        >
                            Réinitialiser les filtres
                        </button>
                    </div>
                )}
            </div>
        </div>
    );
};

export default BooksPage;