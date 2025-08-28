import React from 'react';
import './AuthorCard.css';

const AuthorCard = ({ author }) => {
    const getDisplayAge = (age) => {
        return age > 100 ? `${age} ans (décédé)` : `${age} ans`;
    };

    const getAuthorPhoto = () => {
        return author.photo || '/default-author.jpg';
    };

    const getBookCount = () => {
        if (author.book && Array.isArray(author.book)) {
            return author.book.length;
        }
        return 0;
    };

    return (
        <div className="author-card">
            <div className="author-photo">
                <img
                    src={getAuthorPhoto()}
                    alt={`${author.firstName} ${author.lastName}`}
                />
            </div>
            <div className="author-info">
                <h3 className="author-name">
                    {author.firstName} {author.lastName}
                </h3>
                <div className="author-details">
                    <p className="author-country">
                        <span className="icon">🌍</span>
                        {author.country}
                    </p>
                    {author.age && (
                        <p className="author-age">
                            <span className="icon">⏰</span>
                            {getDisplayAge(author.age)}
                        </p>
                    )}
                    <p className="author-books">
                        <span className="icon">📚</span>
                        {getBookCount()} livre(s)
                    </p>
                </div>
                {author.biography ? (
                    <p className="author-biography">{author.biography}</p>
                ) : (
                    <p className="author-biography">
                        Découvrez les œuvres de {author.firstName} {author.lastName}
                    </p>
                )}
            </div>
        </div>
    );
};

export default AuthorCard;