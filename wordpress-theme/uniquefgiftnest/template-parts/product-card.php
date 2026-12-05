<article <?php post_class('ugn-product-card'); ?>>
    <a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
        <?php if (has_post_thumbnail()) { the_post_thumbnail('medium_large'); } else { ?><div class="ugn-product-placeholder">✳</div><?php } ?>
    </a>
    <div class="ugn-product-card-content"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <?php if (has_excerpt()) : ?><p><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
        <a class="ugn-text-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Discover this gift', 'uniquefgiftnest'); ?> →</a>
    </div>
</article>
