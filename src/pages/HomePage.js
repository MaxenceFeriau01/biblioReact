import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import { bookService, authorService, editeurService } from '../services/api';
import './HomePage.css';

const HomePage = () => {
    const [stats, setStats] = useState({
        booksCount: 0,
        authorsCount: 0,
        editeursCount: 0,
        totalPages: 0
    });
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        loadStats();
    }, []);

    const loadStats = async () => {
        try {
            setLoading(true);
            
            // Récupération des données en parallèle
            const [booksData, authorsData, editeursData] = await Promise.all([
                bookService.getAll().catch(() => []),
                authorService.getAll().catch(() => []),
                editeurService.getAll().catch(() => [])
            ]);

            // Calcul des statistiques
            const totalPages = Array.isArray(booksData) 
                ? booksData.reduce((total, book) => total + (book.pages || 0), 0)
                : 0;

            setStats({
                booksCount: Array.isArray(booksData) ? booksData.length : 0,
                authorsCount: Array.isArray(authorsData) ? authorsData.length : 0,
                editeursCount: Array.isArray(editeursData) ? editeursData.length : 0,
                totalPages
            });
        } catch (error) {
            console.error('Erreur lors du chargement des statistiques:', error);
            // On garde les valeurs par défaut à 0
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="home-page">
            <section className="hero-section">
                <div className="hero-content">
                    <h1>Bienvenue dans votre Bibliothèque Numérique</h1>
                    <p className="hero-description">
                        Découvrez notre collection de livres exceptionnels, rencontrez les auteurs
                        qui ont marqué la littérature mondiale et explorez nos maisons d'édition partenaires.
                    </p>
                    <div className="hero-actions">
                        <Link to="/books" className="cta-button primary">
                            Explorer les livres
                        </Link>
                        <Link to="/authors" className="cta-button secondary">
                            Découvrir les auteurs
                        </Link>
                        <Link to="/editeurs" className="cta-button tertiary">
                            Nos éditeurs
                        </Link>
                    </div>
                </div>
            </section>
            
            <section className="stats-section">
                <div className="stats-container">
                    {loading ? (
                        <div className="stats-loading">
                            <div className="loading-spinner"></div>
                            <p>Chargement des statistiques...</p>
                        </div>
                    ) : (
                        <>
                            <div className="stat-item">
                                <div className="stat-number">{stats.booksCount}</div>
                                <div className="stat-label">Livres disponibles</div>
                            </div>
                            <div className="stat-item">
                                <div className="stat-number">{stats.authorsCount}</div>
                                <div className="stat-label">Auteurs référencés</div>
                            </div>
                            <div className="stat-item">
                                <div className="stat-number">{stats.editeursCount}</div>
                                <div className="stat-label">Maisons d'édition</div>
                            </div>
                            <div className="stat-item">
                                <div className="stat-number">{stats.totalPages.toLocaleString()}</div>
                                <div className="stat-label">Pages au total</div>
                            </div>
                        </>
                    )}
                </div>
            </section>
            
            <section className="features-section">
                <h2>Pourquoi choisir notre bibliothèque ?</h2>
                <div className="features-grid">
                    <div className="feature-item">
                        <div className="feature-icon">📚</div>
                        <h3>Collection variée</h3>
                        <p>Des classiques aux nouveautés, découvrez tous les genres littéraires dans notre catalogue soigneusement sélectionné</p>
                    </div>
                    <div className="feature-item">
                        <div className="feature-icon">✍️</div>
                        <h3>Auteurs renommés</h3>
                        <p>Rencontrez les grands noms de la littérature mondiale et découvrez leurs œuvres les plus marquantes</p>
                    </div>
                    <div className="feature-item">
                        <div className="feature-icon">🏢</div>
                        <h3>Éditeurs prestigieux</h3>
                        <p>Explorez les publications des plus grandes maisons d'édition françaises et internationales</p>
                    </div>
                    <div className="feature-item">
                        <div className="feature-icon">🧭</div>
                        <h3>Navigation simple</h3>
                        <p>Trouvez facilement vos prochaines lectures grâce à notre interface intuitive et nos filtres avancés</p>
                    </div>
                </div>
            </section>

            <section className="quick-access-section">
                <h2>Accès rapide</h2>
                <div className="quick-access-grid">
                    <Link to="/books" className="quick-access-card">
                        <div className="quick-access-icon">📖</div>
                        <h3>Parcourir les livres</h3>
                        <p>Explorez notre collection complète</p>
                        <div className="quick-access-count">{stats.booksCount} titres</div>
                    </Link>
                    
                    <Link to="/authors" className="quick-access-card">
                        <div className="quick-access-icon">👥</div>
                        <h3>Découvrir les auteurs</h3>
                        <p>Rencontrez nos écrivains</p>
                        <div className="quick-access-count">{stats.authorsCount} auteurs</div>
                    </Link>
                    
                    <Link to="/editeurs" className="quick-access-card">
                        <div className="quick-access-icon">🏛️</div>
                        <h3>Explorer les éditeurs</h3>
                        <p>Nos maisons d'édition partenaires</p>
                        <div className="quick-access-count">{stats.editeursCount} éditeurs</div>
                    </Link>
                </div>
            </section>
        </div>
    );
};

export default HomePage;