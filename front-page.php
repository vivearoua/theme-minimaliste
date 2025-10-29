<?php get_header(); ?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="hero-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/appliance-hero.svg" alt="Votre bibliothèque de modes d'emploi" class="hero-img">
                </div>
                <div class="hero-text">
                    <h2>Votre bibliothèque de modes d'emploi en quelques clics</h2>
                    <p>Notre moteur de recherche intelligent vous guide vers la bonne documentation en un temps record. Grâce à la fonction de recherche par marque et modèle, vous trouvez rapidement ce que vous cherchez.</p>
                    
                    <h3>Une recherche intuitive et efficace</h3>
                    <p>Notre système de recherche intelligent vous guide vers la bonne documentation en un temps record.</p>
                    
                    <ul class="features-list">
                        <li>Recherchez les résultats qui affichent clairement le titre du manuel, sa langue et sa taille</li>
                        <li>Téléchargez au format PDF pour un accès hors ligne et une impression facile</li>
                        <li>Accédez instantanément au document que vous cherchez</li>
                    </ul>
                    
                    <h3>Triple flexibilité d'utilisation</h3>
                    <p>Notre plateforme de mise en relation, vous propose :</p>
                    
                    <ul class="usage-list">
                        <li><strong>Consulter directement en ligne</strong> depuis n'importe quel appareil connecté</li>
                        <li><strong>Télécharger au format PDF</strong> pour un accès hors ligne et une impression facile</li>
                        <li><strong>Partager facilement</strong> avec vos proches via un lien direct</li>
                    </ul>
                    
                    <div class="cta-section">
                        <h3>Vous n'avez pas trouvé votre notice ? Nous sommes là !</h3>
                        <p>Malgré notre catalogue étendu, certains documents peuvent être difficiles à trouver. Avant d'abandonner :</p>
                        
                        <ul class="help-list">
                            <li>Vérifiez l'orthographe exacte (marque et modèle)</li>
                            <li>Essayez les termes plus généraux</li>
                            <li>Consultez notre aide en ligne</li>
                        </ul>
                        
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="cta-button">Demander un fichier rapidement</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Additional Content Section -->
    <section class="additional-content">
        <div class="container">
            <h2>Au-delà de la notice : nos conseils pour tout maîtriser</h2>
            <p>Nos experts partagent régulièrement leurs conseils et astuces pour vous accompagner dans l'utilisation optimale de vos appareils. Des solutions pratiques aux problèmes courants, découvrez une mine d'informations pour devenir autonome avec vos équipements. Consultez tous nos articles de blog.</p>
        </div>
    </section>
</main>

<?php get_footer(); ?>