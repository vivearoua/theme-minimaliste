<?php
/**
 * Template part pour l'affichage des publicités dans la sidebar
 */

// Vérifier si la publicité est activée dans les options du thème
if (get_theme_mod('ads_sidebar_enabled', false)) :
    $ads_sidebar_code = get_theme_mod('ads_sidebar_code', '');
    if (!empty($ads_sidebar_code)) :
        ?>
        <div class="sidebar-ads-container">
            <div class="ads-wrapper">
                <?php echo wp_kses_post($ads_sidebar_code); ?>
            </div>
        </div>
        <?php
    endif;
endif;