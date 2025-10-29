<?php
if (!defined('ABSPATH')) exit;
?>
<aside class="sidebar">
    <!-- Section Dernières Notices -->
    <div class="sidebar-section latest-notices">
        <h3 class="sidebar-title">DERNIÈRES NOTICES</h3>
        <?php
        $recent_posts = new WP_Query(array(
            'posts_per_page' => 5,
            'post_status' => 'publish'
        ));
        
        if ($recent_posts->have_posts()) :
        ?>
        <ul class="notices-list">
            <?php while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
                <li class="notice-item">
                    <a href="<?php the_permalink(); ?>" class="notice-link">
                        <span class="notice-title"><?php the_title(); ?></span>
                        <span class="notice-id"><?php echo get_post_meta(get_the_ID(), 'notice_id', true) ?: sprintf('%03d-Q%d%d-%02d', rand(100,999), rand(7,9), rand(7,9), rand(10,99)); ?></span>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
        <?php
        wp_reset_postdata();
        endif;
        ?>
    </div>

    <!-- Section Notice Introuvable -->
    <div class="sidebar-section notice-not-found">
        <h3 class="sidebar-title">NOTICE INTROUVABLE ?</h3>
        <div class="notice-help">
            <p>Vous ne trouvez pas votre notice d'utilisation ? Pas de panique! Notice Manuel dispose d'une base de données de plus de 900 000 notices et modes d'emploi.</p>
            <p>Aidez-nous à continuer notre travail et nous ferons tout notre possible pour localiser votre notice manquante.</p>
            <a href="#" class="btn-help">Demander une notice</a>
        </div>
    </div>
    
    <?php if (is_single() || is_archive()) : ?>
        <div class="categories-widget">
            <h3><?php _e('Catégories', 'mon-theme-minimaliste'); ?></h3>
            <ul>
                <?php
                wp_list_categories(array(
                    'title_li' => '',
                    'show_count' => true
                ));
                ?>
            </ul>
        </div>
        
        <div class="tags-widget">
            <h3><?php _e('Tags populaires', 'mon-theme-minimaliste'); ?></h3>
            <?php
            wp_tag_cloud(array(
                'smallest' => 12,
                'largest' => 18,
                'unit' => 'px',
                'number' => 20
            ));
            ?>
        </div>
    <?php endif; ?>
    
    <div class="ads-sidebar">
        <?php get_template_part('inc/template-parts/ads', 'sidebar'); ?>
    </div>
</aside>