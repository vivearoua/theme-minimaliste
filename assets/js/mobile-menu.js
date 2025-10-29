/**
 * Menu Mobile Type App
 * Gestion de l'ouverture/fermeture du menu mobile
 */

document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const mobileNavigation = document.querySelector('.mobile-navigation');
    const mobileMenuClose = document.querySelector('.mobile-menu-close');
    const mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
    const body = document.body;

    // Fonction pour ouvrir le menu
    function openMobileMenu() {
        mobileNavigation.classList.add('active');
        mobileMenuOverlay.classList.add('active');
        body.classList.add('mobile-menu-open');
        
        // Empêcher le scroll du body
        body.style.overflow = 'hidden';
        
        // Focus sur le bouton de fermeture pour l'accessibilité
        mobileMenuClose.focus();
    }

    // Fonction pour fermer le menu
    function closeMobileMenu() {
        mobileNavigation.classList.remove('active');
        mobileMenuOverlay.classList.remove('active');
        body.classList.remove('mobile-menu-open');
        
        // Restaurer le scroll du body
        body.style.overflow = '';
        
        // Remettre le focus sur le bouton d'ouverture
        mobileMenuToggle.focus();
    }

    // Événement pour ouvrir le menu
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            openMobileMenu();
        });
    }

    // Événement pour fermer le menu avec le bouton X
    if (mobileMenuClose) {
        mobileMenuClose.addEventListener('click', function(e) {
            e.preventDefault();
            closeMobileMenu();
        });
    }

    // Événement pour fermer le menu en cliquant sur l'overlay
    if (mobileMenuOverlay) {
        mobileMenuOverlay.addEventListener('click', function() {
            closeMobileMenu();
        });
    }

    // Fermer le menu avec la touche Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && mobileNavigation.classList.contains('active')) {
            closeMobileMenu();
        }
    });

    // Fermer le menu lors du redimensionnement de la fenêtre (si on passe en desktop)
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768 && mobileNavigation.classList.contains('active')) {
            closeMobileMenu();
        }
    });

    // Fermer le menu quand on clique sur un lien (navigation)
    const mobileMenuLinks = document.querySelectorAll('.mobile-menu-list a');
    mobileMenuLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            // Petit délai pour permettre la navigation
            setTimeout(closeMobileMenu, 100);
        });
    });
});