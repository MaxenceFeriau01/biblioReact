
import React, { useState, useEffect } from 'react';
import { editeurService } from '../services/api';
import './EditeurForm.css';

const EditeurForm = ({ editeurId = null, onSave, onCancel }) => {
    const [editeur, setEditeur] = useState({
        nom: '',
        dateCreation: '',
        siege: ''
    });
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState(null);
    const [successMessage, setSuccessMessage] = useState('');

    useEffect(() => {
        if (editeurId) {
            loadEditeur(editeurId);
        }
    }, [editeurId]);

    const loadEditeur = async (id) => {
        try {
            const editeurData = await editeurService.getById(id);
            setEditeur({
                nom: editeurData.nom,
                dateCreation: editeurData.dateCreation ? editeurData.dateCreation.split('T')[0] : '',
                siege: editeurData.siege || ''
            });
        } catch (error) {
            setError('Erreur lors du chargement de l\'éditeur');
        }
    };

    const handleInputChange = (e) => {
        const { name, value } = e.target;
        setEditeur(prev => ({
            ...prev,
            [name]: value
        }));
    };

    const defaultOnSave = (savedEditeur) => {
        setSuccessMessage(`Éditeur "${savedEditeur.nom}" ${editeurId ? 'modifié' : 'créé'} avec succès !`);
        
        if (!editeurId) {
            setEditeur({
                nom: '',
                dateCreation: '',
                siege: ''
            });
        }
        
        setTimeout(() => {
            setSuccessMessage('');
        }, 3000);
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        
        if (!editeur.nom.trim() || !editeur.dateCreation || !editeur.siege.trim()) {
            setError('Veuillez remplir tous les champs obligatoires');
            return;
        }

        setLoading(true);
        setError(null);
        setSuccessMessage('');

        try {
            const editeurData = {
                nom: editeur.nom.trim(),
                dateCreation: editeur.dateCreation,
                siege: editeur.siege.trim()
            };

            let savedEditeur;
            if (editeurId) {
                savedEditeur = await editeurService.update(editeurId, editeurData);
            } else {
                savedEditeur = await editeurService.create(editeurData);
            }

            if (onSave) {
                onSave(savedEditeur);
            } else {
                defaultOnSave(savedEditeur);
            }

        } catch (error) {
            setError('Erreur lors de la sauvegarde de l\'éditeur');
            console.error('Erreur:', error);
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="editeur-form-container">
            <h3>{editeurId ? 'Modifier l\'éditeur' : 'Ajouter un nouvel éditeur'}</h3>
            
            {error && <div className="error-message">{error}</div>}
            {successMessage && <div className="success-message">{successMessage}</div>}
            
            <form onSubmit={handleSubmit} className="editeur-form">
                <div className="form-group">
                    <label htmlFor="nom">Nom de l'éditeur *</label>
                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        value={editeur.nom}
                        onChange={handleInputChange}
                        placeholder="Ex: Éditions Gallimard"
                        required
                    />
                </div>

                <div className="form-group">
                    <label htmlFor="dateCreation">Date de création *</label>
                    <input
                        type="date"
                        id="dateCreation"
                        name="dateCreation"
                        value={editeur.dateCreation}
                        onChange={handleInputChange}
                        required
                    />
                </div>

                <div className="form-group">
                    <label htmlFor="siege">Siège social *</label>
                    <input
                        type="text"
                        id="siege"
                        name="siege"
                        value={editeur.siege}
                        onChange={handleInputChange}
                        placeholder="Ex: Paris, France"
                        required
                    />
                </div>

                <div className="form-actions">
                    <button
                        type="button"
                        onClick={onCancel}
                        className="btn btn-cancel"
                        disabled={loading}
                    >
                        Annuler
                    </button>
                    <button
                        type="submit"
                        className="btn btn-primary"
                        disabled={loading}
                    >
                        {loading ? 'Sauvegarde...' : (editeurId ? 'Modifier' : 'Créer')}
                    </button>
                </div>
            </form>
        </div>
    );
};

export default EditeurForm;