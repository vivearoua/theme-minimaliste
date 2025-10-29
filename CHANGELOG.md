# Changelog

Toutes les modifications notables de ce projet seront documentées dans ce fichier.

Le format est basé sur [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/),
et ce projet adhère au [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Non publié]

### Ajouté
- Fonctionnalités en cours de développement

### Modifié
- Améliorations en cours

### Corrigé
- Corrections de bugs en cours

## [1.0.0] - 2024-01-XX

### Ajouté
- **Header sticky moderne** : Header fixe en haut de page avec design épuré
- **Menu mobile type app** : Navigation mobile avec animation slide-in et overlay
- **Breadcrumbs dynamiques** : Fil d'Ariane automatique pour la navigation
- **Métadonnées Schema.org** : Balisage structuré pour les auteurs avec Schema.org Person
- **Design responsive** : Adaptation complète pour mobile, tablette et desktop
- **Barre de recherche intégrée** : Recherche dans le header avec style moderne
- **Navigation principale** : Menu horizontal avec effets hover et états actifs
- **Templates WordPress** :
  - `header.php` - En-tête avec navigation et recherche
  - `footer.php` - Pied de page
  - `index.php` - Page d'accueil du blog
  - `single.php` - Articles individuels
  - `archive.php` - Pages d'archives
  - `front-page.php` - Page d'accueil statique
  - `home.php` - Page du blog
  - `page-contact.php` - Page de contact avec formulaire
  - `sidebar.php` - Barre latérale
- **Template parts** :
  - `content.php` - Contenu des articles avec métadonnées Schema.org
  - `content-featured.php` - Articles mis en avant
  - `content-related.php` - Articles liés
  - `breadcrumbs.php` - Fil d'Ariane
  - `author-bio.php` - Biographie de l'auteur
  - `form.php` - Formulaire de contact
  - `ads-*.php` - Emplacements publicitaires
- **Assets** :
  - `mobile-menu.js` - Script pour le menu mobile interactif
  - `appliance-hero.svg` - Image SVG pour la page d'accueil
  - CSS responsive complet dans `style.css`

### Fonctionnalités principales
- **Header sticky** : Reste fixé en haut lors du défilement
- **Menu mobile** : Hamburger menu avec animation fluide
- **Responsive design** : Optimisé pour toutes les tailles d'écran
- **SEO optimisé** : Métadonnées Schema.org et structure sémantique
- **Performance** : CSS et JS optimisés, images SVG
- **Accessibilité** : Navigation au clavier, labels ARIA
- **WordPress natif** : Utilise les fonctions WordPress standards

### Styles et design
- **Couleurs principales** :
  - Bleu principal : #3498db
  - Texte foncé : #2c3e50
  - Arrière-plan : #ffffff
  - Gris clair : #f8f9fa
- **Typographie** : Police système avec fallbacks
- **Espacements** : Système cohérent de marges et padding
- **Animations** : Transitions fluides pour les interactions
- **Ombres** : Effets subtils pour la profondeur

### Configuration requise
- WordPress 5.0+
- PHP 7.4+
- Support des menus WordPress
- Support des images à la une

---

## Format des versions

### [Version] - Date

#### Ajouté
- Nouvelles fonctionnalités

#### Modifié
- Modifications des fonctionnalités existantes

#### Déprécié
- Fonctionnalités bientôt supprimées

#### Supprimé
- Fonctionnalités supprimées

#### Corrigé
- Corrections de bugs

#### Sécurité
- Corrections de vulnérabilités

---

## Liens
- [Dépôt Git](.)
- [Documentation WordPress](https://developer.wordpress.org/themes/)
- [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/)
- [Semantic Versioning](https://semver.org/spec/v2.0.0.html)