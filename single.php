<?php
get_header();
?>

<main class="single-page-content">
        <div class="single-layout">
            <div class="main-content">
                <?php
                while (have_posts()) : the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('single-article'); ?> itemscope itemtype="https://schema.org/Article">
                    <!-- Breadcrumb Navigation -->
                    <?php get_template_part('inc/template-parts/breadcumbs'); ?>

                    <header class="entry-header">
                        <?php the_title('<h1 class="entry-title" itemprop="headline">', '</h1>'); ?>
                        
                        <div class="entry-meta">
                            <span class="meta-item">
                                📅 <time datetime="<?php echo get_the_date('c'); ?>" itemprop="datePublished"><?php echo get_the_date('d/m/Y'); ?></time>
                            </span>
                            <span class="meta-item" itemprop="author" itemscope itemtype="https://schema.org/Person">
                                👤 Par <span itemprop="name"><?php the_author(); ?></span>
                            </span>
                            <?php if (has_category()) : ?>
                                <span class="meta-item">
                                    📂 <span itemprop="articleSection"><?php the_category(', '); ?></span>
                                </span>
                            <?php endif; ?>
                        </div>
                    </header>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="featured-image">
                            <?php the_post_thumbnail('large', array('class' => 'single-featured-img', 'itemprop' => 'image')); ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content" itemprop="articleBody">
                        <?php
                        the_content();

                        wp_link_pages(array(
                            'before' => '<div class="page-links"><span>' . __('Pages:', 'mon-theme-minimaliste') . '</span>',
                            'after'  => '</div>',
                        ));
                        ?>
                    </div>

                <footer class="entry-footer">
                    <?php
                    $tags_list = get_the_tag_list('', ', ');
                    if ($tags_list) {
                        printf('<div class="tags-links">%s %s</div>', __('Tags:', 'mon-theme-minimaliste'), $tags_list);
                    }
                    ?>

                    <?php get_template_part('inc/template-parts/ads', 'article'); ?>

                    <div class="author-bio">
                        <?php get_template_part('inc/template-parts/author', 'bio'); ?>
                    </div>

                    <nav class="navigation post-navigation">
                        <h2 class="screen-reader-text"><?php _e('Navigation des articles', 'mon-theme-minimaliste'); ?></h2>
                        <div class="nav-links">
                            <?php
                            previous_post_link('<div class="nav-previous">%link</div>', __('← Article précédent', 'mon-theme-minimaliste'));
                            next_post_link('<div class="nav-next">%link</div>', __('Article suivant →', 'mon-theme-minimaliste'));
                            ?>
                        </div>
                    </nav>

                    <?php
                    // Comments disabled - code removed
                    ?>
                </footer>
            </article>

            <?php
            // Articles similaires - même catégorie que l'article actuel
            $categories = get_the_category();
            if ($categories && !empty($categories)) {
                // Prendre la première catégorie de l'article
                $main_category = $categories[0];
                
                $related_query = new WP_Query(array(
                    'category__in' => array($main_category->term_id),
                    'post__not_in' => array(get_the_ID()),
                    'posts_per_page' => 3,
                    'orderby' => 'date',
                    'order' => 'DESC'
                ));

                if ($related_query->have_posts()) :
                    ?>
                    <div class="related-posts-container">
                        <section class="related-posts">
                            <h2 class="related-posts-title">
                                Articles similaires dans "<?php echo esc_html($main_category->name); ?>"
                            </h2>
                            <div class="related-posts-grid">
                                <?php
                                while ($related_query->have_posts()) : $related_query->the_post();
                                    get_template_part('inc/template-parts/content', 'related');
                                endwhile;
                                wp_reset_postdata();
                                ?>
                            </div>
                        </section>
                    </div>
                    <?php
                endif;
            }
            ?>

                <?php endwhile; ?>
            </div>

            <?php get_sidebar(); ?>
        </div>
</main>

<?php
get_footer();
?>