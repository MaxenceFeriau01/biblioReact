import React, { useState } from 'react';
import './BookCard.css';

const BookCard = ({ book }) => {
    const [showBackCover, setShowBackCover] = useState(false);

    const handleFlip = () => {
        setShowBackCover(!showBackCover);
    };

   
    const getAuthorName = () => {
        if (typeof book.author === 'string') {
            return book.author;
        }
        if (book.author && book.author.firstName && book.author.lastName) {
            return `${book.author.firstName} ${book.author.lastName}`;
        }
        return 'Auteur inconnu';
    };

    const getBookImage = () => {
        return book.image || book.coverImage || '/default-book-cover.jpg';
    };

    return (
        <div className="book-card">
            <div className={`book-content ${showBackCover ? 'flipped' : ''}`}>
                <div className="book-front">
                    <img
                        src={getBookImage()}
                        alt={`Couverture de ${book.title}`}
                        className="book-image"
                    />
                    <div className="book-info">
                        <h3 className="book-title">{book.title}</h3>
                        <p className="book-author">par {getAuthorName()}</p>
                        <div className="book-details">
                            {book.genre && <span className="book-genre">{book.genre}</span>}
                            <span className="book-pages">{book.pages} pages</span>
                            {book.publicationYear && <span className="book-year">{book.publicationYear}</span>}
                        </div>
                        <button
                            className="flip-button"
                            onClick={handleFlip}
                        >
                            Voir le résumé
                        </button>
                    </div>
                </div>
                <div className="book-back">
                    <div className="back-cover-content">
                        <h3>{book.title}</h3>
                        <p className="back-cover-text">{book.description || book.backCover}</p>
                        <div className="book-meta">
                            <p><strong>Auteur :</strong> {getAuthorName()}</p>
                            {book.genre && <p><strong>Genre :</strong> {book.genre}</p>}
                            <p><strong>Pages :</strong> {book.pages}</p>
                            {book.publicationYear && <p><strong>Année :</strong> {book.publicationYear}</p>}
                        </div>
                        <button
                            className="flip-button secondary"
                            onClick={handleFlip}
                        >
                            Retour à la couverture
                        </button>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default BookCard;