<?php
get_header();
?>

<div class="archive-layout">
    <main class="main-content">
        <!-- Breadcrumb Navigation -->
        <?php get_template_part('inc/template-parts/breadcumbs'); ?>

        <header class="archive-header">
            <?php
            the_archive_title('<h1 class="archive-title">', '</h1>');
            the_archive_description('<div class="archive-description">', '</div>');
            ?>
        </header>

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

        <?php get_template_part('inc/template-parts/ads', 'archive'); ?>
    </main>

    <?php get_sidebar(); ?>
</div>

<?php
get_footer();
?>