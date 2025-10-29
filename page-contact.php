<?php
/**
 * Template Name: Page Contact
 */

get_header();
?>

<main class="contact-page">
    <!-- Breadcrumb Navigation -->
    <?php get_template_part('inc/template-parts/breadcumbs'); ?>

    <h1><?php the_title(); ?></h1>
    <?php the_content(); ?>
    
    <?php get_template_part('inc/template-parts/form'); ?>
</main>

<?php get_footer(); ?>