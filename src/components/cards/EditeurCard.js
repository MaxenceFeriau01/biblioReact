
import React from 'react';
import './EditeurCard.css';

const EditeurCard = ({ editeur }) => {
    const formatDate = (dateString) => {
        if (!dateString) return 'Non spécifiée';
        const date = new Date(dateString);
        return date.toLocaleDateString('fr-FR', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    };

    const getYearsSinceCreation = (dateString) => {
        if (!dateString) return null;
        const creationDate = new Date(dateString);
        const now = new Date();
        const years = now.getFullYear() - creationDate.getFullYear();
        return years;
    };

    const yearsSinceCreation = getYearsSinceCreation(editeur.dateCreation);

    return (
        <div className="editeur-card">
            <div className="editeur-card-header">
                <div className="editeur-icon">🏢</div>
                <h3 className="editeur-name">{editeur.nom}</h3>
            </div>
            
            <div className="editeur-card-body">
                <div className="editeur-info">
                    <div className="info-item">
                        <span className="info-label">📅 Créé le :</span>
                        <span className="info-value">{formatDate(editeur.dateCreation)}</span>
                    </div>
                    
                    <div className="info-item">
                        <span className="info-label">📍 Siège :</span>
                        <span className="info-value">{editeur.siege}</span>
                    </div>
                    
                    {yearsSinceCreation && (
                        <div className="info-item">
                            <span className="info-label">⏰ Ancienneté :</span>
                            <span className="info-value">{yearsSinceCreation} ans</span>
                        </div>
                    )}
                </div>
            </div>
            
            <div className="editeur-card-footer">
                <div className="editeur-badge">
                    Maison d'édition
                </div>
            </div>
        </div>
    );
};

export default EditeurCard;