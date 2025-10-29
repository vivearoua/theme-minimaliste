<?php
/**
 * Template part pour l'affichage des publicités dans les pages d'archives
 */

// Vérifier si la publicité est activée dans les options du thème
if (get_theme_mod('ads_archive_enabled', false)) :
    $ads_archive_code = get_theme_mod('ads_archive_code', '');
    if (!empty($ads_archive_code)) :
        ?>
        <div class="archive-ads-container">
            <div class="ads-wrapper">
                <?php echo wp_kses_post($ads_archive_code); ?>
            </div>
        </div>
        <?php
    endif;
endif;

// Fonction pour insérer une publicité après X articles
function insert_archive_ad_after_posts($current_post) {
    // Insérer une publicité après chaque 3ème article
    if ($current_post % 3 === 0 && $current_post > 0) {
        if (get_theme_mod('ads_archive_between_enabled', false)) {
            $ads_between_code = get_theme_mod('ads_archive_between_code', '');
            if (!empty($ads_between_code)) {
                echo '<div class="archive-between-ads-container">';
                echo '<div class="ads-wrapper">';
                echo wp_kses_post($ads_between_code);
                echo '</div>';
                echo '</div>';
            }
        }
    }
}

// Exemple d'utilisation dans archive.php :
// <?php insert_archive_ad_after_posts($wp_query->current_post); ?>