<?php
/**
 * Template part pour l'affichage des articles dans les listes
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
    <?php if (has_post_thumbnail()) : ?>
        <div class="post-thumbnail">
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('medium'); ?>
            </a>
        </div>
    <?php endif; ?>

    <div class="post-content">
        <header class="entry-header">
            <?php
            the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>');

            if ('post' === get_post_type()) :
                ?>
                <div class="entry-meta">
                    <span class="posted-on">
                        <?php echo get_the_date(); ?>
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
            <?php endif; ?>
        </header>

        <div class="entry-summary">
            <?php the_excerpt(); ?>
        </div>

        <footer class="entry-footer">
            <a href="<?php the_permalink(); ?>" class="read-more">
                <?php _e('Lire la suite', 'mon-theme-minimaliste'); ?> →
            </a>
        </footer>
    </div>
</article>