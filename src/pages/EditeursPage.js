import React, { useState, useEffect, useMemo } from 'react';
import EditeurCard from '../components/cards/EditeurCard';
import EditeurForm from './EditeurForm';
import { editeurService, bookService } from '../services/api';
import './EditeursPage.css';

const EditeursPage = () => {
    const [editeurs, setEditeurs] = useState([]);
    const [books, setBooks] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [searchTerm, setSearchTerm] = useState('');
    const [sortBy, setSortBy] = useState('nom');
    const [filterBySiege, setFilterBySiege] = useState('');
    const [showForm, setShowForm] = useState(false);
    const [editingEditeur, setEditingEditeur] = useState(null);

    useEffect(() => {
        fetchData();
    }, []);

    const fetchData = async () => {
        try {
            setLoading(true);
            const [editeursData, booksData] = await Promise.all([
                editeurService.getAll().catch(() => []),
                bookService.getAll().catch(() => [])
            ]);
            
            console.log('Réponse brute éditeurs:', editeursData);
            console.log('Réponse brute livres:', booksData);
            
            const editeursArray = Array.isArray(editeursData) ? editeursData : [];
            const booksArray = Array.isArray(booksData) ? booksData : [];
            
            setEditeurs(editeursArray);
            setBooks(booksArray);
            setError(null);
        } catch (err) {
            console.error('Erreur lors du chargement:', err);
            setError(err.message);
        } finally {
            setLoading(false);
        }
    };

    const sieges = useMemo(() => {
        const uniqueSieges = [...new Set(editeurs.map(editeur => editeur.siege))];
        return uniqueSieges.sort();
    }, [editeurs]);

    const getBookCountByEditeur = (editeurId) => {
        return books.filter(book => {
            if (typeof book.editeur === 'object' && book.editeur && book.editeur.id) {
                return book.editeur.id === editeurId;
            }
            if (typeof book.editeur === 'string') {
                return book.editeur.includes(`/editeurs/${editeurId}`);
            }
            return false;
        }).length;
    };

    const sortedAndFilteredEditeurs = useMemo(() => {
        let result = [...editeurs];

        // Filtrage par terme de recherche
        if (searchTerm) {
            result = result.filter(editeur =>
                editeur.nom.toLowerCase().includes(searchTerm.toLowerCase()) ||
                editeur.siege.toLowerCase().includes(searchTerm.toLowerCase())
            );
        }

        // Filtrage par siège
        if (filterBySiege) {
            result = result.filter(editeur => editeur.siege === filterBySiege);
        }

        // Tri
        result.sort((a, b) => {
            switch (sortBy) {
                case 'nom':
                    return a.nom.localeCompare(b.nom);
                case 'siege':
                    return a.siege.localeCompare(b.siege);
                case 'dateCreation':
                    return new Date(a.dateCreation) - new Date(b.dateCreation);
                case 'dateCreationDesc':
                    return new Date(b.dateCreation) - new Date(a.dateCreation);
                default:
                    return a.nom.localeCompare(b.nom);
            }
        });

        return result;
    }, [editeurs, searchTerm, sortBy, filterBySiege]);

    const handleEditeurSaved = (savedEditeur) => {
        if (editingEditeur) {
            setEditeurs(editeurs.map(editeur => 
                editeur.id === savedEditeur.id ? savedEditeur : editeur
            ));
        } else {
            setEditeurs([...editeurs, savedEditeur]);
        }
        setShowForm(false);
        setEditingEditeur(null);
    };

    const handleEditEditeur = (editeur) => {
        setEditingEditeur(editeur);
        setShowForm(true);
    };

    const handleDeleteEditeur = async (editeurId) => {
        if (window.confirm('Êtes-vous sûr de vouloir supprimer cet éditeur ?')) {
            try {
                await editeurService.delete(editeurId);
                setEditeurs(editeurs.filter(editeur => editeur.id !== editeurId));
            } catch (error) {
                console.error('Erreur lors de la suppression:', error);
                alert('Erreur lors de la suppression de l\'éditeur');
            }
        }
    };

    const handleCancelForm = () => {
        setShowForm(false);
        setEditingEditeur(null);
    };

    if (loading) {
        return (
            <div className="editeurs-page">
                <div className="loading">
                    <p>Chargement des éditeurs...</p>
                </div>
            </div>
        );
    }

    if (showForm) {
        return (
            <div className="editeurs-page">
                <EditeurForm 
                    editeurId={editingEditeur?.id || null}
                    onSave={handleEditeurSaved}
                    onCancel={handleCancelForm}
                />
            </div>
        );
    }

    if (error) {
        return (
            <div className="editeurs-page">
                <div className="error">
                    <p>Erreur lors du chargement des éditeurs: {error}</p>
                    <button onClick={fetchData} className="retry-button">
                        Réessayer
                    </button>
                </div>
            </div>
        );
    }

    return (
        <div className="editeurs-page">
            <div className="page-header">
                <div className="header-content">
                    <div className="header-text">
                        <h1>Nos Maisons d'Édition</h1>
                        <p>Découvrez les {editeurs.length} éditeurs de notre collection</p>
                    </div>
                    <button 
                        className="btn btn-primary add-editeur-btn"
                        onClick={() => setShowForm(true)}
                    >
                        Ajouter un éditeur
                    </button>
                </div>
            </div>

            <div className="controls-section">
                <div className="search-container">
                    <input
                        type="text"
                        placeholder="Rechercher par nom ou siège..."
                        value={searchTerm}
                        onChange={(e) => setSearchTerm(e.target.value)}
                        className="search-input"
                    />
                </div>

                <div className="sort-container">
                    <label htmlFor="sort-select">Trier par :</label>
                    <select
                        id="sort-select"
                        value={sortBy}
                        onChange={(e) => setSortBy(e.target.value)}
                        className="sort-select"
                    >
                        <option value="nom">Nom</option>
                        <option value="siege">Siège</option>
                        <option value="dateCreation">Plus ancien</option>
                        <option value="dateCreationDesc">Plus récent</option>
                    </select>
                </div>

                <div className="filter-container">
                    <label htmlFor="siege-filter">Filtrer par siège :</label>
                    <select
                        id="siege-filter"
                        value={filterBySiege}
                        onChange={(e) => setFilterBySiege(e.target.value)}
                        className="siege-filter"
                    >
                        <option value="">Tous les sièges</option>
                        {sieges.map(siege => (
                            <option key={siege} value={siege}>
                                {siege}
                            </option>
                        ))}
                    </select>
                </div>
            </div>

            <div className="editeurs-stats">
                <div className="stat">
                    <span className="stat-number">{sortedAndFilteredEditeurs.length}</span>
                    <span className="stat-label">éditeur(s) affiché(s)</span>
                </div>
                <div className="stat">
                    <span className="stat-number">{sieges.length}</span>
                    <span className="stat-label">siège(s) représenté(s)</span>
                </div>
                <div className="stat">
                    <span className="stat-number">{books.length}</span>
                    <span className="stat-label">livre(s) au catalogue</span>
                </div>
            </div>

            <div className="editeurs-grid">
                {sortedAndFilteredEditeurs.length > 0 ? (
                    sortedAndFilteredEditeurs.map(editeur => {
                        const bookCount = getBookCountByEditeur(editeur.id);
                        
                        return (
                            <div key={editeur.id} className="editeur-item">
                                <EditeurCard editeur={editeur} />
                                <div className="editeur-book-count">
                                    {bookCount > 0 && (
                                        <p className="book-count-info">
                                            {bookCount} livre(s) dans notre collection
                                        </p>
                                    )}
                                </div>
                                <div className="editeur-actions">
                                    <button 
                                        className="btn btn-secondary"
                                        onClick={() => handleEditEditeur(editeur)}
                                    >
                                        Modifier
                                    </button>
                                    <button 
                                        className="btn btn-danger"
                                        onClick={() => handleDeleteEditeur(editeur.id)}
                                    >
                                        Supprimer
                                    </button>
                                </div>
                            </div>
                        );
                    })
                ) : (
                    <div className="no-results">
                        <p>Aucun éditeur ne correspond à vos critères de recherche.</p>
                        <button
                            onClick={() => {
                                setSearchTerm('');
                                setFilterBySiege('');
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

export default EditeursPage;