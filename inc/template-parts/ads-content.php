<?php
/**
 * Template part pour l'affichage des publicités dans le contenu
 */

// Vérifier si la publicité est activée dans les options du thème
if (get_theme_mod('ads_content_enabled', false)) :
    $ads_content_code = get_theme_mod('ads_content_code', '');
    if (!empty($ads_content_code)) :
        ?>
        <div class="content-ads-container">
            <div class="ads-wrapper">
                <?php echo wp_kses_post($ads_content_code); ?>
            </div>
        </div>
        <?php
    endif;
endif;

// Publicité après le Xème paragraphe
function insert_ad_after_paragraph($insertion, $paragraph_id, $content) {
    $closing_p = '</p>';
    $paragraphs = explode($closing_p, $content);
    
    foreach ($paragraphs as $index => $paragraph) {
        if (trim($paragraph)) {
            $paragraphs[$index] .= $closing_p;
        }

        if ($paragraph_id == $index + 1) {
            $paragraphs[$index] .= $insertion;
        }
    }
    
    return implode('', $paragraphs);
}

// Exemple d'utilisation dans single.php :
// add_filter('the_content', function($content) {
//     if (is_single() && !is_admin()) {
//         ob_start();
//         get_template_part('inc/template-parts/ads', 'content');
//         $ad_code = ob_get_clean();
//         
//         return insert_ad_after_paragraph($ad_code, 3, $content);
//     }
//     return $content;
// });