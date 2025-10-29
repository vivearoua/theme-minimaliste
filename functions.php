<?php
if (!defined('ABSPATH')) exit;

// Enregistrement des menus
function theme_register_menus() {
    register_nav_menus(array(
        'primary' => __('Menu Principal', 'mon-theme-minimaliste'),
        'footer' => __('Menu Pied de page', 'mon-theme-minimaliste')
    ));
}
add_action('init', 'theme_register_menus');

// Enregistrement des styles et scripts
function theme_enqueue_styles() {
    wp_enqueue_style('theme-style', get_stylesheet_uri());
    wp_enqueue_style('form-style', get_template_directory_uri() . '/inc/assets/css/form.css');
    
    // Enqueue du script pour le menu mobile
    wp_enqueue_script('mobile-menu', get_template_directory_uri() . '/assets/js/mobile-menu.js', array(), '1.0.0', true);
    
    // Enqueue du script pour la recherche expandable
    wp_enqueue_script('search-toggle', get_template_directory_uri() . '/js/search-toggle.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'theme_enqueue_styles');

// Configuration du thème
function theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('custom-logo');
    add_theme_support('custom-header');
    add_theme_support('custom-background');
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
}
add_action('after_setup_theme', 'theme_setup');

// Set site language to French
function set_site_language() {
    return 'fr-FR';
}
add_filter('locale', 'set_site_language');

// Désactiver les commentaires
function disable_comments_functionality() {
    // Fermer les commentaires sur le front-end
    add_filter('comments_open', '__return_false', 20, 2);
    add_filter('pings_open', '__return_false', 20, 2);
    
    // Masquer les commentaires existants
    add_filter('comments_array', '__return_empty_array', 10, 2);
    
    // Supprimer le support des commentaires et trackbacks des types de posts
    add_action('init', function() {
        $post_types = get_post_types();
        foreach ($post_types as $post_type) {
            if (post_type_supports($post_type, 'comments')) {
                remove_post_type_support($post_type, 'comments');
                remove_post_type_support($post_type, 'trackbacks');
            }
        }
    });
    
    // Supprimer les liens de commentaires du menu admin
    add_action('admin_menu', function() {
        remove_menu_page('edit-comments.php');
    });
    
    // Supprimer les commentaires de la barre d'admin
    add_action('wp_before_admin_bar_render', function() {
        global $wp_admin_bar;
        $wp_admin_bar->remove_menu('comments');
    });
    
    // Rediriger les tentatives d'accès aux pages de commentaires
    add_action('admin_init', function() {
        global $pagenow;
        if ($pagenow === 'edit-comments.php') {
            wp_redirect(admin_url());
            exit;
        }
        if ($pagenow === 'options-discussion.php') {
            wp_redirect(admin_url());
            exit;
        }
    });
    
    // Supprimer le widget des commentaires récents
    add_action('widgets_init', function() {
        unregister_widget('WP_Widget_Recent_Comments');
    });
    
    // Supprimer les métaboxes de commentaires dans l'éditeur de posts
    add_action('admin_init', function() {
        remove_meta_box('commentstatusdiv', 'post', 'normal');
        remove_meta_box('commentsdiv', 'post', 'normal');
        remove_meta_box('trackbacksdiv', 'post', 'normal');
    });
}
add_action('init', 'disable_comments_functionality');

// Enregistrement des sidebars
function theme_register_sidebars() {
    register_sidebar(array(
        'name'          => __('Sidebar Principale', 'mon-theme-minimaliste'),
        'id'            => 'main-sidebar',
        'description'   => __('Widgets affichés dans la sidebar principale', 'mon-theme-minimaliste'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Widget Area 1', 'mon-theme-minimaliste'),
        'id'            => 'footer-1',
        'description'   => __('Premier widget du footer', 'mon-theme-minimaliste'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Widget Area 2', 'mon-theme-minimaliste'),
        'id'            => 'footer-2',
        'description'   => __('Deuxième widget du footer', 'mon-theme-minimaliste'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Widget Area 3', 'mon-theme-minimaliste'),
        'id'            => 'footer-3',
        'description'   => __('Troisième widget du footer', 'mon-theme-minimaliste'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'theme_register_sidebars');

// Traitement du formulaire de contact
function handle_contact_form() {
    if (isset($_POST['contact_submit'])) {
        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $message = sanitize_textarea_field($_POST['message']);
        
        $to = get_option('admin_email');
        $subject = 'Nouveau message de contact';
        $body = "Nom: $name\nEmail: $email\nMessage: $message";
        
        wp_mail($to, $subject, $body);
        
        wp_redirect(add_query_arg('message', 'success'));
        exit;
    }
}
add_action('template_redirect', 'handle_contact_form');

// Personnalisation de l'extrait
function custom_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'custom_excerpt_length');

function custom_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'custom_excerpt_more');

// Ajout des options de personnalisation du thème
function theme_customize_register($wp_customize) {
    // Section Publicités
    $wp_customize->add_section('ads_section', array(
        'title'    => __('Publicités', 'mon-theme-minimaliste'),
        'priority' => 120,
    ));

    // Publicité Sidebar
    $wp_customize->add_setting('ads_sidebar_enabled', array(
        'default'           => false,
        'sanitize_callback' => 'wp_validate_boolean',
    ));

    $wp_customize->add_control('ads_sidebar_enabled', array(
        'label'    => __('Activer la publicité sidebar', 'mon-theme-minimaliste'),
        'section'  => 'ads_section',
        'type'     => 'checkbox',
    ));

    $wp_customize->add_setting('ads_sidebar_code', array(
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
    ));

    $wp_customize->add_control('ads_sidebar_code', array(
        'label'    => __('Code publicité sidebar', 'mon-theme-minimaliste'),
        'section'  => 'ads_section',
        'type'     => 'textarea',
    ));

    // Autres options de personnalisation...
}
add_action('customize_register', 'theme_customize_register');
// Désactiver l'optimisation automatique des images
add_filter('wp_img_tag_add_auto_sizes', '__return_false');