<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="site-header">
        <div class="container top-header">
            <div class="header-content">
                <!-- Logo à gauche -->
                <div class="site-branding">
                    <div class="logo">
                        <span class="logo-icon">📋</span>
                        <?php if (is_front_page() || is_home()) : ?>
                            <h1 class="site-title">
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <?php bloginfo('name'); ?>
                                </a>
                            </h1>
                        <?php else : ?>
                            <div class="site-title">
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <?php bloginfo('name'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Menu au centre -->
                <nav class="main-navigation desktop-menu">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => false,
                        'menu_class' => 'menu'
                    ));
                    ?>
                </nav>

                <!-- Icône de recherche à droite -->
                <div class="header-search-container">
                    <button class="search-toggle" aria-label="Rechercher">
                        <span class="search-icon">🔍</span>
                    </button>
                    <div class="search-form-container" style="display: none;">
                        <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                            <input type="search" class="search-field" placeholder="Rechercher..." value="<?php echo get_search_query(); ?>" name="s">
                            <button type="submit" class="search-submit">🔍</button>
                            <button type="button" class="search-close" aria-label="Fermer">×</button>
                        </form>
                    </div>
                </div>

                <!-- Menu Mobile -->
                <div class="mobile-menu-container">
                    <button class="mobile-menu-toggle" aria-label="Menu">
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                    </button>
                    
                    <nav class="mobile-navigation" id="mobile-menu">
                        <div class="mobile-menu-header">
                            <span class="mobile-menu-title">Menu</span>
                            <button class="mobile-menu-close" aria-label="Fermer">×</button>
                        </div>
                        <div class="mobile-menu-content">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'primary',
                                'container' => false,
                                'menu_class' => 'mobile-menu-list'
                            ));
                            ?>
                        </div>
                    </nav>
                    
                    <div class="mobile-menu-overlay"></div>
                </div>
            </div>
        </div>
    </header>
                </nav>
                
                <div class="mobile-menu-overlay"></div>
            </div>
        </div>
    </header>
    
    <?php if (is_front_page()) : ?>
    <!-- Statistics Section -->
    <section class="statistics-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item stat-blue-light">
                    <h3>+969 Marques</h3>
                    <p>Des plus grandes marques aux marques spécialisées, nous proposons une large gamme de notices de vos appareils préférés.</p>
                </div>
                <div class="stat-item stat-blue-medium">
                    <h3>+792 Notices</h3>
                    <p>Une bibliothèque complète de plus de 792 notices pour vous aider à utiliser vos appareils au quotidien.</p>
                </div>
                <div class="stat-item stat-blue-dark">
                    <h3>+100% gratuit</h3>
                    <p>Sans inscription, sans frais cachés et sans publicité intrusive. Accédez à toutes nos notices en un clic.</p>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <div class="site-content">
        <div class="container">