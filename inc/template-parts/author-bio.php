<?php
/**
 * Template part pour l'affichage de la biographie de l'auteur
 */

$author_id = get_the_author_meta('ID');
$author_avatar = get_avatar($author_id, 120);
$author_name = get_the_author();
$author_bio = get_the_author_meta('description');
$author_website = get_the_author_meta('user_url');
$author_posts_url = get_author_posts_url($author_id);

// Réseaux sociaux
$author_twitter = get_the_author_meta('twitter');
$author_facebook = get_the_author_meta('facebook');
$author_linkedin = get_the_author_meta('linkedin');
?>

<div class="author-bio-section">
    <h2><?php _e('À propos de l\'auteur', 'mon-theme-minimaliste'); ?></h2>
    
    <div class="author-info">
        <div class="author-avatar">
            <?php echo $author_avatar; ?>
        </div>
        
        <div class="author-details">
            <h3 class="author-name">
                <a href="<?php echo esc_url($author_posts_url); ?>">
                    <?php echo esc_html($author_name); ?>
                </a>
            </h3>
            
            <?php if ($author_bio) : ?>
                <div class="author-description">
                    <?php echo wp_kses_post($author_bio); ?>
                </div>
            <?php endif; ?>
            
            <div class="author-links">
                <?php if ($author_website) : ?>
                    <a href="<?php echo esc_url($author_website); ?>" class="author-website" target="_blank">
                        <?php _e('Site web', 'mon-theme-minimaliste'); ?>
                    </a>
                <?php endif; ?>
                
                <?php if ($author_twitter) : ?>
                    <a href="<?php echo esc_url($author_twitter); ?>" class="author-twitter" target="_blank">
                        <?php _e('Twitter', 'mon-theme-minimaliste'); ?>
                    </a>
                <?php endif; ?>
                
                <?php if ($author_facebook) : ?>
                    <a href="<?php echo esc_url($author_facebook); ?>" class="author-facebook" target="_blank">
                        <?php _e('Facebook', 'mon-theme-minimaliste'); ?>
                    </a>
                <?php endif; ?>
                
                <?php if ($author_linkedin) : ?>
                    <a href="<?php echo esc_url($author_linkedin); ?>" class="author-linkedin" target="_blank">
                        <?php _e('LinkedIn', 'mon-theme-minimaliste'); ?>
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="author-posts-link">
                <a href="<?php echo esc_url($author_posts_url); ?>">
                    <?php
                    printf(
                        __('Voir tous les articles de %s', 'mon-theme-minimaliste'),
                        esc_html($author_name)
                    );
                    ?>
                </a>
            </div>
        </div>
    </div>
</div>