<?php
get_header();
?>

<div class="home-layout">
    <main class="main-content">
        <?php if (is_home() && !is_paged()) : ?>
            <section class="featured-posts">
                <h2><?php _e('Articles à la une', 'mon-theme-minimaliste'); ?></h2>
                <?php
                $featured_query = new WP_Query(array(
                    'posts_per_page' => 3,
                    'meta_key' => 'featured_post',
                    'meta_value' => '1'
                ));

                if ($featured_query->have_posts()) :
                    while ($featured_query->have_posts()) : $featured_query->the_post();
                        get_template_part('inc/template-parts/content', 'featured');
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </section>
        <?php endif; ?>

        <section class="latest-posts">
            <h2><?php _e('Derniers articles', 'mon-theme-minimaliste'); ?></h2>
            
            <?php if (have_posts()) : ?>
                <div class="posts-grid">
                    <?php
                    while (have_posts()) : the_post();
                        get_template_part('inc/template-parts/content', get_post_format());
                    endwhile;
                    ?>
                </div>

                <?php
                the_posts_pagination(array(
                    'prev_text' => __('Précédent', 'mon-theme-minimaliste'),
                    'next_text' => __('Suivant', 'mon-theme-minimaliste'),
                ));
                ?>

            <?php else : ?>
                <?php get_template_part('inc/template-parts/content', 'none'); ?>
            <?php endif; ?>
        </section>

        <?php get_template_part('inc/template-parts/ads', 'content'); ?>
    </main>

    <?php get_sidebar(); ?>
</div>

<?php
get_footer();
?>