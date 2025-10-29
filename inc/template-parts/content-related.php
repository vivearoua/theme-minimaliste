<article class="related-post-item">
    <?php if (has_post_thumbnail()) : ?>
        <div class="related-post-thumbnail">
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('medium', array('class' => 'related-img')); ?>
            </a>
        </div>
    <?php endif; ?>
    
    <div class="related-post-content">
        <h3 class="related-post-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>
        
        <div class="related-post-meta">
            <span class="related-date">📅 <?php echo get_the_date('d/m/Y'); ?></span>
            <span class="related-category">
                📂 <?php 
                $categories = get_the_category();
                if ($categories) {
                    echo esc_html($categories[0]->name);
                }
                ?>
            </span>
        </div>
        
        <div class="related-post-excerpt">
            <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
        </div>
        
        <a href="<?php the_permalink(); ?>" class="related-read-more">
            Lire la suite →
        </a>
    </div>
</article>