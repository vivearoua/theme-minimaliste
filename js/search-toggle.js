/**
 * Fonctionnalité de recherche expandable
 * Gère l'ouverture/fermeture du formulaire de recherche
 */

document.addEventListener('DOMContentLoaded', function() {
    const searchToggle = document.querySelector('.search-toggle');
    const searchFormContainer = document.querySelector('.search-form-container');
    const searchClose = document.querySelector('.search-close');
    const searchField = document.querySelector('.search-form-container .search-field');

    if (!searchToggle || !searchFormContainer) {
        return;
    }

    // Ouvrir le formulaire de recherche
    searchToggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        if (searchFormContainer.style.display === 'none' || !searchFormContainer.style.display) {
            searchFormContainer.style.display = 'block';
            searchField.focus();
            
            // Animation d'apparition
            searchFormContainer.style.opacity = '0';
            searchFormContainer.style.transform = 'translateY(-10px)';
            
            setTimeout(() => {
                searchFormContainer.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                searchFormContainer.style.opacity = '1';
                searchFormContainer.style.transform = 'translateY(0)';
            }, 10);
        } else {
            closeSearchForm();
        }
    });

    // Fermer avec le bouton X
    if (searchClose) {
        searchClose.addEventListener('click', function(e) {
            e.preventDefault();
            closeSearchForm();
        });
    }

    // Fermer en cliquant à l'extérieur
    document.addEventListener('click', function(e) {
        if (!searchFormContainer.contains(e.target) && !searchToggle.contains(e.target)) {
            closeSearchForm();
        }
    });

    // Fermer avec la touche Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && searchFormContainer.style.display === 'block') {
            closeSearchForm();
        }
    });

    // Fonction pour fermer le formulaire
    function closeSearchForm() {
        searchFormContainer.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        searchFormContainer.style.opacity = '0';
        searchFormContainer.style.transform = 'translateY(-10px)';
        
        setTimeout(() => {
            searchFormContainer.style.display = 'none';
            searchFormContainer.style.transition = '';
        }, 300);
    }

    // Empêcher la fermeture quand on clique dans le formulaire
    searchFormContainer.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});