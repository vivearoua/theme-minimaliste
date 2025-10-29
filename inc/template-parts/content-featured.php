<?php
/**
 * Template part pour l'affichage des articles mis en avant
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('featured-post-card'); ?>>
    <div class="featured-post-content">
        <?php if (has_post_thumbnail()) : ?>
            <div class="featured-thumbnail">
                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('large'); ?>
                </a>
            </div>
        <?php endif; ?>

        <div class="featured-text-content">
            <header class="entry-header">
                <?php
                the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>');
                ?>

                <div class="entry-meta">
                    <span class="posted-on">
                        <?php echo get_the_date(); ?>
                    </span>
                    <span class="author">
                        <?php
                        printf(
                            __('par %s', 'mon-theme-minimaliste'),
                            '<a href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a>'
                        );
                        ?>
                    </span>
                    <span class="categories">
                        <?php
                        $categories_list = get_the_category_list(', ');
                        if ($categories_list) {
                            printf(__('dans %s', 'mon-theme-minimaliste'), $categories_list);
                        }
                        ?>
                    </span>
                </div>
            </header>

            <div class="entry-summary">
                <?php
                $excerpt = get_the_excerpt();
                $excerpt = wp_trim_words($excerpt, 30, '...');
                echo $excerpt;
                ?>
            </div>

            <footer class="entry-footer">
                <a href="<?php the_permalink(); ?>" class="read-more-featured">
                    <?php _e('Lire l\'article', 'mon-theme-minimaliste'); ?>
                </a>
            </footer>
        </div>
    </div>
</article>