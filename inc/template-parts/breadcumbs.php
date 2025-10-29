<?php
/**
 * Template part for displaying dynamic breadcrumbs with JSON-LD Schema.org
 * 
 * @package Theme_Minimaliste
 */

if (!function_exists('display_dynamic_breadcrumb')) {
    function display_dynamic_breadcrumb() {
        // Ne pas afficher sur la page d'accueil
        if (is_front_page()) {
            return;
        }
        
        // Construire les données JSON-LD
        $breadcrumb_data = array(
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array()
        );
        
        $position = 1;
        $breadcrumb_html = '<nav class="breadcrumb">';
        
        // Élément Accueil (toujours présent)
        $breadcrumb_data['itemListElement'][] = array(
            '@type' => 'ListItem',
            'position' => $position,
            'item' => array(
                '@type' => 'WebPage',
                '@id' => esc_url(home_url('/')),
                'name' => 'Accueil'
            )
        );
        
        $breadcrumb_html .= '<a href="' . esc_url(home_url('/')) . '">🏠 Accueil</a>';
        $position++;
        
        // Page d'article (single post)
        if (is_single()) {
            // Catégorie parente
            $categories = get_the_category();
            if ($categories) {
                $breadcrumb_data['itemListElement'][] = array(
                    '@type' => 'ListItem',
                    'position' => $position,
                    'item' => array(
                        '@type' => 'WebPage',
                        '@id' => esc_url(get_category_link($categories[0]->term_id)),
                        'name' => esc_html($categories[0]->name)
                    )
                );
                
                $breadcrumb_html .= '<span> › </span>';
                $breadcrumb_html .= '<a href="' . esc_url(get_category_link($categories[0]->term_id)) . '">' . esc_html($categories[0]->name) . '</a>';
                $position++;
            }
            
            // Article actuel
            $breadcrumb_data['itemListElement'][] = array(
                '@type' => 'ListItem',
                'position' => $position,
                'item' => array(
                    '@type' => 'WebPage',
                    '@id' => esc_url(get_permalink()),
                    'name' => get_the_title()
                )
            );
            
            $breadcrumb_html .= '<span> › </span>';
            $breadcrumb_html .= '<span class="current">' . get_the_title() . '</span>';
        }
        
        // Page d'archive (catégorie, tag, date, etc.)
        elseif (is_archive()) {
            $breadcrumb_data['itemListElement'][] = array(
                '@type' => 'ListItem',
                'position' => $position,
                'item' => array(
                    '@type' => 'WebPage',
                    '@id' => esc_url(get_permalink()),
                    'name' => get_the_archive_title()
                )
            );
            
            $breadcrumb_html .= '<span> › </span>';
            $breadcrumb_html .= '<span class="current">' . get_the_archive_title() . '</span>';
        }
        
        // Page statique
        elseif (is_page()) {
            // Page parente (si elle existe)
            global $post;
            if ($post->post_parent) {
                $parent_id = $post->post_parent;
                $breadcrumbs = array();
                
                while ($parent_id) {
                    $page = get_page($parent_id);
                    $breadcrumbs[] = array(
                        'title' => get_the_title($page->ID),
                        'url' => get_permalink($page->ID)
                    );
                    $parent_id = $page->post_parent;
                }
                
                // Afficher les pages parentes dans l'ordre inverse
                $breadcrumbs = array_reverse($breadcrumbs);
                foreach ($breadcrumbs as $breadcrumb) {
                    $breadcrumb_data['itemListElement'][] = array(
                        '@type' => 'ListItem',
                        'position' => $position,
                        'item' => array(
                            '@type' => 'WebPage',
                            '@id' => esc_url($breadcrumb['url']),
                            'name' => esc_html($breadcrumb['title'])
                        )
                    );
                    
                    $breadcrumb_html .= '<span> › </span>';
                    $breadcrumb_html .= '<a href="' . esc_url($breadcrumb['url']) . '">' . esc_html($breadcrumb['title']) . '</a>';
                    $position++;
                }
            }
            
            // Page actuelle
            $breadcrumb_data['itemListElement'][] = array(
                '@type' => 'ListItem',
                'position' => $position,
                'item' => array(
                    '@type' => 'WebPage',
                    '@id' => esc_url(get_permalink()),
                    'name' => get_the_title()
                )
            );
            
            $breadcrumb_html .= '<span> › </span>';
            $breadcrumb_html .= '<span class="current">' . get_the_title() . '</span>';
        }
        
        // Page de recherche
        elseif (is_search()) {
            $breadcrumb_data['itemListElement'][] = array(
                '@type' => 'ListItem',
                'position' => $position,
                'item' => array(
                    '@type' => 'WebPage',
                    '@id' => esc_url(get_search_link()),
                    'name' => 'Résultats de recherche pour : "' . get_search_query() . '"'
                )
            );
            
            $breadcrumb_html .= '<span> › </span>';
            $breadcrumb_html .= '<span class="current">Résultats de recherche pour : "' . get_search_query() . '"</span>';
        }
        
        // Page 404
        elseif (is_404()) {
            $breadcrumb_data['itemListElement'][] = array(
                '@type' => 'ListItem',
                'position' => $position,
                'item' => array(
                    '@type' => 'WebPage',
                    '@id' => esc_url(home_url('/404/')),
                    'name' => 'Page non trouvée'
                )
            );
            
            $breadcrumb_html .= '<span> › </span>';
            $breadcrumb_html .= '<span class="current">Page non trouvée</span>';
        }
        
        $breadcrumb_html .= '</nav>';
        
        // Afficher le JSON-LD
        echo '<script type="application/ld+json">' . wp_json_encode($breadcrumb_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
        
        // Afficher le breadcrumb HTML
        echo $breadcrumb_html;
    }
}

// Afficher le breadcrumb
display_dynamic_breadcrumb();
?>